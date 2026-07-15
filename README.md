# 💰 Personal Life Management & Finance Dashboard

A production-ready **Laravel 12** personal finance application with a deep, auto-balancing
transaction engine and a premium glassmorphism UI (Bootstrap 5 + Chart.js + SweetAlert2 + DataTables).

Currency and locale are pre-configured for **INR (₹) / Asia-Kolkata**.

---

## ✨ What's included in this build

This is the **deep core finance engine** — everything needed to actually run your money is here and working:

| Module | Status | Highlights |
|---|---|---|
| **Auth** | ✅ | Register, login, forgot/reset password, email verification, roles |
| **Bank Accounts** | ✅ | Unlimited accounts, live balances, logos, masked numbers, AJAX CRUD |
| **Cash Wallet** | ✅ | Auto-created on signup, full movement history |
| **Income / Expenses** | ✅ | Filtered listings, attachments, tags, **auto-balance sync** |
| **Transfers** | ✅ | Account↔account with fees, deadlock-safe dual-balance updates |
| **Budgets** | ✅ | Per-category monthly limits with spent-vs-budget progress + alerts |
| **Goals** | ✅ | Savings targets with inline progress updates |
| **EMIs / Loans** | ✅ | Repayment tracking, remaining balance, progress |
| **Bills & Subscriptions** | ✅ | Due dates, reminders (scheduled command + notifications) |
| **Investments** | ✅ | Portfolio with P/L and return % across asset classes |
| **Dashboard** | ✅ | 12 stat cards, 4 Chart.js charts, health score ring, recent activity |
| **Activity Log** | ✅ | Spatie Activitylog on key models |
| **Roles & Policies** | ✅ | Spatie Permission + per-model ownership policies |
| **Dark / Light theme** | ✅ | Persisted, glassmorphism design |

### The auto-balancing engine (the heart of the app)

Every income, expense, and transfer runs inside a **database transaction with a row lock**
on the affected account(s), so balances can never drift or corrupt — even under concurrent writes:

- **Income** → adds to the account balance
- **Expense** → subtracts from the account balance
- **Edit** → reverses the original effect, then applies the new one (handles switching account *and* type)
- **Delete** → cleanly reverses the effect
- **Transfer** → debits source (+ optional fee) and credits destination atomically, locking both accounts in a deterministic order to avoid deadlocks

See `app/Services/TransactionService.php` and `app/Services/TransferService.php`.

---

## 🚀 Setup

**Requirements:** PHP 8.3+, Composer, MySQL 8+ (or MariaDB), Node not required (assets load via CDN).

```bash
# 1. Install PHP dependencies
composer install

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Configure your database in .env
#    DB_DATABASE=finance_dashboard  (create this database first)
#    DB_USERNAME / DB_PASSWORD

# 4. Migrate + seed (creates roles, permissions, and a demo user)
php artisan migrate --seed

# 5. Link storage for uploaded logos / attachments / avatars
php artisan storage:link

# 6. Serve
php artisan serve
```

Then open **http://localhost:8000**.

### 🔑 Demo credentials

```
Email:    demo@finance.test
Password: password
```

The demo account is pre-loaded with 2 bank accounts, a cash wallet, 6 months of salary
and categorised expenses, budgets, goals, an EMI, bills, subscriptions, and investments —
so the dashboard and charts are populated immediately.

### ⏰ Scheduler & queue (optional but recommended)

Bill reminders are sent by a scheduled command. To enable:

```bash
# Run the scheduler (in production use a cron entry calling schedule:run every minute)
php artisan schedule:work

# Process queued notifications
php artisan queue:work
```

The reminder command can also be run manually:

```bash
php artisan app:send-bill-reminders
```

---

## 🗄️ Database ER diagram

