# CargoTrace Test Plan

## 1. Introduction

This document describes the testing plan for CargoTrace, a web-based shipment tracking and management system.

Testing is performed to verify that the system functions correctly, protects user access, validates input, and handles shipment operations properly.

## 2. Testing Objectives

The objectives are:

- Verify authentication and authorization.
- Verify shipment management operations.
- Verify shipment tracking and status updates.
- Verify shipment exception management.
- Verify delivery delay detection.
- Verify REST API functionality.
- Identify errors and unexpected system behavior.

## 3. Testing Scope

The testing covers the following modules:

| No. | Module | Testing Scope |
|---|---|---|
| 1 | Authentication | Login, logout, registration, and invalid credentials. |
| 2 | Authorization | Role-based access and customer shipment ownership. |
| 3 | Shipment Management | Create, read, update, and delete shipments. |
| 4 | Tracking | Tracking number search and tracking event history. |
| 5 | Shipment Status | Status updates and invalid status transitions. |
| 6 | Shipment Exceptions | Create and update exception records. |
| 7 | Delivery Monitoring | Estimated delivery and delayed shipment detection. |
| 8 | Carrier Management | Carrier data management. |
| 9 | Location Management | Location data management. |
| 10 | REST API | API authentication, authorization, validation, and responses. |
| 11 | Notifications | Notification creation and read status. |
| 12 | Audit Logs | Recording important system activities. |

## 4. Testing Methods

### 4.1 Functional Testing

Verifies whether each feature produces the expected result.

### 4.2 Validation Testing

Checks whether the application rejects invalid or incomplete input.

### 4.3 Authorization Testing

Verifies that users can only access features and records permitted by their roles.

### 4.4 API Testing

Tests REST API endpoints using Postman.

### 4.5 Automated Testing

Uses Laravel's testing framework to execute automated feature and unit tests.

## 5. Test Environment

| Component | Environment |
|---|---|
| Operating System | Windows 10 Pro |
| Backend Framework | Laravel 12 |
| Programming Language | PHP 8.3 |
| Database | MySQL/MariaDB |
| Local Server | XAMPP |
| API Testing Tool | Postman |
| Browser | Google Chrome |
| Deployment Platform | Railway |
| Version Control | Git and GitHub |

## 6. Test Scenarios

| Test ID | Module | Test Scenario | Expected Result |
|---|---|---|---|
| TC-001 | Authentication | Login with valid credentials. | User successfully logs in. |
| TC-002 | Authentication | Login with invalid credentials. | Login is rejected. |
| TC-003 | Authentication | Access protected page without login. | User is redirected or receives unauthorized response. |
| TC-004 | Authorization | Customer accesses another customer's shipment. | Access is denied. |
| TC-005 | Shipment | Create shipment with valid data. | Shipment is successfully created. |
| TC-006 | Shipment | Create shipment with missing required fields. | Validation errors are displayed. |
| TC-007 | Shipment | Update existing shipment. | Shipment information is updated. |
| TC-008 | Shipment | Delete existing shipment. | Shipment is deleted according to authorization rules. |
| TC-009 | Tracking | Search using a valid tracking number. | Shipment tracking information is displayed. |
| TC-010 | Tracking | Search using an invalid tracking number. | Shipment is not found. |
| TC-011 | Tracking | Add a tracking event. | Tracking history is updated. |
| TC-012 | Shipment Status | Update shipment status using a valid value. | Status is updated successfully. |
| TC-013 | Shipment Status | Submit an invalid status value. | Request is rejected. |
| TC-014 | Exceptions | Create a shipment exception. | Exception is recorded. |
| TC-015 | Exceptions | Update exception status. | Exception status is updated. |
| TC-016 | Delivery Monitoring | Check shipments past their estimated delivery date. | Eligible shipments are identified as delayed. |
| TC-017 | Carrier | Create carrier information. | Carrier is saved successfully. |
| TC-018 | Location | Create location information. | Location is saved successfully. |
| TC-019 | REST API | Login through API with valid credentials. | API returns an authentication token. |
| TC-020 | REST API | Access protected API without a token. | API returns an unauthorized response. |
| TC-021 | REST API | Retrieve shipment data using an authenticated request. | API returns shipment data permitted for the user. |
| TC-022 | Notifications | Generate a shipment notification. | Notification is stored and displayed. |
| TC-023 | Audit Logs | Perform an activity that is configured for audit logging. | Activity is recorded in audit logs. |

## 7. Test Execution

Testing will be performed through:

1. Manual testing using the web application.
2. API testing using Postman.
3. Automated testing using Laravel PHPUnit/Pest test infrastructure.
4. Verification of application behavior on the deployed Railway environment.

Actual test results and supporting screenshots are documented separately in `TEST-EVIDENCE.md`.

## 8. Test Result Criteria

| Result | Meaning |
|---|---|
| PASS | Actual result matches the expected result. |
| FAIL | Actual result does not match the expected result. |
| NOT TESTED | Test has not yet been executed. |

## 9. Test Documentation

The test evidence document contains:

- Test scenario identification.
- Actual test results.
- Pass or fail status.
- Screenshots or other supporting evidence.
- Notes about issues discovered during testing.
