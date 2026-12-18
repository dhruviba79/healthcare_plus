
import pandas as pd
from database import get_database_connection

def fetch_appointment_data():

    connection = get_database_connection()

    query = """
        SELECT
            appointment_date,
            department,
            COUNT(*) AS appointment_count
        FROM appointments
        WHERE department IS NOT NULL
          AND department != ''
        GROUP BY appointment_date, department
        ORDER BY appointment_date ASC
    """

    try:
        df = pd.read_sql(query, connection)
        return df

    finally:
        connection.close()


if __name__ == "__main__":
    data = fetch_appointment_data()

    print("MySQL Appointment Data:")
    print(data)

    print("\nTotal Training Records:", len(data))
