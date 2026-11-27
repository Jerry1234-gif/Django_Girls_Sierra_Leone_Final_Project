# Database setup
1. Start MySQL in XAMPP.
2. Open phpMyAdmin and import `schema.sql`.
3. Confirm the database `django_girls_sl` exists.
4. Update `config/config.php` if your MySQL credentials differ.
5. Create your first user through registration, then promote that account to administrator in phpMyAdmin:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
6. Sign out and sign in again so the updated role is loaded into the session.

The SQL schema does not contain real members or fabricated organisation activity. It includes the core platform tables and additional LMS/notification/bookmark/audit tables for planned extensions.
