
import os
import joblib
import pandas as pd


# Project directory
BASE_DIR = os.path.dirname(
    os.path.dirname(os.path.abspath(__file__))
)


# Trained AI model location
MODEL_FILE = os.path.join(
    BASE_DIR,
    "saved_models",
    "appointment_demand_model.pkl"
)


def predict_appointments(date, department):

    # 1. Check model file
    if not os.path.exists(MODEL_FILE):
        raise FileNotFoundError(
            f"Model file not found: {MODEL_FILE}"
        )

    # 2. Validate department
    if not isinstance(department, str) or not department.strip():
        raise ValueError("Please provide a valid department.")

    # 3. Load trained model
    model = joblib.load(MODEL_FILE)

    # 4. Convert date
    selected_date = pd.to_datetime(
        date,
        format="%Y-%m-%d",
        errors="raise"
    )

    # 5. Prepare input data
    input_data = pd.DataFrame([{
        "department": department.strip(),
        "day_of_week": selected_date.dayofweek,
        "month": selected_date.month
    }])

    # 6. Match model training columns
    if hasattr(model, "feature_names_in_"):
        expected_columns = list(model.feature_names_in_)

        missing_columns = [
            column for column in expected_columns
            if column not in input_data.columns
        ]

        if missing_columns:
            raise ValueError(
                f"Missing model input columns: {missing_columns}"
            )

        input_data = input_data[expected_columns]

    # 7. Predict appointment demand
    prediction = model.predict(input_data)[0]

    # 8. Return prediction
    predicted_count = max(
        0,
        round(float(prediction))
    )

    return predicted_count
