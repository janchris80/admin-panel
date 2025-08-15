
## command to run the server
```
cd /project-name
php -S localhost:8000 -t public
```

## migration command:
```
php bin\migrate.php migrate
php bin\migrate.php migrate:fresh
php bin\migrate.php migrate rollback
```
or you can check this file `bin/migrate.php` for more command regarding on the migration