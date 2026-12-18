
# ==================================================
# HEALTHCARE PLUS - SMART DOCTOR AI
# DEPARTMENT RECOMMENDATION SYSTEM
# ==================================================

import json
import sys


# ==================================================
# 1. DEPARTMENT KEYWORDS
# ==================================================

DEPARTMENT_KEYWORDS = {

    "Dentistry": [
        "tooth", "toothache", "teeth",
        "dental", "gum", "gums",
        "cavity", "mouth pain"
    ],

    "Cardiology": [
        "heart", "heartbeat",
        "palpitation", "palpitations",
        "blood pressure"
    ],

    "General Medicine": [
        "fever", "cold", "cough",
        "headache", "weakness",
        "body pain", "stomach pain",
        "vomiting", "diarrhea"
    ],

    "Laboratory": [
        "blood test", "urine test",
        "lab test", "blood report",
        "testing"
    ],

    "Pharmacy": [
        "medicine", "medication",
        "prescription", "drug information"
    ],

    "Emergency": [
        "emergency", "accident",
        "severe bleeding", "unconscious",
        "difficulty breathing",
        "cannot breathe", "chest pain",
        "severe chest pain"
    ]
}


# ==================================================
# 2. EMERGENCY KEYWORDS
# ==================================================

EMERGENCY_KEYWORDS = DEPARTMENT_KEYWORDS["Emergency"]


# ==================================================
# 3. RECOMMEND DEPARTMENT
# ==================================================

def recommend_department(health_concern):

    if not isinstance(health_concern, str):

        return {
            "success": False,
            "department": None,
            "matched_departments": [],
            "urgent": False,
            "message": "Please enter a valid health concern."
        }

    concern = health_concern.lower().strip()

    if len(concern) < 5:

        return {
            "success": False,
            "department": None,
            "matched_departments": [],
            "urgent": False,
            "message": "Please describe your concern in more detail."
        }

    if len(concern) > 1000:

        return {
            "success": False,
            "department": None,
            "matched_departments": [],
            "urgent": False,
            "message": "Your concern cannot exceed 1000 characters."
        }


    # ==================================================
    # 4. EMERGENCY DETECTION
    # ==================================================

    if any(keyword in concern for keyword in EMERGENCY_KEYWORDS):

        return {
            "success": True,
            "department": "Emergency",
            "matched_departments": ["Emergency"],
            "urgent": True,
            "message": (
                "Potential emergency detected. "
                "Seek urgent medical assessment immediately. "
                "Contact local emergency services if needed."
            )
        }


    # ==================================================
    # 5. NORMAL DEPARTMENT MATCHING
    # ==================================================

    matched_departments = []

    for department, keywords in DEPARTMENT_KEYWORDS.items():

        if department == "Emergency":
            continue

        if any(keyword in concern for keyword in keywords):

            matched_departments.append(department)


    # ==================================================
    # 6. RETURN RECOMMENDATION
    # ==================================================

    if matched_departments:

        return {
            "success": True,
            "department": matched_departments[0],
            "matched_departments": matched_departments,
            "urgent": False,
            "message": "Relevant department found."
        }


    # ==================================================
    # 7. DEFAULT RECOMMENDATION
    # ==================================================

    return {
        "success": True,
        "department": "General Medicine",
        "matched_departments": ["General Medicine"],
        "urgent": False,
        "message": (
            "No specific department match found. "
            "General Medicine may be a starting point."
        )
    }


# ==================================================
# 8. PYTHON API INPUT / OUTPUT
# ==================================================

def main():

    try:

        health_concern = sys.stdin.read()

        result = recommend_department(health_concern)

        print(json.dumps(result))

    except Exception:

        print(json.dumps({
            "success": False,
            "department": None,
            "matched_departments": [],
            "urgent": False,
            "message": "Unable to process your request."
        }))


# ==================================================
# 9. RUN PROGRAM
# ==================================================

if __name__ == "__main__":

    main()
