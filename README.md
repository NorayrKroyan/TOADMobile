# ToadMobile API

A Laravel-based mobile API prototype for driver authentication, message delivery, message acknowledgement, and GPS telemetry ingestion.

This project uses a custom mobile driver model (`FakeDriver`) authenticated with **phone + PIN** via **Laravel Sanctum**. It also includes support for broadcast and targeted messages, acknowledgement tracking with optional telemetry, and GPS point ingestion with raw payload preservation.

---

## Overview

The API provides four core capabilities:

- **Driver Authentication**
    - Login using phone number and 4-digit PIN
    - Issue bearer tokens via Laravel Sanctum
    - Return authenticated driver profile
    - Logout by revoking the current token

- **Mobile Messaging**
    - Broadcast messages for all drivers
    - Targeted messages for selected drivers
    - Message scheduling using start and expiry windows
    - Driver acknowledgement tracking

- **GPS Telemetry**
    - Ingest GPS points from authenticated drivers
    - Store normalized telemetry fields
    - Preserve original raw payload for audit/debug purposes

- **Documentation Hosting**
    - Serve a static HTML documentation page from `public/docs/index.html`

---

## Architecture

This application contains two authentication-related models:

### 1. `User`
This is Laravel’s default authentication model and remains available for future web/admin functionality.

### 2. `FakeDriver`
This is the actual model used by the ToadMobile mobile API.

The mobile API authenticates `FakeDriver`, not `User`.

That design is reflected in:

- the `fake_drivers` table
- the `FakeDriver` model using `Laravel\Sanctum\HasApiTokens`
- Sanctum tokens stored in `personal_access_tokens` with:
    - `tokenable_type = App\Models\FakeDriver`
    - `tokenable_id = fake_drivers.id`

---

## Feature Summary

### Authentication
Drivers authenticate with:
- `phone`
- `pin`

On successful login:
- the driver’s `last_login_at` is updated
- a new Sanctum token is created
- token and driver info are returned

### Messages
Messages can be:
- **broadcast**: visible to all authenticated drivers
- **targeted**: visible only to drivers linked through `mobile_message_recipients`

Messages are returned only when:
- `is_active = true`
- `starts_at` is null or already passed
- `expires_at` is null or not yet passed

### Acknowledgements
Drivers can acknowledge messages.

Acknowledgements are stored in:
- `mobile_message_acknowledgements`

Each driver can have only one acknowledgement per message, enforced by a unique database constraint.

### GPS
Authenticated drivers can submit location telemetry into:
- `gps_tracks`

The API stores:
- normalized fields such as `lat`, `lon`, `speed`, etc.
- the original payload in `raw`

---

## Tech Stack

- **PHP**
- **Laravel**
- **Laravel Sanctum**
- **MySQL / MariaDB**
- **Eloquent ORM**

---

## Project Structure

```text
app/
├── Http/Controllers/Api/ToadMobile/
│   ├── AuthController.php
│   ├── DocsController.php
│   ├── GpsController.php
│   └── MessagesController.php
├── Models/
│   ├── FakeDriver.php
│   ├── GpsTrack.php
│   ├── MobileMessage.php
│   ├── MobileMessageAcknowledgement.php
│   └── User.php
database/
├── migrations/
└── seeders/
public/
└── docs/
    └── index.html
```

---

## Installation

### 1. Clone the repository

```bash
git clone <TOADMOBILE>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Create environment file

```bash
cp .env.example .env
```

Update your database configuration inside `.env`:

```env
APP_NAME=ToadMobile
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toadmobile
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Seed sample data

```bash
php artisan db:seed
```

### 7. Start the application

```bash
php artisan serve
```

The API will typically be available at:

```text
http://127.0.0.1:8000
```

---

## Database Schema

## Core Laravel Tables

### `users`
Default Laravel user table for standard application authentication.

Columns:
- `id`
- `name`
- `email`
- `email_verified_at`
- `password`
- `remember_token`
- `created_at`
- `updated_at`

