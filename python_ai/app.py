
from flask import Flask, request, jsonify
from flask_cors import CORS
from datetime import datetime

from models.appointment_model import predict_appointments

app = Flask(__name__)
CORS(app)


@app.route("/", methods=["GET"])
def home():
    return jsonify({
        "success": True,
        "message": "Healthcare Plus AI Server is running"
    })


@app.route("/api/health", methods=["GET"])
def health_check():
    return jsonify({
        "success": True,
        "project": "Healthcare Plus",
        "module": "Appointment Demand Prediction",
        "status": "Active"
    })


@app.route("/api/predict-demand", methods=["POST"])
def predict_demand():

    data = request.get_json(silent=True) or {}

    date = data.get("date")
    department = data.get("department")

    if not date or not department:
        return jsonify({
            "success": False,
            "message": "Date and department are required."
        }), 400

    try:
        selected_date = datetime.strptime(date, "%Y-%m-%d")

        if selected_date.date() < datetime.now().date():
            return jsonify({
                "success": False,
                "message": "Please select today or a future date."
            }), 400

        prediction = predict_appointments(date, department)

        return jsonify({
            "success": True,
            "department": department,
            "date": date,
            "predicted_appointments": prediction,
            "message": "Prediction completed successfully."
        })

    except ValueError:
        return jsonify({
            "success": False,
            "message": "Invalid date format. Use YYYY-MM-DD."
        }), 400

    except FileNotFoundError as error:
        return jsonify({
            "success": False,
            "message": str(error)
        }), 500

    except Exception as error:
        return jsonify({
            "success": False,
            "message": "Prediction failed.",
            "error": str(error)
        }), 500


if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5000,
        debug=True
     )