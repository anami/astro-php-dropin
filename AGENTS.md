# Astro + React + PHP Drop‑In Starter

## What this project is

This project is a **minimal, drop‑in starter** for building modern frontends with **Astro + React**
and a **plain PHP backend**, designed specifically for:

- Shared hosting
- Zero or near‑zero server configuration
- Simple “copy the folder and it runs” deployments

There is **no Node.js required in production**.
The frontend is fully static, and the backend is plain PHP.

---

## Key goals

- Static Astro build output (`index.html`, assets)
- React used only where interactivity is needed (Astro islands)
- PHP API that works without `.htaccess` or rewrites
- API routes use `PATH_INFO` style URLs:
  `/api/index.php/time`
- Single deployable folder containing frontend + backend

---

## What we’ve accomplished

### Frontend
- Astro configured for static output
- React integration enabled
- Frontend fetches API data using relative `/api/...` URLs
- Works locally with a dev proxy
- Works in production without changes

### Backend
- Single‑file PHP API router (`api/index.php`)
- Routes resolved via `PATH_INFO` (portable, no rewrites)
- Example endpoints:
  - `/health`
  - `/time`
  - `/echo`
- Fully drop‑in compatible with shared hosting

### Deployment
- Build script creates a single deploy folder
- Output can be uploaded directly to web root
- No environment variables required
- No framework dependencies on the server

---

## Example production layout

```
public_html/
  index.html
  assets/
  api/
    index.php
```

---

## Intended usage

This starter is ideal for:
- Small to medium sites
- Content‑heavy sites with light interactivity
- Prototypes
- Internal tools
- Projects that must deploy to low‑cost hosting

It is intentionally **boring, explicit, and robust**.

---

## Philosophy

> Prefer boring technology.
> Prefer explicit routing.
> Prefer portability over cleverness.

This project can grow, but it never *forces* you to.