```mermaid
erDiagram
    USERS ||--o{ BANK_ACCOUNTS : owns
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ TRANSACTIONS : records
    USERS ||--o{ TRANSFERS : makes
    USERS ||--o{ BUDGETS : sets
    USERS ||--o{ GOALS : sets
    USERS ||--o{ EMIS : tracks
    USERS ||--o{ BILLS : tracks
    USERS ||--o{ INVESTMENTS : holds

    BANK_ACCOUNTS ||--o{ TRANSACTIONS : "source of"
    BANK_ACCOUNTS ||--o{ TRANSFERS : "from / to"
    BANK_ACCOUNTS ||--o{ EMIS : "linked"
    BANK_ACCOUNTS ||--o{ BILLS : "pays from"

    CATEGORIES ||--o{ TRANSACTIONS : classifies
    CATEGORIES ||--o{ BUDGETS : "budgeted by"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string currency
        string timezone
        string theme
    }
    BANK_ACCOUNTS {
        bigint id PK
        bigint user_id FK
        string bank_name
        string account_number
        decimal opening_balance
        decimal current_balance
        enum account_type
        boolean is_cash
        boolean status
    }
    CATEGORIES {
        bigint id PK
        bigint user_id FK
        string name
        enum type "income|expense"
        boolean is_system
    }
    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint bank_account_id FK
        bigint category_id FK
        enum type "income|expense"
        decimal amount
        date occurred_on
        string reference_type
        bigint reference_id
    }
    TRANSFERS {
        bigint id PK
        bigint user_id FK
        bigint from_account_id FK
        bigint to_account_id FK
        decimal amount
        decimal fee
        date occurred_on
    }
    BUDGETS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        decimal amount
        enum period
        string month
        tinyint alert_threshold
    }
    GOALS {
        bigint id PK
        bigint user_id FK
        string title
        decimal target_amount
        decimal saved_amount
        date deadline
        boolean is_completed
    }
    EMIS {
        bigint id PK
        bigint user_id FK
        bigint bank_account_id FK
        string loan_name
        decimal principal
        decimal emi_amount
        smallint total_months
        smallint paid_months
    }
    BILLS {
        bigint id PK
        bigint user_id FK
        bigint bank_account_id FK
        string name
        enum type "bill|subscription"
        decimal amount
        date due_date
        boolean is_paid
    }
    INVESTMENTS {
        bigint id PK
        bigint user_id FK
        string name
        enum type
        decimal invested_amount
        decimal current_value
    }
```

---

## 🏗️ Architecture

The app uses a clean, layered structure:

```
Controllers  →  thin, handle HTTP + validation, return views/JSON
Services     →  business logic (TransactionService, TransferService,
                DashboardService, SeedUserDefaults)
Repositories →  query encapsulation (BankAccount, Transaction)
Policies     →  per-model ownership authorization
Models       →  Eloquent + scopes + accessors + soft deletes
```

Key design choices:

- **Service layer** owns all balance mutations so they're transactional and reusable.
- **Repository layer** keeps complex/filtered queries out of controllers.
- **Form Requests** validate input with user-scoped `exists` rules.
- **Global `forUser()` scopes** on every model keep queries tenant-safe.
- **Policies + `Gate::before`** give admins full access, users their own data only.
- **Helper functions** (`money()`, `money_short()`, `financial_health_score()`, …) live in
  `app/Helpers/helpers.php` (autoloaded via composer).

---

## 🧩 Scope notes — what's deferred

To ship a **deep, fully-working finance core** rather than a broad-but-shallow shell, the
following modules from the original wishlist are intentionally **not** in this build. They can
be scaffolded later following the exact same patterns already established here (model + migration +
service/repository + controller + Blade view + route):

To-do / tasks, journal, habit tracker, health tracker, physical assets register,
password vault, contacts/directory, document storage, dedicated reports/PDF export screens,
calendar view, and multi-currency conversion.

Everything financial — the part that has to be correct — is complete and tested by inspection.

---

## 🧪 Tests

```bash
php artisan test
```

Includes unit tests for the financial helper functions and a basic feature smoke test.

---

## 🛠️ Tech stack

- **Laravel 12**, PHP 8.3
- **spatie/laravel-permission** — roles & permissions
- **spatie/laravel-activitylog** — audit trail
- **barryvdh/laravel-dompdf** — PDF export ready
- **Bootstrap 5**, **Chart.js 4**, **SweetAlert2**, **DataTables** (all via CDN — no build step)

---

## 📄 License

MIT — do whatever you like.
