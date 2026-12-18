
<?php
/**
 * Healthcare Plus - Chatbot API
 * Database-based doctor filtering + existing chatbot features.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=UTF-8');

define('HP_GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'reply' => 'Method not allowed. Please send a POST request.',
        'links' => [],
        'suggestions' => ['Our Services', 'Book Appointment', 'Available Doctors']
    ]);
    exit;
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody ?: '', true);
$message = trim((string)($payload['message'] ?? ($_POST['message'] ?? '')));

if ($message === '') {
    echo json_encode([
        'reply' => 'Please type a question so I can help you.',
        'links' => [],
        'suggestions' => ['Our Services', 'Book Appointment', 'My Appointments']
    ]);
    exit;
}

if (strlen($message) > 500) {
    $message = function_exists('mb_substr')
        ? mb_substr($message, 0, 500, 'UTF-8')
        : substr($message, 0, 500);
}

$normalized = function_exists('mb_strtolower')
    ? mb_strtolower($message, 'UTF-8')
    : strtolower($message);


/* ---------------------------------------------------------
   1. DATABASE CONNECTION
--------------------------------------------------------- */

function hp_get_pdo(): ?PDO
{
    try {
        return new PDO(
            'mysql:host=localhost;dbname=healthcare_plus;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 2
            ]
        );
    } catch (Throwable $e) {
        error_log('Chatbot DB connection error: ' . $e->getMessage());
        return null;
    }
}


/* ---------------------------------------------------------
   2. GET DOCTORS BY DEPARTMENT
--------------------------------------------------------- */

function getDoctorsByDepartment(PDO $pdo, string $department): array
{
    $sql = "
        SELECT DISTINCT doctor
        FROM appointments
        WHERE LOWER(TRIM(department)) = LOWER(TRIM(?))
        AND doctor IS NOT NULL
        AND TRIM(doctor) != ''
        ORDER BY doctor ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$department]);

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}


/* ---------------------------------------------------------
   3. KEYWORD MATCHING
--------------------------------------------------------- */

function hp_matches(string $text, array $keywords): bool
{
    foreach ($keywords as $keyword) {
        if (
            preg_match(
                '/\b' . preg_quote($keyword, '/') . '\b/u',
                $text
            ) === 1
        ) {
            return true;
        }
    }

    return false;
}


/* ---------------------------------------------------------
   4. OPTIONAL GEMINI AI RESPONSE
--------------------------------------------------------- */

