# AGENTS.md

Nyariin.id — Indonesian campus lost & found app. PHP 8 native MVC + MySQL, served by XAMPP. No Composer, npm, build step, tests, or CI.

## Setup & run

- App root is `C:\xampp\htdocs\nyariin`; the web entrypoint/document root is `public/` (`http://localhost/nyariin/public/`). Do not expose `app/`, `config/`, or `database/`.
- All configuration lives in `config/config.php`: DB credentials, `BASE_URL`, upload paths, session, timezone. `BASE_URL` is hardcoded and must match the actual URL — generated links break if it is stale.
- Import `database/nyariin.sql` into MySQL (it creates `db_nyariin`). Seeded password hashes are placeholders: generate bcrypt hashes with `C:\xampp\php\php.exe -r "echo password_hash('<password>', PASSWORD_BCRYPT), PHP_EOL;"`, then run the matching `UPDATE` statements in phpMyAdmin, or default logins fail.
- Default logins after the hash step: admin `admin/admin123`, satpam `satpam/satpam123`, student `2023510001/mahasiswa123`.
- Frontend uses Bootstrap 5.3 and Google Fonts from CDN; edit `public/assets/css/custom.css` and `public/assets/js/password-toggle.js` directly.

## Verify changes

- No test suite, linter, or CI. At minimum check syntax with `C:\xampp\php\php.exe -l <file>`.
- Smoke-test in the browser through each role's flow, since auth, redirects, uploads, and status transitions are only exercised at runtime.
- `config/config.php` enables `display_errors` for local development. Do not carry that to production.

## Architecture

- `public/index.php` manually requires the core classes, then calls `Router::dispatch()`. **There is no autoloader**: a new controller must `require_once` `../core/Controller.php`, a new model `../core/Model.php`, and new core files must be added to `public/index.php`.
- Routing is query-string based: `index.php?route=<controller>/<method>/<params>`. `public/.htaccess` also maps pretty paths to the same route. Default route is `page/beranda`.
- The route segment is a lowercase controller name; the method segment is kebab-case and converted to camelCase (`admin/laporan-kehilangan` → `AdminController::laporanKehilangan()`). Use kebab-case in new links, even though camelCase currently also resolves.
- Layers: `app/core` (Router, base Controller/Model, PDO singleton, helpers), `app/controllers`, `app/models`, `app/views`. Controllers return views; views are plain PHP partials injected into `layouts/main.php` as `$content`. Auth views pass `null` as the layout and render their own full HTML.
- Global helpers in `app/core/helpers.php`: `e()`, `url()`, `asset()`, `setFlash()/getFlash()`, `formatTanggal*()`, `badgeStatus()`, `labelKategori()`. Use `url()`/`asset()` rather than hand-built paths, and escape output with `e()`.
- Auth uses session keys `role` (`admin`/`satpam`/`mahasiswa`), `admin_id`, `mahasiswa_id`, `nama`. Admin and satpam share the `admin` table (`role` column); satpam may only access `admin/tambah-temuan` and `admin/simpanTemuanAdmin`, while other admin methods start with `requireAdminRole()`. Login checks staff username first, then student NIM; only `status = aktif` accounts may log in.

## Data invariants

- Tables and enums are defined in `database/nyariin.sql`; keep enum values in sync with `badgeStatus()` and forms.
- Status flow: `laporan_kehilangan` `dicari` → `selesai` (`cocok_ditemukan` is in the enum but currently unused); `laporan_temuan` `belum_diklaim` → `diklaim` → `dikembalikan`; `klaim` `menunggu` → `disetujui`/`ditolak`.
- Submitting a claim locks the found item to `diklaim`; a rejected claim resets it to `belum_diklaim`; an approved claim sets it to `dikembalikan`. Preserve this coupling.
- A `laporan_temuan` row has either `id_mahasiswa` (student-reported) or `id_admin` (staff-recorded), never both; list queries use `COALESCE`/`CASE` to derive the reporter.
- Base `Model` uses `$table` and `$primaryKey`; `insert()`/`update()` derive columns from array keys, while `orderBy` and column arguments are interpolated raw. Never pass user input into those arguments.

## Gotchas

- Uploads go to `public/uploads/barang/` and `public/uploads/klaim/` via `UPLOAD_BARANG`/`UPLOAD_KLAIM`; both directories must exist. File extension/type validation is minimal.
- UI copy, comments, and much naming are Indonesian. Match that style for user-facing text.
