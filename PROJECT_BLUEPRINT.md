# One School Gateway — Project Blueprint & Environment Setup

**Project:** One School Gateway (configurable — change in `config.php` and it changes everywhere)  
**Stack:** Vanilla PHP (no Laravel), MySQL via WampServer 64-bit, Flutter (Android + iOS, Phase 2)  
**AI Coder:** OpenCode + OpenRouter free model (Ollama optional, not required)  
**Payment scope (MVP):** Bangladeshi gateways only — SSLCommerz first, bKash/Nagad/Rocket as modular add-ons later  
**Location:** `d:\works_of_projects\school_app\`

---

## 1. Confirmed Environment Decisions

| Item | Decision | Status |
|------|----------|--------|
| Local server | WampServer 64-bit (Windows 11 64-bit) | Not installed yet — see §4 |
| PHP | Bundled inside WampServer (do NOT install PHP separately) | Pending |
| Database | MySQL / MariaDB via WampServer | Pending |
| AI coder | OpenCode CLI + OpenRouter free model | OpenCode installed; OpenRouter API key needed |
| Local LLM (Ollama) | **Not required.** Qwen 3.5 4B via Ollama is optional/backup only | Already installed |
| Mobile (Phase 2) | Flutter (single codebase → Android + iOS) | Pending |
| Version control | Git | Already installed |
| Code editor | VS Code | Already installed |
| Project folder | `d:\works_of_projects\school_app\` (empty) | Ready |

**Do not install PHP, Composer, or MySQL separately.** WampServer installs Apache + PHP + MySQL/phpMyAdmin in one wizard. Installing PHP separately will conflict with WampServer.

---

## 2. Do You Need Ollama?

**No.** Here is why:

- Ollama runs models **locally** (your Qwen 3.5 4B is ~3.3 GB). It is good for privacy and offline use, but a 4B model is small for writing full-stack PHP architecture, SQL, and Flutter code. It will hallucinate more and be slower at reasoning.
- OpenRouter gives you **free cloud models** that are much better at coding (e.g., Gemma 4 31B, Nemotron, GLM 5.3). OpenCode connects to OpenRouter via API key.
- **Recommendation:** Use OpenCode + OpenRouter free model as your daily driver. Keep Ollama/Qwen 3.5 4B only if you want to experiment offline or if you run out of OpenRouter free-tier quota.

You do **not** need to uninstall Ollama. Just don't rely on it for building this project.

---

## 3. Recommended Free OpenRouter Models for PHP Development

Fetched live from OpenRouter API (479 total models, 27 free). Best picks for coding:

| Model ID | Context | Notes |
|----------|---------|-------|
| `openrouter/free` | 200k | Auto-routes to the best available free model. Good default. |
| `google/gemma-4-31b-it:free` | 262k | Strong instruction-following, good for PHP architecture. |
| `google/gemma-4-26b-a4b-it:free` | 262k | Slightly smaller Gemma 4 variant. |
| `z-ai/glm-5.3:free` | 1,048,576 (1M) | Huge context. Best for reading entire large PHP files + DB schema at once. |
| `nvidia/nemotron-3.5-lightning:free` | 1,000,000 | Fast, long context. Good for generating boilerplate modules. |
| `nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free` | 256k | Reasoning-heavy; useful for debugging logic errors in fees/payments. |
| `prime-intellect/intellect-4:free` | 1,048,576 | Very large context; good for full project context. |
| `recursive/flint-v1.1:free` | 262k | Coding-focused free model. |

**Suggested setup in OpenCode:**
- Default model: `openrouter/free` (or `google/gemma-4-31b-it:free`)
- For large-file context (reading all modules + config): `z-ai/glm-5.3:free`

Free models on OpenRouter use the `:free` suffix in their IDs. Rate limits exist (requests per minute/day); they are usually generous enough for a solo developer building an MVP. You need an OpenRouter account + API key; no payment method is required strictly for free models, but adding ~$5–$10 credit raises daily limits.

---

## 4. Installation Order (Step-by-Step)

### Step 0 — Prerequisites (already installed)
- Windows 11 Pro 64-bit ✅
- Git 2.56 ✅
- Node.js 20.18.1 + npm ✅ (needed for OpenCode CLI install)
- VS Code ✅
- Ollama 0.40.24 with Qwen 3.5 4B ✅ (optional)

### Step 1 — OpenCode CLI (Windows)
OpenCode official docs say Windows package managers (winget/Scoop) are **not supported**. Download the standalone Windows x64 binary:

1. Go to https://opencode.ai/docs/ → Install → "Windows: x64" standalone binary.
2. Or via npm (works on Windows): `npm install -g @opencode/cli`
3. Verify: `opencode --version`
4. First run: `opencode auth login` (or set `OPENROUTER_API_KEY` env var)
5. Connect provider: inside OpenCode TUI run `/connect` → choose OpenRouter → paste API key.
6. Select model: `/models` → pick `openrouter/free` or `google/gemma-4-31b-it:free`.

### Step 2 — OpenRouter Account
1. Create account at https://openrouter.ai/
2. Go to Settings → API Keys → Create key.
3. Set environment variable (PowerShell, one-time per session):  
   `$env:OPENROUTER_API_KEY="sk-or-..."`  
   Or permanently: System Properties → Environment Variables → User variables → `OPENROUTER_API_KEY`.

### Step 3 — WampServer 64-bit (The one-click local server)
1. Download **WampServer 64-bit** (x64) from https://www.wampserver.com/ (English version).
2. **Before installing WampServer**, install all required Visual C++ Redistributables (VC++ packages) that WampServer lists on its download page. This is mandatory on Windows 11.
3. Run the installer as Administrator. Default install: `C:\wamp64`.
4. During wizard: choose default browser, keep Apache port 80 (or change if Skype/IIS uses it), set MySQL root password (remember it — default root has no password unless you set one).
5. Finish. Click the WampServer icon (system tray) → **Put Online** (for local LAN access) or keep **Offline** (localhost only). For MVP, keep **Offline**.
6. Verify: open `http://localhost/` in browser → should show WampServer homepage. Click phpMyAdmin to confirm MySQL works.