### `password_reset_tokens`
Password reset support table.

Columns:
- `email`
- `token`
- `created_at`

### `sessions`
Laravel session table.

Columns:
- `id`
- `user_id`
- `ip_address`
- `user_agent`
- `payload`
- `last_activity`

### `cache`
Cache store table.

Columns:
- `key`
- `value`
- `expiration`

### `cache_locks`
Cache lock table.

Columns:
- `key`
- `owner`
- `expiration`

### `jobs`
Queue jobs table.

Columns:
- `id`
- `queue`
- `payload`
- `attempts`
- `reserved_at`
- `available_at`
- `created_at`

### `job_batches`
Queue batch tracking table.

Columns:
- `id`
- `name`
- `total_jobs`
- `pending_jobs`
- `failed_jobs`
- `failed_job_ids`
- `options`
- `cancelled_at`
- `created_at`
- `finished_at`

### `failed_jobs`
Failed queue jobs.

Columns:
- `id`
- `uuid`
- `connection`
- `queue`
- `payload`
- `exception`
- `failed_at`

### `personal_access_tokens`
Sanctum token storage.

Columns:
- `id`
- `tokenable_type`
- `tokenable_id`
- `name`
- `token`
- `abilities`
- `last_used_at`
- `expires_at`
- `created_at`
- `updated_at`

---

## ToadMobile Tables

### `fake_drivers`
Stores mobile driver accounts.

Columns:
- `id`
- `phone`
- `pin_hash`
- `name`
- `is_active`
- `last_login_at`
- `created_at`
- `updated_at`

Purpose:
- Mobile login identity
- Token ownership
- Driver-to-message targeting
- Driver-to-GPS ownership

### `mobile_messages`
Stores driver-facing messages.

Columns:
- `id`
- `title`
- `body`
- `broadcast`
- `severity`
- `starts_at`
- `expires_at`
- `is_active`
- `created_at`
- `updated_at`

Purpose:
- Broadcast announcements
- Targeted alerts
- Scheduled/expiring notifications

### `mobile_message_recipients`
Pivot table connecting targeted messages to drivers.

Columns:
- `id`
- `mobile_message_id`
- `fake_driver_id`
- `created_at`
- `updated_at`

Purpose:
- Required only for non-broadcast messages

Constraints:
- unique pair of `mobile_message_id` + `fake_driver_id`

### `mobile_message_acknowledgements`
Stores per-driver message acknowledgements.

Columns:
- `id`
- `mobile_message_id`
- `fake_driver_id`
- `ack_at`
- `lat`
- `lon`
- `speed`
- `direction`
- `battery`
- `elevation`
- `meta`
- `created_at`
- `updated_at`

Purpose:
- Track whether a driver acknowledged a message
- Optionally capture telemetry at acknowledgement time

Constraints:
- unique pair of `mobile_message_id` + `fake_driver_id`

### `gps_tracks`
Stores GPS telemetry submitted by drivers.

Columns:
- `id`
- `fake_driver_id`
- `fix_at`
- `lat`
- `lon`
- `speed`
- `direction`
- `battery`
- `elevation`
- `raw`
- `created_at`
- `updated_at`

Purpose:
- Save driver GPS locations
- Keep both normalized fields and original raw payload

---

## Eloquent Relationships

### `FakeDriver`
- belongs to many `MobileMessage` through `mobile_message_recipients`
- has many `MobileMessageAcknowledgement`
- has many `GpsTrack`

### `MobileMessage`
- belongs to many `FakeDriver` through `mobile_message_recipients`
- has many `MobileMessageAcknowledgement`

### `MobileMessageAcknowledgement`
- belongs logically to one message and one driver

### `GpsTrack`
- belongs logically to one driver

---

## Seed Data

The default seeders create sample records for testing.

### Fake Drivers

