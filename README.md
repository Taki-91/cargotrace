# CargoTrace
### Global Shipment Visibility & Tracking Platform

CargoTrace is a web-based shipment management and tracking system developed as an individual final project for the Web Programming 2 course.

The application helps administrators, operators, and customers manage shipment information, monitor shipment progress, identify delivery delays, and handle shipment exceptions through a centralized platform.

**Live Application:** https://cargotrace-production-96aba029.up.railway.app  
**GitHub Repository:** https://github.com/Taki-91/cargotrace

---

## 1. Project Overview

Shipment management requires accurate information about shipment status, delivery progress, and potential delays. Without a centralized system, monitoring shipment activities and handling delivery problems can become difficult.

CargoTrace provides a centralized platform for managing shipment records, monitoring delivery status, viewing tracking information, and managing operational activities.

The system uses role-based access control to separate administrative, operational, and customer activities.

## 2. Main Features

### Shipment Management
- Create, view, update, and delete shipment records.
- Store tracking numbers, carriers, origin, destination, recipient, shipment status, weight, shipping cost, and estimated delivery dates.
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
- Audit logs.
- Global shipment map using Leaflet.

### REST API
- API authentication using Laravel Sanctum.
- Shipment data retrieval.
- Public shipment tracking.
- Shipment status and operational API functionality.
- Additional API endpoints documented in `docs/API.md`.

## 3. User Roles

| Role | Permissions |
|---|---|
| Administrator | Manage users, carriers, locations, shipments, audit logs, and system monitoring. |
| Operator | Manage operational shipment activities, tracking information, and shipment exceptions. |
| Customer | View and track their own shipments and related information. |

Access restrictions are enforced on the server side.

## 4. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL / MariaDB | Relational database |
| SQLite | Automated testing database |
| Laravel Sanctum | API authentication |
| Blade | Server-side templating |
| Tailwind CSS | User interface styling |
| JavaScript | Client-side interactions |
| Chart.js | Dashboard charts |
| Leaflet | Interactive shipment map |
| OpenStreetMap | Map tile provider |
| Composer | PHP dependency management |
| Node.js and npm | Frontend dependency management |
| Git and GitHub | Version control |
| Railway | Application deployment |
| Postman | API testing |

## 5. Application Modules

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

### Main Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| POST | `/login` | Authenticate a user | No |
| POST | `/logout` | Log out the authenticated user | Yes |
| GET | `/user` | Get authenticated user information | Yes |
| GET | `/shipments` | Retrieve shipment records | Yes |
| GET | `/shipments/{id}` | Retrieve shipment details | Yes |
| GET | `/track/{trackingNumber}` | Track a shipment publicly | No |

Additional API endpoints are documented in `docs/API.md`.

Protected endpoints require valid Laravel Sanctum authentication.

### API Testing

API endpoints can be tested using the Postman collection located in:

```text
postman/
```

Testing scenarios include:

- Successful login and logout.
- Retrieve authenticated user information.
- Retrieve shipment records and details.
- Public shipment tracking.
- Public tracking with an invalid tracking number.
- Carrier and location creation.
- Shipment status updates.
- Shipment exception operations.

Refer to `docs/TEST-EVIDENCE.md` for recorded testing results.

### External API Integration

#### Open-Meteo Weather API

