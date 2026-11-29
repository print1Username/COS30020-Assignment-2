<p align="center">
  <a href="README.md"><b>🇬🇧 English</b></a> &nbsp;|&nbsp; <a href="README.zh-CN.md">🇨🇳 简体中文</a>
</p>

# COS30020-Assignment-2

A PHP and MySQL web application for a board game community platform, built for **COS30020 Advanced Web Development (
Assignment 2)**.

It includes user registration and login, a game catalogue, activities, community posts, user profiles with image
cropping, and an admin area for managing accounts, catalogue items, activities and community content.

## Features

- **Authentication**: Email and password login with hashed passwords (`password_hash` / `password_verify`), session
  regeneration on login, and role-based access (`user` / `admin`).
- **Catalogue**: Browse board games, view details, and manage entries in the admin area.
- **Smart features**: Game entries that link to a catalogue item and can carry a PDF description.
- **Activities**: Browse activities and register for them.
- **Community**: Browse posts and community detail pages, with image uploads.
- **Profile**: View and update profile details and profile pictures (cropped in the browser).
- **Admin area**: Manage accounts, catalogue, activities, community posts, reviews and smart features.

## Project Structure (overview)

| Path                                                                                          | Purpose                                                             |
|-----------------------------------------------------------------------------------------------|---------------------------------------------------------------------|
| `index.php`, `login.php`, `main_menu.php`, `main_menu_admin.php`                              | Entry pages and menus                                               |
| `*_db.php`                                                                                    | Database operations for each feature                                |
| `db_connect.php`                                                                              | Connects to MySQL, creates the database and tables on first run     |
| `db_setup.php`                                                                                | Seeds default data (only used during initial setup)                 |
| `reformat_db.php`                                                                             | **Destructive** reset script, run manually from the CLI (see below) |
| `auth.php`                                                                                    | Session checks, `requireUser()` and `requireAdmin()`                |
| `database/*.sql`                                                                              | Table schema files                                                  |
| `data/*.json`                                                                                 | Seed data (accounts, catalogue, activities, community)              |
| `tests/admin_authorization_test.php`                                                          | Admin authorization test script                                     |
| `style/`, `components/`, `img/`                                                               | Front-end CSS, JavaScript and static images                         |
| `profile_images/`, `community_images/`, `smart_feature_images/`, `smart_feature_description/` | Uploaded and sample files                                           |

## Requirements

- **PHP 8.0 or later** (the code uses `match`, `str_contains`, constructor property promotion and union types in
  `catch`).
- PHP extensions:
    - `pdo_mysql`: database access
    - `fileinfo`: MIME type checks for uploaded images and PDFs
    - `session`, `json`: enabled by default in most builds
- **MySQL 8.0** or **MariaDB 10.4+** (the schema uses `utf8mb4`).
- A web server such as Apache (XAMPP / MAMP / WAMP) or the PHP built-in server.
- Internet access on first load, because Bootstrap and Bootstrap Icons are loaded from jsDelivr CDN.

### PHP configuration

Make sure these lines are enabled in `php.ini`:

```ini
extension=pdo_mysql
extension=fileinfo
file_uploads=On
upload_max_filesize=10M
post_max_size=12M
```

The image and PDF uploads need `upload_max_filesize` and `post_max_size` to be large enough. Restart the web server
after you change `php.ini`.

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/print1Username/COS30020-Assignment-2.git
cd COS30020-Assignment-2
```

Or place the folder in your web root. For XAMPP, this is usually `C:\xampp\htdocs\COS30020-Assignment-2`.

### 2. Configure the database connection

The connection settings are in `db_connect.php`:

```php
$host = "localhost";
$dbName = "cos30020a2";
$dbUser = "root";
$dbPass = "";
```

Change `$dbUser` and `$dbPass` if your MySQL server uses different credentials. The database name is `cos30020a2`.

> **Note:** The default `root` user with an empty password is only suitable for a local development machine. Do not use
> it on a public server.

### 3. Start the server

**Option A: PHP built-in server**

```bash
php -S localhost:8000
```

Then open `http://localhost:8000/index.php`.

**Option B: XAMPP / MAMP**

Start Apache and MySQL, then open `http://localhost/COS30020-Assignment-2/index.php`.

