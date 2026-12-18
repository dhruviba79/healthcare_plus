<?php
/**
 * Healthcare Plus - Chatbot API Endpoint
 * Handles user queries about services, doctors, appointments, symptoms, and account help.
 * Optionally supports Gemini API if GEMINI_API_KEY is configured; works offline/locally by default.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=UTF-8');

// Optional: Set your Gemini API key here or via the GEMINI_API_KEY environment variable
// to enable AI-generated answers for general questions outside built-in topics.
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
        'reply' => 'Please type a question so I can help you with Healthcare Plus services, doctors, or appointments.',
        'links' => [],
        'suggestions' => ['Our Services', 'Book Appointment', 'My Appointments', 'Contact Us']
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

/**
 * Safely connects to the Healthcare Plus MySQL database without outputting HTML on failure.
 */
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

/**
 * Checks if any keyword or phrase matches the normalized message on word boundaries.
 */
function hp_matches(string $text, array $keywords): bool
{
    foreach ($keywords as $kw) {
        if (preg_match('/\b' . preg_quote($kw, '/') . '\b/u', $text) === 1) {
            return true;
        }
    }
    return false;
}

/**
 * Optional Gemini API call when HP_GEMINI_API_KEY is configured.
 */
function hp_ask_gemini(string $userMessage): ?string
{
    if (HP_GEMINI_API_KEY === '' || !function_exists('curl_init')) {
        return null;
    }

    $systemContext = "You are the Healthcare Plus virtual assistant on a PHP clinic website in Gujarat, India. "
        . "Available departments & services: General Medicine (General Checkup), Cardiology (Heart Care), "
        . "Dental Department (Dental Care), Pediatrics (Child Care), Ophthalmology (Eye Care), "
        . "Orthopedics (Orthopedic Care), Dermatology (Skin Care), Emergency Department (Emergency Care). "
        . "Appointment slots: 09:00 AM, 10:00 AM, 11:00 AM, 12:00 PM, 02:00 PM, 03:00 PM, 04:00 PM, 05:00 PM. "
        . "Pages: appointment.php, services.php, doctors.php, contact.php, dashboard.php, find-providers.php. "
        . "Keep replies concise (2-4 sentences), friendly, and include a brief medical disclaimer if symptoms are mentioned.";

    $body = json_encode([
        'contents' => [
            [
                'role' => 'user',
                'parts' => [
                    ['text' => $systemContext . "\n\nUser question: " . $userMessage]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.4,
            'maxOutputTokens' => 250
        ]
    ]);

    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key='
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

    return is_string($text) && trim($text) !== '' ? trim($text) : null;
}

/**
 * Generates a structured chatbot response using Healthcare Plus project data.
 */
function hp_build_reply(string $normalized, string $rawMessage): array
{
    $userName = $_SESSION['user_name'] ?? '';
    $isLoggedIn = isset($_SESSION['user_id']);

    // 1. Emergency / Urgent warning first
    if (hp_matches($normalized, ['emergency', 'ambulance', 'severe pain', 'chest pain', 'unconscious', 'bleeding', 'accident', 'heart attack', 'breathing'])) {
        return [
            'reply' => "If this is a medical emergency (such as chest pain, trouble breathing, severe bleeding, or an accident), please seek immediate emergency medical care or call your local emergency number right away.\n\nFor urgent care details or nearby hospitals, you can check our Emergency Care page or Find Nearby Doctors & Hospitals tool.",
            'links' => [
                ['label' => 'Emergency Care Info', 'url' => 'service-details.php?service=emergency'],
                ['label' => 'Find Nearby Hospitals', 'url' => 'find-providers.php?service=emergency']
            ],
            'suggestions' => ['Our Services', 'Book Appointment', 'Contact Us']
        ];
    }

    // 2. My Appointments / Appointment Status lookup
    if (hp_matches($normalized, ['my appointment', 'my appointments', 'my booking', 'my bookings', 'appointment status', 'check appointment', 'check appointments', 'check status', 'upcoming appointment', 'upcoming appointments', 'my schedule'])) {
        if (!$isLoggedIn || empty($_SESSION['user_email'])) {
            return [
                'reply' => "To check your personal appointment status, please log in to your Healthcare Plus account first. Once signed in, you can view all Pending, Approved, and Rejected appointments right here or on your Dashboard.",
                'links' => [
                    ['label' => 'Create Account', 'url' => 'signup.php'],
                    ['label' => 'Login to Account', 'url' => 'login.php']
                ],
                'suggestions' => ['Book Appointment', 'Our Services', 'Available Doctors']
            ];
        }

        $pdo = hp_get_pdo();
        if (!$pdo) {
            return [
                'reply' => "I couldn't connect to the appointments database right now. You can try checking your Dashboard directly.",
                'links' => [
                    ['label' => 'Open Dashboard', 'url' => 'dashboard.php']
                ],
                'suggestions' => ['Book Appointment', 'Our Services', 'Contact Us']
            ];
        }

        try {
            $stmt = $pdo->prepare("
                SELECT doctor, department, appointment_date, appointment_time, status
                FROM appointments
                WHERE LOWER(email) = LOWER(?)
                ORDER BY appointment_date DESC, appointment_time DESC
                LIMIT 3
            ");
            $stmt->execute([$_SESSION['user_email']]);
            $rows = $stmt->fetchAll();

            if (empty($rows)) {
                return [
                    'reply' => "Hi " . ($userName ?: 'there') . ", you don't have any booked appointments yet. Would you like to schedule one now?",
                    'links' => [
                        ['label' => 'Book Appointment', 'url' => 'appointment.php'],
                        ['label' => 'View Dashboard', 'url' => 'dashboard.php']
                    ],
                    'suggestions' => ['Appointment Timings', 'Our Services', 'Available Doctors']
                ];
            }

            $lines = ["Here are your latest appointments, " . ($userName ?: 'there') . ":"];
            foreach ($rows as $row) {
                $dateText = !empty($row['appointment_date']) ? date('d-m-Y', strtotime($row['appointment_date'])) : 'N/A';
                $timeText = $row['appointment_time'] ?? 'N/A';
                $docText = $row['doctor'] ?? 'Doctor';
                $deptText = $row['department'] ?? 'Department';
                $statusText = ucfirst(strtolower(trim($row['status'] ?? 'Pending')));
                $lines[] = "• {$docText} ({$deptText}) — {$dateText} at {$timeText} [{$statusText}]";
            }

            return [
                'reply' => implode("\n", $lines),
                'links' => [
                    ['label' => 'Open Dashboard', 'url' => 'dashboard.php'],
                    ['label' => 'Book Another', 'url' => 'appointment.php']
                ],
                'suggestions' => ['Book Appointment', 'Available Doctors', 'Our Services']
            ];
        } catch (Throwable $e) {
            error_log('Chatbot appointment lookup error: ' . $e->getMessage());
            return [
                'reply' => "I had trouble reading your appointments from the database. Please check your Dashboard page directly.",
                'links' => [['label' => 'Open Dashboard', 'url' => 'dashboard.php']],
                'suggestions' => ['Book Appointment', 'Contact Us']
            ];
        }
    }

    // 3. Greetings
    if (hp_matches($normalized, ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening', 'namaste'])) {
        $greeting = $isLoggedIn && $userName !== ''
            ? "Hello {$userName}! Welcome back to Healthcare Plus."
            : "Hello! Welcome to Healthcare Plus.";
        return [
            'reply' => "{$greeting} I'm your virtual health assistant. I can help you explore our medical services, find doctors, check appointment timings, or guide you to the right department.",
            'links' => [
                ['label' => 'Explore Services', 'url' => 'services.php'],
                ['label' => 'Book Appointment', 'url' => 'appointment.php']
            ],
            'suggestions' => ['Our Services', 'Book Appointment', 'Available Doctors', 'My Appointments']
        ];
    }

    // 4. Booking an appointment / timings / slots
    if (hp_matches($normalized, ['book', 'booking', 'appointment', 'appointments', 'schedule', 'slot', 'slots', 'timing', 'timings', 'hours', 'time'])) {
        $note = $isLoggedIn
            ? "You're already logged in, so you can submit your booking directly on the Appointment page."
            : "Note: Please log in or sign up first to book an appointment.";

        return [
            'reply' => "You can book an appointment online across 8 departments (General Medicine, Cardiology, Dental, Pediatrics, Ophthalmology, Orthopedics, Dermatology, and Emergency).\n\nAvailable time slots: 09:00 AM, 10:00 AM, 11:00 AM, 12:00 PM, 02:00 PM, 03:00 PM, 04:00 PM, and 05:00 PM.\n\n{$note}",
            'links' => [
                ['label' => 'Book Appointment', 'url' => 'appointment.php'],
                ['label' => $isLoggedIn ? 'My Dashboard' : 'Login / Sign Up', 'url' => $isLoggedIn ? 'dashboard.php' : 'login.php']
            ],
            'suggestions' => ['Available Doctors', 'Our Services', 'My Appointments']
        ];
    }

    // 5. Doctors & Departments
    if (hp_matches($normalized, ['doctor', 'doctors', 'specialist', 'physician', 'surgeon'])) {
        return [
            'reply' => "Our appointment departments include:\n"
                . "• General Medicine: Dr. Amit Patel, Dr. Neha Shah\n"
                . "• Cardiology: Dr. Raj Mehta, Dr. Priya Desai\n"
                . "• Dental: Dr. Karan Shah, Dr. Riya Patel\n"
                . "• Pediatrics: Dr. Neha Joshi, Dr. Amit Shah\n"
                . "• Ophthalmology: Dr. Meera Patel, Dr. Rahul Shah\n"
                . "• Orthopedics: Dr. Jay Patel, Dr. Nisha Shah\n"
                . "• Dermatology: Dr. Krupa Mehta, Dr. Rohan Patel\n\n"
                . "You can also view the full Doctors Directory and availability status on the Doctors page.",
            'links' => [
                ['label' => 'View Doctors Directory', 'url' => 'doctors.php'],
                ['label' => 'Book with a Doctor', 'url' => 'appointment.php'],
                ['label' => 'Find Nearby Doctors', 'url' => 'find-providers.php']
            ],
            'suggestions' => ['Book Appointment', 'Our Services', 'My Appointments']
        ];
    }

    // 6. Specific service or symptom matching
    $serviceTopics = [
        [
            'keywords' => ['heart', 'cardio', 'cardiology', 'blood pressure', 'bp', 'palpitation', 'cholesterol'],
            'reply' => "For heart health, blood pressure monitoring, or cardiovascular concerns, our Heart Care (Cardiology) service is the right choice. Appointment doctors include Dr. Raj Mehta and Dr. Priya Desai.\n\nNote: This is general guidance, not a medical diagnosis.",
            'links' => [
                ['label' => 'Heart Care Details', 'url' => 'service-details.php?service=cardiology'],
                ['label' => 'Book Cardiology', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['dental', 'tooth', 'teeth', 'toothache', 'gum', 'cavity', 'oral'],
            'reply' => "For tooth pain, gum issues, or routine oral checkups, check our Dental Care service (Dental Department: Dr. Karan Shah and Dr. Riya Patel).\n\nNote: This is general guidance, not a medical diagnosis.",
            'links' => [
                ['label' => 'Dental Care Details', 'url' => 'service-details.php?service=dental'],
                ['label' => 'Book Dental Visit', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['child', 'children', 'kid', 'kids', 'baby', 'pediatric', 'pediatrics', 'infant', 'growth'],
            'reply' => "For children's checkups, growth monitoring, and nutrition guidance, visit our Child Care (Pediatrics) service. Doctors include Dr. Neha Joshi and Dr. Amit Shah.",
            'links' => [
                ['label' => 'Child Care Details', 'url' => 'service-details.php?service=pediatrics'],
                ['label' => 'Book Pediatrics', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['eye', 'eyes', 'vision', 'blurry', 'glasses', 'ophthalmology', 'sight'],
            'reply' => "For vision testing and eye examinations, explore our Eye Care (Ophthalmology) service with Dr. Meera Patel and Dr. Rahul Shah.",
            'links' => [
                ['label' => 'Eye Care Details', 'url' => 'service-details.php?service=eye'],
                ['label' => 'Book Eye Exam', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['bone', 'bones', 'joint', 'joints', 'knee', 'back pain', 'fracture', 'orthopedic', 'orthopedics', 'muscle', 'muscles', 'shoulder'],
            'reply' => "For bone, joint, or muscle concerns, our Orthopedic Care department can help (Dr. Jay Patel and Dr. Nisha Shah).\n\nNote: This is general guidance, not a medical diagnosis.",
            'links' => [
                ['label' => 'Orthopedic Care Details', 'url' => 'service-details.php?service=orthopedic'],
                ['label' => 'Book Orthopedics', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['skin', 'rash', 'rashes', 'acne', 'allergy', 'dermatology', 'itch', 'hair'],
            'reply' => "For skin examinations, rashes, or skincare consultations, our Skin Care (Dermatology) service is available with Dr. Krupa Mehta and Dr. Rohan Patel.",
            'links' => [
                ['label' => 'Skin Care Details', 'url' => 'service-details.php?service=dermatology'],
                ['label' => 'Book Dermatology', 'url' => 'appointment.php']
            ]
        ],
        [
            'keywords' => ['general', 'checkup', 'fever', 'cold', 'cough', 'headache', 'flu', 'routine', 'weakness'],
            'reply' => "For routine health checkups, fever, cough, or general health concerns, start with our General Checkup (General Medicine) service with Dr. Amit Patel or Dr. Neha Shah.\n\nNote: This is general guidance, not a medical diagnosis.",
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
                'suggestions' => ['Our Services', 'Book Appointment', 'Available Doctors']
            ];
        }
    }

    // 7. All Services overview
    if (hp_matches($normalized, ['service', 'services', 'department', 'departments', 'offer', 'treatment', 'nearby', 'hospital', 'pharmacy', 'lab'])) {
        return [
            'reply' => "Healthcare Plus offers 8 core medical services:\n"
                . "1. General Checkup\n"
                . "2. Heart Care (Cardiology)\n"
                . "3. Dental Care\n"
                . "4. Child Care (Pediatrics)\n"
                . "5. Eye Care (Ophthalmology)\n"
                . "6. Orthopedic Care\n"
                . "7. Skin Care (Dermatology)\n"
                . "8. Emergency Care\n\n"
                . "You can also search nearby clinics, hospitals, pharmacies, and labs on our Find Providers map!",
            'links' => [
                ['label' => 'View All Services', 'url' => 'services.php'],
                ['label' => 'Find Nearby Providers', 'url' => 'find-providers.php']
            ],
            'suggestions' => ['Book Appointment', 'Available Doctors', 'Emergency Help']
        ];
    }

    // 8. Contact / Location / Support
    if (hp_matches($normalized, ['contact', 'support', 'location', 'address', 'where', 'email', 'phone', 'help'])) {
        return [
            'reply' => "Healthcare Plus is located in Gujarat, India. You can send us a message anytime through our Contact page, and our support team will be happy to assist you.",
            'links' => [
                ['label' => 'Open Contact Page', 'url' => 'contact.php'],
                ['label' => 'Find Nearby Providers', 'url' => 'find-providers.php']
            ],
            'suggestions' => ['Our Services', 'Book Appointment', 'Login / Sign Up']
        ];
    }

    // 9. Login / Signup / Account
    if (hp_matches($normalized, ['login', 'log in', 'sign up', 'signup', 'register', 'account', 'password', 'dashboard'])) {
        return [
            'reply' => $isLoggedIn
                ? "You're currently signed in! Visit your Dashboard to view your appointment statistics and booking history."
                : "You can create a free patient account on the Sign Up page or sign in on the Login page to book and track your appointments.",
            'links' => $isLoggedIn
                ? [
                    ['label' => 'Go to Dashboard', 'url' => 'dashboard.php'],
                    ['label' => 'Book Appointment', 'url' => 'appointment.php']
                ]
                : [
                    ['label' => 'Create Account', 'url' => 'signup.php'],
                    ['label' => 'Login', 'url' => 'login.php']
                ],
            'suggestions' => ['Book Appointment', 'My Appointments', 'Our Services']
        ];
    }

    // 10. Optional AI fallback if configured
    $aiReply = hp_ask_gemini($rawMessage);
    if ($aiReply !== null) {
        return [
            'reply' => $aiReply,
            'links' => [
                ['label' => 'Explore Services', 'url' => 'services.php'],
                ['label' => 'Book Appointment', 'url' => 'appointment.php']
            ],
            'suggestions' => ['Our Services', 'Book Appointment', 'Available Doctors']
        ];
    }

    // 11. Default fallback
    return [
        'reply' => "I'm here to help with Healthcare Plus! You can ask me about:\n"
            . "• Our 8 medical services (Heart, Dental, Eye, Child, Skin, Orthopedic, General, Emergency)\n"
            . "• Doctors & department availability\n"
            . "• Booking appointments & available time slots\n"
            . "• Checking your appointment status\n"
            . "• Contact & nearby hospitals/clinics",
        'links' => [
            ['label' => 'Explore Services', 'url' => 'services.php'],
            ['label' => 'Book Appointment', 'url' => 'appointment.php']
        ],
        'suggestions' => ['Our Services', 'Book Appointment', 'Available Doctors', 'My Appointments']
    ];
}

echo json_encode(hp_build_reply($normalized, $message), JSON_UNESCAPED_UNICODE);