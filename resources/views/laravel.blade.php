<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Introduction to Laravel</title>
    @vite('resources/css/style1.css')
</head>
<body>

    <nav class="navbar">
        <ul>
            <li><a href="{{ url('/laravel') }}" class="active">Laravel</a></li>
            <li><a href="{{ url('/curriculum') }}">Curriculum Vitae</a></li>
            <li><a href="{{ url('/gallery') }}">Gallery</a></li>
        </ul>
    </nav>

    <div class="content">

        <h2> Introduction to Laravel and Setup <h2>
        
        <h3>1. Introduction to Laravel</h3>
        <p>
            Laravel is a free, open-source PHP web framework used for developing modern web
            applications using the MVC (Model-View-Controller) architectural pattern. It was
            created by Taylor Otwell and first released in 2011. Laravel focuses on simplicity,
            elegance, and readability, providing tools and features that make web development faster
            and less error-prone.
        </p>
        <br>
        <h3>2. Key Features of Laravel</h3>
        <ul>
            <li>MVC Architecture - Separates logic, presentation, and data for cleaner code.</li>
            <li>Routing System - Defines how URLs map to specific controllers and actions.</li>
            <li>Eloquent ORM - Allows interaction with databases using PHP instead of raw SQL.</li>
            <li>Blade Template Engine - Simplifies the creation of dynamic views.</li>
            <li>Artisan Command-Line Interface - Automates repetitive tasks using commands.</li>
            <li>Security - Protects against SQL injection, XSS, and CSRF attacks.</li>
            <li>Authentication & Authorization - Simplifies user login and access control.</li>
            <li>Database Migration & Seeding - Helps manage and version-control database schema.</li>
        </ul>

        <h3>3. Setting Up Laravel</h3>
        <p>Follow these steps to install and configure Laravel on your computer.</p>

        <h4>Step 1: Prerequisites</h4>
        <ul>
            <li>PHP ≥ 8.1</li>
            <li>Composer (dependency manager for PHP)</li>
            <li>MySQL or MariaDB (for database)</li>
            <li>Web Server: Apache or Nginx</li>
        </ul>

        <h4>Step 2: Installing Laravel</h4>
        <p>You can install Laravel in two ways:</p>
        <ol>
            <li><strong>Option 1: Using Composer</strong><br>
                Run the following command:<br>
                <code>composer create-project –prefer-dist laravel/laravel myproject</code>
            </li>
            <li><strong>Option 2: Using Laravel Installer</strong><br>
                Install the Laravel installer globally:<br>
                <code>composer global require laravel/installer</code><br>
                Then create a new project:<br>
                <code>laravel new myproject</code>
            </li>
        </ol>

        <h4>Step 3: Directory Structure Overview</h4>
        <ul>
            <li><strong>app/:</strong> Application logic (models, controllers, etc.)</li>
            <li><strong>routes/:</strong> Web and API routes</li>
            <li><strong>resources/:</strong> Views and front-end files</li>
            <li><strong>database/:</strong> Migrations and seeders</li>
            <li><strong>config/:</strong> Configuration files</li>
            <li><strong>public/:</strong> Entry point for the web server</li>
        </ul>

        <h4>Step 4: Running the Development Server</h4>
        <p>
            Navigate to your Laravel project directory and run:<br>
            <code>cd myproject</code><br>
            <code>php artisan serve</code><br>
            Then open <a href="http://127.0.0.1:8000">http://127.0.0.1:8000</a> in your browser.
        </p>

        <h4>Step 5: Environment Configuration</h4>
        <p>Laravel uses the <code>.env</code> file to manage environment variables such as app name, database
        credentials, and debug settings.</p>

        <pre>
            APP_NAME=Laravel
            APP_ENV=local
            APP_KEY=base64:...
            APP_DEBUG=true
            APP_URL=http://127.0.0.1:8000

            DB_CONNECTION=mysql
            DB_HOST=127.0.0.1
            DB_PORT=3306
            DB_DATABASE=mydatabase
            DB_USERNAME=root
            DB_PASSWORD=
        </pre>

        <h3>4. Summary</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>Concept</th><th>Description</th></tr>
            <tr><td>Laravel</td><td>A modern PHP framework for web app development</td></tr>
            <tr><td>Architecture</td><td>Follows MVC pattern</td></tr>
            <tr><td>Setup Tools</td><td>PHP, Composer, Artisan</td></tr>
            <tr><td>Key Features</td><td>Eloquent ORM, Blade, Routing, Authentication</td></tr>
            <tr><td>Run Command</td><td><code>php artisan serve</code></td></tr>
        </table>
    </div>

</body>
</html>
