
// =============================================
// HEALTHCARE PLUS - SMART DOCTOR AI
// PYTHON + PHP + DOCTOR RECOMMENDATION
// =============================================


// 1. GET HTML ELEMENTS

const concernInput = document.getElementById("healthConcern");
const characterCount = document.getElementById("characterCount");
const concernForm = document.getElementById("concernForm");
const formMessage = document.getElementById("formMessage");


// 2. DEPARTMENT-WISE DOCTOR MAPPING

const DOCTOR_MAPPING = {

    "Dentistry": [
        "Dr. Karan Shah",
        "Dr. Riya Patel"
    ],

    "Cardiology": [
        "Dr. Rahul Mehta",
        "Dr. Priya Desai"
    ],

    "General Medicine": [
        "Dr. Amit Patel",
        "Dr. Neha Shah"
    ],

    "Emergency": [
        "Emergency Duty Doctor"
    ],

    "Laboratory": [
        "Laboratory Specialist"
    ],

    "Pharmacy": [
        "Pharmacist"
    ]

};


// 3. CHARACTER COUNTER

if (concernInput && characterCount) {

    concernInput.addEventListener("input", function () {

        characterCount.textContent =
            concernInput.value.length + " / 1000 characters";

    });

}


// 4. FORM SUBMISSION

if (concernForm && concernInput && formMessage) {

    concernForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        const concern = concernInput.value.trim();

        if (concern.length < 5) {

            formMessage.textContent =
                "Please enter at least 5 characters.";

            formMessage.style.color = "#dc3545";
            return;

        }

        if (concern.length > 1000) {

            formMessage.textContent =
                "Your concern cannot exceed 1000 characters.";

            formMessage.style.color = "#dc3545";
            return;

        }


        // LOADING

        const submitButton =
            concernForm.querySelector('button[type="submit"]');

        const originalText = submitButton
            ? submitButton.textContent
            : "";

        if (submitButton) {

            submitButton.disabled = true;
            submitButton.textContent = "Analyzing...";

        }

        formMessage.textContent =
            "AI is analyzing your health concern...";

        formMessage.style.color = "#087f83";


        try {

            // 5. CONNECT PHP WITH PYTHON

            const response = await fetch(
                "/healthcare_plus/backend/department_mapping.php",
                {
                    method: "POST",

                    headers: {
                        "Content-Type":
                            "application/x-www-form-urlencoded"
                    },

                    body: new URLSearchParams({
                        health_concern: concern
                    })
                }
            );


            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "AI recommendation failed."
                );

            }


            // 6. PREPARE RESULT

            let output =
                "AI Department Recommendation\n\n";

            output +=
                "Recommended Department: " +
                result.department;


            if (
                result.matched_departments &&
                result.matched_departments.length > 1
            ) {

                output +=
                    "\nOther Matched Departments: " +
                    result.matched_departments.slice(1).join(", ");

            }


            output += "\n\n" + result.message;


            // 7. EMERGENCY WARNING

            if (result.urgent === true) {

                output +=
                    "\n\nURGENT: Please seek immediate medical attention. " +
                    "Do not delay emergency care.";

                formMessage.style.color = "#dc3545";

            } else {

                formMessage.style.color = "#087f83";

            }


            // 8. DOCTOR RECOMMENDATION

            let recommendedDoctors = [];

            if (result.urgent !== true) {

                recommendedDoctors =
                    DOCTOR_MAPPING[result.department] || [];

                if (recommendedDoctors.length > 0) {

                    output += "\n\nRecommended Doctors:\n";

                    recommendedDoctors.forEach(function (doctor, index) {

                        output +=
                            (index + 1) + ". " + doctor + "\n";

                    });

                }

            }


            // 9. DISPLAY RESULT

            formMessage.textContent = output;

            formMessage.style.whiteSpace = "pre-line";


            // 10. BOOK APPOINTMENT BUTTON

            if (
                result.urgent !== true &&
                recommendedDoctors.length > 0
            ) {

                const bookingButton = document.createElement("a");

                bookingButton.textContent = "Book Appointment →";

                bookingButton.className = "primary-button";

                const bookingUrl = new URL(
                    "appointment.php",
                    window.location.href
                );

                bookingUrl.searchParams.set(
                    "department",
                    result.department
                );

                bookingUrl.searchParams.set(
                    "doctor",
                    recommendedDoctors[0]
                );

                bookingButton.href = bookingUrl.toString();

                bookingButton.style.display = "inline-block";
                bookingButton.style.marginTop = "18px";
                bookingButton.style.textDecoration = "none";

                formMessage.appendChild(
                    document.createElement("br")
                );

                formMessage.appendChild(bookingButton);

            }


            console.log("AI Recommendation:", result);


        } catch (error) {

            formMessage.textContent =
                "Unable to connect with AI: " + error.message;

            formMessage.style.color = "#dc3545";

            console.error("AI Error:", error);


        } finally {

            if (submitButton) {

                submitButton.disabled = false;
                submitButton.textContent = originalText;

            }

        }

    });

}
