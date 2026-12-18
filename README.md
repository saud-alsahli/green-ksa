<div align="center">

<img src="assets/img/logo.svg" alt="Green KSA logo" width="96">

# Green KSA

**A sustainability web platform for Saudi Vision 2030: green initiatives, an environmental awareness survey, community feedback and two built-in AI features, a TF-IDF chatbot and a recommendation engine.**

[![CI](https://github.com/sauddd717/green-ksa/actions/workflows/ci.yml/badge.svg)](https://github.com/sauddd717/green-ksa/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-11-003545?logo=mariadb&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![Docker](https://img.shields.io/badge/Docker_Compose-ready-2496ED?logo=docker&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

![Green KSA home page](docs/screenshots/home.png)

</div>

## Introduction

Green KSA is a full-stack web application that raises environmental awareness among university students
and connects them with the national programmes behind **Saudi Vision 2030**. It was built for the
*IS337 – App Development* course at Imam Mohammad Ibn Saud Islamic University (IMSIU).

Visitors can browse 13 national green initiatives grouped by Vision 2030 pillar. Registered users take an
environmental awareness survey, rate the platform and read everyone's feedback. The **AI Assistant** page
has two features written from scratch in plain PHP with no external AI service:

- **Najm**, a chatbot that answers questions using **TF-IDF vectors and cosine similarity** over a 22-entry knowledge base
- A **content-based recommendation engine** that matches initiatives to each user's interests and survey answers

The project uses no framework: PHP 8 with PDO on the server, vanilla JavaScript in the browser, and
MySQL/MariaDB for storage. The whole stack starts with `docker compose up -d --build`.

## Features

**Green initiatives**
- 13 national programmes (Saudi Green Initiative, Green Riyadh, NREP, Red Sea Global and more), stored in the database
- Instant client-side filtering by Vision 2030 pillar
- Key national targets on the home page, with an animated counter

**Accounts and authentication**
- Registration with full validation **in both JavaScript and PHP**: name, username, e-mail, date of birth, gender, academic level, college, city and environmental interests
- Live username availability check through an AJAX endpoint
- Password rules (8+ characters, one number, one uppercase letter) and a CAPTCHA that changes on every page load
- Login with clear messages for an unknown user and for a wrong password

**Environmental awareness survey**
- Topics, sustainable practices, recycling habits, awareness level and a 1–5 star rating with a comment
- Login-protected; answers are stored in `survey_responses` and `feedback`
- Personal recommendations shown right after the survey is submitted

**Community feedback**
- Every rating and comment from every user, newest first
- Average rating, rating distribution bars and filtering by star count

**AI assistant**
- **Najm chatbot**: tokenisation, stop-word removal, light stemming, TF-IDF weighting and cosine similarity, with a confidence threshold and a graceful fallback answer. Every exchange is logged in `chat_messages`
- **Recommendation engine**: registered interests are weighted ×2 and the latest survey choices ×1. Each initiative gets a percentage match and a "Because you like…" explanation

**About us**
- A developer CV slideshow with arrow, dot and keyboard navigation and autoplay

**Security**
- Passwords stored with `password_hash()` / `password_verify()`, and the session ID regenerated on login
- PDO prepared statements everywhere (no string-built SQL) and real server-side prepares
- CSRF tokens on every form and on the chatbot API
- All output escaped with `htmlspecialchars()`
- `HttpOnly` + `SameSite=Lax` session cookies
- Database credentials read from environment variables, never committed

## Screenshots

| Home | Green initiatives |
| --- | --- |
| ![Home](docs/screenshots/home.png) | ![Green initiatives](docs/screenshots/initiatives.png) |
| **AI assistant: Najm chatbot and recommendations** | **Feedback & ratings** |
| ![AI assistant](docs/screenshots/assistant.png) | ![Feedback](docs/screenshots/feedback.png) |
| **Survey result with personal recommendations** | **Registration** |
| ![Survey result](docs/screenshots/survey-result.png) | ![Register](docs/screenshots/register.png) |
| **About us: developer slideshow** | |
| ![About us](docs/screenshots/about.png) | |

All screenshots are of the running application. The feedback entries come from demo accounts created locally.

## Technology stack

| Layer | Technologies |
| --- | --- |
| Backend | PHP 8.3 (no framework), PDO, sessions |
| Database | MySQL 8 / MariaDB 11 (InnoDB, utf8mb4, foreign keys, check constraints) |
| Frontend | HTML5, CSS3 (custom, responsive), vanilla JavaScript (ES6), Fetch API |
| AI | TF-IDF + cosine similarity retrieval chatbot, content-based filtering, both in pure PHP |
| Infrastructure | Docker (`php:8.3-apache`), Docker Compose, MariaDB with automatic schema import |
| CI | GitHub Actions: PHP lint on every file and an end-to-end Docker smoke test |

## Architecture

```mermaid
flowchart LR
    user([Browser])

    subgraph web["web · PHP 8.3 + Apache"]
        direction TB
        pages["Pages<br/>index · green · about · register<br/>login · survey · feedback · assistant"]
        api["JSON API<br/>api/chat.php · api/check_username.php"]
        fn["includes/functions.php<br/>auth · CSRF · validation"]
        ai["AI module<br/>TF-IDF chatbot · recommender"]
        pages --> fn
        api --> fn
        fn --> ai
    end

    db[("MariaDB / MySQL<br/>green_ksa")]

    user -->|"HTML pages"| pages
    user -->|"fetch() JSON"| api
    fn -->|"PDO prepared statements"| db
    ai -->|"knowledge_base · initiatives"| db
```

### Database schema

```mermaid
erDiagram
    users ||--o{ user_interests : has
    interests ||--o{ user_interests : "chosen in"
    users ||--o{ survey_responses : submits
    users ||--o{ feedback : writes
    survey_responses |o--o| feedback : "rated in"
    users |o--o{ chat_messages : sends

    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password_hash
    }
    interests {
        tinyint id PK
        varchar name UK
    }
    survey_responses {
        int id PK
        int user_id FK
        varchar topics
        varchar practices
    }
    feedback {
        int id PK
        int user_id FK
        tinyint rating
        text comment
    }
    initiatives {
        int id PK
        varchar title
        varchar vision_pillar
        varchar keywords
    }
    knowledge_base {
        int id PK
        varchar topic
        text answer
        varchar keywords
    }
    chat_messages {
        int id PK
        int user_id FK
        text user_message
        decimal confidence
    }
```

**How Najm answers a question.** The message is lower-cased, tokenised, stripped of stop words and lightly
stemmed. Every knowledge-base entry (topic, question and keywords, with the keywords counted twice) becomes a
TF-IDF vector using `(1 + log tf) × (log((N+1)/(df+1)) + 1)`. The entry with the highest cosine similarity wins
if its score is at least 0.12. Otherwise Najm suggests topics it knows about. Greetings, thanks and help
requests are handled before retrieval.

## Project structure

```text
green-ksa/
├── index.php              Home: hero, national targets, Vision 2030 pillars
├── green.php              Green initiatives with pillar filter
├── about.php              Developer CV slideshow
├── register.php           Registration (JS + PHP validation, CAPTCHA)
├── login.php / logout.php Authentication
├── survey.php             Awareness survey + rating (login required)
├── feedback.php           Community ratings and comments
├── assistant.php          Najm chatbot + recommendations
├── api/
│   ├── chat.php           Chatbot JSON endpoint (CSRF protected)
│   └── check_username.php Live username availability
├── includes/
│   ├── config.php         Settings from environment variables
│   ├── db.php             Shared PDO connection + secure session
│   ├── functions.php      Helpers, CSRF, validation, AI features
│   ├── developers.php     About-us CV data
│   ├── header.php / footer.php
├── assets/                css/, js/ (validation, chat, slideshow, survey), img/
├── database/green_ksa.sql Schema + seed data (initiatives, knowledge base)
├── docs/screenshots/
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

## Quick start with Docker

Requirements: Docker Engine 24+ with Compose v2.

```bash
git clone https://github.com/sauddd717/green-ksa.git
cd green-ksa

# Optional: change the port and database passwords
cp .env.example .env

docker compose up -d --build --wait
```

Open **http://localhost:8080**. The database schema and seed data are imported automatically the first
time MariaDB starts. Stop the stack with `docker compose down`, and add `-v` to also delete the database volume.

## Running with XAMPP / WAMP / MAMP

1. Start **Apache** and **MySQL** from the control panel.
2. Copy the `green-ksa` folder into `htdocs` (for example `C:\xampp\htdocs\`).
3. Open http://localhost/phpmyadmin → **Import** → choose `database/green_ksa.sql` → **Go**.
4. Open http://localhost/green-ksa/.

Or use PHP's built-in server while MySQL is running and the SQL file is imported:

```bash
php -S localhost:8000
```

### Configuration

Database settings are read from environment variables. The defaults match a fresh XAMPP install.

| Variable | Default | Description |
| --- | --- | --- |
| `GREEN_DB_HOST` | `127.0.0.1` | Database host |
| `GREEN_DB_PORT` | `3306` | Database port |
| `GREEN_DB_NAME` | `green_ksa` | Database name |
| `GREEN_DB_USER` | `root` | Database user |
| `GREEN_DB_PASS` | *(empty)* | Database password |

## Demo walkthrough

1. **Register**: every field is validated in the browser and again on the server, then saved to `users` and `user_interests`.
2. **Sign in** with an unknown username → *"please register first"*. Sign in with a real account → welcome message and the survey.
3. **Submit the survey** → answers go to `survey_responses`, the rating and comment to `feedback`, and recommendations appear.
4. **Feedback** shows everyone's ratings with the average and distribution.
5. **AI Assistant** → chat with Najm and see personal recommendations.
6. **About Us** → the developers' CV slideshow.

## API

| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/api/chat.php` | Body `{ "message": "...", "csrf": "..." }` → `{ "reply", "topic", "confidence" }` |
| `GET` | `/api/check_username.php?u=name` | `{ "available": true \| false }` |

```bash
curl -s "http://localhost:8080/api/check_username.php?u=demo_user"
# {"available":false}
```

## Future improvements

- Arabic interface with full RTL support
- Password reset by e-mail and account settings page
- Admin dashboard to manage initiatives, the knowledge base and survey analytics
- Charts of survey results over time
- Larger chatbot knowledge base, and an optional LLM fallback for questions it cannot match
- Automated PHPUnit tests for validation and the AI functions

## Team

| Developer | Role |
| --- | --- |
| **Saud Fahad Alsahli** | Information Systems student & web developer |
| **Bander Almutairi** | Information Systems student & web developer |

College of Computer and Information Sciences, Imam Mohammad Ibn Saud Islamic University, Riyadh.

## License

Released under the [MIT License](LICENSE).
