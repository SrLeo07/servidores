# servers-page — Deploy instructions for Railway

Quick steps to deploy this Laravel app to Railway (you asked I prepare the repo):

1) Push repository to GitHub

```bash
git init
git add .
git commit -m "Initial servers-page"
git branch -M main
git remote add origin <your-git-remote-url>
git push -u origin main
```

2) Create project on Railway
- In Railway app, choose "Deploy from GitHub" and connect this repository.
- Railway will detect a Dockerfile and build the app (`servers-page`).

3) Add a MySQL plugin on Railway (Provision a database)
- Copy the generated credentials (HOST, PORT, DATABASE, USER, PASSWORD).

4) Set environment variables in Railway (Project > Variables)
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://<your-domain-or-railway-url>`
- `APP_KEY=<paste value from `php artisan key:generate --show`>`
- `DB_CONNECTION=mysql`
- `DB_HOST` (from Railway MySQL)
- `DB_PORT` (from Railway MySQL)
- `DB_DATABASE` (from Railway MySQL)
- `DB_USERNAME` (from Railway MySQL)
- `DB_PASSWORD` (from Railway MySQL)

5) Import database
- Option A (recommended): in Railway, open the MySQL connection info and import `dump_full_utf8.sql` with a local `mysql` client:

```bash
# Example (replace with Railway values)
mysql -h <HOST> -P <PORT> -u <USER> -p <DATABASE> < dump_full_utf8.sql
```

- Option B: Use `railway connect mysql` (if you use the Railway CLI) or a GUI (MySQL Workbench).

6) Run migrations and any post-deploy commands

You can run commands in Railway Console or via the Railway CLI after deployment:

```bash
railway run php artisan migrate --force
railway run php artisan config:cache
```

7) Domain and TLS
- Configure your custom domain in Railway (Settings) and update DNS accordingly.

Security notes
- Do NOT commit real credentials to the repo. Use Railway environment variables.
- Remove any temporary import scripts (e.g. `import_via_php.php`) after use.

If you want, I can complete the Railway project creation & deploy using the token you provided — otherwise follow the steps above and tell me when you want me to run migrations/import the dump.
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
