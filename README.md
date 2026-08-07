# Talentia — Sports Scouting Platform (PHP 8 + MySQL)

Talentia helps scouts discover grassroots athletes from remote areas of Nepal across **Football, Cricket, and Volleyball** (extendable to more sports). Athletes upload short MP4 clips; scouts browse, filter, and contact them.

## Tech

- **PHP 8.1+** (no Composer required)
- **MySQL 8 / MariaDB 10.4+**
- Vanilla HTML5 / CSS3 / JS (dark sports theme, responsive)
- Optional: `ffmpeg` on `$PATH` for auto thumbnails

## Quick start (XAMPP / LAMP)

1. **Create the database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. **Configure credentials**
   ```bash
   cp src/config.example.php src/config.php
   # edit DB_HOST / DB_NAME / DB_USER / DB_PASS / APP_URL
   ```

3. **Point your web root to `public/`** (Apache vhost or `php -S`).
   When using the PHP built-in server, pass `public/router.php` so that
   files in `public/uploads/` are served correctly:
   ```bash
   php -S 0.0.0.0:8000 -t public public/router.php
   ```

4. **Make uploads writable** (folder lives inside `public/`)
   ```bash
   chmod -R 775 public/uploads
   ```

> Upgrading from an earlier version? Run
> `mysql -u root -p talentia < database/migrations/2026_06_08_add_profile_extra.sql`
> and move any files from `uploads/` into `public/uploads/`.

5. Open `http://localhost:8000` — register as **Athlete** or **Scout**.

### Default admin
- Email: `admin@talentia.local`
- Password: `Admin@123`  ← **change immediately** (Profile → Edit, set a new password via re-register or update DB)

## Project layout

```
public/   ← web root (index.php front controller, .htaccess, assets)
src/      ← Database, Auth, Router, Controllers, Models, Middleware
views/    ← PHP templates (layouts, partials, pages)
uploads/  ← videos / thumbnails / avatars / covers   (gitignored)
database/ ← schema.sql + er-diagram.svg
```

## Security

- PDO **prepared statements** everywhere
- **CSRF token** required on every POST
- **XSS**: every echo uses `e()` → `htmlspecialchars`
- **Upload validation**: MP4 only, ≤100 MB, `finfo` MIME sniff, random filenames
- **Sessions**: regenerated on login, `HttpOnly` + `SameSite=Lax` cookies
- **Auth/Admin middleware** gates protected routes
- Passwords: `password_hash(PASSWORD_DEFAULT)` (bcrypt/argon2)

## Email verification

`src/Mailer.php` ships as a **log stub** (writes to `uploads/mail.log`). Replace `send()` with PHPMailer + SMTP for production.

## License

MIT — use freely for your scouting project.
