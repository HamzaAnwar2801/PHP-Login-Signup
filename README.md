
# PHP Login & Signup System (Task 2)

A secure login and signup system using PHP (mysqli) and MySQL with password hashing, sessions, and basic error handling.

## Folder Structure
```
auth_app/
├─ config.php            # Database connection + session settings
├─ signup.php            # User registration (with validation + hashing)
├─ login.php             # User login (email/username + password)
├─ dashboard.php         # Protected page (requires login)
├─ logout.php            # End session
├─ styles.css            # Basic, responsive styling
└─ init_db.sql           # SQL to create DB and `users` table
```

## Quick Start
1. Import `init_db.sql` into MySQL (this creates DB `user_auth` and table `users`).
2. Update DB credentials in `config.php` if needed.
3. Place this folder in your PHP server root (e.g., `htdocs/auth_app` for XAMPP).
4. Visit `http://localhost/auth_app/signup.php` to create an account.
5. Then `http://localhost/auth_app/login.php` to sign in and get redirected to `dashboard.php`.

## Security Notes
- Passwords are hashed with `password_hash()` (default bcrypt/argon depending on PHP).
- Queries use prepared statements to prevent SQL Injection.
- Sessions are configured with secure cookie flags and ID regeneration on login.
- Basic server-side validation is included.
