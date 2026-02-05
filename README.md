# Laravel Quotes Package Assessment

This package is a modular solution to fetch, cache, and display quotes from `dummyjson.com`, complying with all assessment requirements.

## 🚀 Installation & Running (Docker)

The easiest way to run the project is using the provided Docker environment, which sets up a fresh Laravel installation and installs this package into it automatically.

### Prerequisites
- Docker & Docker Compose

### Steps
1. Clone the repository:
   ```bash
   git clone <repo_url>
   cd <repo_directory>
   ```

2. Start the environment:
   ```bash
   docker-compose up --build
   ```
   *This process might take a few minutes the first time as it installs dependencies, creates a Laravel project, builds frontend assets, and serves the app.*

3. Access the Application:
   - **Frontend UI**: [http://localhost:8080/quotes-ui](http://localhost:8080/quotes-ui)
   - **API Endpoint**: [http://localhost:8080/api/quotes-package/quotes](http://localhost:8080/api/quotes-package/quotes)

## 🧩 Architecture & Features

### 1. Rate Limiting Strategy
We implement a robust Rate Limiting mechanism using Laravel's `RateLimiter` facade backed by a Cache driver.
- **Config**: Limits (e.g., 5 requests per 30s) are defined in `config/quotes.php`.
- **Implementation**: Before every API request in `QuoteService`, we check `RateLimiter::tooManyAttempts`.
- **Handling**: If the limit is exceeded, a `RateLimitExceededException` is thrown immediately (no sleeping in the service).
- **Persistence**: The cache keys persist across requests, ensuring the limit is respected even if the script restarts.

### 2. Binary Search & Caching
- **Storage**: Quotes are stored in the Cache key `quotes_list` as a **flat, numerically indexed array**, sorted by ID.
- **Retrieval (`getQuote($id)`)**:
    1. Loads the full list from cache.
    2. Performs a **Binary Search** implementation (O(log n)) to find the ID.
    3. If found, returns the quote.
    4. If not found, fetches it from the API, adds it to the list, resorts the list, updates the cache, and returns the result.

### 3. Smart Batch Import
To fill the cache while respecting limits, we provide a console command:
```bash
docker-compose exec app php artisan quotes:batch-import 50
```
- Iteratively fetches batches of quotes.
- Captures `RateLimitExceededException`.
- **Waits/Sleeps** dynamically based on the exception message/window before retrying.
- Deduplicates quotes before saving to cache.

### 4. Frontend (Vue 3 + TypeScript)
- A modern SPA built with **Vue 3 (Composition API)** and **TypeScript**.
- Bundled via **Vite** into `dist/` and published to the host application's `public/vendor/quotes` directory.
- Features:
    - Glassmorphism UI design.
    - Pagination.
    - Detailed View with Back navigation.

## 🧪 Testing

The package includes Unit and Feature tests using **PestPHP**.

To run tests inside the container:
```bash
docker-compose exec app vendor/bin/pest
# Note: You might need to run this from the package directory if mapped, or setup testbench. 
# Since the container runs the app, you can run package tests via:
docker-compose exec app sh -c "cd /var/www/package && composer install && vendor/bin/pest"
```
