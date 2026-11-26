# Test Plan – CareBridge Orphanage Management System

## 1. Purpose and test environment

This plan covers the main user workflows, database-backed operations, Fetch/JSON search, security controls and responsive interface. Run tests locally after starting Apache and MySQL and importing `database/schema.sql` (and `database/seed.sql` where sample records are needed).

Record the actual outcome and date when each test is executed. **Do not mark a test Passed solely because a related screenshot exists.** The evidence column identifies the screenshots already included in this project ZIP.

## 2. Functional and failure test cases

| ID | Feature | Test action / test data | Expected result | Type | Existing evidence / execution record |
|---|---|---|---|---|---|
| TC01 | First registration | Register using valid details on a fresh database | First account is created with Main Administrator role | Happy path | `01-authentication/01-registration-page.png`; re-run on fresh DB to verify outcome |
| TC02 | Registration validation | Submit missing or invalid registration details | Server rejects invalid data and shows validation feedback | Failure path | No dedicated screenshot identified; capture if not already recorded |
| TC03 | Valid login | Log in with the registered account and correct password | User is authenticated and dashboard is shown | Happy path | `01-authentication/02-successful-login.png` |
| TC04 | Invalid login | Submit a valid email with an incorrect password | Login is rejected; protected dashboard is not opened | Failure path | `01-authentication/03-invalid-login.png` |
| TC05 | Logout | Use the logout control | Session ends and user returns to public/login page | Happy path | `01-authentication/05-logout-session.png` |
| TC06 | Dashboard display | Log in and open dashboard | Dashboard summaries and main navigation render | Happy path | `02-dashboard/01-main-dashboard.png`, `02-dashboard/02-dashboard-charts.png` |
| TC07 | Responsive dashboard | View dashboard at a narrow/mobile viewport | Dashboard content remains usable without horizontal layout breakage | Happy path | `02-dashboard/03-responsive-dashboard.png` |
| TC08 | Children list/read | Open Children module | Existing child records are displayed | Happy path | `05-CRUD/01-children-Read.png` |
| TC09 | Children update | Edit an existing child and save valid changes | Updated values are persisted and shown in the list | Happy path | `05-CRUD/02-children-Update.png` |
| TC10 | Children delete | Delete a selected child after confirmation | Child is removed; linked donation child reference follows the FK `ON DELETE SET NULL` rule | Happy path | `05-CRUD/03-children-Delete.png`; verify FK behaviour separately if needed |
| TC11 | Sponsor create | Submit valid sponsor details | Sponsor record is saved and appears in sponsor list | Happy path | `05-CRUD/Sponsors-Create.png` |
| TC12 | Sponsor read | Open Sponsors module | Sponsor records are displayed | Happy path | `05-CRUD/04-sponsors.png` |
| TC13 | Sponsor delete restriction | Attempt to delete a sponsor that has linked donations | Database restriction prevents deletion and application displays an appropriate result | Failure path | `05-CRUD/06-sponsors-DeleteMessage.png` |
| TC14 | Donation create/read/update/delete | Perform donation operations using valid sponsor and optional child references | Each supported operation saves or updates correctly; delete removes the selected donation | Happy path | No dedicated donation CRUD screenshot identified in the evidence inventory; demonstrate and capture if required |
| TC15 | Live child search | Type part of a child's name in the search field | Matching rows update without a full page reload | Happy path | `06-api-ajax/01-live-search.png` |
| TC16 | Fetch request | Search for a child and inspect browser Network tab | Browser sends the asynchronous request to the PHP search endpoint | Happy path | `06-api-ajax/02-fetch-network-request.png` |
| TC17 | JSON response | Inspect the response body of the search request | PHP endpoint returns valid JSON containing search results | Happy path | `06-api-ajax/03-json-api-response.png` |
| TC18 | CSRF rejection | Submit a protected POST request with an invalid/missing token | Server rejects the request (evidence shows HTTP 403) and does not perform the protected action | Failure path | `07-security/01-CSRF-protection-403.png` |
| TC19 | XSS output escaping | Submit a script-like string in an appropriate text field and view its output | Input is rendered as text and script does not execute | Failure path | `07-security/02-XSS-protection.png` |
| TC20 | Prepared statements | Inspect the relevant model/controller query code | User-supplied values are bound to prepared SQL statements, not concatenated into SQL | Security/code inspection | `07-security/03-prepared-statements.png` |
| TC21 | Session timeout | Leave an authenticated session idle for 15 minutes, then make a request | Session expires and user is redirected to login | Failure/security | `07-security/04-session-timeout.png` |
| TC22 | Protected route | Log out and request a protected dashboard/module route | Unauthenticated request is denied or redirected to login | Failure/security | `07-security/05-session-protection-browser.png` |
| TC23 | Password hashing in code | Inspect account creation/update code | Passwords are passed through `password_hash()` before database storage | Security/code inspection | `07-security/06-password_hash().png` |
| TC24 | Password verification in code | Inspect login controller | Submitted password is checked using `password_verify()` against stored hash | Security/code inspection | `07-security/07-password_verify().png` |
| TC25 | Stored password hash | Inspect `users.password_hash` in database | Stored value is a password hash, not the original plaintext password | Security/database | `07-security/08-passwod_hash in database.png`; filename retained as present in archive |

