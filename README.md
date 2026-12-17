# Student Learning Portal (LearnHub)

A web-based Student Learning and Academic Portal developed using Laravel 12, MySQL, and React Native. The system provides students with a centralized platform to manage their academic profiles, explore courses, enroll in available courses, and participate in academic discussions through both a web application and a mobile companion application.

## Project Overview

The Student Learning Portal is designed to organize student-related information and provide an accessible environment for academic interaction.

The project demonstrates Laravel development, database relationships, authentication, session management, RESTful API integration, and mobile application development.

The React Native mobile application communicates with the existing Laravel backend through authenticated REST API endpoints. Both applications use the same Laravel backend and MySQL database.

## Features

### 1. User Authentication
- Student registration and login.
- Secure password hashing.
- Logout functionality.
- Login lockout after five consecutive failed attempts.
- Temporary 60-second lockout with a warning message.
- Laravel Sanctum token-based authentication for mobile API requests.
- Secure storage of mobile authentication tokens.

### 2. Dashboard
- Personalized student welcome message.
- Overview of enrolled courses.
- Available course statistics.
- Discussion and student statistics.
- Recent discussions and quick navigation.

### 3. Course Management
- View available courses.
- View individual course details.
- Enroll in courses.
- Unenroll from courses.
- View currently enrolled courses.

### 4. Academic Discussions
- Create discussion posts.
- View discussions from other students.
- Open individual discussion pages.
- Add comments to discussions.
- Delete your own posts and comments.
- Create and update discussion posts through the mobile application.

### 5. Student Profile
- View and update student information.
- Update contact details.
- Manage phone information.

### 6. React Native Mobile Application
- Student login and registration.
- Persistent authentication using Expo SecureStore.
- Course listing and course detail views.
- Course enrollment and unenrollment.
- Discussion listing.
- Create and update discussion posts.
- Live API communication with the Laravel backend.
- Loading indicators and error handling.
- Pull-to-refresh functionality.

### 7. Security and Data Integrity
- Authentication middleware protects student pages.
- Guest middleware prevents authenticated users from accessing login and registration pages.
- Login rate limiting after five failed attempts.
- Laravel Sanctum protects authenticated API routes.
- Backend validation of submitted data.
- Secure mobile authentication token storage.
- Submit buttons are disabled after submission to reduce accidental duplicate submissions.
- POST requests use redirects following the Post/Redirect/Get pattern.

## Database Relationships

The project demonstrates three major types of database relationships:

| Relationship | Models / Tables | Description |
|---|---|---|
| One-to-One | User, UserPhone, Phone | A user has one associated phone contact record. |
| One-to-Many | User, Post, Comment | A user can create multiple posts, and each post can have multiple comments. |
| Many-to-Many | Student, Course | A student can enroll in multiple courses, and a course can have multiple students. |

The many-to-many relationship uses the `course_student` pivot table.

## Technologies Used

### Backend and Web Application
- PHP
- Laravel 12
- MySQL
- Laravel Sanctum
- HTML
- CSS
- JavaScript
- Blade Templates
- Tailwind CSS
- Vite

### Mobile Application
- React Native
- Expo SDK 54
- TypeScript
- Expo Router
- Expo SecureStore

### Development Tools
- Visual Studio Code
- Composer
- Node.js and npm
- Git and GitHub
- Expo Application Services (EAS Build)

## Project Repositories

The project is maintained in two separate GitHub repositories.