CargoTrace uses the [Open-Meteo](https://open-meteo.com/) Forecast API to show the current weather at shipment locations on the dashboard. No API key is required.

```text
GET https://api.open-meteo.com/v1/forecast
```

| Parameter | Value |
|---|---|
| `latitude`, `longitude` | Coordinates of the location stored in the database |
| `current` | `temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m` |
| `timezone` | `auto` |
| `temperature_unit` | `celsius` |
| `wind_speed_unit` | `kmh` |

How it works:

1. The dashboard reads all locations that have latitude and longitude. Customers only see locations linked to their own shipments.
2. The server requests the current weather for each unique coordinate using the Laravel HTTP client.
3. Responses are cached for 15 minutes to reduce repeated requests.
4. Each request times out after 8 seconds. If it fails, the dashboard still loads without that weather data.
5. The numeric `weather_code` is converted into a readable description such as "Clear sky" or "Heavy rain".

The implementation is in `app/Http/Controllers/DashboardController.php` and `resources/views/dashboard.blade.php`.

#### OpenStreetMap Tiles

The Global Map page uses Leaflet to display map tiles from OpenStreetMap. The implementation is in `resources/views/map/index.blade.php`.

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

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### Step 4. Configure the Database

Create a MySQL database and configure the following values in `.env`:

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

Create the administrator account using the project seeder:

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

Open the application:

```text
http://127.0.0.1:8000
```

## 8. Deployment

CargoTrace is deployed using Railway.

Deployment configuration:

- Source code: GitHub repository.
- Application hosting: Railway.
- Database hosting: Railway database service.
- Application framework: Laravel 12.
- Runtime: PHP 8.3.

The application is connected to GitHub for deployment updates.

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
├── docs/
│   ├── evidence/
│   │   └── automated-tests.png
│   ├── screenshots/
│   ├── API.md
│   ├── ATTRIBUTION.md
│   ├── DATA-DICTIONARY.md
│   ├── KNOWN-LIMITATIONS.md
│   ├── TEST-EVIDENCE.md
│   └── TEST-PLAN.md
├── postman/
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

## 10. Screenshots

Application screenshots are organized in:

```text
docs/screenshots/
```

This directory is intended to contain visual documentation of the application, including:

- Login Page
- Admin Dashboard
- Shipment Management
- Shipment Details
- Public Tracking
- Global Map
- Shipment Exceptions
- Carrier Management
- Location Management
- User Management
- Audit Logs
- Notifications
- Postman API Testing

Automated test evidence is stored separately in:

```text
docs/evidence/automated-tests.png
```

## 11. Security

The application implements several security mechanisms:

- Authentication for protected application features.
- Role-based access control.
- Password hashing.
- Server-side request validation.
- Shipment ownership restrictions for customers.
- Laravel CSRF protection for web forms.
- Environment-based configuration for sensitive credentials.

Sensitive environment variables and database credentials must not be committed to the public repository.

## 12. Testing

CargoTrace uses Laravel automated testing and Postman API testing.

### Automated Testing

Run the automated test suite:

```bash
php artisan test
```

Latest recorded test results:

| Metric | Result |
|---|---:|
| Tests Passed | 17 |
| Assertions | 28 |
| Tests Failed | 0 |
| Execution Time | 2.55 seconds |

Automated tests use an in-memory SQLite database.

Test evidence:

```text
docs/evidence/automated-tests.png
```

### Testing Documentation

Additional testing documentation is available in:

- `docs/TEST-PLAN.md`
- `docs/TEST-EVIDENCE.md`
- `postman/`

## 13. Project Documentation

Additional project documentation is available in the `docs/` directory.

| File | Description |
|---|---|
| `API.md` | REST API documentation |
| `ATTRIBUTION.md` | Technology and resource attribution |
| `DATA-DICTIONARY.md` | Database field documentation |
| `KNOWN-LIMITATIONS.md` | Current limitations and future improvements |
| `TEST-PLAN.md` | Application testing plan |
| `TEST-EVIDENCE.md` | Recorded testing results |

## 14. Known Limitations and Future Improvements

Some areas remain available for future development:

- External carrier API integration.
- GPS-based real-time shipment tracking.
- Email and SMS notification integration.
- Automatic shipping cost calculation.
- Expanded automated and end-to-end testing.
- Improved application monitoring and deployment reliability.
- Advanced reporting and analytics.

See `docs/KNOWN-LIMITATIONS.md` for further details.

## 15. Academic Information

**Project Name:** CargoTrace  
**Course:** Web Programming 2  
**Project Type:** Individual Final Project  
**Framework:** Laravel 12

---

## License

This project is developed for academic purposes.
