# Folio · Bibliothèque Management V2

Folio is the upgraded edition of [KazeFuane/bibliotheque-management](https://github.com/KazeFuane/bibliotheque-management), a French-language library management web application built with PHP and MySQL/MariaDB.

## What's new in V2

- Modern, responsive Tailwind interface with redesigned login and dashboard.
- Live collection statistics and genre chart.
- Book catalogue with search, CSV export and book management.
- Floating Gemini reading assistant across the application, including conversation history, suggested prompts and automatic scrolling to recent messages.
- Administrator-only AI settings with key configuration and connection testing.
- Optional sample catalogue containing 12 books.

## Getting started

Requirements are PHP 8.3 or newer with PDO MySQL and cURL, a running MySQL or MariaDB server, and a browser. Node.js is needed only to rebuild Tailwind CSS.

```bash
git clone https://github.com/KazeFuane/bibliotheque-management-v2.git
cd bibliotheque-management-v2
mysql -u root -p < database.sql
```

Optionally import `sample-books.sql` into the `bibliotheque` database. Configure the database environment variables in your shell before starting PHP. For example, in PowerShell:

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_DATABASE = 'bibliotheque'
$env:DB_USERNAME = 'your_database_user'
$env:DB_PASSWORD = 'your_database_password'
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/login.php`. The supplied demo administrator is `admin` with password `admin123`. Change the demo credentials before exposing the application to anyone else.

## Gemini assistant

Create an API key in [Google AI Studio](https://aistudio.google.com/api-keys). Sign in as an administrator, open **Paramètres IA**, save your key and test the connection. Alternatively, set `GEMINI_API_KEY` in the server environment. The default model is `gemini-3.5-flash-lite`, configurable through `GEMINI_MODEL`.

The settings panel saves keys to a server-side JSON file outside the website directory. Set `GEMINI_SETTINGS_FILE` to an absolute path outside the document root that only the server account can access. The application never includes your key in browser responses. Use HTTPS for remote access. PHP must have a trusted CA bundle configured for HTTPS requests. Gemini free tier availability and quotas depend on your project and provider policies.

## Development

The compiled CSS is included. To rebuild Tailwind:

```bash
npm ci
npx @tailwindcss/cli -i input.css -o assets/app.css --minify
```

The custom interface styles are in `assets/modern.css` and the assistant styles and JavaScript are in `assets/chat-modern.css`, `assets/floating-assistant.css` and `assets/floating-assistant.js`.

## Deployment

This repository is a development/demo application. Production hosting should use a configured PHP web server, HTTPS, a persistent database, protected secrets and hardened authentication and book management endpoints. The included Dockerfile builds an Apache/PHP image; database hosting and environment variables must be configured separately.

## Original project

Created as an upgrade to [bibliotheque-management](https://github.com/KazeFuane/bibliotheque-management) by KazeFuane.
