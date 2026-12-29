# Mini Test Case Manager: API

A Laravel JSON API that stores components, their test cases and simulated test runs in PostgreSQL. The web app that uses it is [mini-tcm-web](https://github.com/weimodein/mini-tcm-web).

## What you need

- PHP 8.4.1 or newer, with the `pdo_pgsql` extension (`composer.json` says `^8.3`, but the packages in `composer.lock` need 8.4.1)
- Composer
- PostgreSQL (tested with version 18)

The project uses Laravel `^13.17` and Sanctum `^4.0`. Composer installs them for you.

## Setup

1. Get the code and install the packages:

   ```bash
   git clone https://github.com/weimodein/mini-tcm-api.git
   cd mini-tcm-api
   composer install
   ```

2. Create the database user and database. Open `psql` as the `postgres` user (or use pgAdmin's Query Tool) and run:

   ```sql
   CREATE USER app WITH PASSWORD 'your-password';
   CREATE DATABASE mini_tcm OWNER app;
   ```

   Run the two commands one at a time. In pgAdmin, running both together can fail.

3. Create your settings file:

   ```bash
   cp .env.example .env
   ```

4. Open `.env` and set `DB_PASSWORD` to the password from step 2.

5. Create the app key, then the tables and sample data:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

## Run it

Use two terminals, and keep both open.

```bash
php artisan serve
```

```bash
php artisan queue:work
```

The first one runs the API at `http://localhost:8000`.

The second one processes the test runs in the background. Starting a run only adds a job to a queue, and `queue:work` is what does the job. Restart it after you change a job or a model.

The API only accepts browser requests from `http://localhost:3000` (see `config/cors.php`).

## Endpoints

All paths start with `/api`. Responses put their data under `data`. Invalid input returns status 422 with error messages.

| Method | Path | What it does |
|---|---|---|
| GET | `/stats` | Totals for the Dashboard: components, test cases per status, finished runs per result |
| GET | `/components` | List components with test case counts |
| POST | `/components` | Create a component |
| GET | `/components/{id}` | One component with its test cases |
| PUT | `/components/{id}` | Update a component |
| DELETE | `/components/{id}` | Delete a component, its test cases and its runs |
| GET | `/components/{id}/test-cases` | List test cases (add `?status=draft`, `approved` or `rejected` to filter) |
| POST | `/components/{id}/test-cases` | Create a test case |
| PATCH | `/test-cases/{id}` | Update a test case |
| DELETE | `/test-cases/{id}` | Delete a test case |
| GET | `/components/{id}/runs` | List a component's test runs, newest first |
| POST | `/components/{id}/runs` | Start a test run |
| GET | `/runs/{id}` | Status and results of one run |

## Test run results are random

No real tests are run. The job takes each **approved** test case, waits about 1 second, and passes it with a 90% chance. The same component can pass one time and fail the next. That is on purpose.

## Common problems

**"could not find driver"**
PHP can't talk to PostgreSQL. Run `php --ini` to find your `php.ini` file, remove the `;` in front of `extension=pdo_pgsql`, save, and restart `php artisan serve`.

**A run stays on "queued"**
The queue worker is not running. Start `php artisan queue:work`.
