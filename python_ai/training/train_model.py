
import os
import pandas as pd
import joblib

from sklearn.compose import ColumnTransformer
from sklearn.preprocessing import OneHotEncoder
from sklearn.pipeline import Pipeline
from sklearn.ensemble import RandomForestRegressor

# Project folder path
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

DATA_FILE = os.path.join(BASE_DIR, "datasets", "appointments.csv")
MODEL_FILE = os.path.join(BASE_DIR, "saved_models", "appointment_demand_model.pkl")

# Check dataset
if not os.path.exists(DATA_FILE):
    raise FileNotFoundError(f"Dataset not found: {DATA_FILE}")

# Load dataset
df = pd.read_csv(DATA_FILE)

# Check required columns
required_columns = ["appointment_date", "department"]

if not all(column in df.columns for column in required_columns):
    raise ValueError("CSV must contain appointment_date and department columns.")

# Clean data
df = df.dropna(subset=required_columns)
df["appointment_date"] = pd.to_datetime(
    df["appointment_date"], errors="coerce"
)
df = df.dropna(subset=["appointment_date"])

# Count appointments by date and department
daily_data = (
    df.groupby(["appointment_date", "department"])
    .size()
    .reset_index(name="appointment_count")
)

# Prepare features
daily_data["day_of_week"] = daily_data["appointment_date"].dt.day_of_week
daily_data["month"] = daily_data["appointment_date"].dt.month

X = daily_data[["department", "day_of_week", "month"]]
y = daily_data["appointment_count"]

if len(daily_data) < 2:
    raise ValueError("Not enough data to train the model.")

# Build model
preprocessor = ColumnTransformer(
    transformers=[
        ("department", OneHotEncoder(handle_unknown="ignore"), ["department"])
    ],
    remainder="passthrough"
)

model = Pipeline([
    ("preprocessor", preprocessor),
    ("regressor", RandomForestRegressor(
        n_estimators=100,
        random_state=42
    ))
])

# Train model
model.fit(X, y)

# Save model
os.makedirs(os.path.dirname(MODEL_FILE), exist_ok=True)
joblib.dump(model, MODEL_FILE)

print("Model trained successfully!")
print(f"Training records: {len(daily_data)}")
print(f"Model saved at: {MODEL_FILE}")
