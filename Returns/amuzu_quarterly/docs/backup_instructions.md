# Backup Instructions

## Manual Backup Methods

### Method 1: phpMyAdmin (Recommended for Beginners)

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select `amuzu_quarterly` database from left sidebar
3. Click "Export" tab
4. Choose export method:
   - **Quick**: Fast, exports everything
   - **Custom**: More options (select tables, compression, etc.)
5. For Custom method:
   - Select "SQL" format
   - Choose "Structure and data"
   - Optional: Enable compression (gzip)
6. Click "Go"
7. Save the downloaded `.sql` file in a safe location

**Restore:**
1. In phpMyAdmin, select `amuzu_quarterly` database
2. Click "Import" tab
3. Choose the backup `.sql` file
4. Click "Go"

### Method 2: Admin Interface

1. Login as admin
2. Navigate to: Admin > Backup
3. Click "Create Backup Now"
4. Wait for success message
5. Click "Download" next to backup file

**Note:** Requires `mysqldump` to be available in system PATH.

### Method 3: Command Line (mysqldump)

**Windows (Command Prompt):**
```cmd
cd C:\xampp\mysql\bin
mysqldump -u root -p amuzu_quarterly > C:\backups\backup_%date:~-4,4%%date:~-7,2%%date:~-10,2%.sql
```

**Mac/Linux:**
```bash
mysqldump -u root -p amuzu_quarterly > ~/backups/backup_$(date +%Y-%m-%d).sql
```

**Restore:**
```bash
mysql -u root -p amuzu_quarterly < backup_file.sql
```

## Automated Backups

### Windows Task Scheduler

1. Open Task Scheduler
2. Create Basic Task
3. Name: "Amuzu DB Backup"
4. Trigger: Daily at 2:00 AM
5. Action: Start a program
6. Program: `C:\xampp\mysql\bin\mysqldump.exe`
7. Arguments: `-u root -p[password] amuzu_quarterly > C:\backups\amuzu_backup_%date%.sql`
8. Save

### Linux/Mac Cron

1. Open crontab:
   ```bash
   crontab -e
   ```

2. Add daily backup at 2 AM:
   ```bash
   0 2 * * * mysqldump -u root -p'password' amuzu_quarterly > /path/to/backups/backup_$(date +\%Y-\%m-\%d).sql
   ```

3. Optional: Compress backups:
   ```bash
   0 2 * * * mysqldump -u root -p'password' amuzu_quarterly | gzip > /path/to/backups/backup_$(date +\%Y-\%m-\%d).sql.gz
   ```

4. Clean old backups (keep last 30 days):
   ```bash
   0 3 * * * find /path/to/backups -name "backup_*.sql*" -mtime +30 -delete
   ```

## Backup Best Practices

1. **Frequency**: Daily backups recommended for production
2. **Retention**: Keep backups for at least 90 days
3. **Location**: Store backups on separate drive or cloud storage
4. **Testing**: Periodically test restore procedure
5. **Compression**: Use gzip to save space
6. **Verification**: Check backup file size after creation

## Restore Procedure

1. **Stop Application**: Ensure no active users
2. **Backup Current**: Create backup of current database
3. **Drop Database** (if needed):
   ```sql
   DROP DATABASE amuzu_quarterly;
   CREATE DATABASE amuzu_quarterly;
   ```
4. **Import Backup**: Use phpMyAdmin Import or command line
5. **Verify**: Check data integrity, test login
6. **Resume**: Restart application

## Backup Checklist

- [ ] Database schema exported
- [ ] Sample data exported (if needed)
- [ ] File uploads backed up (uploads/ folder)
- [ ] Configuration files backed up (config/)
- [ ] Backup file tested (can be imported)
- [ ] Backup stored in secure location
- [ ] Backup filename includes date
- [ ] Automation schedule set (if applicable)

## Emergency Recovery

If database is corrupted:

1. **Stop XAMPP** services
2. **Locate MySQL data folder**:
   - Windows: `C:\xampp\mysql\data\amuzu_quarterly\`
   - Mac: `/Applications/XAMPP/xamppfiles/var/mysql/amuzu_quarterly/`
   - Linux: `/opt/lampp/var/mysql/amuzu_quarterly/`
3. **Backup corrupted files** (just in case)
4. **Restore from last known good backup**
5. **Restart XAMPP**
6. **Verify application works**

## File Uploads Backup

Don't forget to backup uploaded files:

```bash
# Windows
xcopy C:\xampp\htdocs\amuzu_quarterly\uploads C:\backups\uploads_backup /E /I

# Mac/Linux
cp -r /path/to/amuzu_quarterly/uploads /path/to/backups/uploads_backup
```

Restore uploads:
```bash
# Restore uploads folder
cp -r /path/to/backups/uploads_backup/* /path/to/amuzu_quarterly/uploads/
```

## Cloud Backup Options

Consider using cloud storage for backups:

- **Google Drive**: Sync backup folder
- **Dropbox**: Automatic sync
- **AWS S3**: For enterprise setups
- **OneDrive**: Windows integration

## Monitoring

Set up monitoring to ensure backups are running:

1. Check backup file dates daily
2. Verify backup file sizes (should not be 0 KB)
3. Test restore monthly
4. Keep backup logs

## Troubleshooting

**Backup fails:**
- Check MySQL is running
- Verify user permissions
- Check disk space
- Review error logs

**Restore fails:**
- Verify SQL file is not corrupted
- Check database user permissions
- Ensure database exists
- Check for syntax errors in SQL file

