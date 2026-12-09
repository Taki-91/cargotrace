# CargoTrace Data Dictionary

## 1. Overview

CargoTrace uses a relational database managed through Laravel Eloquent ORM and MySQL/MariaDB.

The database stores information about users, shipments, shipping carriers, locations, shipment items, tracking events, shipment exceptions, audit logs, and notifications.

## 2. Main Database Tables

The main application database consists of the following tables:

| No. | Table | Description |
|---|---|---|
| 1 | users | Stores user accounts and roles. |
| 2 | carriers | Stores shipping carrier information. |
| 3 | locations | Stores shipment origin and destination locations. |
| 4 | shipments | Stores shipment records and delivery information. |
| 5 | shipment_items | Stores items included in shipments. |
| 6 | tracking_events | Stores shipment tracking history. |
| 7 | shipment_exceptions | Stores shipment problems and their resolution status. |
| 8 | audit_logs | Stores records of important system activities. |
| 9 | notifications | Stores notifications for system users. |
| 10 | personal_access_tokens | Stores API authentication tokens. |

## 3. Table Structures

### 3.1 users

Stores user account information and access roles.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique user identifier. |
| name | VARCHAR(255) | NOT NULL | User's full name. |
| email | VARCHAR(255) | UNIQUE, NOT NULL | User's email address. |
| email_verified_at | TIMESTAMP | NULL | Email verification timestamp. |
| password | VARCHAR(255) | NOT NULL | Hashed user password. |
| role | ENUM | DEFAULT customer | User role: administrator, operator, or customer. |
| phone | VARCHAR(30) | NULL | User's phone number. |
| remember_token | VARCHAR(100) | NULL | Remember-me authentication token. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.2 carriers

Stores shipping company information.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique carrier identifier. |
| name | VARCHAR(255) | NOT NULL | Carrier name. |
| code | VARCHAR(255) | UNIQUE, NOT NULL | Unique carrier code. |
| contact_email | VARCHAR(255) | NULL | Carrier contact email. |
| phone | VARCHAR(30) | NULL | Carrier phone number. |
| website | VARCHAR(255) | NULL | Carrier website. |
| service_type | VARCHAR(255) | NULL | Type of shipping service. |
| is_active | BOOLEAN | DEFAULT true | Indicates whether the carrier is active. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.3 locations

Stores shipment locations, including geographical coordinates.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique location identifier. |
| name | VARCHAR(255) | NOT NULL | Location or hub name. |
| city | VARCHAR(255) | NOT NULL | City name. |
| state | VARCHAR(255) | NULL | State or province. |
| country | VARCHAR(255) | NOT NULL | Country name. |
| postal_code | VARCHAR(20) | NULL | Postal code. |
| latitude | DECIMAL(10,7) | NULL | Geographic latitude. |
| longitude | DECIMAL(10,7) | NULL | Geographic longitude. |
| address | TEXT | NULL | Full location address. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.4 shipments

Stores shipment information and delivery status.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique shipment identifier. |
| tracking_number | VARCHAR(255) | UNIQUE, NOT NULL | Unique shipment tracking number. |
| user_id | BIGINT UNSIGNED | Foreign Key | References users.id. |
| carrier_id | BIGINT UNSIGNED | Foreign Key | References carriers.id. |
| origin_location_id | BIGINT UNSIGNED | Foreign Key | References locations.id for the origin. |
| destination_location_id | BIGINT UNSIGNED | Foreign Key | References locations.id for the destination. |
| recipient_name | VARCHAR(255) | NOT NULL | Recipient's name. |
| recipient_phone | VARCHAR(30) | NULL | Recipient's phone number. |
| recipient_address | TEXT | NULL | Recipient's delivery address. |
| status | ENUM | DEFAULT CREATED | Shipment status: CREATED, BOOKED, PICKED_UP, IN_TRANSIT, or DELIVERED. |
| shipping_cost | DECIMAL(12,2) | DEFAULT 0 | Shipment shipping cost. |
| currency_code | VARCHAR(3) | DEFAULT IDR | Three-character currency code. |
| weight | DECIMAL(10,2) | DEFAULT 0 | Shipment weight. |
| estimated_delivery_at | DATETIME | NULL | Estimated delivery date and time. |
| actual_delivery_at | DATETIME | NULL | Actual delivery date and time. |
| notes | TEXT | NULL | Additional shipment notes. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.5 shipment_items

Stores individual items included in a shipment.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique item identifier. |
| shipment_id | BIGINT UNSIGNED | Foreign Key | References shipments.id. |
| item_name | VARCHAR(255) | NOT NULL | Name of the shipped item. |
| description | TEXT | NULL | Item description. |
| quantity | INT UNSIGNED | DEFAULT 1 | Number of items. |
| unit_price | DECIMAL(12,2) | DEFAULT 0 | Price per item. |
| weight | DECIMAL(10,2) | DEFAULT 0 | Item weight. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.6 tracking_events

Stores shipment tracking history and status updates.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique tracking event identifier. |
| shipment_id | BIGINT UNSIGNED | Foreign Key | References shipments.id. |
| location_id | BIGINT UNSIGNED | Nullable Foreign Key | References locations.id. |
| status | VARCHAR(255) | NOT NULL | Shipment status at the event. |
| description | VARCHAR(255) | NOT NULL | Tracking event description. |
| event_time | DATETIME | NOT NULL | Date and time of the tracking event. |
| recorded_by | VARCHAR(255) | NULL | Name or identifier of the person recording the event. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.7 shipment_exceptions

