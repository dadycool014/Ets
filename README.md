# ETS Test Booking Application

This project is a web application for booking language test sessions. It consists of a Symfony backend (API) and a Next.js frontend.

## Prerequisites

*   PHP 8.2+
*   Composer
*   Node.js & npm
*   MongoDB

## Backend Setup (Symfony)

1.  **Install Dependencies:**
    ```bash
    composer install
    ```

2.  **Configure Environment:**
    *   Copy `.env` to `.env.local` if needed.
    *   Ensure `MONGODB_URI` and `MONGODB_DB` in `.env` are correct.

3.  **Generate JWT Keys:**
    ```bash
    mkdir -p config/jwt
    openssl genpkey -out config/jwt/private.pem -aes256 -algorithm rsa -pkeyopt rsa_keygen_bits:4096
    openssl pkey -in config/jwt/private.pem -out config/jwt/public.pem -pubout
    ```
    *   You will be asked for a passphrase. Make sure to update `JWT_PASSPHRASE` in your `.env` file with this passphrase.

4.  **Start MongoDB:**
    ```bash
    docker compose up -d
    ```

5.  **Create Admin User:**
    ```bash
    php bin/console app:create-admin admin@example.com password Admin
    ```

6.  **Load Fixtures (Optional):**
    ```bash
    php bin/console doctrine:mongodb:fixtures:load
    ```

7.  **Start the Server:**
    ```bash
    symfony server:start
    # OR
    php -S localhost:8000 -t public
    ```

## Frontend Setup (Next.js)

1.  **Navigate to frontend directory:**
    ```bash
    cd frontend
    ```

2.  **Install Dependencies:**
    ```bash
    npm install
    ```

3.  **Start the Development Server:**
    ```bash
    npm run dev
    ```
    The frontend will be available at `http://localhost:3000`.

## Features

*   **Authentication:** JWT-based login and registration.
*   **Sessions:** View available test sessions (paginated).
*   **Reservations:** Book sessions, view your reservations, and cancel them.
*   **Profile:** Update your user profile (name, email).
*   **Admin:** (Backend only) CRUD operations for Sessions are protected by `ROLE_ADMIN`.

## API Endpoints

*   `POST /api/auth/register`: Register a new user.
*   `POST /api/login`: Login and get JWT token.
*   `GET /api/users/me`: Get current user info.
*   `PUT /api/users/me`: Update current user info.
*   `GET /api/sessions`: List sessions.
*   `POST /api/reservations`: Book a session.
*   `GET /api/reservations`: List user's reservations.
*   `DELETE /api/reservations/{id}`: Cancel a reservation.
