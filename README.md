# TALAS - Reading Assessment System

A comprehensive Laravel-based reading assessment system for educational institutions.

## Features

### Admin Features
- **User Management**: Create, update, and delete user accounts
- **Library Management**: Upload reading materials (PDF, DOC, DOCX, TXT)
- **Question Management**: Add multiple choice questions to materials
- **Dashboard**: View reading assessment statistics and analytics

### Teacher Features
- **Reading Materials**: Browse and access uploaded materials
- **Timed Assessments**: Conduct timed reading assessments with students
- **Results Tracking**: View student performance and assessment results
- **Student Management**: Record student names and grade levels

### System Features
- **Role-Based Access**: Admin, Teacher, and Office Head roles
- **File Upload**: Support for various document formats
- **Timed Assessments**: Configurable time limits (1-60 minutes)
- **Performance Levels**: Automatic classification (Beginner, Intermediate, Advanced)
- **Responsive Design**: Works on desktop and mobile devices

## Installation

1. **Prerequisites**:
   - PHP 8.1 or higher
   - MySQL 5.7 or higher
   - Composer
   - Node.js and NPM

2. **Setup**:
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Configuration**:
   - Create MySQL database: `talas_sys`
   - Update `.env` file with database credentials
   - Run migrations: `php artisan migrate`
   - Seed database: `php artisan db:seed`

4. **Storage Setup**:
   ```bash
   php artisan storage:link
   ```

5. **Start Server**:
   ```bash
   php artisan serve
   ```

## Default Login Credentials

- **Admin**: `admin@talas.com` / `admin123`
- **Teacher**: `john.smith@talas.com` / `admin123`
- **Office Head**: `michael.brown@talas.com` / `admin123`

## Usage

### For Administrators
1. Login with admin credentials
2. Navigate to "Library Management"
3. Upload reading materials and add questions
4. Monitor system usage through dashboard

### For Teachers
1. Login with teacher credentials
2. Go to "Reading Materials"
3. Select a material and start assessment
4. View results in "Assessment Results"

## File Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── LibraryController.php
│   ├── TeacherController.php
│   └── UserController.php
├── Models/
│   ├── Library.php
│   ├── ReadingAssessment.php
│   ├── ReadingAssessmentQuestion.php
│   └── User.php
└── Http/Middleware/
    └── AdminMiddleware.php

resources/views/
├── admin/
│   ├── dashboard.blade.php
│   ├── libraries/
│   └── users/
├── teacher/
│   ├── materials.blade.php
│   ├── assessment.blade.php
│   └── results.blade.php
└── layouts/
    └── app.blade.php
```

## Database Tables

- `users` - User accounts and roles
- `libraries` - Reading materials and passages
- `reading_assessment_questions` - Multiple choice questions
- `reading_assessments` - Student assessment results
- `sessions` - User sessions
- `cache` - Application cache
- `jobs` - Background jobs

## Support

For technical support or questions, please contact the system administrator.

## Version

TALAS v1.0 - Reading Assessment System