| Name | Phone | PIN |
|------|-------|-----|
| Test Driver 1 | +15550000001 | 1234 |
| Test Driver 2 | +15550000002 | 2345 |
| Test Driver 3 | +15550000003 | 3456 |
| Test Driver 4 | +15550000004 | 4567 |
| Test Driver 5 | +15550000005 | 5678 |

### Messages
Seeded messages include:

- one broadcast warning:
    - `Safety Reminder`

- one targeted critical message:
    - `Route Change`
    - assigned to:
        - `+15550000001`
        - `+15550000002`

- multiple broadcast `MOTD` messages

---

## Authentication Flow

### Login
The login endpoint:

1. validates `phone` and `pin`
2. looks up an active driver by phone
3. checks the PIN against `pin_hash`
4. updates `last_login_at`
5. creates a Sanctum token
6. returns token and driver payload

### Me
Returns the current authenticated driver associated with the bearer token.

### Logout
Deletes only the current Sanctum token.

This means:
- the current session is revoked
- other tokens for the same driver remain valid unless explicitly deleted

---

## GPS Ingestion Flow

The GPS ingest endpoint supports two request formats:

### Flat JSON payload

```json
{
  "fix_at": "2026-02-08T00:57:50Z",
  "lat": 40.1772,
  "lon": 44.5035,
  "speed": 15,
  "direction": 110,
  "battery": 66.9,
  "elevation": 979.1
}
```

### Wrapped payload

```json
{
  "payload": {
    "fix_at": "2026-02-08T00:57:50Z",
    "lat": 40.1772,
    "lon": 44.5035,
    "speed": 15
  }
}
```

Required fields:
- `lat`
- `lon`

Optional fields:
- `fix_at`
- `speed`
- `direction`
- `battery`
- `elevation`

The controller stores:
- the normalized telemetry values in columns
- the original payload in `raw`

---

## Message Delivery Flow

The message listing endpoint returns only messages visible to the current authenticated driver.

Visibility rules:
- `is_active = true`
- `starts_at` is null or already active
- `expires_at` is null or not expired
- message is either:
    - broadcast
    - targeted to the current driver

Acknowledgement status is computed by checking whether a row exists in:
- `mobile_message_acknowledgements`

---

## Suggested API Routes

A typical route definition would look like this:

```php
use App\Http\Controllers\Api\ToadMobile\AuthController;
use App\Http\Controllers\Api\ToadMobile\DocsController;
use App\Http\Controllers\Api\ToadMobile\GpsController;
use App\Http\Controllers\Api\ToadMobile\MessagesController;
use Illuminate\Support\Facades\Route;

Route::get('/toadmobile/docs', [DocsController::class, 'index']);

Route::prefix('/toadmobile')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/messages', [MessagesController::class, 'index']);
        Route::post('/messages/{messageId}/acknowledge', [MessagesController::class, 'acknowledge']);

        Route::post('/gps/ingest', [GpsController::class, 'ingest']);
    });
});
```

---

## Example API Usage

### Login

```bash
curl -X POST http://127.0.0.1:8000/api/toadmobile/login   -H "Accept: application/json"   -H "Content-Type: application/json"   -d "{\"phone\":\"+15550000001\",\"pin\":\"1234\"}"
```

### Get authenticated driver

```bash
curl http://127.0.0.1:8000/api/toadmobile/me   -H "Accept: application/json"   -H "Authorization: Bearer YOUR_TOKEN"
```

### Get messages

```bash
curl http://127.0.0.1:8000/api/toadmobile/messages   -H "Accept: application/json"   -H "Authorization: Bearer YOUR_TOKEN"
```

### Acknowledge message

```bash
curl -X POST http://127.0.0.1:8000/api/toadmobile/messages/2/acknowledge   -H "Accept: application/json"   -H "Authorization: Bearer YOUR_TOKEN"   -H "Content-Type: application/json"   -d "{
    \"ack_at\":\"2026-02-08T01:01:05Z\",
    \"lat\":40.1772,
    \"lon\":44.5035,
    \"speed\":12.4,
    \"direction\":90,
    \"battery\":67.2,
    \"elevation\":980.5,
    \"meta\":{\"device\":\"python\",\"app_ver\":\"0.1\"}
  }"
```

