# 📅 Appointment Reminder CMS

A comprehensive web-based appointment management system built with modern web technologies. This CMS allows users to efficiently manage appointments, track schedules, and maintain organized calendars.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.1.3
- **Icons**: Bootstrap Icons 1.7.2
- **Fonts**: Inter (Google Fonts)
- **Security**: CSRF protection, password hashing (bcrypt)
- **Server**: Apache/Nginx (XAMPP/WAMP compatible)

## 📋 Project Overview

The Appointment Reminder CMS is a full-featured web application designed to streamline appointment scheduling and management. It provides an intuitive interface for users to create, edit, and track appointments while maintaining a clean, responsive design that works across all devices.

The system includes user authentication, appointment management, dashboard analytics, and a comprehensive admin interface. Built with security best practices and modern web standards, it's suitable for small to medium-sized businesses, healthcare providers, consultants, and any organization that needs to manage appointments efficiently.

## ✨ Key Features

### 🔐 Authentication & Security
- User registration and login system
- Secure password hashing with bcrypt
- CSRF token protection
- Session management
- Input sanitization and validation

### 📅 Appointment Management
- Create, edit, and delete appointments
- Set appointment dates, times, and locations
- Add descriptions and notes
- Status tracking (upcoming, completed, canceled)
- Bulk status updates

### 📊 Dashboard & Analytics
- Overview of today's appointments
- Upcoming appointments (next 7 days)
- Appointment statistics and counts
- Quick action buttons for common tasks
- Responsive card-based layout

### 👥 User Management
- User profile management
- Password change functionality
- Account creation and management
- User activity tracking

### 🎨 User Interface
- Modern, responsive design
- Bootstrap 5 framework
- Mobile-friendly interface
- Intuitive navigation
- Professional color scheme

## 👤 User Roles

### Regular User
- Create and manage personal appointments
- View dashboard with appointment overview
- Edit profile information
- Change password
- View appointment history

### Admin User
- All regular user capabilities
- Access to system-wide statistics
- User management (in future versions)
- System configuration access

## 📁 Project Structure

```
appointment-cms/
├── config/
│   └── database.php          # Database configuration and connection
├── includes/
│   ├── functions.php         # Common functions and utilities
│   └── navbar.php           # Navigation component
├── sql/
│   ├── install.php          # Database installation script
│   └── schema.sql           # Database schema and sample data
├── dashboard.php            # Main dashboard page
├── appointments.php         # Appointments listing and management
├── appointment_form.php     # Create/edit appointment form
├── profile.php             # User profile management
├── register.php            # User registration
├── login.php               # User authentication
├── logout.php              # Session termination
├── index.php               # Main entry point
└── README.md               # Project documentation
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- XAMPP, WAMP, or similar local development environment

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   # Place the project in your web server directory
   # e.g., C:\xampp\htdocs\appointment-cms
   ```

2. **Start Your Web Server**
   - Start Apache and MySQL services
   - Ensure MySQL is running on port 3306

3. **Configure Database**
   - Open `config/database.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'appointment_cms');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```

4. **Install Database**
   - Navigate to `http://localhost/appointment-cms/sql/install.php`
   - This will create the database, tables, and sample data
   - You should see "Database installation completed!"

5. **Access the Application**
   - Go to `http://localhost/appointment-cms/`
   - Use the demo credentials:
     - **Username**: `admin`
     - **Password**: `admin123`

### Default Login Credentials
- **Username**: `admin`
- **Password**: `admin123`

## 📖 Usage

### Getting Started
1. **Login**: Use the provided demo credentials or create a new account
2. **Dashboard**: View today's appointments and upcoming schedule
3. **Create Appointments**: Use the "New Appointment" button
4. **Manage Appointments**: Edit, update status, or delete appointments
5. **Profile**: Update your information and change password

### Creating Appointments
1. Click "New Appointment" from the dashboard
2. Fill in appointment details (title, date, time, location)
3. Add optional description and notes
4. Set initial status (upcoming, completed, canceled)
5. Click "Create Appointment"

### Managing Appointments
- **View All**: See all appointments with filtering options
- **Edit**: Modify appointment details
- **Status Update**: Change appointment status
- **Delete**: Remove appointments (with confirmation)

## 🎯 Intended Use

### Target Users
- **Small Businesses**: Manage client appointments and meetings
- **Healthcare Providers**: Schedule patient consultations
- **Consultants**: Track client sessions and meetings
- **Service Providers**: Manage customer appointments
- **Educational Institutions**: Schedule tutoring sessions
- **Personal Use**: Organize personal appointments and reminders

### Use Cases
- **Client Scheduling**: Book and manage client appointments
- **Meeting Management**: Organize team meetings and events
- **Service Booking**: Schedule service appointments
- **Consultation Tracking**: Monitor consultation schedules
- **Personal Planning**: Organize personal calendar events

### Limitations
- Single-user system (one user per installation)
- Basic appointment management (no recurring appointments)
- No email notifications or reminders
- No calendar integration
- No advanced reporting features

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).


---