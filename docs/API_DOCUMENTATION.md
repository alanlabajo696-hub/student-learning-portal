# Student Learning Portal
## Laravel REST API Documentation

### 1. Project Overview

The Student Learning Portal is a web-based learning management application developed using Laravel. It also provides a React Native mobile companion application that communicates with the same Laravel backend through RESTful API endpoints.

The API allows the mobile application to authenticate users, retrieve course information, manage course enrollments, and access and manage discussion posts and comments.

All application data is stored and managed through the Laravel backend and its MySQL database.

### 2. Technology Stack

| Component | Technology |
|---|---|
| Backend Framework | Laravel 12 |
| Programming Language | PHP |
| Database | MySQL |
| API Authentication | Laravel Sanctum |
| Mobile Framework | React Native |
| Mobile Development Platform | Expo SDK 54 |
| Mobile Language | TypeScript |
| Secure Token Storage | Expo SecureStore |

### 3. API Base URL

The API is accessed through the Laravel backend.

**Local development base URL:**

`http://YOUR_COMPUTER_IP:8000/api`

Replace `YOUR_COMPUTER_IP` with the current local IP address of the computer running the Laravel server.

For example:

`http://192.168.1.100:8000/api`

The example IP address is illustrative only. Use the actual address of the development computer.

### 4. Authentication

The API uses Laravel Sanctum for token-based authentication.

Users must authenticate through the login endpoint to obtain an access token. The mobile application stores this token securely using Expo SecureStore and includes it in requests to protected endpoints.

**Authentication header:**

`Authorization: Bearer YOUR_ACCESS_TOKEN`

**Accept header:**

`Accept: application/json`

#### Authentication Endpoints

| HTTP Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/api/register` | Register a new user account | Not required |
| POST | `/api/login` | Authenticate a user and obtain an access token | Not required |
| POST | `/api/logout` | Log out and revoke the current access token | Required |
| GET | `/api/me` | Retrieve the authenticated user's information | Required |
| GET | `/api/user` | Existing compatibility endpoint for retrieving authenticated user information | Required |

### 5. Course Endpoints

These endpoints provide course information and allow authenticated students to manage their course enrollments.

| HTTP Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | `/api/courses` | Retrieve the available courses | Required |
| GET | `/api/courses/{course}` | Retrieve information about a specific course | Required |
| GET | `/api/my-courses` | Retrieve the authenticated student's enrolled courses | Required |
| POST | `/api/courses/{course}/enroll` | Enroll in a specific course | Required |
| DELETE | `/api/courses/{course}/enroll` | Remove the student's enrollment in a course | Required |

The mobile application displays course information retrieved from the Laravel database. Students can view available courses, check their enrollment status, enroll in courses, and unenroll when appropriate.

### 6. Discussion and Comment Endpoints

These endpoints allow authenticated users to view and manage discussion posts and comments.

#### Discussion Endpoints

| HTTP Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | `/api/posts` | Retrieve discussion posts | Required |
| POST | `/api/posts` | Create a new discussion post | Required |
| GET | `/api/posts/{post}` | Retrieve a specific discussion post | Required |
| PUT | `/api/posts/{post}` | Update a discussion post | Required |
| PATCH | `/api/posts/{post}` | Update a discussion post | Required |
| DELETE | `/api/posts/{post}` | Delete a discussion post | Required |

#### Comment Endpoints

| HTTP Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/api/posts/{post}/comments` | Add a comment to a discussion post | Required |
| DELETE | `/api/posts/{post}/comments/{comment}` | Delete a comment from a discussion post | Required |

The mobile application retrieves discussion posts from the backend and supports creating and updating discussions. Comment operations are also available through the API.

### 7. Example API Requests

The following examples illustrate the request format used by the API. Replace placeholder values with actual account information and resource IDs when testing.

#### 7.1 User Login

**Method:** POST  
**Endpoint:** `/api/login`

Example JSON request:

```json
{
  "email": "student@example.com",
  "password": "your_password"
}
```

A successful login provides authentication information that the mobile application uses for subsequent protected requests.

#### 7.2 Retrieve Courses

**Method:** GET  
**Endpoint:** `/api/courses`

Requires a valid authentication token.

The endpoint retrieves course records from the database. The mobile application uses course information such as the course ID, title, student count, and enrollment status.

#### 7.3 Enroll in a Course

**Method:** POST  
**Endpoint:** `/api/courses/{course}/enroll`

Requires a valid authentication token.

Replace `{course}` with the ID of the selected course.

This endpoint processes a student's course enrollment through the Laravel backend.

#### 7.4 Create a Discussion Post

**Method:** POST  
**Endpoint:** `/api/posts`

Requires a valid authentication token.

Example JSON request:

```json
{
  "title": "Sample Discussion",
  "body": "This is an example of a discussion post."
}
```

The endpoint creates a discussion post associated with the authenticated user.

#### 7.5 Update a Discussion Post

**Method:** PUT  
**Endpoint:** `/api/posts/{post}`

Requires a valid authentication token.

Example JSON request:

```json
{
  "title": "Updated Discussion",
  "body": "This is the updated discussion content."
}
```

Replace `{post}` with the ID of the discussion post to update.

### 8. API Response and Error Handling

The API communicates with the mobile application using JSON responses.

The mobile application processes API responses and handles situations such as:

- Successful API requests.
- Authentication failures.
- Invalid or incomplete input.
- Validation errors.
- Missing resources.
- Network connection problems.
- Server-side errors.

HTTP response codes communicate the outcome of requests. Actual status codes depend on the endpoint implementation and the result of each operation.

Common HTTP status codes include:

| Status Code | Description |
|---|---|
| 200 | OK |
| 201 | Created |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Unprocessable Content |
| 500 | Internal Server Error |

### 9. Running the Laravel Backend

1. Open the Laravel project directory.
2. Ensure that the MySQL database service is running.
3. Verify the database configuration in the `.env` file.
4. Start the Laravel development server:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

5. Make sure the mobile device and development computer can communicate over the network.
6. Use the computer's current local IP address in the mobile application's API configuration.

### 10. Running the React Native Mobile Application

1. Open the `StudentEventReady` project directory.
2. Install the required dependencies if necessary:

```bash
npm install
```

3. Verify that the API base URL in `api.ts` points to the running Laravel backend.
4. Start the Expo development server:

```bash
npx expo start
```

5. Open the application on a compatible Android device.
6. Log in using an existing student account.

### 11. Database Integration

The React Native application does not use a separate database or independent backend.

Instead, it sends requests to the Laravel REST API, which processes the operations and communicates with the existing MySQL database of the Student Learning Portal.

This integration allows the mobile application and web application to work with the same application data.

### 12. Security Implementation

The project implements the following security measures:

- Laravel Sanctum token-based authentication.
- Protected API routes for authenticated users.
- Secure storage of authentication tokens through Expo SecureStore.
- Authorization headers for authenticated API requests.
- Backend validation of submitted data.
- Token revocation through the logout endpoint.

### 13. API Route Verification

The documented endpoints correspond to the API routes registered in the Laravel application.

To inspect the currently registered API routes, execute:

```bash
php artisan route:list --path=api
```

This command displays the registered API endpoints, HTTP methods, and their corresponding controllers.

---

**Project:** Student Learning Portal  
**Backend:** Laravel 12  
**Mobile Application:** React Native with Expo  
**Database:** MySQL  
**Authentication:** Laravel Sanctum
