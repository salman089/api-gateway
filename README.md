# 🛡️ Enterprise API Gateway & Control Panel

A high-performance API management layer built with **Laravel** and **Livewire 4**. This project demonstrates an enterprise-grade approach to securing internal APIs using custom middleware, tiered rate limiting, and real-time traffic monitoring.

## 🚀 Key Features

-   **Secure Key Management:** Generate, manage, and revoke cryptographically secure API keys (`token-...`).
-   **Tiered Rate Limiting:** Assign custom "Requests Per Minute" limits to individual keys, managed via high-speed Atomic Cache increments.
-   **Real-Time Traffic Monitor:** A Livewire-powered dashboard with 2-second polling to observe API hits, blocks (429), and unauthorized attempts (401) live.
-   **Scoped Security:** Multi-tenant architecture ensuring users only see and manage their own keys and logs.
-   **Bulletproof Clipboard Logic:** Custom Alpine.js implementation for copying keys, including fallbacks for non-HTTPS environments.

## 🛠️ Tech Stack

-   **Backend:** PHP 8.3+, Laravel
-   **Frontend:** Livewire 4, Alpine.js, Tailwind CSS
-   **Authentication:** Laravel Breeze
-   **Storage/Cache:** MySQL (Logs/Keys), File/Redis (Rate Limiting)

## 📦 Installation

1.  **Clone the repository:**
    git clone [https://github.com/salman089/api-gateway.git](https://github.com/salman089/api-gateway.git)
    cd api-gateway
2.  **Install dependencies:**
    composer install
    npm install && npm run build
3.  **Environment Setup:**
    cp .env.example .env
    php artisan key:generate
4.  **Database Migration:**
    php artisan migrate
5.  **Serve the application:**
    php artisan serve

## 🧪 Testing the API

The gateway protects the `/api/v1/server-status` endpoint.

1.  **Unauthorized Attempt:**
    `GET /api/v1/server-status` (Expected: 401 Unauthorized)
2.  **Authorized Attempt:**
    Header: `X-API-KEY: your_generated_key`
    `GET /api/v1/server-status` (Expected: 200 OK)
3.  **Rate Limit Block:**
    Repeat the authorized request faster than your set limit. (Expected: 429 Too Many Requests)

## 🔒 Security Architecture
The core logic resides in `App\Http\Middleware\VerifyApiKey`. It intercepts requests to validate headers and check the **Cache** for rate-limit thresholds before the request ever reaches the controller, protecting system resources from exhaustion.
