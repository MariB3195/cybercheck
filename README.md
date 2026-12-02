# CyberCheck – Free Online Cybersecurity Toolkit

CyberCheck is a free, web-based cybersecurity toolkit built with Laravel, PHP, JavaScript, and Tailwind CSS.

It provides simple tools to perform basic security checks, analyze passwords, decode JWT tokens, generate cryptographic hashes, and export security reports.

The project focuses on usability, privacy, and security awareness.

## Features

## Screenshots

### Homepage
![CyberCheck Homepage](screenshots/homepage.png)

### Password Strength Checker
![Password Checker](screenshots/password-checker.png)

### Website Security Checker
![Website Security Checker](screenshots/website-security.png)

### JWT Decoder
![JWT Decoder](screenshots/jwt-decoder.png)

### 1. Website Security Checker
- Checks HTTPS usage.
- Inspects common HTTP security headers.
- Checks cookie security attributes.
- Uses passive security checks.
- Does not perform exploits or aggressive scans.

### 2. Password Strength Checker
- Evaluates password strength.
- Checks length, uppercase and lowercase letters, numbers, and symbols.
- Provides immediate feedback.
- Password analysis is performed locally in the browser.

### 3. JWT Decoder
- Decodes JWT headers and payloads.
- Displays the token signature.
- Processes tokens locally in the browser.
- Does not verify JWT signatures.

### 4. Hash Generator
- Generates SHA-256 and SHA-512 hashes.
- Uses the Web Crypto API.
- Processes input locally in the browser.

### 5. Security Report
- Generates a summary of the available security tools.
- Exports reports in JSON format.
- Creates reports locally in the browser.

## Technologies

- **Backend:** PHP, Laravel
- **Frontend:** Blade, JavaScript, Tailwind CSS
- **Build Tool:** Vite
- **Database:** SQLite
- **Cryptography:** Web Crypto API
- **Testing:** PHPUnit / Laravel Testing

## Installation

### Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm
- Git

### 1. Clone the repository

```bash
git clone https://github.com/MariB3195/cybercheck.git
cd cybercheck
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

### 4. Configure the database

CyberCheck uses SQLite by default.

Make sure the SQLite database file configured in `.env` exists, then run:

```bash
php artisan migrate
```

### 5. Install frontend dependencies

```bash
npm install
npm run build
```

### 6. Start the development server

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Running Tests

Run the automated test suite with:

```bash
php artisan test
```

Build frontend assets with:

```bash
npm run build
```

## Privacy and Security

CyberCheck is designed with privacy in mind.

- Passwords are analyzed locally in the browser.
- JWT tokens are decoded locally and are not uploaded.
- Hash generation happens locally using the Web Crypto API.
- Security reports are generated locally.
- Website Security Checker sends the submitted URL to the CyberCheck backend, which performs the requested HTTP checks.

**Important limitations:**

- Website checks are passive and do not constitute a complete security audit.
- A decoded JWT is not necessarily valid or trustworthy. Signature verification is not performed.
- Password strength results are heuristic estimates, not guarantees of password security.
- Hash functions are not encryption.

## Project Goals

CyberCheck was created as a practical project to explore:

- Web application development with Laravel.
- Frontend development with JavaScript.
- Basic web security concepts.
- Secure HTTP requests and SSRF prevention.
- Privacy-conscious client-side processing.
- Automated testing.

## Disclaimer

CyberCheck is intended for educational purposes and basic security awareness.

Only use the Website Security Checker on websites you are authorized to assess.

The results are informational and should not be considered a substitute for a professional security assessment.

## Author

**MariB3195**

GitHub: https://github.com/MariB3195

---
## License

Copyright (c) 2026 MariB3195. All rights reserved.

This project is publicly available for viewing and educational purposes. No permission is granted to copy, modify, distribute, or use this software without prior written permission from the copyright holder.

*CyberCheck – Simple tools for better cybersecurity awareness.*
