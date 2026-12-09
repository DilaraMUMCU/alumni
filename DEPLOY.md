# Production Deployment Guide (`DEPLOY.md`)

This guide explains how to deploy the **Istanbul University Alumni Tracking & Career Portal** to production safely using either a **VPS (Docker Compose)** or a **PaaS platform** (Render, Railway, Fly.io, Coolify).

---

## 1. Pre-Deployment Checklist

- [ ] Copy `.env.production.example` to `.env` on the server (never commit `.env`).
- [ ] Generate a fresh production key: `php artisan key:generate --show` and set `APP_KEY`.
- [ ] Confirm `APP_ENV=production` and `APP_DEBUG=false`.
- [ ] Set `APP_URL=https://your-domain.com` and `SESSION_SECURE_COOKIE=true`.
- [ ] Configure strong `DB_PASSWORD` and `DB_ROOT_PASSWORD`.
- [ ] Populate your 4 OutServices keys in server environment variables:
  - **Mailtrap:** `MAILTRAP_API_TOKEN`, `MAILTRAP_USE_SANDBOX=false`, verified `MAIL_FROM_ADDRESS`
  - **Cloudinary:** `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET` (or `CLOUDINARY_URL`)
  - **Abstract API:** `ABSTRACT_EMAIL_REPUTATION_API_KEY`
  - **Geoapify:** `GEOAPIFY_API_KEY`

---

## 2. Option A — Deploy on a VPS with Docker Compose

```bash
git clone https://github.com/DilaraMUMCU/alumni.git
cd alumni
cp .env.production.example .env
# Edit .env with your production credentials

docker compose -f docker-compose.prod.yml up -d --build
```

The production entrypoint automatically runs:
1. `php artisan config:cache`, `route:cache`, `view:cache`
2. `php artisan migrate --force`
3. PHP 8.2-FPM (with OPcache) + hardened Nginx on port `8080` (mapped to host port `80` or `${APP_PORT}`).

---

## 3. Option B — 1-Click Docker Deploy on PaaS (Render / Railway / Fly.io / Coolify)

The root [`Dockerfile`](Dockerfile) builds a self-contained Nginx + PHP 8.2-FPM production container that binds dynamically to `$PORT` (default `8080`):

1. Connect your GitHub repository (`DilaraMUMCU/alumni`, branch `main`).
2. Select **Docker** as the runtime (auto-detects root `Dockerfile`).
3. Provision a managed **MySQL 8.0** database and add its `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` to your service environment variables.
4. Set Health Check Path to **`/api/health`**.
5. Deploy!

---

## 4. Post-Deployment Verification

```bash
# 1. Verify application + database health
curl -fsS https://your-domain.com/api/health

# 2. Verify Geoapify geocoding proxy
curl -fsS "https://your-domain.com/api/locations/geocode?text=Beyazit+Meydani+Istanbul&lang=tr"

# 3. Run unit test suite (in staging/CI)
docker exec alumni-app vendor/bin/phpunit
```
