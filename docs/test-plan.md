# Test Plan — Online Pharmacy Inventory System

Record the actual result, date and evidence after running each test. Expected results are not proof of execution.

| ID | Area | Preconditions / Input | Expected result | Actual result / evidence |
|---|---|---|---|---|
| T01 | Registration | First account; valid username, email and password (8+ chars) | Account created; first account has admin role | To execute |
| T02 | Registration validation | Invalid email or password shorter than 8 chars | Clear validation message; no account inserted | To execute |
| T03 | Duplicate account | Register an email already in users | Duplicate rejected; no second account | To execute |
| T04 | Login success | Existing account and correct password | Session starts and dashboard opens | To execute |
| T05 | Login failure | Existing email and incorrect password | Generic error; user remains signed out | To execute |
| T06 | Medicine create | Admin submits valid medicine data | Medicine inserted and visible in list | To execute |
| T07 | Medicine validation | Admin submits blank name or negative price/stock | Validation error; no invalid row inserted | To execute |
| T08 | Medicine update | Admin changes a medicine's stock or price | Existing row is updated | To execute |
| T09 | Medicine delete | Admin deletes medicine with no sales | Medicine removed | To execute |
| T10 | FK protection | Attempt to delete medicine referenced by sales | Delete blocked; friendly message shown | To execute |
| T11 | Supplier CRUD | Admin creates, edits and deletes an unused supplier | Each operation produces correct database/list result | To execute |
| T12 | Supplier FK protection | Attempt to delete supplier linked to medicine | Delete blocked; friendly message shown | To execute |
| T13 | Sale success | Select medicine and quantity within available stock | Sale row created and stock reduced by quantity | To execute |
| T14 | Sale insufficient stock | Submit quantity greater than stock | Sale rejected; stock unchanged | To execute |
| T15 | Expired medicine | Attempt to sell a medicine with an expiry date before today | Sale rejected; stock unchanged | To execute |
| T16 | CSRF | Submit a state-changing form without/with invalid token | Request rejected with 419 response | To execute |
| T17 | Role access | Sign in as staff and request medicine/supplier edit route | Administrator-only action denied | To execute |
| T18 | JSON endpoint | Signed-in user requests `?route=api-medicines&q=para` | Valid JSON with matching medicines | To execute |
| T19 | Responsive UI | Open pages at desktop and mobile widths | Layout remains usable without horizontal page overflow | To execute |

## Evidence to collect
- Screenshots of registration, login, dashboard, medicine list/form, supplier list, sales form and sales history.
- Screenshot or copied response from the JSON endpoint.
- phpMyAdmin evidence showing rows in all four tables.
- A short note for each test showing Pass/Fail and any defect found.