> **Important:** Put your project inside `C:\wamp64\www\one-school-gateway\` OR create a virtual host pointing to `d:\works_of_projects\school_app\`. Simplest for MVP: copy/work inside `C:\wamp64\www\` and symlink or just develop there. If you want to keep everything on D:, configure an Apache VirtualHost in `httpd-vhosts.conf` pointing to `d:\works_of_projects\school_app\public`.

### Step 4 — PHP inside WampServer
WampServer may ship with multiple PHP versions. Click tray icon → PHP → Version → choose PHP 8.2 or 8.3 (recommended for vanilla PHP in 2026). Enable required extensions:
- `pdo_mysql`
- `mbstring`
- `openssl`
- `curl` (for payment gateway API calls)
- `gd` (optional, for ID cards/receipts)

Restart WampServer after changing extensions.

### Step 5 — Flutter SDK (Phase 2 only — do NOT install now)
Install after MVP is working:
1. Flutter SDK for Windows: https://docs.flutter.dev/get-started/install/windows
2. Android Studio (for Android emulator + SDK) or just Android SDK command-line tools.
3. For iOS: you will need a Mac later (or use Codemagic/Ionic AppFlow for cloud iOS builds). Flutter on Windows can build Android APKs directly; iOS requires Xcode on macOS.


---

## 5. Project Architecture — Modular Vanilla PHP

### 5.1 Directory Tree (MVP)

```
d:\works_of_projects\school_app\
├── config.php                 # SINGLE source of truth (project name, DB, base URL, payment settings, app name)
├── .htaccess                  # Pretty URLs + security
├── index.php                  # Front controller (router entry)
├── public/
│   ├── index.php              # (optional duplicate for subfolder deploy)
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
├── core/
│   ├── App.php                # Bootstrap, loads config, starts session
│   ├── Database.php           # PDO singleton wrapper
│   ├── Router.php             # Simple route dispatcher (/route → controller@method)
│   ├── Controller.php         # Base controller
│   ├── Model.php              # Base model (CRUD helpers)
│   ├── View.php               # Basic template renderer (header/footer)
│   ├── Auth.php               # Role-based access control (RBAC)
│   ├── Session.php            # Session wrapper
│   ├── Request.php            # $_GET/$_POST sanitization
│   └── Response.php           # JSON / redirect / view helpers
├── modules/
│   ├── users/                 # System Admin, School Admin, Staff, Student, Parent
│   │   ├── UsersController.php
│   │   ├── User.php (model)
│   │   ├── views/
│   │   └── routes.php
│   ├── schools/               # Multi-school registry
│   │   ├── SchoolsController.php
│   │   ├── School.php
│   │   └── views/
│   ├── students/
│   │   ├── StudentsController.php
│   │   ├── Student.php
│   │   └── views/
│   ├── fees/                  # Fee structures, due dates, invoices
│   │   ├── FeesController.php
│   │   ├── Fee.php
│   │   └── views/
│   └── payments/              # MODULAR payment gateway section
│       ├── PaymentsController.php
│       ├── Payment.php (model)
│       ├── interfaces/
│       │   └── PaymentGatewayInterface.php
│       ├── gateways/
│       │   ├── SslCommerzGateway.php
│       │   ├── BkashGateway.php (Phase 2+)
│       │   └── NagadGateway.php (Phase 2+)
│       └── views/
├── languages/                 # (optional) en.php, bn.php for Bengali
├── uploads/                   # Student receipts, ID photos
└── README.md
```

### 5.2 Config-Driven Design (`config.php`)
Everything that might change lives here. Example:

```php
<?php
// config.php — Change anything here, it changes everywhere
return [
    'app' => [
        'name'      => 'One School Gateway',   // change project name here
        'short_name'=> 'OSG',
        'version'   => '1.0.0-MVP',
        'base_url'  => 'http://localhost/one-school-gateway/',
        'timezone'  => 'Asia/Dhaka',
        'locale'    => 'en', // or 'bn' for Bengali
    ],
    'db' => [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'osg_saas',
        'user'     => 'root',
        'pass'     => '',   // set your WampServer MySQL root password
        'charset'  => 'utf8mb4',
    ],
    'auth' => [
        'roles' => ['System Admin','School Admin','Staff','Student','Parent'],
        'default_role' => 'Student',
    ],
    'payment' => [
        'default_gateway' => 'sslcommerz',
        'currencies' => ['BDT'],
        'gateways' => [
            'sslcommerz' => [
                'enabled' => true,
                'store_id'    => '',   // from SSLCommerz sandbox
                'store_pass'  => '',
                'sandbox'     => true, // false for production
                'callback_url' => '{base_url}payments/callback/sslcommerz',
            ],
            'bkash' => [
                'enabled' => false, // Phase 2+
                'app_key' => '',
                'app_secret' => '',
            ],
        ],
    ],
];
```

**How config is used everywhere:**
```php
$config = require 'config.php';
echo $config['app']['name']; // "One School Gateway"
```
If you rename the project to "Bright Future School", change one line in `config.php` and every view, email header, and page title updates automatically.


---

## 6. User Roles & RBAC (MVP Start)

Roles (defined in `config.php`, enforced in `core/Auth.php`):

| Role | Can do | Cannot do |
|------|--------|-----------|
| **System Admin** | Create/manage schools, manage school admins, global config, view all payments | Nothing (super user) |
| **School Admin** | Manage their own school: students, staff, fees, payment settings, view reports | Access other schools' data |
| **Staff** | Mark attendance, add fees for assigned classes, view students | Cannot change school settings or delete payments |
| **Student** | View own fees, make payment, download receipt | Cannot modify anything |
| **Parent** | View linked children's fees, pay for children, view receipts | Cannot access staff/system admin areas |

**Auth flow:**
1. Login → validate email/password → set `$_SESSION['user']` with `id`, `role`, `school_id`.
2. Every controller method checks `Auth::hasRole(['System Admin','School Admin'])` etc.
3. Middleware in `Router.php` redirects unauthorized users to `/auth/access-denied`.

---

## 7. Payment Gateway Module — Modular Design

This is the heart of your requirement: **each gateway is a separate class**, and you choose which one to activate in `config.php`.

### 7.1 Interface (`modules/payments/interfaces/PaymentGatewayInterface.php`)
```php
interface PaymentGatewayInterface {
    public function createPayment(array $data): array;          // returns gateway request payload
    public function initiate(array $payload): array;            // redirect URL or API response
    public function verify(array $requestData): array;          // verify IPN/return
    public function successUrl(): string;
    public function failUrl(): string;
    public function cancelUrl(): string;
}
```

### 7.2 SSLCommerz Gateway (`modules/payments/gateways/SslCommerzGateway.php`)
```php
class SslCommerzGateway implements PaymentGatewayInterface {
    // Uses store_id, store_pass, sandbox from config
    // Calls https://sandbox.sslcommerz.com/gwprocess/v3/api.php
    // Supports Bangladesh: BDT, bKash/Nagad/Rocket/card via SSLCommerz
}
```

### 7.3 Payment Flow (MVP)
1. Parent/Student selects an unpaid fee → `PaymentsController@create`
2. System picks active gateway from `config.php['payment']['default_gateway']`
3. Gateway class builds request → redirect to SSLCommerz checkout
4. SSLCommerz POSTs back to `/payments/callback/sslcommerz` → `PaymentsController@callback`
5. Verify transaction → update `payments` table (status: paid/failed/pending) → generate receipt PDF → redirect to success page

### 7.4 Adding a New Gateway Later
1. Create `modules/payments/gateways/NagadGateway.php` implementing `PaymentGatewayInterface`.
2. Add `nagad` block to `config.php['payment']['gateways']`.
3. Set `'default_gateway' => 'nagad'` if desired.
4. **Zero changes to controllers or views.** That is modular design.


---

## 8. Android & iOS Strategy (Phase 2)

**Recommended: Flutter**

| Approach | Android | iOS | Codebase | Native Feel | Recommendation |
|----------|---------|-----|----------|-------------|----------------|
| **Flutter** | ✅ Yes | ✅ Yes | Single (Dart) | Excellent (own rendering engine) | **Choose this** |
| React Native | ✅ Yes | ✅ Yes | Single (JS) | Very good | Good alternative |
| Native Kotlin | ✅ Yes | ❌ No (needs Swift) | Two separate codebases | Best | Not for MVP (Android-only) |
| WebView / PWA | ✅ Yes | ✅ Yes | Single (web) | Poor (feels like a website) | Fallback only |

**Why Flutter for your PHP SaaS:**
- One Dart codebase builds APK (Android) and IPA (iOS).
- Communicates with your PHP backend via REST API (`/api/` routes) — JSON in, JSON out.
- Works offline better than PWA; can cache fee receipts.
- Easy to embed WebView for SSLCommerz payment screen inside the app if needed.
- You can start Android development on Windows; iOS builds require a Mac or cloud CI later.

**Phase 2 API plan:**
- `POST /api/auth/login`
- `GET /api/fees/student/{id}`
- `POST /api/payments/initiate`
- `POST /api/payments/callback`

---

## 9. Database Schema — MVP Core (MySQL via WampServer)

```sql
CREATE DATABASE osg_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- schools
CREATE TABLE schools (id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(255), address TEXT, phone VARCHAR(50), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

-- users
CREATE TABLE users (id INT PRIMARY KEY AUTO_INCREMENT, school_id INT, name VARCHAR(255), email VARCHAR(255) UNIQUE, password_hash VARCHAR(255), role ENUM('System Admin','School Admin','Staff','Student','Parent'), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (school_id) REFERENCES schools(id));

-- students
CREATE TABLE students (id INT PRIMARY KEY AUTO_INCREMENT, school_id INT, user_id INT, roll_no VARCHAR(50), class VARCHAR(50), section VARCHAR(20), parent_id INT, FOREIGN KEY (school_id) REFERENCES schools(id), FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (parent_id) REFERENCES users(id));

-- fees
CREATE TABLE fees (id INT PRIMARY KEY AUTO_INCREMENT, school_id INT, student_id INT, amount DECIMAL(12,2), due_date DATE, status ENUM('pending','partial','paid','waived'), description TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

-- payments
CREATE TABLE payments (id INT PRIMARY KEY AUTO_INCREMENT, fee_id INT, gateway ENUM('sslcommerz','bkash','nagad','manual'), transaction_id VARCHAR(255), amount DECIMAL(12,2), status ENUM('pending','success','failed'), paid_at TIMESTAMP NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
```

---

## 10. Immediate Next Steps Checklist

- [ ] Install Visual C++ Redistributables (required before WampServer)
- [ ] Install WampServer 64-bit → start all services → test `http://localhost/`
- [ ] Choose PHP 8.2/8.3 in WampServer; enable `pdo_mysql`, `mbstring`, `curl`, `openssl`
- [ ] Create database `osg_saas` via phpMyAdmin; run the schema above
- [ ] Install OpenCode CLI (`npm install -g @opencode/cli` or standalone binary)
- [ ] Get OpenRouter API key; set `OPENROUTER_API_KEY` env var
- [ ] Open OpenCode in `d:\works_of_projects\school_app\`; set model to `openrouter/free`
- [ ] Create `config.php` with project name "One School Gateway"
- [ ] Build `core/` (Router, Database, Auth, View) + `modules/users/` (login + roles)
- [ ] Build `modules/schools/` + `modules/students/` + `modules/fees/`
- [ ] Build `modules/payments/` with SSLCommerz gateway (sandbox mode)
- [ ] Test payment flow end-to-end on localhost
- [ ] (Phase 2) Install Flutter + Android Studio → build Student/Parent app

---

## 11. How to Work With OpenCode on This Project

1. Open terminal in `d:\works_of_projects\school_app\`
2. Run `opencode` (or `opencode --model openrouter/free`)
3. Ask it to generate files:  
   *"Create config.php with app name One School Gateway, DB config for WampServer MySQL, and roles System Admin/School Admin/Student/Parent/Staff."*
4. Ask it to scaffold modules one at a time (users → schools → students → fees → payments).
5. When ready for Flutter, open a new session in `d:\works_of_projects\school_app\mobile\` and ask OpenCode to generate the Flutter + PHP API integration.

---

**End of blueprint.**  
All decisions are saved here. When you're ready, tell me which module to start coding first (recommendation: `config.php` + `core/Auth.php` + user login), and I'll generate the actual PHP files.
