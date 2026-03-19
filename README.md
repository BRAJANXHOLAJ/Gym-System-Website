#  Gym Management System (Web Application)

A full-stack web application designed to manage gym members, subscriptions, workouts, and payments. This project demonstrates practical backend development, database design, and secure user management.

---

## Features

- User authentication (register, login, logout)
- Role-based access (admin & member)
- Member profile management
- Workout plan creation and assignment
- BMI calculation and tracking
- Payment system integration (Stripe - test mode)
- Admin dashboard for managing users and workouts

---

##  Technologies Used

- **Backend:** PHP (Core PHP, MVC-style structure)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **Payment Integration:** Stripe API (test environment)
- **Other:** PHPMailer (email handling)

---

##  What I Learned

- Building a **full-stack web application from scratch**
- Implementing **authentication and session management**
- Designing and managing **relational databases**
- Handling **secure data (password hashing, validation)**
- Working with **third-party APIs (Stripe)**
- Structuring a project using **clean backend architecture**

---

##  Project Structure


gym-system/
│── app/
│ ├── controllers/
│ ├── models/
│ ├── config/
│ └── helpers/
│
│── public/
│── admin/
│── member/
│── assets/
│── logs/
│── README.md


---

##  Installation & Setup

1. Clone the repository:
```bash
git clone https://github.com/BRAJANXHOLAJ/Gym-System-Website.git

Move project to your local server (e.g., XAMPP htdocs)

Create a MySQL database

Import your database schema

Configure database connection:

app/config/database.php

(Optional) Configure Stripe keys (use test keys only):

app/config/stripe.php

Start Apache & MySQL and open:

http://localhost/gym-system/public
Security Notes

Sensitive data such as API keys are not included

Use environment variables or local configuration for secrets

This project uses basic security practices (hashing, validation)

 Future Improvements

Migrate to a modern framework (Laravel / Node.js)

Improve UI/UX design

Add REST API layer

Implement role permissions more granularly

Add unit and integration testing

👤 Author

Brajan Xholaj
Computer Engineering Student

📄 License

This project is for educational purposes and portfolio demonstration.