### Ingest GPS

```bash
curl -X POST http://127.0.0.1:8000/api/toadmobile/gps/ingest   -H "Accept: application/json"   -H "Authorization: Bearer YOUR_TOKEN"   -H "Content-Type: application/json"   -d "{
    \"fix_at\":\"2026-02-08T00:57:50Z\",
    \"lat\":40.1772,
    \"lon\":44.5035,
    \"speed\":15,
    \"direction\":110,
    \"battery\":66.9,
    \"elevation\":979.1
  }"
```

---

## Security Notes

- PINs are not stored in plain text; they are hashed using Laravel’s hashing facilities.
- Authentication is token-based through Sanctum.
- The `pin_hash` field is hidden in JSON serialization.
- Logout revokes only the current token.
- GPS and acknowledgement endpoints require authentication.

---

## Operational Notes

Based on the current code and sample database state:

- `fake_drivers` contains seeded driver accounts
- `mobile_messages` contains both broadcast and targeted messages
- `mobile_message_recipients` links targeted messages to selected drivers
- `mobile_message_acknowledgements` stores driver acknowledgements
- `gps_tracks` stores telemetry records
- `personal_access_tokens` confirms active Sanctum sessions for `FakeDriver`

This confirms that the current implementation is internally consistent and aligned with the intended API behavior.

---

## Conclusion

ToadMobile API is a focused Laravel mobile backend prototype that provides:

- custom driver authentication via phone and PIN
- Sanctum-based bearer token authorization
- broadcast and targeted driver messaging
- acknowledgement tracking with optional telemetry
- GPS ingestion with raw payload preservation
- a clean foundation for extension into a production-ready mobile backend


Use this when:
- Laravel migrations fail
- You want to create tables manually in phpMyAdmin
- You need a simple text file that can be opened in Notepad

==================================================================
SECTION 1 - WHICH TABLES ARE REQUIRED?
==================================================================

For the ToadMobile API to work, the minimum required tables are:

1. fake_drivers
2. personal_access_tokens
3. mobile_messages
4. mobile_message_recipients
5. mobile_message_acknowledgements
6. gps_tracks

Without these, the main mobile API features will not work.

Why each required table exists:

1. fake_drivers
    - Stores driver accounts for the mobile app
    - Drivers log in using phone + PIN
    - The API authenticates this model, not the default Laravel users table

2. personal_access_tokens
    - Required by Laravel Sanctum
    - Stores login tokens created after successful login
    - Needed for protected routes like /me, /messages, /gps, /logout

3. mobile_messages
    - Stores messages shown to drivers
    - Supports broadcast and targeted messages
    - Supports severity and optional time windows

4. mobile_message_recipients
    - Pivot table linking targeted messages to specific drivers
    - Only needed when a message is NOT broadcast

5. mobile_message_acknowledgements
    - Stores whether a driver acknowledged a message
    - Can also store GPS/telemetry at the moment of acknowledgement

6. gps_tracks
    - Stores GPS points sent by authenticated drivers
    - Saves both structured values and raw JSON payload

==================================================================
SECTION 2 - OPTIONAL LARAVEL TABLES
==================================================================

These tables are optional for the ToadMobile mobile functionality, but they are part of your Laravel setup:

1. users
    - Default Laravel user accounts
    - Not used by ToadMobile login flow right now

2. password_reset_tokens
    - Used by standard Laravel password reset flow

3. sessions
    - Used if Laravel session driver uses database sessions

4. cache
    - Used if Laravel cache driver uses database

5. cache_locks
    - Used for Laravel cache locking

6. jobs
    - Used for queues

7. job_batches
    - Used for Laravel batch jobs

8. failed_jobs
    - Stores failed queued jobs

