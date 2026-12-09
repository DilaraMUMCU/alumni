# Alumni Tracking & Community Networking System

A scalable, web-based alumni management and engagement platform designed to bridge the gap between educational institutions, organizations, students, and graduates. The system empowers communities to maintain lifelong connections, support professional growth, and foster collaborative networking.

> **Live Application:** [https://alumni-v6k3.onrender.com/](https://alumni-v6k3.onrender.com/)  
> **Health Check:** [https://alumni-v6k3.onrender.com/api/health](https://alumni-v6k3.onrender.com/api/health) · **Swagger UI (Live):** [https://alumni-v6k3.onrender.com/api/swagger](https://alumni-v6k3.onrender.com/api/swagger)  
> *Hosted on Render (Docker) with TiDB Cloud Serverless (MySQL 8.0 over TLS). On Render's Free tier, the first request after 15 minutes of inactivity may take ~30–50 seconds to wake up.*


## About the Project

Maintaining active connections with graduates is a significant challenge for many universities, academies, and professional institutions. The **Alumni Tracking System** serves as a centralized digital ecosystem where alumni can showcase their career achievements, engage with peers, mentor upcoming students, and share professional opportunities.

Built with modern web standards, this platform offers a secure, modular, and customizable foundation adaptable to any institution looking to modernize its alumni relations and career support networks.


## 📚 Architectural & Design Documentation Hub

| Document | Category | Scope & Summary | Direct Anchor / Link |
| :--- | :--- | :--- | :---: |
| [**Live Application**](https://alumni-v6k3.onrender.com/) | **Production Deployment** | Live portal hosted on Render (Docker) + TiDB Cloud Serverless (MySQL 8.0 TLS) with Mailtrap, Cloudinary, Abstract API & Geoapify. | [**Open Live App ↗**](https://alumni-v6k3.onrender.com/) |
| [**`brand.md`**](brand.md) | **Brand Identity Guidelines** | İstanbul Üniversitesi brand identity, heritage colors (Crimson `#8A1538`, Navy `#0B1B3D`, Gold `#D4AF37`), typography, voice & tone, and mark guidelines. | [**Open `brand.md` ↗**](brand.md) |
| [**`DESIGN.md`**](DESIGN.md) | **UI/UX Design System** | Synthesis of Refero benchmarks (Craft Docs, Superr, Officevibe): design tokens, typography scale, multi-layer diffuse shadows, pill ergonomics. | [**Open `DESIGN.md` ↗**](DESIGN.md) |
| [**`ddd.md`**](ddd.md) | **Data Design Documentation (DDD)** | Entity-Relationship Diagrams (ERD), comprehensive Data Dictionary, MySQL 8.0 schema migrations, validation rules, and cache keys. | [**Open `ddd.md` ↗**](ddd.md) |
| [**`DEPLOY.md`**](DEPLOY.md) | **Production Deployment Guide** | Pre-flight checklist, production `Dockerfile`, `docker-compose.prod.yml`, PaaS (Render/Railway) & VPS deployment steps. | [**Open `DEPLOY.md` ↗**](DEPLOY.md) |
| [**`logs/error.logs`**](logs/error.logs) | **Error Telemetry & Incident Logs** | Dedicated real-time file persistence for 4xx/5xx errors with timestamps, client IP, route path, reasons, and stack coordinates. | [**View Error Logs ↗**](logs/error.logs) |
| [**Swagger UI**](https://alumni-v6k3.onrender.com/api/swagger) | **Interactive API Documentation** | Browser-based interactive endpoint exploration and execution ("Try it out") for all RESTful API routes. | [**Launch Swagger ↗**](https://alumni-v6k3.onrender.com/api/swagger) |


## Technology Stack

| Layer | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend Framework** | [Laravel (PHP 8.2+)](https://laravel.com/) | Robust MVC architecture, routing, security, and ORM |
| **Database** | [MySQL 8.0](https://www.mysql.com/) | Relational data persistence and optimized query performance |
| **Containerization** | [Docker](https://www.docker.com/) & Docker Compose | Consistent, reproducible development and production environments |
| **Web Server** | Nginx | High-performance reverse proxy and static asset handling |
| **API Documentation** | [Swagger / OpenAPI 3.0](https://swagger.io/) | Interactive API specification and live endpoint testing |
| **Frontend** | Blade & Modern CSS/JS | Responsive, accessible, and intuitive user interfaces |


## Core System Modules & Features

### 1. Comprehensive Profile & Portfolio Management
- **Professional Timeline:** Track employment history, current company, job titles, and industry sectors.
- **Academic Background:** Record degrees, graduation years, departments, academic honors, and certifications.
- **Skill Endorsements & Links:** Showcase core competencies alongside integrated links to LinkedIn, GitHub, and personal portfolios.
- **Privacy Controls:** Allow users to manage the visibility of their contact information and personal details.

### 2. Smart Directory & Advanced Discovery
- **Multi-Criteria Search:** Filter alumni by graduation year, department, current company, role, industry, and geographic location.
- **Interactive Directory:** Browse member profiles with quick-connect features.
- **Geographic Insights:** Discover alumni located in specific cities or countries worldwide.

### 3. Networking & Communication Hub
- **Direct Messaging:** Secure, private communication channels between registered members.
- **Discussion Channels & Announcements:** Broadcast institutional news, achievements, and community discussions.
- **Connection Requests:** Build and expand professional relationships within the verified community.

### 4. Career Hub & Opportunity Board
- **Alumni-Shared Jobs:** Enable alumni to post open positions, internships, and project collaborations from their companies.
- **Internal Referral Network:** Connect job-seeking graduates directly with alumni working in target companies.
- **Application Tracking:** Direct links to application portals and recruiter contacts.

### 5. Mentorship & Guidance Program
- **Mentor Directory:** Identify experienced alumni willing to offer career guidance, resume reviews, or mock interviews.
- **Student-Alumni Engagement:** Bridge the transition between academia and industry for graduating students.

### 6. Events & Meetup Management
- **Event Scheduling:** Host and organize reunions, webinars, panel discussions, and career fairs.
- **RSVP & Attendance Tracking:** Keep track of participant lists and send automated event notifications.

### 7. Administration, Verification & Insights
- **Account Verification:** Prevent fraudulent accounts by verifying student/diploma IDs against institutional records.
- **Role-Based Access Control (RBAC):** Distinct permission levels for Administrators, Alumni, Students, and Institutional Staff.
- **Analytics & Demographics:** Visual reporting on alumni employment rates, industry distribution, and regional density.


---

## 🏛️ Layered System Architecture & Project Structure

The **Alumni Tracking System** is organized into **five distinct architectural layers**—**Route**, **Middleware**, **MVC (Model-View-Controller)**, **Service**, and **OutServices (External Integrations: Mailtrap, Cloudinary, Abstract API & Geoapify)**—to ensure clear separation of concerns, testability, security, and maintainability.

```mermaid
flowchart TD
    Client["Client (Browser / Postman)"]
    Nginx["Nginx Web Server (:8000)\n(docker/nginx/default.conf)"]
    FrontController["Front Controller\n(public/index.php)"]
    RouteLayer["1. Route Layer\n(routes/web.php, routes/api.php)"]
    MiddlewareLayer["2. Middleware Layer\n(Logger, Auth/RBAC, 404 & 5xx Guardians)"]
    ControllerLayer["3a. MVC — Controller Layer\n(app/Http/Controllers/)"]
    ServiceLayer["4. Service Layer\n(app/Services/ — Domain Business Logic)"]
    ModelLayer["3b. MVC — Model Layer\n(app/Models/ & MySQL 8.0 / Cache)"]
    OutServicesLayer["5. OutServices Layer\n(Mailtrap, Cloudinary, Abstract API & Geoapify Maps)"]
    ViewLayer["3c. MVC — View Layer\n(resources/views/*.blade.php / JSON)"]
    Response["HTTP Response (HTML / JSON)"]

    Client -->|HTTP Request| Nginx
    Nginx -->|FastCGI| FrontController
    FrontController --> RouteLayer
    RouteLayer --> MiddlewareLayer
    MiddlewareLayer -->|Authorized Request| ControllerLayer
    ControllerLayer -->|Delegates Use-Case| ServiceLayer
    ServiceLayer -->|Reads / Writes Entities| ModelLayer
    ServiceLayer -->|Emails, Media, Validation & Geocoding| OutServicesLayer
    ModelLayer -->|Domain Data| ServiceLayer
    ServiceLayer -->|Result| ControllerLayer
    ControllerLayer -->|Renders Blade UI| ViewLayer
    ControllerLayer -->|Serializes API Payload| Response
    ViewLayer -->|Rendered HTML| Response
    Response -->|HTTP Response| Client
```

### 1. Architectural Layers Breakdown

#### 1. Route Layer (`routes/`)
The entry routing table that maps incoming HTTP verbs and URI patterns to controllers, middleware groups, and fallback handlers.
- **`routes/web.php`:** Web application routes, authentication routes (`/register`, `/login`, `/logout`), user-specific profile routes (`/profile/*`), protected Admin Panel group (`/admin/*`), Swagger UI (`/api/swagger`), `/404` page, and catch-all fallback routing.
- **`routes/api.php`:** Versioned / stateless RESTful JSON endpoints (direct resources and nested sub-resources such as `/api/job-postings/{job_posting}/applications`).
- **`routes/console.php`:** Artisan CLI commands and scheduled maintenance tasks.

#### 2. Middleware Layer (`app/Http/Middleware/` & `bootstrap/app.php`)
The HTTP security, observability, and request-filtering pipeline executed before and after controller actions.
- **`LoggerMiddleware.php`:** Streams real-time request telemetry (`[Time] Method Route Status Type Duration`) to the console and logs unhandled errors.
- **`AuthMiddleware.php` (`auth.portal` & `role` aliases):** Enforces session authentication and 6-tier RBAC (`guests`, `unverified`, `student`, `alumni`, `academics`, `admin`). Redirects guests to `/login` (`401` JSON for API) and renders the institutional `403` explanation page (`errors/403.blade.php`) for `unverified` or unauthorized roles.
- **`Guardian5xxMiddleware.php` (5xx Guardian):** Intercepts uncaught server exceptions (`500..599`) while letting native Laravel `ValidationException`, `AuthenticationException`, and `AuthorizationException` pass through cleanly.
- **`Guardian404Middleware.php` (404 Guardian):** Intercepts missing routes/models, records incidents via `ErrorLogWriter`, returns JSON for API callers, and redirects browsers to `/404`.
- **`ErrorLogWriter.php`:** Persists deduplicated 4xx/5xx error telemetry into `logs/error.logs`.

#### 3. MVC Layer (Model — View — Controller)
The core presentation, transport, and data persistence triad provided by Laravel:
- **Controller (`app/Http/Controllers/`):** Thin HTTP coordinators responsible for request validation, invoking Service workflows, and returning Blade views or JSON payloads:
  - *Auth, Profile & Admin:* `RegisterController`, `ProfileController`, `AdminController`.
  - *Web CRUD:* `UserController`, `AnnouncementController`, `JobPostingController`, `ApplicationController`.
  - *REST API:* `ApiUserController`, `ApiAnnouncementController`, `ApiJobPostingController`, `ApiApplicationController`.
- **Model (`app/Models/`):** Eloquent ORM domain entities (`User`, `Announcement`, `JobPosting`, `Application`, `Event`, `EventRegistration`, `MentorshipRelationship`) encapsulating relationships, type casting, RBAC capability helpers (`canApplyToJobs()`, `canCreateEvents()`, `navigationItems()`), and MySQL 8.0 / Cache persistence. Detailed schemas are documented in [**`ddd.md`**](ddd.md).
- **View (`resources/views/`):** Blade HTML templates adhering to [**`brand.md`**](brand.md) and [**`DESIGN.md`**](DESIGN.md):
  - `layouts/app.blade.php` (master layout with role-based dynamic navigation), `welcome.blade.php`, `about.blade.php`, `swagger.blade.php`.
  - `auth/` (`register.blade.php`, `login.blade.php`), `profile/` (`settings.blade.php`, `dashboard.blade.php`), `admin/` (`dashboard.blade.php`).
  - `users/`, `announcements/`, `job_postings/`, `applications/`, and `errors/` (`403.blade.php`, `404.blade.php`).
  - *JSON Responses:* Structured JSON payloads (`200`, `201`, `401`, `403`, `404`, `422`, `500`) for API clients.

#### 4. Service Layer (`app/Services/`)
Encapsulates reusable internal domain business logic and multi-step orchestration independently of HTTP controllers (shared across Web and API entry points):
- **Onboarding & Identity Service:** Manages first-time user registration, Bcrypt password hashing, forced `unverified` role initialization, and profile/password updates.
- **Career & Application Service:** Enforces candidate eligibility (`student` / `alumni`), prevents duplicate job applications, and coordinates hiring status transitions (`pending` → `reviewing` → `shortlisted` → `accepted` / `rejected`).
- **Content & Moderation Service:** Handles announcement pinning/archiving, job posting filtering, and centralized Admin Panel role promotions and data moderation.

#### 5. OutServices Layer — External Integrations: Mailtrap, Cloudinary, Abstract API & Geoapify (`app/OutServices/`)
Isolates all outbound communications and third-party cloud providers behind clean adapter classes configured via `config/services.php` and `.env`, so external providers can be updated or swapped without modifying core domain code:

- **Mailing OutService — Mailtrap (`app/OutServices/MailtrapMailService.php`):**
  - Integrates with the official [Mailtrap Send Email REST API](https://docs.mailtrap.io/api-docs) using Bearer Token authentication (`MAILTRAP_API_TOKEN`), supporting both **Live Sending** (`https://send.api.mailtrap.io/api/send`) and **Sandbox Testing** (`https://sandbox.api.mailtrap.io/api/send/{inbox_id}`).
  - **Registration & Welcome Emails:** Automatically sends onboarding emails upon `/register` (`unverified` status).
  - **Password Reset & Security Emails:** Dispatches 60-minute password reset links (`/forgot-password`) and post-reset confirmation alerts (`/reset-password`).
  - **Role Verification & Career Notifications:** Notifies users when an admin updates their role or when a job application is submitted.
- **Image & Media OutService — Cloudinary (`app/OutServices/CloudinaryImageService.php`):**
  - Offloads binary image storage and media processing from the local container filesystem to **Cloudinary**.
  - **Supported Assets:** User profile avatars, company logos on job postings, event cover banners, and announcement thumbnails.
  - **Capabilities:** Signed `SHA-1` API uploads, automatic format & quality optimization (`f_auto`, `q_auto`), responsive avatar cropping (`c_fill,g_face,w_256,h_256`), secure HTTPS CDN URLs persisted in MySQL, and asset cleanup via Cloudinary `public_id`.
  - **Configuration:** Managed via `.env` (`CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`, `CLOUDINARY_URL`) and `config/services.php`.
- **Email Validation & Anti-Spam OutService — Abstract API (`app/OutServices/AbstractEmailIntelligenceService.php`):**
  - Integrates with **Abstract Email Reputation API v1** (`https://emailreputation.abstractapi.com/v1/`) during first-time user registration (`POST /register`, `POST /api/register`).
  - **Capabilities:** Real-time email format & deliverability verification (`deliverability`), MX/SMTP domain checks, and **disposable / temporary email filtering** (`is_disposable`) to block throwaway addresses and prevent spam registrations.
  - **Configuration:** Managed via `.env` (`ABSTRACT_EMAIL_REPUTATION_API_KEY`) and `config/services.php`.
- **Event Location Geocoding & Map Visualization OutService — Geoapify (`GeoapifyLocationService`):**
  - Integrates with **Geoapify Geocoding & Maps API** for university campus events, seminars, and alumni meetups.
  - **Capabilities:** Forward geocoding (converting venue addresses into latitude/longitude coordinates), address normalization/autocomplete, interactive map tile rendering, and static venue map previews on event pages.
  - **Configuration:** Managed via `.env` (`GEOAPIFY_API_KEY`, `GEOAPIFY_GEOCODE_URL`) and `config/services.php`.

---

### 2. Directory, Folder & File Map

A comprehensive breakdown of all application directories, folders, and key files mapped to the five architectural layers:

```text
alumni/
├── app/                              # Core application layers
│   ├── Http/                         # HTTP transport, Middleware & Controllers
│   │   ├── Controllers/              # [MVC: Controller Layer]
│   │   │   ├── Controller.php        # Base controller class
│   │   │   ├── RegisterController.php        # Registration ('unverified'), Login & Logout
│   │   │   ├── PasswordResetController.php   # Forgot Password & Reset Password via Mailtrap
│   │   │   ├── ProfileController.php         # User-specific settings, password & dashboard
│   │   │   ├── AdminController.php           # Admin Control Panel (role:admin)
│   │   │   ├── UserController.php            # Web User CRUD
│   │   │   ├── ApiUserController.php         # REST API User CRUD
│   │   │   ├── AnnouncementController.php    # Web Announcement CRUD
│   │   │   ├── ApiAnnouncementController.php # REST API Announcement CRUD
│   │   │   ├── JobPostingController.php      # Web Job Posting CRUD + filters
│   │   │   ├── ApiJobPostingController.php   # REST API Job Posting (direct + nested)
│   │   │   ├── ApplicationController.php     # Web Application CRUD + status update
│   │   │   └── ApiApplicationController.php  # REST API Application (direct + nested)
│   │   ├── Middleware/               # [Middleware Layer]
│   │   │   ├── AuthMiddleware.php            # Session Auth & 6-tier RBAC ('auth.portal', 'role')
│   │   │   ├── LoggerMiddleware.php          # Real-time terminal request logger
│   │   │   ├── Guardian404Middleware.php     # 404 Guardian (reasons, error logging, web redirect)
│   │   │   ├── Guardian5xxMiddleware.php     # 5xx Guardian (error logging, stack trace protection)
│   │   │   └── ErrorLogWriter.php            # Dedicated error record writer to logs/error.logs
│   │   └── SwaggerSpec.php           # Centralized OpenAPI 3.0 specification definition
│   ├── Models/                       # [MVC: Model Layer] Eloquent domain entities
│   │   ├── User.php                  # Authenticatable User model, RBAC & dynamic nav helpers
│   │   ├── Announcement.php          # Announcement model with category, priority & pinning
│   │   ├── JobPosting.php            # Job Posting model with validation & relationships
│   │   ├── Application.php           # Application model with candidate review statuses
│   │   └── Event.php                 # Event model & attendance tracking
│   ├── Services/                     # [Service Layer] Internal domain & business logic services
│   │   ├── MailService.php           # Domain mail orchestrator (welcome, password reset, role & job notices)
│   │   └── ImageService.php          # Domain media orchestrator (user avatars, logos, banners)
│   ├── OutServices/                  # [OutServices Layer] External provider adapters
│   │   ├── MailtrapMailService.php   # Mailtrap REST API adapter (Live & Sandbox email dispatch)
│   │   ├── CloudinaryImageService.php # Cloudinary Upload & Destroy API adapter (signed SHA-1, f_auto/q_auto)
│   │   ├── AbstractEmailIntelligenceService.php # Abstract Email Reputation v1 adapter (deliverability & disposable check)
│   │   ├── EmailIntelligenceResult.php          # Immutable typed DTO for Abstract Email Intelligence
│   │   └── GeoapifyLocationService   # Geoapify adapter (event venue geocoding & interactive map visualization)
│   └── Providers/                    # Service providers bootstrapping core components
│
├── bootstrap/                        # Framework startup and bootstrapping
│   ├── app.php                       # [Middleware Pipeline] Global middleware, RBAC aliases & exceptions
│   └── cache/                        # Cached package and service provider manifests
│
├── config/                           # Application configuration files
│   ├── app.php                       # Application name, timezone, locale, and encryption key
│   ├── cache.php                     # Cache store definitions
│   ├── database.php                  # Database connection settings (MySQL, SQLite, Redis)
│   ├── mail.php                      # Mailer transport settings (Mailtrap SMTP / log fallback)
│   ├── services.php                  # OutServices credentials (Mailtrap, Cloudinary, Abstract API & Geoapify)
│   └── view.php                      # Blade compiled views path settings
│
├── database/                         # Relational schema migrations, factories & seeders
│   ├── migrations/                   # MySQL 8.0 table schemas (users, jobs, applications, events...)
│   └── factories/                    # Deterministic test data factories
│
├── docker/                           # Containerization & infrastructure configuration
│   ├── nginx/
│   │   └── default.conf              # Nginx web server configuration and reverse proxy
│   └── php/
│       └── Dockerfile                # Custom PHP 8.2-FPM container image definition
│
├── logs/                             # Dedicated persistent error logging directory
│   ├── .gitkeep                      # Git directory tracker
│   └── error.logs                    # Real-time persisted error log records (4xx, 5xx, reasons)
│
├── public/                           # Web server document root (publicly exposed)
│   ├── images/iu-logo.svg            # Official Istanbul University vector emblem
│   └── index.php                     # [Front Controller] Initial entry point for all requests
│
├── resources/                        # Presentation layer assets and templates
│   └── views/                        # [MVC: View Layer] Blade HTML templates
│       ├── layouts/app.blade.php     # Master layout with role-based dynamic navigation
│       ├── about.blade.php           # Institutional About & History page
│       ├── swagger.blade.php         # Interactive Swagger UI dashboard
│       ├── welcome.blade.php         # Main application landing page
│       ├── auth/                     # Authentication views (register.blade.php, login.blade.php)
│       ├── profile/                  # User-specific pages (settings.blade.php, dashboard.blade.php)
│       ├── admin/                    # Admin Control Panel (dashboard.blade.php)
│       ├── users/                    # User directory & CRUD views (index, create, show, edit)
│       ├── announcements/            # Announcement views (index, create, show, edit)
│       ├── job_postings/             # Job Posting views (index, create, show, edit)
│       ├── applications/             # Application views (index, create, show)
│       └── errors/                   # Custom error views (403.blade.php, 404.blade.php)
│
├── routes/                           # [Route Layer] Application route definitions
│   ├── api.php                       # RESTful API endpoints (direct & nested routes)
│   ├── console.php                   # Artisan CLI command routes
│   └── web.php                       # Web routes, auth/profile/admin groups & 404 fallback
│
├── storage/                          # Generated files, logs, and framework cache
│   ├── framework/                    # Compiled Blade templates, cache stores, and sessions
│   └── logs/                         # Runtime log files (laravel.log)
│
├── .env / .env.example               # Environment & SMTP mail configuration
├── .gitignore                        # Git version control ignore rules
├── artisan                           # Laravel Artisan CLI executable
├── brand.md                          # Istanbul University brand identity guidelines
├── composer.json / composer.lock     # PHP dependencies and autoloading
├── ddd.md                            # Data Design Documentation (ERD, RBAC & Data Dictionary)
├── DESIGN.md                         # UI/UX Design System & tokens
├── docker-compose.yml                # Multi-container orchestration (App, Nginx, MySQL, Redis)
└── README.md                         # Project documentation and developer reference
```

---

## 🛡️ Middleware Architecture, Error Guardians & Logging

The platform features an enterprise-grade global middleware pipeline that monitors all traffic, guards against unhandled exceptions, and persists error telemetry.

```mermaid
flowchart LR
    Request["Incoming HTTP Request"] --> Logger["1. LoggerMiddleware\n(Live Terminal Log)"]
    Logger --> Guardian5xx["2. Guardian5xxMiddleware\n(5xx Guardian)"]
    Guardian5xx --> Guardian404["3. Guardian404Middleware\n(404 Guardian)"]
    Guardian404 --> Controller["Controller / Route Handler"]
    
    Controller -->|404 Not Found| Guardian404
    Controller -->|5xx Server Error| Guardian5xx
    
    Guardian404 -->|Log Error| ErrorWriter["ErrorLogWriter\n(logs/error.logs)"]
    Guardian5xx -->|Log Error| ErrorWriter
    Logger -->|Unhandled 4xx/5xx| ErrorWriter

    Guardian404 -->|Web Request| Redirect404["Redirect 302 -> /404\n(Generic 404 Blade Page)"]
    Guardian404 -->|API Request| Json404["JSON 404\n({ status: 404, reason: ... })"]
    
    Redirect404 --> Countdown["5-Second Auto-Redirect\n-> Homepage (/)"]
```

### 1. Logger Middleware (`LoggerMiddleware.php`)
- Prepended globally to intercept every incoming request.
- Streams real-time, ANSI-colorized operational metrics directly to the console terminal:
  ```text
  [2026-11-11 10:45:00] GET    /api/users        200 OK  application/json  15ms
  [2026-11-11 10:45:05] POST   /job-postings     302 FND text/html         28ms
  [2026-11-11 10:45:10] GET    /api/users/99999  404 NF  application/json  12ms
  ```

### 2. 404 Guardian Middleware (`Guardian404Middleware.php`)
- Intercepts all `NotFoundHttpException`, `ModelNotFoundException`, and `404` status codes.
- Resolves a contextual, human-readable **reason** for why the request failed.
- **Dual-Mode Response:**
  - **API / JSON Requests (`/api/*` or `Accept: application/json`):** Returns clean JSON payload `{ "success": false, "status": 404, "error": "Not Found", "reason": "...", "path": "...", "guardian": "404 Guardian Active" }`.
  - **Web Browser Requests:** Redirects (302) to `/404` with the reason and attempted path in query/session.
- All 404 occurrences are persistently recorded in `logs/error.logs`.

### 3. 5xx Guardian Middleware (`Guardian5xxMiddleware.php`)
- Intercepts uncaught exceptions and `500..599` HTTP status errors.
- Resolves root causes (e.g., database timeout, query error, null reference) and outputs an informative explanation while preventing stack trace leaks in production.
- Logs exception class, message, and file/line source to `logs/error.logs`.

### 4. Persistent Error Telemetry (`logs/error.logs`)
- Dedicated file-based persistence for all 4xx/5xx errors located in `logs/error.logs`.
- Built-in deduplication ensures an error intercepted by both middleware and exception handler is recorded only once per request.
- **Log Format Example:**
  ```text
  [2026-11-11 08:08:26] [404_NOT_FOUND 404] GET /api/gecersiz-api-sayfa (IP: 172.19.0.1)
    Reason : The API endpoint 'GET /api/gecersiz-api-sayfa' does not exist. Please check /api/swagger for valid endpoints.
  --------------------------------------------------------------------------------
  [2026-11-11 07:50:03] [5XX_SERVER_ERROR 500] GET /api/test-500 (IP: 172.19.0.1)
    Reason : Database query timed out during transaction execution.
    Source : /var/www/routes/api.php:138
    Class  : RuntimeException
  --------------------------------------------------------------------------------
  ```

### 5. Generic 404 Error Page (`resources/views/errors/404.blade.php`)
- **Theme Matching:** Styled in dark slate aesthetic consistent with the Alumni ATS design system.
- **Error Inspector:** Displays the exact invalid path, HTTP method, and reason.
- **Auto-Redirect Countdown:** 5-second countdown with an animated progress bar that automatically returns the user to the homepage (`/`).
- **User Control:** "⏸️ Durdur / ▶️ Devam Et" button allows pausing the redirect to examine details.
- **Direct Navigation:** Quick links to Home, Job Postings, Announcements, Users, and Swagger API.


---

## Authentication, User Roles & Authorization (RBAC)

The application implements session-based authentication alongside a **6-tier Role-Based Access Control (RBAC)** architecture that governs route access, dynamic navigation, user-specific workspaces, and administrative oversight.

### 1. User Roles & Permissions Overview

| Role | Status | Key Capabilities & Restrictions |
| :--- | :---: | :--- |
| **`guests`** | Unauthenticated | Read-only access to public pages (`/`, `/job-postings`, `/announcements`, `/about`), plus `/register` and `/login`. |
| **`unverified`** | Authenticated (Pending Verification) | Default role automatically assigned to all first-time users registering via `/register`. Can view public listings and manage their own profile/password (`/profile/settings`), but **blocked (`403`)** from applying to jobs, publishing listings, or creating events until verified. |
| **`student`** | Verified | Can **apply to jobs and internships** (`/applications`), track personal applications, browse the directory, and manage profile settings. |
| **`alumni`** | Verified | Can **apply to jobs**, **publish and manage job postings** (`/job-postings/create`), review applicants, and browse the directory. |
| **`academics`** | Verified | Can **create and manage campus events and academic announcements** (`/announcements/create`) and browse the directory. |
| **`admin`** | Verified (Elevated) | Full access to the **Admin Control Panel** (`/admin`), user role management/verification (`PATCH /admin/users/{id}/role`), application/announcement/job moderation, and event creation. |

### 2. Auth, Profile & Admin Endpoints

| Endpoint | Method | Middleware | Controller / Purpose |
| :--- | :---: | :--- | :--- |
| `/register` | `GET`, `POST` | Public | First-time user registration (`RegisterController`). Hashes passwords via Bcrypt and strictly forces `role = 'unverified'`. |
| `/api/register` | `POST` | Public (JSON) | JSON registration endpoint returning `201 Created` with `assigned_role: "unverified"` and `verification_status: "pending"`. |
| `/login` | `GET`, `POST` | Public | Session authentication (`RegisterController@login`). Redirects `admin` users to `/admin` and other roles to their profile. |
| `/logout` | `POST` | `auth.portal` | Terminates and invalidates the active user session. |
| `/profile/settings` | `GET`, `PUT` | `auth.portal` | User-specific profile settings (`ProfileController`). Users can update their own info without self-escalating their role. |
| `/profile/password` | `PATCH` | `auth.portal` | Secure password update verifying current password via `Hash::check`. |
| `/profile/dashboard` | `GET` | `auth.portal` | Personal activity dashboard showing the signed-in user's applications, published jobs, and event registrations. |
| `/admin` | `GET` | `role:admin` | Centralized Admin Control Panel (`AdminController`) for KPIs, user/role updates, application statuses, and announcement/job moderation. |

### 3. Auth Middleware (`app/Http/Middleware/AuthMiddleware.php`)
Registered in `bootstrap/app.php` under the aliases **`auth.portal`** and **`role`**:
- **Unauthenticated (`guests`):** Redirects web requests to `/login` with a flash warning; returns `401 Unauthorized` JSON (`UNAUTHENTICATED`) for API requests.
- **Unverified (`unverified`) & Unauthorized Roles:** Renders the dedicated institutional **`403` explanation view** (`resources/views/errors/403.blade.php`) clearly displaying the user's current role, the required role(s), and why the action is restricted (never throwing a `500` error); returns structured `403 Forbidden` JSON (`ACCOUNT_UNVERIFIED` / `FORBIDDEN_ROLE`) for API requests.
- **Route Enforcement Examples:**
  ```php
  Route::post('/applications', [ApplicationController::class, 'store'])->middleware('role:student,alumni,admin');
  Route::post('/job-postings', [JobPostingController::class, 'store'])->middleware('role:alumni,admin');
  Route::post('/announcements', [AnnouncementController::class, 'store'])->middleware('role:academics,admin');
  Route::prefix('admin')->middleware('role:admin')->group(...);
  ```

### 4. Dynamic Role-Based Navigation
The floating navbar (`resources/views/layouts/app.blade.php`) dynamically adapts menu items and primary CTA buttons via `User::navigationItems()` and `User::primaryNavAction()` so each role only sees relevant links (e.g., `Admin Paneli` for `admin`, `Başvurularım` & `Başvuru Yap` for `student`, `İlan Yayınla` for `alumni`, `Duyuru Yayınla` for `academics`, and `Giriş Yap` / `Kayıt Ol` for `guests`).

> For the complete RBAC matrix, database schema, and policy specifications, see [**`ddd.md` — Section 4: User Roles & Authorization Architecture**](ddd.md#4-user-roles-and-authorization-architecture-rbac).


---

## 📊 Data Design & Schema Documentation (DDD)

For complete details regarding the system's data architecture, entity fields, cache, and database persistence strategies, refer to the dedicated data design documentation:

👉 [**Data Design Documentation (`ddd.md`)**](ddd.md)

### 📌 What Does `ddd.md` Include?
- **Entity-Relationship Diagram (ERD):** A Mermaid diagram visualizing relationships between `User`, `Announcement`, `JobPosting`, `Application`, `Event`, and `Mentorship`.
- **Comprehensive Data Dictionary:** Detailed PHP data types, target MySQL schema types, constraints, and sample values for all model attributes.
- **Two-Tier Persistence Strategy:** Current Cache/In-memory infrastructure (`alumni_users`, `alumni_announcements`) alongside the target MySQL 8.0 & Eloquent ORM migration roadmap.
- **Data Integrity & Security:** CSRF exemptions, type casting, skills string-to-array parsing, and payload isolation.


---

## 🎨 Brand Identity & Web Design System (Istanbul University Guidelines)

The visual design language, user experience (UX) principles, and web identity of the Alumni Tracking System are built upon the prestigious heritage of **Istanbul University** (est. 1453), optimized for high accessibility and screen readability (WCAG 2.1 AA/AAA):

👉 [**Brand Identity & Web Design System Guidelines (`brand.md`)**](brand.md)

### 📌 What Does `brand.md` Include?
- **Name and Promise:** Official naming, digital abbreviations, and institutional mission ("1453'ten Geleceğe Kesintisiz Bağlantı").
- **Color Palette & Accessibility:** Istanbul University Crimson Burgundy (`#8A1538`), Deep Heritage Navy (`#0B1B3D`), University Gold (`#D4AF37`), alongside high-contrast functional and neutral surface tones.
- **Type & Typography:** Humanist sans-serif standards (`Plus Jakarta Sans` / `Inter`), academic display accents, and hierarchical scale.
- **Shape & Component Geometry:** 8-point spacing grid, corner radius hierarchy, and modern glassmorphic depth.
- **Voice & Tone:** Institutional, supportive, inclusive, and actionable copywriting rules (Do's and Don'ts).
- **Mark & Emblem:** Historical Beyazıt Gate symbolism, emblem clear-space constraints, and misuse guidelines.


---

## 🏛️ UI/UX Design System & Refero Benchmarks (`DESIGN.md`)

For the comprehensive design token architecture, component specifications, and concrete guidelines synthesized from top-tier digital products ([Craft Docs](https://styles.refero.design/style/9f228e72-997a-4410-9190-68359028e3d0), [Superr](https://styles.refero.design/style/cfd0fec1-f25a-4b9b-9bd0-d5b66960f2f2), and [Officevibe](https://styles.refero.design/style/ced1c98f-d489-48f7-a01f-1fa59a07b706)):

👉 [**UI/UX Design System Specification (`DESIGN.md`)**](DESIGN.md)

### 📌 What Does `DESIGN.md` Include?
- **Refero Benchmark Synthesis:** Tactile warm canvas, literary editorial serif with italic voice cuts, multi-stage diffuse shadows, and full pill button ergonomics.
- **Design Tokens:** Exact CSS custom properties for surfaces, borders, typography scale, multi-layered shadows, and radii.
- **Component Specs:** Floating glass navigation, editorial hero treatment, interactive pill buttons, and elevated card patterns.
- **Strict Guidelines (Do's & Don'ts):** Actionable typography rules, color discipline (single chromatic punctuation per view), and spacing standards.
- **Implementation Presets:** Ready-to-use raw CSS and `tailwind.config.js` presets.


---

## Getting Started with Docker

### Prerequisites
- [Docker](https://www.docker.com/) (version 20.10 or later)
- [Docker Compose](https://docs.docker.com/compose/)

### 1. Clone the Repository
```bash
git clone https://github.com/DilaraMUMCU/alumni.git
cd alumni
```

### 2. Start the Containers
```bash
docker compose up -d --build
```


## API Documentation (Swagger)

Once the application is running (or directly on the live deployment), you can access the interactive API documentation via your browser:

- **Swagger UI (Live):** [https://alumni-v6k3.onrender.com/api/swagger](https://alumni-v6k3.onrender.com/api/swagger)
- **Raw OpenAPI JSON (Live):** [https://alumni-v6k3.onrender.com/api/swagger.json](https://alumni-v6k3.onrender.com/api/swagger.json)
- **Swagger UI (Local):** [http://localhost:8000/api/swagger](http://localhost:8000/api/swagger)
- **Raw OpenAPI JSON (Local):** [http://localhost:8000/api/swagger.json](http://localhost:8000/api/swagger.json)
