<img src="https://capsule-render.vercel.app/api?type=waving&color=0:11998e,100:38ef7d&height=220&section=header&text=FitnessWeb&fontSize=60&fontColor=ffffff&fontAlignY=38&desc=PHP+Powered+Fitness+Management+Platform&descAlignY=58&descSize=18&animation=fadeIn" width="100%"/>

<div align="center">

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)](https://www.apachefriends.org/)
[![phpMyAdmin](https://img.shields.io/badge/phpMyAdmin-6C78AF?style=for-the-badge&logo=phpmyadmin&logoColor=white)](https://www.phpmyadmin.net/)

[![View on GitHub](https://img.shields.io/badge/View%20on%20GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Gamibro/FitnessWeb)

</div>

---

## 🏋️ About FitnessWeb

**FitnessWeb** is a PHP-powered fitness centre management web application built to streamline all the operations of a modern gym or fitness centre. The platform supports **four distinct user roles** — Admin, Member, Trainer, and Front Desk Manager — each with their own dedicated interface and responsibilities. From membership management and class scheduling to trainer profiles and member inquiries, FitnessWeb centralises everything a fitness business needs to operate efficiently.

The system is entirely server-side rendered using **PHP** and **MySQL**, with a clean and responsive frontend built with **HTML and CSS**, and is designed to run locally via **XAMPP**.

---

## 🏗️ Tech Stack

| Layer | Technology |
|---|---|
| **Frontend** | HTML5, CSS3 |
| **Backend** | PHP |
| **Database** | MySQL (via phpMyAdmin) |
| **Local Server** | XAMPP (Apache + MySQL) |
| **Database GUI** | phpMyAdmin |

---

## ⚙️ Local Setup — Running with XAMPP

FitnessWeb is a PHP website that runs inside the **XAMPP `htdocs` folder**. Follow the steps below to get it running on your local machine.

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed on your machine

---

### 🚀 Step-by-Step Setup

**1. Clone or download the project**
```bash
git clone https://github.com/Gamibro/FitnessWeb.git
```

**2. Move the project to the XAMPP `htdocs` folder**
```
C:/xampp/htdocs/FitnessWeb
```

**3. Start XAMPP**
- Open the **XAMPP Control Panel**
- Start **Apache** and **MySQL**

**4. Set up the database in phpMyAdmin**
- Open your browser and go to:
```
http://localhost/phpmyadmin
```
- Create a new database (e.g. `fitnessweb`)
- Import the provided `.sql` file into the newly created database:
  - Click on the database → **Import** → Choose the `.sql` file → Click **Go**

**5. Configure the database connection**

Update the database connection settings in the config file:
```php
$host = "localhost";
$user = "root";
$password = "";
$database = "fitnessweb";
```

**6. Open the app in your browser**
```
http://localhost/FitnessWeb
```

---

## 👥 User Roles

FitnessWeb is built around **four user roles**, each with a dedicated portal and specific set of responsibilities.

---

### 🛡️ Admin

The Admin is the highest-level user with full system-wide control over users, staff, memberships, classes, content, and communications.

**👤 User & Staff Management**
- ➕ Add, edit, and remove all users across the system
- 🗂️ Manage staff member details including trainers and front desk managers
- 👁️ View and oversee all accounts registered on the platform

**🏅 Membership Management**
- 📋 Create, update, and manage all membership plans and records
- 🔍 Monitor which members are subscribed to which membership plans
- 💳 Oversee subscription statuses and membership history

**🏃 Class Management**
- ➕ Create and manage fitness classes across the platform
- 📅 Oversee the full class schedule for all trainers and members
- 🗑️ Edit or remove classes as required

**💬 Inquiry Management**
- 📥 View and respond to all user inquiries submitted through the platform
- ✅ Resolve and close inquiries once addressed

**📝 Blog Management**
- ✍️ Create, edit, publish, and delete blog posts on the platform
- 📢 Keep members informed with fitness tips, news, and updates

---

### 🏃 Member

The Member is the end user of the fitness centre. They interact with the platform to subscribe to memberships, enrol in classes, and seek support.

**🏅 Memberships**
- 👁️ Browse and view all available membership plans
- ✅ Subscribe to a membership plan of their choice

**🏋️ Classes**
- 📋 Browse all available fitness classes on the platform
- 📝 Enrol into a fitness class
- 📅 Book classes directly through the platform

**💬 Inquiries**
- ❓ Submit inquiries or questions to the fitness centre
- 📬 Receive responses from the Admin, Front Desk Manager, or their assigned Trainer

---

### 💪 Trainer

The Trainer is a staff member responsible for managing their own classes and their assigned members. Their view is scoped to only the members and classes assigned to them.

**🏋️ Class Management**
- 📋 View all classes that have been assigned to them
- 📅 Schedule classes specifically for the members assigned to them
- *(Note: Trainers can only schedule classes for their own assigned members — not all members)*

**👥 Student Management**
- 👁️ View the list of members who have joined their classes
- 🔍 Monitor the progress and attendance of their assigned students

**💬 Inquiry Management**
- 📥 View inquiries submitted by their assigned students
- ✅ Respond directly to student inquiries

---

### 🗂️ Front Desk Manager

The Front Desk Manager is a staff member who handles broader scheduling and trainer management responsibilities, bridging the gap between the Admin and the Trainers.

**👨‍🏫 Trainer Profile Management**
- 📋 Manage all trainer profiles registered in the system
- ✏️ Update trainer details and availability

**📅 Class Scheduling**
- 🗓️ Schedule classes on behalf of **all trainers** for **all members** across the fitness centre
- *(Unlike Trainers who can only schedule for their own assigned members, the Front Desk Manager has full scheduling access)*

**💬 Inquiry Management**
- 📥 View and respond to inquiries submitted by members
- ✅ Resolve member queries efficiently on behalf of the fitness centre

---

## 🗂️ Project Structure

```
htdocs/
└── FitnessWeb/
    ├── admin/                   # Admin portal pages
    ├── member/                  # Member portal pages
    ├── trainer/                 # Trainer portal pages
    ├── frontdesk/               # Front Desk Manager portal pages
    ├── includes/                # Shared PHP includes (header, footer, db config)
    │   └── db_connect.php       # Database connection file
    ├── assets/
    │   ├── css/                 # Stylesheets
    │   ├── js/                  # JavaScript files
    │   └── images/              # Image assets
    ├── index.php                # Landing / login page
    └── fitnessweb.sql           # Database SQL file for import
```

---

## ✨ Feature Summary

| Feature | Admin | Member | Trainer | Front Desk |
|---|:---:|:---:|:---:|:---:|
| Manage Users & Staff | ✅ | ❌ | ❌ | ❌ |
| Manage Memberships | ✅ | ❌ | ❌ | ❌ |
| View Membership Plans | ✅ | ✅ | ❌ | ❌ |
| Subscribe to Membership | ❌ | ✅ | ❌ | ❌ |
| Create & Manage Classes | ✅ | ❌ | ❌ | ❌ |
| Schedule Classes (All Members) | ✅ | ❌ | ❌ | ✅ |
| Schedule Classes (Own Members Only) | ❌ | ❌ | ✅ | ❌ |
| Enrol & Book Classes | ❌ | ✅ | ❌ | ❌ |
| View Assigned Students | ❌ | ❌ | ✅ | ❌ |
| Manage Trainer Profiles | ❌ | ❌ | ❌ | ✅ |
| Submit Inquiries | ❌ | ✅ | ❌ | ❌ |
| Respond to Inquiries | ✅ | ❌ | ✅ | ✅ |
| Manage Blogs | ✅ | ❌ | ❌ | ❌ |

---

## 📫 Contact

Built by **Gamith Ranasinghe**

📧 [gamithranasinghe001@gmail.com](mailto:gamithranasinghe001@gmail.com)
🔗 [LinkedIn](https://linkedin.com/in/gamith-ranasinghe)
💻 [GitHub](https://github.com/Gamibro/FitnessWeb)

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:38ef7d,100:11998e&height=120&section=footer&animation=fadeIn" width="100%"/>