==================================================================
SECTION 3 - SAFE DROP COMMANDS
==================================================================

These commands remove old tables first so you can recreate them cleanly.

SQL:
------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `gps_tracks`;
DROP TABLE IF EXISTS `mobile_message_acknowledgements`;
DROP TABLE IF EXISTS `mobile_message_recipients`;
DROP TABLE IF EXISTS `mobile_messages`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `fake_drivers`;

DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;
------------------------------------------------------------------

==================================================================
SECTION 4 - REQUIRED TABLES WITH EXPLANATIONS AND SQL
==================================================================

--------------------------------------------------
TABLE: fake_drivers
--------------------------------------------------

What this table is for:
- Stores the mobile driver accounts
- Each row is one driver that can log in
- Login uses:
    - phone
    - pin_hash
- pin_hash stores the hashed PIN, not the plain PIN
- is_active controls whether login is allowed
- last_login_at stores the most recent successful login time

Important columns:
- id = primary key
- phone = unique phone number
- pin_hash = hashed 4-digit PIN
- name = driver name
- is_active = active/inactive status
- last_login_at = most recent login time

SQL:
------------------------------------------------------------------
CREATE TABLE `fake_drivers` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`phone` VARCHAR(20) NOT NULL,
`pin_hash` VARCHAR(255) NOT NULL,
`name` VARCHAR(255) NULL,
`is_active` TINYINT(1) NOT NULL DEFAULT 1,
`last_login_at` TIMESTAMP NULL DEFAULT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
UNIQUE KEY `fake_drivers_phone_unique` (`phone`),
KEY `fake_drivers_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: personal_access_tokens
--------------------------------------------------

What this table is for:
- Required for Laravel Sanctum authentication
- Created automatically when login succeeds
- Stores the API token that the mobile app uses as Bearer token

Why this is important:
- Without this table, auth:sanctum routes will fail
- Needed for:
    - /me
    - /logout
    - /messages
    - /messages/{id}/ack
    - /gps

Important columns:
- tokenable_type = model class owning the token
- tokenable_id = owner ID
- name = token name
- token = hashed token
- last_used_at = last usage timestamp

SQL:
------------------------------------------------------------------
CREATE TABLE `personal_access_tokens` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`tokenable_type` VARCHAR(255) NOT NULL,
`tokenable_id` BIGINT UNSIGNED NOT NULL,
`name` TEXT NOT NULL,
`token` VARCHAR(64) NOT NULL,
`abilities` TEXT NULL,
`last_used_at` TIMESTAMP NULL DEFAULT NULL,
`expires_at` TIMESTAMP NULL DEFAULT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`),
KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: mobile_messages
--------------------------------------------------

What this table is for:
- Stores messages that are shown to drivers
- Can contain:
    - broadcast messages for everyone
    - targeted messages for selected drivers

Important business logic:
- broadcast = 1 means every driver can see it
- broadcast = 0 means only assigned drivers can see it
- starts_at and expires_at control scheduling
- is_active allows disabling a message without deleting it
- severity can be info / warning / critical

Important columns:
- title = message title
- body = message body text
- broadcast = whether it is for all drivers
- severity = message importance
- starts_at = start time
- expires_at = expiration time
- is_active = active flag

