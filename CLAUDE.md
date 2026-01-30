# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

A minimal, drop-in starter for building modern frontends with **Astro + React** and a **plain PHP backend**. Designed for shared hosting with zero server configuration and no Node.js in production.

**Philosophy:** Prefer boring technology, explicit routing, and portability over cleverness.

## Commands

```bash
# Development - starts both servers (PHP on :8787, Astro on :3000)
npm run dev

# Individual dev servers
npm run dev:php      # PHP only: php -S 127.0.0.1:8787 -t backend
npm run dev:astro    # Astro only

# Build for deployment - creates dist-deploy/ folder
npm run build:deploy
```

## Architecture

```
frontend/                  # Astro + React (static output)
├── src/pages/            # Astro pages (.astro files)
├── src/components/       # React components (.tsx) - used as islands
└── astro.config.mjs      # Static output, React integration, dev proxy for /api

backend/
└── api/index.php         # Single-file PHP router (all backend logic)

dist-deploy/              # Production output (upload entire folder to web root)
```

### Frontend-Backend Communication

- Frontend makes relative API calls to `/api/index.php/<route>`
- In dev: Vite proxy forwards `/api/*` requests to PHP server at :8787
- In production: Both served from same origin, no proxy needed

### PHP Router Pattern

Routes use `PATH_INFO` style URLs (no .htaccess rewrites needed):
- `GET /api/index.php/` - List routes
- `GET /api/index.php/health` - Health check
- `GET /api/index.php/time` - Server time
- `GET /api/index.php/echo?msg=hello` - Echo parameter

Add new routes as simple if-statements in `backend/api/index.php`. All responses are JSON via the `json_out()` helper.

### React Islands

Use React components sparingly for interactivity. Import into `.astro` files with `client:load` directive:
```astro
<TimeWidget client:load />
```

## Deployment

Run `npm run build:deploy`, then upload `dist-deploy/` contents to web root. No environment variables or framework dependencies needed on server.
