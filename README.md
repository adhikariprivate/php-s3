# php-s3

Self-hosted S3-compatible object storage for PHP hosting. Run it on shared hosting with
PHP and MySQL or MariaDB. The server has no runtime Composer dependencies, background
processes, or required Docker services.

php-s3 supports AWS Signature Version 4, multipart uploads, presigned URLs, and streamed
object transfers. It includes a browser installer, an admin panel, a user console, a file
manager, and a command-line utility.

## Requirements

- PHP 8.1 or newer with `pdo_mysql`, `openssl`, `fileinfo`, and `mbstring`
- MySQL 5.7 or newer, or MariaDB 10.3 or newer
- Apache, LiteSpeed, nginx, Caddy, or PHP's built-in server

MySQL and MariaDB are the supported databases. SQLite and other database drivers are not
supported.

## Install on shared hosting

1. Upload the application files and set the site document root to the `public/` folder.
2. Open `https://your-domain.example/install` in a browser.
3. Enter the MySQL or MariaDB connection details and create the administrator account.
4. Sign in, create a user, bucket, and access key, then configure an S3 client.

The installer stores configuration and object data outside the document root. Open the
Connect page in the admin panel for the endpoint and client examples. Requests use
path-style bucket addressing.

See the [installation guide](https://php-s3.codaipro.com/docs/install) for hosting setup
and the [usage guide](https://php-s3.codaipro.com/docs/usage) for accounts, buckets, and
objects.

## Local development

Install mise and Docker Compose, then run:

```bash
mise install
mise run db-up
mise run install
mise run serve
```

Open `http://<vpn-ip>:8099/install` from a device that can reach the development machine.
The local MySQL service listens on `127.0.0.1:3307`. Use these installer values:

| Setting | Value |
|---|---|
| Host | `127.0.0.1` |
| Port | `3307` |
| Database | `php_s3_local` |
| Username | `php_s3` |
| Password | `php_s3_local_pw` |

These credentials are for local development only. `mise run db-down` stops the database
and keeps its data. `mise run db-reset` removes its data volume.

## Tests

```bash
composer test
```

## Documentation

- [Installation](https://php-s3.codaipro.com/docs/install)
- [Usage](https://php-s3.codaipro.com/docs/usage)
- [S3 compatibility](https://php-s3.codaipro.com/docs/s3-compatibility)
- [Architecture](https://php-s3.codaipro.com/docs/architecture)
- [Research](https://php-s3.codaipro.com/docs/research)

## License and attribution

php-s3 is licensed under the [Apache License 2.0](LICENSE). Copyright 2026 codaipro,
Lucky Yaduvanshi. The source repository is
https://github.com/Luckyyaduvanshiofficial/php-s3.

php-s3 is not affiliated with or endorsed by Amazon Web Services. S3-compatible describes
the API behavior.