SQL:
------------------------------------------------------------------
CREATE TABLE `mobile_messages` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`title` VARCHAR(200) NOT NULL,
`body` TEXT NOT NULL,
`broadcast` TINYINT(1) NOT NULL DEFAULT 0,
`severity` VARCHAR(20) NOT NULL DEFAULT 'info',
`starts_at` TIMESTAMP NULL DEFAULT NULL,
`expires_at` TIMESTAMP NULL DEFAULT NULL,
`is_active` TINYINT(1) NOT NULL DEFAULT 1,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
KEY `mobile_messages_broadcast_is_active_index` (`broadcast`, `is_active`),
KEY `mobile_messages_starts_at_expires_at_index` (`starts_at`, `expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: mobile_message_recipients
--------------------------------------------------

What this table is for:
- Connects targeted messages to specific drivers
- This is a pivot table
- Used only when the message is not broadcast

Example:
- message 2 should go only to driver 1 and driver 2
- then this table stores:
    - (message 2, driver 1)
    - (message 2, driver 2)

Important columns:
- mobile_message_id = message ID
- fake_driver_id = driver ID

Important constraint:
- One driver cannot be linked to the same message twice
- That is enforced by a unique key

SQL:
------------------------------------------------------------------
CREATE TABLE `mobile_message_recipients` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`mobile_message_id` BIGINT UNSIGNED NOT NULL,
`fake_driver_id` BIGINT UNSIGNED NOT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
UNIQUE KEY `mmr_unique` (`mobile_message_id`, `fake_driver_id`),
KEY `mobile_message_recipients_fake_driver_id_index` (`fake_driver_id`),
CONSTRAINT `mmr_mobile_message_id_fk`
FOREIGN KEY (`mobile_message_id`) REFERENCES `mobile_messages` (`id`)
ON DELETE CASCADE,
CONSTRAINT `mmr_fake_driver_id_fk`
FOREIGN KEY (`fake_driver_id`) REFERENCES `fake_drivers` (`id`)
ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: mobile_message_acknowledgements
--------------------------------------------------

What this table is for:
- Stores acknowledgements made by drivers
- Tells you whether a driver confirmed a message
- Can also store GPS/telemetry values at ack time

Why it matters:
- Lets the system show whether a message has already been acknowledged
- Provides accountability/audit trail
- updateOrCreate logic means one row per message+driver pair

Important columns:
- mobile_message_id = message being acknowledged
- fake_driver_id = driver who acknowledged it
- ack_at = acknowledgement time
- lat/lon/speed/direction/battery/elevation = optional telemetry
- meta = optional JSON metadata

Important constraint:
- Unique on (mobile_message_id, fake_driver_id)

SQL:
------------------------------------------------------------------
CREATE TABLE `mobile_message_acknowledgements` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`mobile_message_id` BIGINT UNSIGNED NOT NULL,
`fake_driver_id` BIGINT UNSIGNED NOT NULL,
`ack_at` TIMESTAMP NULL DEFAULT NULL,
`lat` DECIMAL(10,7) NULL DEFAULT NULL,
`lon` DECIMAL(10,7) NULL DEFAULT NULL,
`speed` DECIMAL(8,2) NULL DEFAULT NULL,
`direction` DECIMAL(8,2) NULL DEFAULT NULL,
`battery` DECIMAL(6,2) NULL DEFAULT NULL,
`elevation` DECIMAL(10,2) NULL DEFAULT NULL,
`meta` JSON NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
UNIQUE KEY `ack_unique` (`mobile_message_id`, `fake_driver_id`),
KEY `mobile_message_acknowledgements_fake_driver_id_created_at_index` (`fake_driver_id`, `created_at`),
CONSTRAINT `mma_mobile_message_id_fk`
FOREIGN KEY (`mobile_message_id`) REFERENCES `mobile_messages` (`id`)
ON DELETE CASCADE,
CONSTRAINT `mma_fake_driver_id_fk`
FOREIGN KEY (`fake_driver_id`) REFERENCES `fake_drivers` (`id`)
ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: gps_tracks
--------------------------------------------------

What this table is for:
- Stores GPS telemetry sent from the mobile app
- Each row is one GPS point for one driver
- Used for tracking location history

Important columns:
- fake_driver_id = which driver sent the GPS point
- fix_at = device fix time
- lat = latitude
- lon = longitude
- speed = optional speed
- direction = optional heading
- battery = optional battery
- elevation = optional height
- raw = original JSON payload

Why raw is useful:
- Keeps original source data
- Helps with debugging
- Helpful if payload shape changes later

SQL:
------------------------------------------------------------------
CREATE TABLE `gps_tracks` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`fake_driver_id` BIGINT UNSIGNED NOT NULL,
`fix_at` TIMESTAMP NULL DEFAULT NULL,
`lat` DECIMAL(10,7) NOT NULL,
`lon` DECIMAL(10,7) NOT NULL,
`speed` DECIMAL(8,2) NULL DEFAULT NULL,
`direction` DECIMAL(8,2) NULL DEFAULT NULL,
`battery` DECIMAL(6,2) NULL DEFAULT NULL,
`elevation` DECIMAL(10,2) NULL DEFAULT NULL,
`raw` JSON NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
KEY `gps_tracks_fake_driver_id_created_at_index` (`fake_driver_id`, `created_at`),
KEY `gps_tracks_fix_at_index` (`fix_at`),
CONSTRAINT `gps_tracks_fake_driver_id_fk`
FOREIGN KEY (`fake_driver_id`) REFERENCES `fake_drivers` (`id`)
ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

==================================================================
SECTION 5 - OPTIONAL LARAVEL TABLES WITH EXPLANATIONS AND SQL
==================================================================

--------------------------------------------------
TABLE: users
--------------------------------------------------

What this table is for:
- Default Laravel user accounts
- Not currently used for ToadMobile driver authentication
- Can be used later for admin panel / dashboard users

SQL:
------------------------------------------------------------------
CREATE TABLE `users` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`name` VARCHAR(255) NOT NULL,
`email` VARCHAR(255) NOT NULL,
`email_verified_at` TIMESTAMP NULL DEFAULT NULL,
`password` VARCHAR(255) NOT NULL,
`remember_token` VARCHAR(100) NULL DEFAULT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
`updated_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`),
UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: password_reset_tokens
--------------------------------------------------

What this table is for:
- Stores password reset tokens for standard Laravel user accounts

SQL:
------------------------------------------------------------------
CREATE TABLE `password_reset_tokens` (
`email` VARCHAR(255) NOT NULL,
`token` VARCHAR(255) NOT NULL,
`created_at` TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: sessions
--------------------------------------------------

What this table is for:
- Used if Laravel session driver is set to database
- Mostly relevant for web sessions, not API token auth

SQL:
------------------------------------------------------------------
CREATE TABLE `sessions` (
`id` VARCHAR(255) NOT NULL,
`user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
`ip_address` VARCHAR(45) NULL DEFAULT NULL,
`user_agent` TEXT NULL,
`payload` LONGTEXT NOT NULL,
`last_activity` INT NOT NULL,
PRIMARY KEY (`id`),
KEY `sessions_user_id_index` (`user_id`),
KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: cache
--------------------------------------------------

What this table is for:
- Used if Laravel cache driver is database

SQL:
------------------------------------------------------------------
CREATE TABLE `cache` (
`key` VARCHAR(255) NOT NULL,
`value` MEDIUMTEXT NOT NULL,
`expiration` INT NOT NULL,
PRIMARY KEY (`key`),
KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: cache_locks
--------------------------------------------------

What this table is for:
- Used by Laravel database cache locks

SQL:
------------------------------------------------------------------
CREATE TABLE `cache_locks` (
`key` VARCHAR(255) NOT NULL,
`owner` VARCHAR(255) NOT NULL,
`expiration` INT NOT NULL,
PRIMARY KEY (`key`),
KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: jobs
--------------------------------------------------

What this table is for:
- Stores queued jobs if queue driver uses database

SQL:
------------------------------------------------------------------
CREATE TABLE `jobs` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`queue` VARCHAR(255) NOT NULL,
`payload` LONGTEXT NOT NULL,
`attempts` TINYINT UNSIGNED NOT NULL,
`reserved_at` INT UNSIGNED NULL DEFAULT NULL,
`available_at` INT UNSIGNED NOT NULL,
`created_at` INT UNSIGNED NOT NULL,
PRIMARY KEY (`id`),
KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: job_batches
--------------------------------------------------

What this table is for:
- Stores Laravel batch job metadata

SQL:
------------------------------------------------------------------
CREATE TABLE `job_batches` (
`id` VARCHAR(255) NOT NULL,
`name` VARCHAR(255) NOT NULL,
`total_jobs` INT NOT NULL,
`pending_jobs` INT NOT NULL,
`failed_jobs` INT NOT NULL,
`failed_job_ids` LONGTEXT NOT NULL,
`options` MEDIUMTEXT NULL,
`cancelled_at` INT NULL DEFAULT NULL,
`created_at` INT NOT NULL,
`finished_at` INT NULL DEFAULT NULL,
PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

--------------------------------------------------
TABLE: failed_jobs
--------------------------------------------------

What this table is for:
- Stores failed queued jobs for troubleshooting

SQL:
------------------------------------------------------------------
CREATE TABLE `failed_jobs` (
`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
`uuid` VARCHAR(255) NOT NULL,
`connection` TEXT NOT NULL,
`queue` TEXT NOT NULL,
`payload` LONGTEXT NOT NULL,
`exception` LONGTEXT NOT NULL,
`failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (`id`),
UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
------------------------------------------------------------------

==================================================================
SECTION 6 - SAMPLE INSERTS FOR QUICK TESTING
==================================================================

Important note:
- Login will work only if pin_hash contains a real Laravel hash
- The placeholder below is NOT a real hash
- Best practice:
    1. create tables manually if needed
    2. then run your Laravel seeder for drivers and messages

Sample insert for fake drivers:
------------------------------------------------------------------
INSERT INTO `fake_drivers` (`phone`, `pin_hash`, `name`, `is_active`, `created_at`, `updated_at`)
VALUES
('+15550000001', '$2y$12$examplehashreplacefromlaravel', 'Test Driver 1', 1, NOW(), NOW()),
('+15550000002', '$2y$12$examplehashreplacefromlaravel', 'Test Driver 2', 1, NOW(), NOW());
------------------------------------------------------------------

Sample insert for a broadcast message:
------------------------------------------------------------------
INSERT INTO `mobile_messages`
(`title`, `body`, `broadcast`, `severity`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`)
VALUES
('Safety Reminder', 'Wear PPE at all times while on site.', 1, 'warning', NULL, NULL, 1, NOW(), NOW());
------------------------------------------------------------------

Sample insert for a targeted message:
------------------------------------------------------------------
INSERT INTO `mobile_messages`
(`title`, `body`, `broadcast`, `severity`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`)
VALUES
('Route Change', 'Do NOT enter Gate B. Use Gate A only until further notice.', 0, 'critical', NULL, NULL, 1, NOW(), NOW());
------------------------------------------------------------------

Assign the targeted message to driver 1 and 2:
------------------------------------------------------------------
INSERT INTO `mobile_message_recipients`
(`mobile_message_id`, `fake_driver_id`, `created_at`, `updated_at`)
VALUES
(2, 1, NOW(), NOW()),
(2, 2, NOW(), NOW());
------------------------------------------------------------------

==================================================================
SECTION 7 - BEST PRACTICAL ORDER
==================================================================

Recommended order if migrations fail:

Step 1:
- Open phpMyAdmin
- Select your database

Step 2:
- Run the DROP TABLE section if old broken tables exist

Step 3:
- Run the CREATE TABLE sections

Step 4:
- Either:
    - run Laravel seeders
      OR
    - use the sample INSERT statements

Step 5:
- Test login
- Test /messages
- Test /gps
- Test /messages/{id}/ack

==================================================================
SECTION 8 - MOST IMPORTANT FINAL NOTE
==================================================================

If you only want the ToadMobile API working, focus first on these 6 tables:

- fake_drivers
- personal_access_tokens
- mobile_messages
- mobile_message_recipients
- mobile_message_acknowledgements
- gps_tracks

These are the real core tables for your mobile API.

End of file.

