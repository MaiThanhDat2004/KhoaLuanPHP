# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack and how to run

- Vanilla PHP (no framework, no Composer, no build step), MySQL via raw `mysqli`, served by XAMPP on Windows.
- App lives at `c:\xampp\htdocs\freight_management`; accessed at `http://localhost/freight_management/` (matches `BASE_URL` in [config/app.php](config/app.php#L2)).
- No automated tests, no linter, no package manager. Just edit `.php` files and refresh the browser.
- Database connection: hardcoded `root` / empty password / `freight_management` in [config/db.php](config/db.php). Schema + seed data lives in [freight_management.sql](freight_management.sql) — import via phpMyAdmin to bootstrap.
- Default seed accounts (all share password `123456`): `admin@freight.vn`, `coordinator@freight.vn`, `driver@freight.vn`, `accountant@freight.vn`, `customer@freight.vn`.
- [fix_password.php](fix_password.php) is a one-off dev utility that rewrites every user's password to `123456` — never link to it from the app and don't ship it.
- UI text and code comments are in **Vietnamese**. Match that style when editing existing files; don't translate to English unless asked.

## Schema được quản lý qua phpMyAdmin

Owner sửa schema **trực tiếp trên phpMyAdmin** (http://localhost/phpmyadmin), không sửa file `.sql`. Vì vậy:

- **Database sống (qua phpMyAdmin) là nguồn đúng duy nhất** cho cấu trúc bảng. Khi cần biết cột/index/enum thực tế, hỏi owner export lại hoặc dùng `SHOW CREATE TABLE` qua phpMyAdmin — đừng đọc file `.sql` rồi giả định đó là hiện trạng.
- [freight_management.sql](freight_management.sql) chỉ là snapshot export thi thoảng, **luôn có khả năng lệch với DB thật**. Ví dụ hiện tại: code dùng `driver_locations` và `driver_location_logs` (xem [UserModel::getDriversWithLocation](app/models/UserModel.php#L64) và [DriverGpsController.php](app/controllers/DriverGpsController.php)) nhưng dump không có hai bảng này.
- **Đừng tự sửa file `.sql`** để "đồng bộ" với code — owner sẽ tự export lại từ phpMyAdmin khi cần. Nếu phải thay đổi schema, hướng dẫn owner thao tác trên phpMyAdmin (hoặc đưa câu lệnh `ALTER TABLE` / `CREATE TABLE` để họ chạy ở tab SQL) thay vì tự viết migration.

## Architecture

### Front controller routing

Everything enters through [index.php](index.php). A `$_GET['page']` value is looked up in a flat `$routes` map and the matching controller file is `require_once`'d. There is no router class, no MVC base class, no autoloader — controllers are plain scripts that run top-to-bottom in the global scope, with `$_SESSION`, `$_GET`, `$_POST` available directly.

To add a feature: create `app/controllers/FooController.php`, add a `'foo' => 'app/controllers/FooController.php'` entry to [index.php](index.php#L17), and link to `index.php?page=foo`.

### Roles and auth

Five roles defined in `users.role` enum: `admin`, `coordinator`, `driver`, `accountant`, `customer`. Each role has its own controller namespace prefix, its own view directory under [app/views/](app/views/), and its own layout in [app/views/layouts/](app/views/layouts/).

Auth helpers in [config/app.php](config/app.php) — every protected controller must start with `requireRole('admin')` (or whichever role). `requireLogin()` is the unauth-but-logged-in variant. After login, [DashboardController.php](app/controllers/DashboardController.php) fans out to `{role}_dashboard` based on `$_SESSION['role']`.

### View rendering pattern

Controllers do all data fetching, then `require_once 'app/views/<role>/<page>.php'` at the end. The view file uses the buffer-then-layout idiom documented at the top of [app/views/layouts/admin.php](app/views/layouts/admin.php#L1-L8):

```php
$page_title  = '...';
$active_menu = '...';
ob_start();
// ...HTML...
$content = ob_get_clean();
include 'app/views/layouts/admin.php';
```

Layouts pull from `$page_title`, `$active_menu`, `$content`, and optional `$extra_css` / `$extra_head` / `$extra_js`. Bootstrap 5.3 + Bootstrap Icons are loaded from CDN; the design system (navy `#1A3C5E` + orange `#F97316`) is defined inline in each layout — keep it consistent if you touch styling.

### Models

Static-method classes in [app/models/](app/models/), each method owns its own DB connection: `$db = getDB(); ... $db->close();`. New connection per call — no connection pooling, no shared handle. Every model is `require_once`'d eagerly in [index.php](index.php#L6-L13), so they're available everywhere without imports.

Use prepared statements (`$db->prepare(...)->bind_param(...)`) for anything touching user input. Several controllers still do string-interpolated `WHERE id=$oid` for **integer** IDs after explicit `(int)` casts (e.g. [CoordinatorClusterController.php](app/controllers/CoordinatorClusterController.php#L40)) — that's the established pattern for cast integers, but always parameterize strings.

### Order lifecycle

`orders.status` flows: `pending` → `approved`/`rejected` (coordinator) → `assigned` (coordinator assigns driver+vehicle via `order_assignments`) → `picked_up` → `in_transit` → `delivered`/`failed` (driver updates). Every transition writes a row to `order_status_logs` via `OrderModel::log(...)` — preserve that audit trail when adding new transitions.

`order_assignments` links one order to one driver + one vehicle. Coordinator flows: single-order assignment ([CoordinatorSuggestController.php](app/controllers/CoordinatorSuggestController.php)) and cluster assignment ([CoordinatorClusterController.php](app/controllers/CoordinatorClusterController.php), greedy haversine grouping by delivery-point proximity, default 10 km threshold).

### Driver GPS

[DriverGpsController.php](app/controllers/DriverGpsController.php) is an AJAX-only JSON endpoint (`POST` with JSON body, returns `{ok: bool}`). Driver clients periodically POST `{lat, lng, accuracy}`; the endpoint upserts into `driver_locations` (current position) and appends to `driver_location_logs` (history). Freshness threshold elsewhere is 10 minutes — treat older positions as stale.

### Backups

[AdminBackupController.php](app/controllers/AdminBackupController.php) writes `.sql` dumps into [backups/](backups/) by iterating `SHOW TABLES` and `SHOW CREATE TABLE` — pure PHP, no `mysqldump` shell-out. Files are also downloadable through the same controller via `?action=download&file=...` (path is `basename`'d, so don't loosen that).

## Conventions worth keeping

- File header `<?php` with no closing `?>` in pure-PHP files.
- Two-space indent in PHP, tight one-liners for `$stmt->bind_param(...); $stmt->execute(); $stmt->close();` chains.
- Vietnamese for user-facing strings and comments; English only for identifiers.
- Currency is VNĐ (stored as `DECIMAL(12,2)`), displayed without decimals in views.
