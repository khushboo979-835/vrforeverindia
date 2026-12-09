# VR Forever India Pvt. Ltd. — Corporate Website & Admin Panel

## cPanel Installation Guide
1. **Create Database**: In cPanel -> MySQL Databases, create a new database (e.g., `vr_forever`), a database user, and assign all privileges.
2. **Import SQL**: Open phpMyAdmin, select your database, and import `database/schema.sql` followed by `database/seed.sql`.
3. **Upload Files**: Upload all contents of `vr-forever/` to `public_html/` (or a subdirectory).
4. **Configure**: Edit `includes/config.php`:
   - Set `APP_ENV` to `'production'`.
   - Update `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
5. **Permissions**: Ensure `uploads/` (and all subfolders) and `logs/` have `755` permissions.
6. **First Login**:
   - Visit `/admin/`
   - Email: `admin@vrforever.in`
   - Password: `Admin@123`
   - You will be prompted to change the default password immediately.
