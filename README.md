# Astro + React + PHP Drop-In Starter

A minimal starter for building modern frontends with **Astro + React** and a **plain PHP backend**, designed for shared hosting with zero server configuration.

## Features

- **Static frontend** - Astro generates static HTML/CSS/JS
- **React islands** - Use React only where interactivity is needed
- **Plain PHP backend** - Single-file router, no framework required
- **No Node.js in production** - Just static files and PHP
- **Portable routing** - API uses `PATH_INFO` style URLs (no .htaccess rewrites)
- **Simple deployment** - Copy one folder to your web root

## Project Structure

```
frontend/                  # Astro + React frontend
├── src/pages/            # Astro pages
├── src/components/       # React components
└── astro.config.mjs      # Astro configuration

backend/
└── api/index.php         # PHP API router

deploy/
└── build-and-stage.sh    # Build script

dist-deploy/              # Production-ready output
```

## Prerequisites

- Node.js 18+ and npm (for development/building)
- PHP 8.0+ (for backend)

## Local Development

### 1. Install dependencies

```bash
npm install
cd frontend && npm install
```

### 2. Start development servers

```bash
npm run dev
```

This starts both servers concurrently:
- **Astro dev server**: http://localhost:3000
- **PHP dev server**: http://127.0.0.1:8787

The Astro dev server proxies `/api/*` requests to the PHP server, so you can use relative API URLs in your frontend code.

### Individual servers

```bash
# PHP only
npm run dev:php

# Astro only
npm run dev:astro
```

### Test the API

```bash
curl http://127.0.0.1:8787/api/index.php/health
# {"ok":true}

curl http://127.0.0.1:8787/api/index.php/time
# {"iso":"2024-01-15T12:00:00+00:00"}
```

## Building for Production

```bash
npm run build:deploy
```

This creates a `dist-deploy/` folder containing:
- Static frontend files (HTML, CSS, JS)
- PHP backend (`api/index.php`)

## Deployment

### Option 1: Shared Hosting (cPanel, etc.)

1. Build the project:
   ```bash
   npm run build:deploy
   ```

2. Upload the contents of `dist-deploy/` to your web root (e.g., `public_html/`):
   ```
   public_html/
   ├── index.html
   ├── _astro/
   └── api/
       └── index.php
   ```

3. Done. No configuration needed.

### Option 2: VPS / Dedicated Server

#### Using Apache

Upload `dist-deploy/` contents to your document root. Apache handles PHP natively.

```apache
# Optional: .htaccess for cleaner URLs (not required)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^api/(.*)$ api/index.php/$1 [L,QSA]
</IfModule>
```

#### Using Nginx

```nginx
server {
    listen 80;
    server_name example.com;
    root /var/www/html;
    index index.html;

    # Serve static files
    location / {
        try_files $uri $uri/ =404;
    }

    # PHP API
    location /api/ {
        try_files $uri /api/index.php$is_args$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param PATH_INFO $fastcgi_path_info;
        include fastcgi_params;
    }
}
```

### Option 3: Docker

Create a `Dockerfile`:

```dockerfile
FROM php:8.2-apache

# Enable Apache modules
RUN a2enmod rewrite

# Copy application
COPY dist-deploy/ /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html
```

Build and run:

```bash
npm run build:deploy
docker build -t my-app .
docker run -p 8080:80 my-app
```

## API Endpoints

The PHP router (`backend/api/index.php`) provides these endpoints:

| Endpoint | Description |
|----------|-------------|
| `GET /api/index.php/` | List available routes |
| `GET /api/index.php/health` | Health check |
| `GET /api/index.php/time` | Current UTC time (ISO 8601) |
| `GET /api/index.php/echo?msg=hello` | Echo query parameter |

### Adding New Endpoints

Edit `backend/api/index.php` and add a new route:

```php
if ($route === '/users') {
    json_out(["users" => ["alice", "bob"]]);
}
```

## Adding Frontend Pages

Create new `.astro` files in `frontend/src/pages/`:

```astro
---
// frontend/src/pages/about.astro
---
<html>
  <body>
    <h1>About</h1>
  </body>
</html>
```

## Using React Components

1. Create a component in `frontend/src/components/`:

```tsx
// frontend/src/components/Counter.tsx
import { useState } from 'react';

export function Counter() {
  const [count, setCount] = useState(0);
  return (
    <button onClick={() => setCount(c => c + 1)}>
      Count: {count}
    </button>
  );
}
```

2. Use it in an Astro page with a client directive:

```astro
---
import { Counter } from '../components/Counter';
---
<html>
  <body>
    <Counter client:load />
  </body>
</html>
```

Client directives:
- `client:load` - Hydrate immediately on page load
- `client:idle` - Hydrate when browser is idle
- `client:visible` - Hydrate when component enters viewport

## Philosophy

> Prefer boring technology.
> Prefer explicit routing.
> Prefer portability over cleverness.

This starter is intentionally minimal. It can grow with your needs but never forces complexity.

## License

MIT