## 3. Database design evidence

| Item | What the evidence demonstrates | Screenshot location |
|---|---|---|
| Four domain entities / table overview | Database table overview and entity set | `03-database/01-four-domain-entities.png` |
| Primary keys | Primary-key definitions for children, donations, sponsors and users | `03-database/02-primary-key-children.png`, `03-database/03-primary-key-donations.png`, `03-database/04-primary-key-sponsors.png`, `03-database/05-primary-key-users.png` |
| Foreign keys | Foreign-key constraints in the schema/database | `03-database/06-foreign-key.png` |
| Relationships | Relationship diagram/view for the related tables | `03-database/07-database-relationships.png` |
| User account/password storage | Users table and password hash evidence | `03-database/08-users-password-hashing.png` |
| Normalisation | Screenshots supporting the 1NF, 2NF and 3NF explanation | `04-3NF/01.png` through `04-3NF/05.png`; see `04-3NF/README.md` |

The implemented foreign-key relationships are from `donations` to `sponsors` and from `donations` to `children`. The `users` table is an authentication table and has no foreign-key relationship to these domain tables in the current schema.

## 4. Evidence inventory

The ZIP contains these evidence groups:

- `01-authentication/` – registration, successful/invalid login, password hash in database and logout.
- `02-dashboard/` – main dashboard, charts and responsive dashboard.
- `03-database/` – entities, primary keys, foreign key, relationships and users/password evidence.
- `04-3NF/` – five screenshots and a short explanatory README.
- `05-CRUD/` – children read/update/delete and sponsor create/read/delete-message evidence.
- `06-api-ajax/` – live search, Network request, JSON response and additional Fetch/JSON screenshots for donations, children and sponsors.
- `07-security/` – CSRF, XSS, prepared statements, session timeout/protection, password hashing and password verification.

Some evidence filenames are legacy names from earlier captures. Use the folder and screenshot contents rather than assuming the numeric prefixes correspond to the test IDs in this document.

## 5. Test execution record

Use this table during the final local test run. Replace `Not yet recorded` with the actual outcome and date. Add a defect note if a test fails.

| Test IDs | Actual result | Status | Date tested | Notes |
|---|---|---|---|---|
| TC01–TC07 | Not yet recorded in this revised plan | Not yet recorded | — | Run on the local installation |
| TC08–TC14 | Not yet recorded in this revised plan | Not yet recorded | — | Include CRUD operations, especially donations |
| TC15–TC17 | Screenshots are present; re-run and confirm live update/no reload | Verify during final run | — | Check Network and Response tabs |
| TC18–TC25 | Supporting screenshots are present; confirm each behaviour/code item | Verify during final run | — | Include invalid CSRF, XSS, timeout and logout checks |

## 6. Completion checklist

- [ ] Run the functional tests against the final extracted project.
- [ ] Verify children and sponsors CRUD; verify donation CRUD as implemented.
- [ ] Confirm live search updates the page without reloading and inspect its JSON response.
- [ ] Recheck CSRF rejection, XSS escaping, server-side validation, password hashing/verification, prepared statements and session protection.
- [ ] Record actual pass/fail results and test date above.
- [ ] Keep screenshots in the matching `docs/evidence/` folders.
- [ ] Add the final 2–3 minute demonstration video to `demo Video/`.
