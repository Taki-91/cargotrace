# CargoTrace
### Global Shipment Visibility & Tracking Platform

CargoTrace is a web-based shipment management and tracking system developed as an individual final project for the Web Programming 2 course.

The application helps administrators, operators, and customers manage shipment information, monitor shipment progress, identify delivery delays, and handle shipment exceptions through a centralized platform.

**Live Application:** https://cargotrace-production-96aba029.up.railway.app  
**GitHub Repository:** https://github.com/Taki-91/cargotrace

---

## 1. Project Overview

Shipment management requires accurate information about shipment status, delivery progress, and potential delays. Without a centralized system, monitoring shipment activities and handling delivery problems can become difficult.

CargoTrace was developed to provide a centralized platform for managing shipment records, monitoring delivery status, viewing tracking information, and managing operational activities.

The system uses role-based access control to separate administrative, operational, and customer activities.

## 2. Main Features

### Shipment Management
- Create, view, update, and delete shipment records through the web application.
- Store shipment information, including tracking number, carrier, origin, destination, recipient, shipment status, weight, shipping cost, and estimated delivery date.
- Restrict customer access to their own shipment records.

### Shipment Tracking
- Public shipment tracking using a tracking number.
- Shipment tracking timeline.
- Shipment status monitoring.
- Shipment detail and tracking information.

### Delay Monitoring
- Dashboard indicators for delayed shipments.
- Delayed shipment monitoring.
- Automated delayed shipment checking through an Artisan command.

### Shipment Exceptions
- Manage shipment exceptions.
- Monitor open exceptions.
- Update exception status.

### Dashboard and Analytics
- Shipment statistics.
- Shipment status distribution.
- Shipment trend visualization.
- Delivery monitoring charts.
- Delayed shipment and open exception indicators.

### Supporting Management Features
- Carrier management.
- Location management.
- User management.
- In-app notifications.
- Audit logs for recorded system activities.
- Global shipment map using Leaflet.

### REST API
The application provides API endpoints for authentication, shipment data retrieval, and public shipment tracking.

API authentication uses Laravel Sanctum.

## 3. User Roles

| Role | Permissions |
|---|---|
| Administrator | Manage users, carriers, locations, shipments, audit logs, and system monitoring. |
| Operator | Manage operational shipment activities, tracking information, and shipment exceptions. |
| Customer | View and track their own shipments and related information. |

Access restrictions are handled on the server side.

## 4. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL / MariaDB | Relational database |
| Laravel Sanctum | API authentication |
| Blade | Server-side templating |
| Tailwind CSS | User interface styling |
| JavaScript | Client-side interactions |
| Chart.js | Dashboard charts |
| Leaflet | Interactive shipment map |
| OpenStreetMap | Map tile provider |
| Git and GitHub | Version control and source code hosting |
| Railway | Application and database deployment |
| Postman | API testing |

## 5. Application Screens and Modules

The application includes the following modules:

- Dashboard
- Shipment Management
- Public Tracking
- Shipment Tracking Timeline
- Shipment Exceptions
- Delayed Shipments
- Global Map
- Carrier Management
- Location Management
- User Management
- Notifications
- Audit Logs

## 6. REST API

**Base URL**

```text
https://cargotrace-production-96aba029.up.railway.app/api
```

### Available Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/login` | Authenticate a user | No |
| POST | `/logout` | Log out the authenticated user | Yes |
| GET | `/user` | Get authenticated user information | Yes |
| GET | `/shipments` | Retrieve shipment records | Yes |
| GET | `/shipments/{id}` | Retrieve shipment details | Yes |
| GET | `/track/{trackingNumber}` | Track a shipment publicly | No |

Protected endpoints require a valid Laravel Sanctum authentication token.

### API Testing

API endpoints can be tested using Postman.

The following scenarios have been tested during development:

- Successful login.
- Retrieve authenticated user information.
- Successful logout.
- Retrieve shipment records.
- Retrieve shipment details.
- Public shipment tracking.
- Public tracking with an invalid tracking number.

Additional API endpoints and automated test documentation can be added as development progresses.

## 7. Installation and Local Setup

### Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- MySQL or MariaDB
- Git

### Step 1. Clone the Repository

```bash
git clone https://github.com/Taki-91/cargotrace.git
cd cargotrace
```

### Step 2. Install Dependencies

```bash
composer install
npm install
```

### Step 3. Configure Environment

Copy the example environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 4. Configure the Database

Create a MySQL database, then configure the following values in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace_db
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the database username and password according to your local environment.

### Step 5. Run Migrations

```bash
php artisan migrate
```

To create the administrator account using the project seeder:

```bash
php artisan db:seed --class=AdminSeeder
```

### Step 6. Build Frontend Assets

```bash
npm run build
```

### Step 7. Start the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## 8. Deployment

CargoTrace is deployed using Railway.

Deployment configuration:

- Source code: GitHub repository.
- Application hosting: Railway.
- Database hosting: Railway MySQL.
- Application framework: Laravel 12.
- Runtime: PHP 8.3.

The application is connected to the GitHub repository for deployment updates.

**Live URL:**  
https://cargotrace-production-96aba029.up.railway.app

## 9. Project Structure

```text
cargotrace/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Notifications/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 10. Security

The application implements several security mechanisms:

- Authentication for protected application features.
- Role-based access control.
- Password hashing.
- Server-side request validation.
- Shipment ownership restrictions for customers.
- Laravel CSRF protection for web forms.
- Environment-based configuration for sensitive credentials.

Sensitive environment variables and database credentials must not be committed to the public repository.

## 11. Testing

The application can be tested locally using Laravel's testing command:

```bash
php artisan test
```

API endpoints can also be tested using Postman.

Testing documentation and additional test evidence will be maintained as part of the final project documentation.

## 12. Project Status and Future Improvements

CargoTrace is an academic project developed iteratively.

Further development and final verification may include:

- Completing and documenting additional REST API endpoints.
- Expanding automated feature and authorization tests.
- Integrating an external geocoding or weather API.
- Completing database documentation and the Entity Relationship Diagram (ERD).
- Improving API documentation and Postman collection.
- Conducting final deployment and security verification.

## 13. Academic Information

**Project Name:** CargoTrace  
**Course:** Web Programming 2  
**Project Type:** Individual Final Project  
**Framework:** Laravel 12

---

## License

This project is developed for academic purposes.