function hp_ask_gemini(string $userMessage): ?string
{
    if (HP_GEMINI_API_KEY === '' || !function_exists('curl_init')) {
        return null;
    }

    $systemContext =
        "You are Healthcare Plus virtual assistant in Gujarat, India. "
        . "Available services include General Medicine, Cardiology, "
        . "Dentistry, Pediatrics, Ophthalmology, Orthopedics, "
        . "Dermatology and Emergency Care. "
        . "Do not invent doctor names or claim real-time availability. "
        . "Doctor records must be retrieved from the website database. "
        . "Keep answers concise, friendly and medically responsible.";

    $body = json_encode([
        'contents' => [
            [
                'role' => 'user',
                'parts' => [
                    [
                        'text' => $systemContext .
                            "\n\nUser question: " . $userMessage
                    ]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.4,
            'maxOutputTokens' => 250
        ]
    ]);

    $url =
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key='
        . urlencode(HP_GEMINI_API_KEY);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        return null;
    }

    $data = json_decode($response, true);
    $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

    return is_string($text) && trim($text) !== ''
        ? trim($text)
        : null;
}


/* ---------------------------------------------------------
   5. CHATBOT RESPONSE LOGIC
--------------------------------------------------------- */

function hp_build_reply(string $normalized, string $rawMessage): array
{
    $userName = $_SESSION['user_name'] ?? '';
    $isLoggedIn = isset($_SESSION['user_id']);


    /* 5.1 EMERGENCY HELP */

    if (hp_matches($normalized, [
        'emergency',
        'ambulance',
        'severe pain',
        'chest pain',
        'unconscious',
        'bleeding',
        'accident',
        'heart attack',
        'breathing'
    ])) {
        return [
            'reply' =>
                "If this is a medical emergency, such as chest pain, "
                . "trouble breathing, severe bleeding or an accident, "
                . "please seek immediate emergency medical care or call "
                . "your local emergency number.\n\n"
                . "You can also visit our Emergency Care page.",

            'links' => [
                [
                    'label' => 'Emergency Care Info',
                    'url' => 'service-details.php?service=emergency'
                ],
                [
                    'label' => 'Find Nearby Hospitals',
                    'url' => 'find-providers.php?service=emergency'
                ]
            ],

            'suggestions' => [
                'Our Services',
                'Book Appointment',
                'Contact Us'
            ]
        ];
    }


    /* 5.2 MY APPOINTMENTS */

    if (hp_matches($normalized, [
        'my appointment',
        'my appointments',
        'my booking',
        'my bookings',
        'appointment status',
        'check appointment',
        'check appointments',
        'check status',
        'upcoming appointment',
        'upcoming appointments',
        'my schedule'
    ])) {

        if (!$isLoggedIn || empty($_SESSION['user_email'])) {
            return [
                'reply' =>
                    "Please log in to your Healthcare Plus account "
                    . "to check your personal appointment status.",

                'links' => [
                    ['label' => 'Create Account', 'url' => 'signup.php'],
                    ['label' => 'Login', 'url' => 'login.php']
                ],

                'suggestions' => [
                    'Book Appointment',
                    'Our Services',
                    'Available Doctors'
                ]
            ];
        }

        $pdo = hp_get_pdo();

        if (!$pdo) {
            return [
                'reply' =>
                    "I couldn't connect to the appointments database. "
                    . "Please check your Dashboard.",

                'links' => [
                    ['label' => 'Open Dashboard', 'url' => 'dashboard.php']
                ],

                'suggestions' => ['Book Appointment', 'Contact Us']
            ];
        }

        try {
            $stmt = $pdo->prepare("
                SELECT doctor, department, appointment_date,
                       appointment_time, status
                FROM appointments
                WHERE LOWER(email) = LOWER(?)
                ORDER BY appointment_date DESC,
                         appointment_time DESC
                LIMIT 3
            ");

            $stmt->execute([$_SESSION['user_email']]);
            $rows = $stmt->fetchAll();

            if (empty($rows)) {
                return [
                    'reply' =>
                        "Hi " . ($userName ?: 'there')
                        . ", you don't have any booked appointments yet. "
                        . "Would you like to schedule one?",

                    'links' => [
                        ['label' => 'Book Appointment', 'url' => 'appointment.php'],
                        ['label' => 'View Dashboard', 'url' => 'dashboard.php']
                    ],

                    'suggestions' => [
                        'Appointment Timings',
                        'Our Services',
                        'Available Doctors'
                    ]
                ];
            }

            $lines = [
                "Here are your latest appointments, "
                . ($userName ?: 'there') . ":"
            ];

            foreach ($rows as $row) {
                $dateText = !empty($row['appointment_date'])
                    ? date('d-m-Y', strtotime($row['appointment_date']))
                    : 'N/A';

                $timeText = $row['appointment_time'] ?? 'N/A';
                $doctor = $row['doctor'] ?? 'Doctor';
                $department = $row['department'] ?? 'Department';
                $status = ucfirst(strtolower(trim($row['status'] ?? 'Pending')));

                $lines[] =
                    "• {$doctor} ({$department}) — "
                    . "{$dateText} at {$timeText} [{$status}]";
            }

            return [
                'reply' => implode("\n", $lines),

                'links' => [
                    ['label' => 'Open Dashboard', 'url' => 'dashboard.php'],
                    ['label' => 'Book Another', 'url' => 'appointment.php']
                ],

                'suggestions' => [
                    'Book Appointment',
                    'Available Doctors',
                    'Our Services'
                ]
            ];

        } catch (Throwable $e) {
            error_log('Chatbot appointment lookup error: ' . $e->getMessage());

            return [
                'reply' =>
                    "I had trouble reading your appointments. "
                    . "Please check your Dashboard.",

                'links' => [
                    ['label' => 'Open Dashboard', 'url' => 'dashboard.php']
                ],

                'suggestions' => ['Book Appointment', 'Contact Us']
            ];
        }
    }


    /* 5.3 GREETINGS */

    if (hp_matches($normalized, [
        'hello',
        'hi',
        'hey',
        'good morning',
        'good afternoon',
        'good evening',
        'namaste'
    ])) {

        $greeting = ($isLoggedIn && $userName !== '')
            ? "Hello {$userName}! Welcome back to Healthcare Plus."
            : "Hello! Welcome to Healthcare Plus.";

        return [
            'reply' =>
                $greeting
                . " I'm your virtual health assistant. "
                . "I can help you explore medical services, find doctors, "
                . "check appointment timings and guide you to the right department.",

            'links' => [
                ['label' => 'Explore Services', 'url' => 'services.php'],
                ['label' => 'Book Appointment', 'url' => 'appointment.php']
            ],

            'suggestions' => [
                'Our Services',
                'Book Appointment',
                'Available Doctors',
                'My Appointments'
            ]
        ];
    }


    /* 5.4 DOCTORS BY DEPARTMENT - DATABASE FILTERING */

    if (hp_matches($normalized, [
        'doctor',
        'doctors',
        'specialist',
        'physician',
        'surgeon',
        'dentist'
    ])) {

        $pdo = hp_get_pdo();

        if (!$pdo) {
            return [
                'reply' =>
                    "I cannot connect to the doctors database right now. "
                    . "Please try again later.",

                'links' => [
                    ['label' => 'View Doctors Directory', 'url' => 'doctors.php']
                ],

                'suggestions' => ['Our Services', 'Book Appointment']
            ];
        }

        // Match the user's words with actual database department names.
        $departmentMap = [
            'General Medicine' => [
                'general medicine',
                'general checkup'
            ],

            'Cardiology' => [
                'cardiology',
                'cardio',
                'heart'
            ],

            'Dentistry' => [
                'dentistry',
                'dental',
                'dentist',
                'teeth',
                'tooth'
            ],

            'Emergency' => [
                'emergency'
            ]
        ];

        $selectedDepartment = null;

        foreach ($departmentMap as $department => $keywords) {
            if (hp_matches($normalized, $keywords)) {
                $selectedDepartment = $department;
                break;
            }
        }

        try {

            // Specific department requested
            if ($selectedDepartment !== null) {

                $doctors = getDoctorsByDepartment(
                    $pdo,
                    $selectedDepartment
                );

                if (empty($doctors)) {
                    $reply =
                        "No doctor records were found for "
                        . $selectedDepartment
                        . " in our appointment database.";
                } else {

                    $reply =
                        "Doctors listed under "
                        . $selectedDepartment . ":\n";

                    foreach ($doctors as $doctor) {
                        $reply .= "• " . $doctor . "\n";
                    }
                }

            } else {

                // No department requested: show all doctors.
                $stmt = $pdo->query("
                    SELECT DISTINCT department, doctor
                    FROM appointments
                    WHERE doctor IS NOT NULL
                    AND TRIM(doctor) != ''
                    AND department IS NOT NULL
                    AND TRIM(department) != ''
                    ORDER BY department ASC, doctor ASC
                ");

                $rows = $stmt->fetchAll();

                if (empty($rows)) {
                    $reply =
                        "No doctor records were found in our database.";
                } else {

                    $reply =
                        "Here are the doctors listed in our records:\n";

                    $currentDepartment = '';

                    foreach ($rows as $row) {

                        if ($currentDepartment !== $row['department']) {
                            $currentDepartment = $row['department'];

                            $reply .= "\n"
                                . $currentDepartment . ":\n";
                        }

                        $reply .= "• " . $row['doctor'] . "\n";
                    }
                }
            }

            return [
                'reply' => $reply,

                'links' => [
                    ['label' => 'View Doctors Directory', 'url' => 'doctors.php'],
                    ['label' => 'Book Appointment', 'url' => 'appointment.php']
                ],

                'suggestions' => [
                    'Available Doctors',
                    'Book Appointment',
                    'Our Services'
                ]
            ];

        } catch (Throwable $e) {
            error_log('Chatbot doctor lookup error: ' . $e->getMessage());

            return [
                'reply' =>
                    "Sorry, I could not retrieve the doctor records. "
                    . "Please try again.",

                'links' => [
                    ['label' => 'View Doctors Directory', 'url' => 'doctors.php']
                ],

                'suggestions' => ['Book Appointment', 'Our Services']
            ];
        }
    }


    /* 5.5 APPOINTMENT BOOKING AND TIMINGS */

    if (hp_matches($normalized, [
        'book',
        'booking',
        'appointment',
        'appointments',
        'schedule',
        'slot',
        'slots',
        'timing',
        'timings',
        'hours',
        'time'
    ])) {

        $note = $isLoggedIn
            ? "You're already logged in, so you can submit your booking directly on the Appointment page."
            : "Please log in or sign up first to book an appointment.";

        return [
            'reply' =>
                "You can book an appointment online across our "
                . "medical departments: General Medicine, Cardiology, "
                . "Dentistry, Pediatrics, Ophthalmology, Orthopedics, "
                . "Dermatology and Emergency.\n\n"
                . "Requested time slots: 09:00 AM, 10:00 AM, "
                . "11:00 AM, 12:00 PM, 02:00 PM, 03:00 PM, "
                . "04:00 PM and 05:00 PM.\n\n"
                . $note,

            'links' => [
                ['label' => 'Book Appointment', 'url' => 'appointment.php'],
                [
                    'label' => $isLoggedIn ? 'My Dashboard' : 'Login / Sign Up',
                    'url' => $isLoggedIn ? 'dashboard.php' : 'login.php'
                ]
            ],

            'suggestions' => [
                'Available Doctors',
                'Our Services',
                'My Appointments'
            ]
        ];
    }


    /* 5.6 SPECIFIC SERVICES AND SYMPTOMS */

    $serviceTopics = [

        [
            'keywords' => [
                'heart',
                'cardio',
                'cardiology',
                'blood pressure',
                'bp',
                'palpitation',
                'cholesterol'
            ],

            'reply' =>
                "For heart health, blood pressure monitoring or "
                . "cardiovascular concerns, our Cardiology service "
                . "is the appropriate department. "
                . "Doctors listed in our appointment records can be "
                . "checked by asking for Cardiology doctors.\n\n"
                . "This is general guidance, not a medical diagnosis.",

            'links' => [
                ['label' => 'Heart Care Details', 'url' => 'service-details.php?service=cardiology'],
                ['label' => 'Book Cardiology', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'dental',
                'tooth',
                'teeth',
                'toothache',
                'gum',
                'cavity',
                'oral'
            ],

            'reply' =>
                "For tooth pain, gum issues or routine oral checkups, "
                . "visit our Dental Care service. "
                . "You can ask me for doctors in Dentistry to see "
                . "the doctor records in our database.\n\n"
                . "This is general guidance, not a medical diagnosis.",

            'links' => [
                ['label' => 'Dental Care Details', 'url' => 'service-details.php?service=dental'],
                ['label' => 'Book Dental Visit', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'child',
                'children',
                'kid',
                'kids',
                'baby',
                'pediatric',
                'pediatrics',
                'infant',
                'growth'
            ],

            'reply' =>
                "For children's checkups, growth monitoring and "
                . "nutrition guidance, visit our Child Care "
                . "(Pediatrics) service.",

            'links' => [
                ['label' => 'Child Care Details', 'url' => 'service-details.php?service=pediatrics'],
                ['label' => 'Book Pediatrics', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'eye',
                'eyes',
                'vision',
                'blurry',
                'glasses',
                'ophthalmology',
                'sight'
            ],

            'reply' =>
                "For vision testing and eye examinations, "
                . "explore our Eye Care (Ophthalmology) service.",

            'links' => [
                ['label' => 'Eye Care Details', 'url' => 'service-details.php?service=eye'],
                ['label' => 'Book Eye Exam', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'bone',
                'bones',
                'joint',
                'joints',
                'knee',
                'back pain',
                'fracture',
                'orthopedic',
                'orthopedics',
                'muscle',
                'muscles',
                'shoulder'
            ],

            'reply' =>
                "For bone, joint or muscle concerns, "
                . "our Orthopedic Care department can help.\n\n"
                . "This is general guidance, not a medical diagnosis.",

            'links' => [
                ['label' => 'Orthopedic Care Details', 'url' => 'service-details.php?service=orthopedic'],
                ['label' => 'Book Orthopedics', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'skin',
                'rash',
                'rashes',
                'acne',
                'allergy',
                'dermatology',
                'itch',
                'hair'
            ],

            'reply' =>
                "For skin examinations, rashes or skincare "
                . "consultations, visit our Skin Care (Dermatology) service.",

            'links' => [
                ['label' => 'Skin Care Details', 'url' => 'service-details.php?service=dermatology'],
                ['label' => 'Book Dermatology', 'url' => 'appointment.php']
            ]
        ],

        [
            'keywords' => [
                'general',
                'checkup',
                'fever',
                'cold',
                'cough',
                'headache',
                'flu',
                'routine',
                'weakness'
            ],

            'reply' =>
                "For routine health checkups, fever, cough or general "
                . "health concerns, start with our General Medicine service.\n\n"
                . "This is general guidance, not a medical diagnosis.",

            'links' => [
                ['label' => 'General Checkup Details', 'url' => 'service-details.php?service=general'],
                ['label' => 'Book General Checkup', 'url' => 'appointment.php']
            ]
        ]
    ];

    foreach ($serviceTopics as $topic) {
        if (hp_matches($normalized, $topic['keywords'])) {
            return [
                'reply' => $topic['reply'],
                'links' => $topic['links'],
                'suggestions' => [
                    'Our Services',
                    'Book Appointment',
                    'Available Doctors'
                ]
            ];
        }
    }


    /* 5.7 ALL SERVICES */

    if (hp_matches($normalized, [
        'service',
        'services',
        'department',
        'departments',
        'offer',
        'treatment',
        'nearby',
        'hospital',
        'pharmacy',
        'lab'
    ])) {

        return [
            'reply' =>
                "Healthcare Plus offers 8 core medical services:\n"
                . "1. General Checkup\n"
                . "2. Heart Care (Cardiology)\n"
                . "3. Dental Care\n"
                . "4. Child Care (Pediatrics)\n"
                . "5. Eye Care (Ophthalmology)\n"
                . "6. Orthopedic Care\n"
                . "7. Skin Care\n"
                . "8. Emergency Care\n\n"
                . "You can also search for nearby clinics, hospitals, "
                . "pharmacies and labs using our Find Providers page.",

            'links' => [
                ['label' => 'View All Services', 'url' => 'services.php'],
                ['label' => 'Find Nearby Providers', 'url' => 'find-providers.php']
            ],

            'suggestions' => [
                'Book Appointment',
                'Available Doctors',
                'Emergency Help'
            ]
        ];
    }


    /* 5.8 CONTACT AND LOCATION */

    if (hp_matches($normalized, [
        'contact',
        'support',
        'location',
        'address',
        'where',
        'email',
        'phone',
        'help'
    ])) {

        return [
            'reply' =>
                "Healthcare Plus is located in Gujarat, India. "
                . "You can send us a message through our Contact page.",

            'links' => [
                ['label' => 'Open Contact Page', 'url' => 'contact.php'],
                ['label' => 'Find Nearby Providers', 'url' => 'find-providers.php']
            ],

            'suggestions' => [
                'Our Services',
                'Book Appointment',
                'Login / Sign Up'
            ]
        ];
    }


    /* 5.9 LOGIN AND ACCOUNT */

    if (hp_matches($normalized, [
        'login',
        'log in',
        'sign up',
        'signup',
        'register',
        'account',
        'password',
        'dashboard'
    ])) {

        return [
            'reply' => $isLoggedIn
                ? "You're currently signed in! Visit your Dashboard to view your appointment statistics and booking history."
                : "You can create a patient account on the Sign Up page or sign in on the Login page to book and track appointments.",

            'links' => $isLoggedIn
                ? [
                    ['label' => 'Go to Dashboard', 'url' => 'dashboard.php'],
                    ['label' => 'Book Appointment', 'url' => 'appointment.php']
                ]
                : [
                    ['label' => 'Create Account', 'url' => 'signup.php'],
                    ['label' => 'Login', 'url' => 'login.php']
                ],

            'suggestions' => [
                'Book Appointment',
                'My Appointments',
                'Our Services'
            ]
        ];
    }


    /* 5.10 GEMINI FALLBACK */

    $aiReply = hp_ask_gemini($rawMessage);

    if ($aiReply !== null) {
        return [
            'reply' => $aiReply,

            'links' => [
                ['label' => 'Explore Services', 'url' => 'services.php'],
                ['label' => 'Book Appointment', 'url' => 'appointment.php']
            ],

            'suggestions' => [
                'Our Services',
                'Book Appointment',
                'Available Doctors'
            ]
        ];
    }


    /* 5.11 DEFAULT RESPONSE */

    return [
        'reply' =>
            "I'm here to help with Healthcare Plus! You can ask me about:\n"
            . "• Our medical services\n"
            . "• Doctors and departments\n"
            . "• Appointment booking and timings\n"
            . "• Your appointment status\n"
            . "• Contact and nearby hospitals",

        'links' => [
            ['label' => 'Explore Services', 'url' => 'services.php'],
            ['label' => 'Book Appointment', 'url' => 'appointment.php']
        ],

        'suggestions' => [
            'Our Services',
            'Book Appointment',
            'Available Doctors',
            'My Appointments'
        ]
    ];
}


/* ---------------------------------------------------------
   6. SEND JSON RESPONSE
--------------------------------------------------------- */

try {
    $response = hp_build_reply($normalized, $message);

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

} catch (Throwable $e) {

    error_log('Chatbot API error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'reply' => 'Something went wrong. Please try again later.',
        'links' => [],
        'suggestions' => [
            'Our Services',
            'Book Appointment',
            'Contact Us'
        ]
    ]);
}