### 4. First run (automatic setup)

You do **not** need to create the database or tables by hand. On the first page load, `db_connect.php` will:

1. Create the `cos30020a2` database (utf8mb4) if it does not exist.
2. Create all tables from `database/*.sql`.
3. Add any missing columns and foreign keys (for example `catalog_id` on `smart_feature_table`).
4. Seed default data from `data/` and `db_setup.php`, including:
    - 3 default accounts (see below)
    - Catalogue entries from `data/catalog.json`
    - Activities from `data/activities.json`
    - Community posts from `data/community.json`
    - Sample smart feature items (Catan, Ticket to Ride, Carcassonne, 7 Wonders)
    - Homepage slideshow images from `img/boardgame-1.jpg` to `boardgame-5.jpg`

Seeding of accounts only happens when `account_table` is empty, so existing accounts are never overwritten.

## Default accounts

The following three accounts are created automatically on the first run. Use them to test each role.

| Role   | Email               | Password | Name       |
|--------|---------------------|----------|------------|
| Admin  | `admin@swin.edu.my` | `admin`  | Admin User |
| User 1 | `user1@swin.edu.my` | `user1`  | Alex Tan   |
| User 2 | `user2@swin.edu.my` | `user2`  | Sam Lee    |

- **admin** signs in to `main_menu_admin.php` and can use the admin management pages.
- **user1** and **user2** sign in to `main_menu.php` as normal members.

> **Security:** These passwords are for coursework and local testing only. Change them or delete the accounts before any
> real deployment.

## Important: `reformat_db.php` (manual, destructive)

`reformat_db.php` is a **manual reset tool**. It is **not** run by the web server.

What it does:

1. Drops **every table** in the `cos30020a2` database.
2. Recreates the schema and reloads the default seed data.

**Warnings:**

- All data will be lost, including user accounts, activities, community posts and uploaded records.
- **Back up your database first** (for example with `mysqldump`).
- It only runs from the command line. Requests from a browser return `403 CLI only.`

How to run it manually:

```bash
php reformat_db.php
```

When it finishes you will see `Database setup completed.` and the default accounts will be restored.

## Running the tests

The admin authorization test checks that admin-only pages reject non-admin and demoted accounts, and that sessions are
invalidated correctly. Run it from the command line:

```bash
php tests/admin_authorization_test.php
```

Expected output:

```
PASS: Existing Admin session
PASS: Admin account demotion
PASS: Admin account deletion
PASS: Unauthorized access after session invalidation
```

The script returns exit code `0` when all cases pass and `1` when any case fails. It only runs in CLI mode.

## Special notes

- **Admin checks are re-validated against the database.** `requireAdmin()` in `auth.php` does not trust the session
  alone. It also checks that the account is still an admin in `account_table`. If it is not, the session is destroyed
  and the user is sent to the login page.
- **Catalogue and smart features stay in sync.** `catalog_smart_sync.php` keeps `smart_feature_table` aligned with
  `catalog_info`. It runs every time the database connection is initialised.
- **Images are stored in the database as binary data.** Catalogue and community images are saved in the database, and
  the file path is kept as a fallback. Profile pictures are saved as files under `profile_images/<email>/` and also in
  the database.
- **Uploads are validated.** Images and PDFs are checked by MIME type with `fileinfo`, not only by file extension.

## Troubleshooting

| Problem                                       | Likely cause and fix                                                                                                  |
|-----------------------------------------------|-----------------------------------------------------------------------------------------------------------------------|
| `Database connection failed.`                 | MySQL is not running, or the credentials in `db_connect.php` are wrong. Check the PHP error log for the real message. |
| Blank page or 500 error                       | Enable `display_errors` in development, and check the Apache or PHP error log.                                        |
| Image upload fails                            | Increase `upload_max_filesize` and `post_max_size` in `php.ini`, then restart the server.                             |
| Login works but admin pages redirect to login | The account type in `account_table` is not `admin`. Check the database, or run `reformat_db.php` on a test copy.      |
| Default images are missing                    | Make sure the `profile_images/` folder was cloned with its files.                                                     |

## License

This project was created for academic coursework (COS30020). Please check with your course lecturer before reusing any
part of it.
