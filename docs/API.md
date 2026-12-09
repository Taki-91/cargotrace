# CargoTrace REST API Documentation

## 1. Overview

CargoTrace provides a REST API for managing shipment information, tracking delivery progress, and handling shipment exceptions.

**Base URL (Local):**
`http://127.0.0.1:8000/api`

**Base URL (Production):**
`https://cargotrace-production-96aba029.up.railway.app/api`

**API Format:** JSON

**Authentication:** Laravel Sanctum Bearer Token

## 2. Authentication

Protected endpoints require an access token.

Include this header in authenticated requests:

```http
Accept: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

For POST, PUT, and PATCH requests, also include:

```http
Content-Type: application/json
```

## 3. User Roles

| Role | Access |
|---|---|
| administrator | Full API management access |
| operator | Shipment and exception management |
| customer | Access to their own shipments |

## 4. API Endpoints

### A. Authentication

| Method | Endpoint | Access | Description |
|---|---|---|---|
| POST | `/register` | Public | Register a customer |
| POST | `/login` | Public | Login and obtain token |
| POST | `/logout` | Authenticated | Revoke current token |
| GET | `/user` | Authenticated | Get current user |

### B. Public Tracking

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/track/{trackingNumber}` | Public | Track shipment using tracking number |

### C. Shipments

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/shipments` | Authenticated | List shipments |
| GET | `/shipments/{shipment}` | Authenticated | Get shipment details |
| POST | `/shipments` | Administrator, Operator | Create shipment |
| PUT | `/shipments/{shipment}` | Administrator, Operator | Update shipment |
| PATCH | `/shipments/{shipment}` | Administrator, Operator | Partially update shipment |
| DELETE | `/shipments/{shipment}` | Administrator, Operator | Delete shipment |
| GET | `/shipments/{shipment}/tracking` | Authenticated | Get tracking history |
| POST | `/shipments/{shipment}/tracking` | Administrator, Operator | Add tracking event and update status |

### D. Shipment Exceptions

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/shipments/{shipment}/exceptions` | Authenticated | List shipment exceptions |
| POST | `/shipments/{shipment}/exceptions` | Administrator, Operator | Report shipment exception |
| PATCH | `/exceptions/{exception}` | Administrator, Operator | Update exception status |

### E. Carriers

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/carriers` | Authenticated | List carriers |
| POST | `/carriers` | Administrator | Create carrier |

### F. Locations

| Method | Endpoint | Access | Description |
|---|---|---|---|
| GET | `/locations` | Authenticated | List locations |
| POST | `/locations` | Administrator | Create location |

## 5. Request Parameters

### A. Register

`POST /register`

```json
{
  "name": "Customer Name",
  "email": "customer@example.com",
  "phone": "081234567890",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### B. Login

`POST /login`

```json
{
  "email": "customer@example.com",
  "password": "password123"
}
```

### C. Create Shipment

`POST /shipments`

```json
{
  "user_id": 1,
  "carrier_id": 1,
  "origin_location_id": 1,
  "destination_location_id": 2,
  "recipient_name": "John Doe",
  "recipient_phone": "081234567890",
  "recipient_address": "Jakarta, Indonesia",
  "weight": 2.5,
  "shipping_cost": 50000,
  "currency_code": "IDR",
  "estimated_delivery_at": "2027-01-15 10:00:00",
  "notes": "Handle with care"
}
```

### D. Update Tracking Status

`POST /shipments/{shipment}/tracking`

```json
{
  "status": "IN_TRANSIT",
  "location_id": 2,
  "description": "Shipment is currently in transit."
}
```

Allowed status transitions:

- CREATED → BOOKED
- BOOKED → PICKED_UP
- PICKED_UP → IN_TRANSIT
- IN_TRANSIT → DELIVERED

### E. Create Shipment Exception

`POST /shipments/{shipment}/exceptions`

```json
{
  "exception_type": "Delivery Delay",
  "description": "Shipment delivery has been delayed.",
  "severity": "MEDIUM"
}
```

### F. Update Exception Status

`PATCH /exceptions/{exception}`

```json
{
  "status": "INVESTIGATING"
}
```

Allowed exception statuses:

- OPEN
- INVESTIGATING
- RESOLVED

### G. Create Carrier

`POST /carriers`

```json
{
  "name": "DHL Express",
  "code": "DHL",
  "contact_email": "support@example.com",
  "phone": "081234567890",
  "website": "https://www.dhl.com",
  "service_type": "express",
  "is_active": true
}
```

### H. Create Location

`POST /locations`

```json
{
  "name": "Jakarta International Hub",
  "city": "Jakarta",
  "state": "DKI Jakarta",
  "country": "Indonesia",
  "postal_code": "10000",
  "latitude": -6.1256,
  "longitude": 106.6559,
  "address": "Jakarta, Indonesia"
}
```

## 6. Shipment Search and Filtering

`GET /shipments`

Supported query parameters:

| Parameter | Description |
|---|---|
| search | Search shipment information |
| status | Filter by shipment status |
| carrier_id | Filter by carrier |

Allowed shipment statuses:

- CREATED
- BOOKED
- PICKED_UP
- IN_TRANSIT
- DELIVERED

Shipment results use pagination with 10 records per page.

Example:

`GET /shipments?status=IN_TRANSIT&carrier_id=1`

## 7. Response Examples

### Successful Login

HTTP `200 OK`

```json
{
  "message": "Login berhasil.",
  "token": "YOUR_ACCESS_TOKEN",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Customer Name",
    "email": "customer@example.com",
    "phone": "081234567890",
    "role": "customer"
  }
}
```

### Successful Shipment Creation

HTTP `201 Created`

```json
{
  "message": "Shipment created successfully.",
  "shipment": {}
}
```

### Unauthorized Request

HTTP `401 Unauthorized`

```json
{
  "message": "Unauthenticated."
}
```

### Forbidden Request

HTTP `403 Forbidden`

```json
{
  "message": "You are not authorized to access this shipment."
}
```

### Resource Not Found

HTTP `404 Not Found`

```json
{
  "message": "Nomor tracking tidak ditemukan."
}
```

## 8. HTTP Status Codes

| Code | Meaning |
|---|---|
| 200 | Request successful |
| 201 | Resource successfully created |
| 401 | Authentication required or invalid credentials |
| 403 | Access forbidden |
| 404 | Resource not found |
| 422 | Validation error |
| 500 | Internal server error |

## 9. Testing

The CargoTrace API was tested using Postman.

Testing includes:

- User registration and login
- Bearer token authentication
- User profile retrieval
- Shipment listing and details
- Shipment creation and updates
- Tracking status updates
- Public shipment tracking
- Shipment exception management
- Carrier and location creation
- Logout

Postman collection:
`postman/CargoTrace-API.postman_collection.json`
