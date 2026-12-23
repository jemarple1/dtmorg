# Dedicate the Merit

A contemplative community platform for mantra accumulation, prayer requests, and dedication of merit.

**Accumulate virtue. Dedicate the merit. Benefit all beings.**

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL or MariaDB (SQLite is acceptable for local development)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`. For MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dedicate_the_merit
DB_USERNAME=root
DB_PASSWORD=
```

Then:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

The seeder creates sample mantras and an administrator:

- Email: `admin@dedicatethemerit.org`
- Password: `ChangeMeNow!234`

Change this password immediately. You can also create an administrator with:

```bash
php artisan admin:create --name="Administrator" --email="you@example.com" --password="a-long-unique-password"
```

## Mail

Set `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_FROM_ADDRESS`. Local development can keep `MAIL_MAILER=log`.

## Queues

Reminders, prayer-request emails, and contact messages use the queue.

```bash
php artisan queue:work
```

Keep `QUEUE_CONNECTION=database` or use Redis in production.

## Scheduler

The Laravel scheduler sends due reminders, publishes scheduled community updates, and distributes approved prayer requests.

Add this cron entry in production:

```
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

Reminder delivery is idempotent: each commitment reminder is recorded in `reminder_dispatches` so the same scheduled reminder is not sent twice.

## Local development

```bash
composer run dev
```

Or run `php artisan serve`, `php artisan queue:work`, and `npm run dev` separately.

## Tests

```bash
php artisan test
```

## Production notes

- Set `APP_ENV=production`, `APP_DEBUG=false`, and a real `APP_URL`.
- Use HTTPS.
- Run `php artisan optimize`.
- Keep queue workers and the scheduler running.
- Store uploaded mantra and post images on the public disk or a compatible filesystem.
- Do not expose commitment management tokens or private email addresses.