Stores shipment problems and their resolution progress.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique exception identifier. |
| shipment_id | BIGINT UNSIGNED | Foreign Key | References shipments.id. |
| exception_type | VARCHAR(255) | NOT NULL | Type of shipment exception. |
| description | TEXT | NOT NULL | Exception details. |
| severity | ENUM | DEFAULT MEDIUM | Severity: LOW, MEDIUM, or HIGH. |
| status | ENUM | DEFAULT OPEN | Exception status: OPEN, INVESTIGATING, or RESOLVED. |
| reported_at | DATETIME | NOT NULL | Date and time the exception was reported. |
| resolved_at | DATETIME | NULL | Date and time the exception was resolved. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.8 audit_logs

Stores records of important activities performed in the system.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique audit log identifier. |
| user_id | BIGINT UNSIGNED | Nullable Foreign Key | References users.id. |
| action | VARCHAR(255) | NOT NULL | Activity or action performed. |
| entity_type | VARCHAR(255) | NULL | Type of affected entity. |
| entity_id | BIGINT UNSIGNED | NULL | Identifier of the affected record. |
| description | TEXT | NULL | Activity details. |
| ip_address | VARCHAR(45) | NULL | User's IP address. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.9 notifications

Stores system notifications using Laravel's polymorphic notification structure.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | UUID | Primary Key | Unique notification identifier. |
| type | VARCHAR(255) | NOT NULL | Notification type. |
| notifiable_type | VARCHAR(255) | Indexed | Model type receiving the notification. |
| notifiable_id | BIGINT UNSIGNED | Indexed | Identifier of the receiving model. |
| data | TEXT | NOT NULL | Notification data. |
| read_at | TIMESTAMP | NULL | Timestamp when the notification was read. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

### 3.10 personal_access_tokens

Stores API access tokens managed by Laravel Sanctum.

| Column | Data Type | Constraint | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | Primary Key | Unique token identifier. |
| tokenable_type | VARCHAR(255) | Indexed | Model type associated with the token. |
| tokenable_id | BIGINT UNSIGNED | Indexed | Identifier of the associated model. |
| name | TEXT | NOT NULL | Token name. |
| token | VARCHAR(64) | UNIQUE, NOT NULL | Hashed API token. |
| abilities | TEXT | NULL | Token permissions. |
| last_used_at | TIMESTAMP | NULL | Last token usage timestamp. |
| expires_at | TIMESTAMP | NULL, Indexed | Token expiration timestamp. |
| created_at | TIMESTAMP | NULL | Record creation timestamp. |
| updated_at | TIMESTAMP | NULL | Record update timestamp. |

## 4. Database Relationships

The main database relationships are:

| Parent Table | Child Table | Relationship | Foreign Key |
|---|---|---|---|
| users | shipments | One-to-Many | shipments.user_id |
| carriers | shipments | One-to-Many | shipments.carrier_id |
| locations | shipments | One-to-Many | shipments.origin_location_id and destination_location_id |
| shipments | shipment_items | One-to-Many | shipment_items.shipment_id |
| shipments | tracking_events | One-to-Many | tracking_events.shipment_id |
| locations | tracking_events | One-to-Many | tracking_events.location_id |
| shipments | shipment_exceptions | One-to-Many | shipment_exceptions.shipment_id |
| users | audit_logs | One-to-Many | audit_logs.user_id |

Notifications and personal access tokens use polymorphic relationships rather than conventional foreign keys.

## 5. Referential Integrity Rules

The database uses foreign key constraints to maintain data consistency.

| Relationship | Delete Rule | Description |
|---|---|---|
| users → shipments | CASCADE | Deleting a user also deletes their shipments. |
| carriers → shipments | RESTRICT | A carrier cannot be deleted while referenced by shipments. |
| locations → shipments | RESTRICT | A location cannot be deleted while referenced as a shipment origin or destination. |
| shipments → shipment_items | CASCADE | Deleting a shipment also deletes its items. |
| shipments → tracking_events | CASCADE | Deleting a shipment also deletes its tracking events. |
| locations → tracking_events | SET NULL | Deleting a location sets the tracking event location to NULL. |
| shipments → shipment_exceptions | CASCADE | Deleting a shipment also deletes its exceptions. |
| users → audit_logs | SET NULL | Deleting a user sets the audit log user reference to NULL. |

## 6. Supporting Laravel Tables

CargoTrace also uses supporting tables provided by Laravel.

| Table | Purpose |
|---|---|
| migrations | Tracks executed database migrations. |
| cache | Stores application cache data. |
| cache_locks | Manages cache locks. |
| jobs | Stores queued jobs. |
| job_batches | Stores queued job batch information. |
| failed_jobs | Stores failed job records. |
| sessions | Stores user session information. |

These tables support application infrastructure and are separate from the main CargoTrace business entities.

## 7. Notes

- Primary keys use auto-incrementing unsigned BIGINT values, except UUID-based notification identifiers.
- Shipment tracking numbers and carrier codes must be unique.
- User roles are administrator, operator, and customer.
- Shipment status values are CREATED, BOOKED, PICKED_UP, IN_TRANSIT, and DELIVERED.
- Shipment exception severity values are LOW, MEDIUM, and HIGH.
- Shipment exception status values are OPEN, INVESTIGATING, and RESOLVED.
- The default shipment currency is IDR.
- Nullable columns allow optional information to be omitted.
- Polymorphic relationships are used for notifications and API access tokens.
