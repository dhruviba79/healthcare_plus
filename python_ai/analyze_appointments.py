
import pandas as pd
import mysql.connector
import matplotlib.pyplot as plt

# Database connection
connection = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="healthcare_plus"
)

# Fetch appointment data
query = """
SELECT
    appointment_date,
    department,
    COUNT(*) AS appointment_count
FROM appointments
GROUP BY appointment_date, department
ORDER BY appointment_date
"""

df = pd.read_sql(query, connection)

connection.close()

# Total appointments
print("Total Appointments:", df["appointment_count"].sum())

# Department-wise analysis
department_data = df.groupby("department")[
    "appointment_count"
].sum()

print("\nDepartment-wise Appointments:")
print(department_data)

# Create graph
department_data.plot(
    kind="bar",
    title="Healthcare Plus Department Analysis"
)

plt.xlabel("Department")
plt.ylabel("Total Appointments")
plt.tight_layout()
plt.show()
