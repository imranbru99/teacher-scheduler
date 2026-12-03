# Sableandco

Teacher Scheduler is the operating desk Sableandco uses in Warsaw for education work: customers, stock, money, and the people on the campus.

![Dashboard of Sableandco](docs/screenshots/dashboard.svg)

Teacher Scheduler is the education desk Sableandco runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sableandco
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0345`
- Three roles: owner, lead, and floor
- Sample rows that name Sableandco and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 445 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sableandco uses Teacher Scheduler to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0345`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sableandco only.

## Books

### Teacher Scheduler

Table `b0345_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Fee balance** (`fee_balance`, decimal)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Teacher Scheduler record 1 · Elena Silva Sableandco · Sableandco · 1795.00
- Teacher Scheduler record 2 · Jonas Horvat Sableandco · Sableandco · 1819.00
- Teacher Scheduler record 3 · Ines Silva Sableandco · Sableandco · 1843.00
- Teacher Scheduler record 4 · Hugo Horvat Sableandco · Sableandco · 1867.00

### Accounts · Teacher Scheduler

Table `b0345_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)

Sample rows already loaded:

- Teacher Scheduler party 1 · Greta Silva Sableandco · Sableandco · 1806.00
- Teacher Scheduler party 2 · Luca Horvat Sableandco · Sableandco · 1830.00
- Teacher Scheduler party 3 · Freya Silva Sableandco · Sableandco · 1854.00
- Teacher Scheduler party 4 · Mateo Horvat Sableandco · Sableandco · 1878.00

### Money · Sableandco

Table `b0345_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Teacher Scheduler cash 1 · Clara Silva Sableandco · Sableandco · 1817.00
- Teacher Scheduler cash 2 · Soren Horvat Sableandco · Sableandco · 1841.00
- Teacher Scheduler cash 3 · Petra Silva Sableandco · Sableandco · 1865.00
- Teacher Scheduler cash 4 · Nolan Horvat Sableandco · Sableandco · 1889.00

### Crew · Warsaw

Table `b0345_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Teacher Scheduler crew 1 · Elena Silva Sableandco · Sableandco · 1828.00
- Teacher Scheduler crew 2 · Jonas Horvat Sableandco · Sableandco · 1852.00
- Teacher Scheduler crew 3 · Ines Silva Sableandco · Sableandco · 1876.00
- Teacher Scheduler crew 4 · Hugo Horvat Sableandco · Sableandco · 1900.00

### Suppliers · Teacher Scheduler

Table `b0345_supply`.

- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)

Sample rows already loaded:

- Teacher Scheduler supply 1 · Greta Silva Sableandco · Sableandco · 1839.00
- Teacher Scheduler supply 2 · Luca Horvat Sableandco · Sableandco · 1863.00
- Teacher Scheduler supply 3 · Freya Silva Sableandco · Sableandco · 1887.00
- Teacher Scheduler supply 4 · Mateo Horvat Sableandco · Sableandco · 1911.00

### Diary · Sableandco

Table `b0345_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Teacher Scheduler diary 1 · Clara Silva Sableandco · Sableandco · 1850.00
- Teacher Scheduler diary 2 · Soren Horvat Sableandco · Sableandco · 1874.00
- Teacher Scheduler diary 3 · Petra Silva Sableandco · Sableandco · 1898.00
- Teacher Scheduler diary 4 · Nolan Horvat Sableandco · Sableandco · 1922.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sableandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Sableandco | manager@teacher-scheduler.test | password | Money, crew, and suppliers |
| Jonas Horvat Sableandco | staff@teacher-scheduler.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Teacher Scheduler**. The first sample already there is “Teacher Scheduler record 1 · Elena Silva Sableandco · Sableandco”.
3. The lead checks **Money · Sableandco** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Teacher Scheduler**.
5. The day closes with a line on **Diary · Sableandco**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sableandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sableandco uses it for the desk assistant: draft a reply, summarize **Diary · Sableandco**, or turn a education note into a customer message in the language of Poland.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Sableandco uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `SABL-0345`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Teacher Scheduler stay readable in the local script. A post, a knowledge article, or a record title from **Teacher Scheduler** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sableandco in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