| Component | Repository |
|---|---|
| Laravel Backend and Web Application | [student-learning-portal](https://github.com/alanlabajo696-hub/student-learning-portal) |
| React Native Mobile Application | [student-learning-portal-mobile](https://github.com/alanlabajo696-hub/student-learning-portal-mobile) |

The mobile application uses the existing Laravel backend rather than a separate backend or database.

## Laravel Backend Installation

### Prerequisites
- PHP
- Composer
- Node.js and npm
- MySQL
- Git

### Step 1: Clone the Repository

```bash
git clone https://github.com/alanlabajo696-hub/student-learning-portal.git
cd student-learning-portal
git checkout feature/mobile-api
```

### Step 2: Install Dependencies

```bash
composer install
npm install
```

### Step 3: Configure Environment

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 4: Configure MySQL

Create a MySQL database named:

```text
student_learning_portal
```

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_learning_portal
DB_USERNAME=root
DB_PASSWORD=
```

Change the username and password according to your local MySQL configuration.

### Step 5: Run Migrations and Seeders

```bash
php artisan migrate --seed
```

This creates the required database tables and runs the registered seeders, including the course and student seeders.

### Step 6: Build Frontend Assets

```bash
npm run build
```

### Step 7: Start the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Sample Seeded Student Accounts

The `StudentSeeder` creates five sample student accounts and corresponding student records. Each account is assigned one or two courses during seeding.

| Student | Email | Password |
|---|---|---|
| Student 1 | `student1@example.com` | `Student123!` |
| Student 2 | `student2@example.com` | `Student123!` |
| Student 3 | `student3@example.com` | `Student123!` |
| Student 4 | `student4@example.com` | `Student123!` |
| Student 5 | `student5@example.com` | `Student123!` |

**Important:** These are development and demonstration credentials. They are created by the registered `StudentSeeder` when the database is freshly seeded. The seeder uses `firstOrCreate`, so it does not overwrite existing accounts or reset their passwords when run again.

Do not use these demonstration credentials in a production environment.

## REST API Documentation

The Laravel backend provides RESTful API endpoints for authentication, course management, discussion posts, and comments.

The API uses Laravel Sanctum for token-based authentication.

The complete API documentation is available at:

**[docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md)**

The documentation covers registered API routes, HTTP methods, authentication requirements, example requests, and backend integration.

To inspect the registered API routes, run:

```bash
php artisan route:list --path=api
```

## React Native Mobile Application Setup

### Prerequisites
- Node.js and npm
- Expo-compatible development environment
- Android device or emulator
- Access to the running Laravel backend

### Step 1: Clone the Mobile Repository

```bash
git clone https://github.com/alanlabajo696-hub/student-learning-portal-mobile.git
cd student-learning-portal-mobile
git checkout feature/student-learning-mobile
```

### Step 2: Install Dependencies

```bash
npm install
```

### Step 3: Configure the API URL

Open `api.ts` and make sure the API base URL points to the computer running the Laravel backend.

Example:

```typescript
const API_URL = 'http://YOUR_COMPUTER_IP:8000/api';
```

Replace `YOUR_COMPUTER_IP` with the actual local IP address of the backend computer.

### Step 4: Start the Laravel Backend for Mobile Access

From the Laravel project directory, run:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

The mobile device and development computer must be able to communicate over the network.

### Step 5: Start the Mobile Application

From the mobile project directory, run:

```bash
npx expo start
```

Open the application on a compatible Android device or emulator.

## Android APK Generation

The Android application is packaged as an installable APK using Expo Application Services (EAS Build).

The project uses an internal preview build profile configured to generate an Android APK.

To generate a new APK, run:

```bash
eas build --platform android --profile preview
```

After the cloud build completes, download the generated APK from the Expo build page and install it on a compatible Android device.

The installed application requires network access to the Laravel backend for live data and API operations.

## Testing and Integration

The project includes testing of the following functionality:

- Student authentication using Laravel Sanctum.
- Persistent login sessions using Expo SecureStore.
- Retrieving course information from the Laravel database.
- Viewing individual course details.
- Enrolling in and unenrolling from courses.
- Retrieving discussion posts.
- Creating and updating discussion posts through the mobile application.
- Synchronization of mobile operations with the Laravel backend.
- Loading states and error handling.

## Academic Project Information

**Course:** FREE ELEC. 104 – Integrative Programming and Technologies 2

**Institution:** Northeastern Cebu Colleges, Inc.

**Project:** Student Learning Portal

**Backend:** Laravel 12 and MySQL

**Mobile Application:** React Native with Expo

**API Authentication:** Laravel Sanctum

---

*Student Learning Portal – Connecting Students, Courses, and Academic Discussions.*
