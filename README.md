# Course Management System

This is a web application for course creation, group management, and student enrollment. It allows professors to create courses, upload CSV files containing student data, and assign groups based on CGPA. The application also includes dashboards for students and professors to interact with their courses and groups.

## Features
- **Course Creation**: Professors can create courses and upload CSV files containing student IDs and CGPA.
- **Group Creation**: Automatically groups students based on CGPA, with the highest CGPA student being assigned as the group leader.
- **Unique Course Codes**: Generates unique course codes for each course.
- **Professor Dashboard**: Professors can view courses and see the groups for each course.

## Technologies Used
- PHP
- MySQL
- HTML/CSS
- JavaScript (for front-end interactions)

## How to Run Locally
1. Clone the repository:
    ```bash
    git clone https://github.com/your-username/your-repo.git
    ```
2. Place the files in your `htdocs` directory (if using XAMPP).
3. Set up a MySQL database and import the SQL file.
4. Access the application in your browser by navigating to `http://localhost/your-folder`.

## License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
