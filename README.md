# Juniperhall

Santiago is where Juniperhall put Food Truck Tracker. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Juniperhall](docs/screenshots/dashboard.svg)

Food Truck Tracker is the local business desk Juniperhall runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperhall
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0886`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperhall and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 986 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperhall uses Food Truck Tracker to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0886`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperhall only.

## Books

### Food Truck Tracker

Table `b0886_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Food Truck Tracker record 1 · Mateo Pereira Juniperhall · Juniperhall · 2474.00
- Food Truck Tracker record 2 · Sofia Silva Juniperhall · Juniperhall · 2498.00
- Food Truck Tracker record 3 · Camila Pereira Juniperhall · Juniperhall · 2522.00
- Food Truck Tracker record 4 · Andre Silva Juniperhall · Juniperhall · 2546.00

### Accounts · Food Truck Tracker

Table `b0886_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Food Truck Tracker party 1 · Lucia Pereira Juniperhall · Juniperhall · 2485.00
- Food Truck Tracker party 2 · Diego Silva Juniperhall · Juniperhall · 2509.00
- Food Truck Tracker party 3 · Valentina Pereira Juniperhall · Juniperhall · 2533.00
- Food Truck Tracker party 4 · Noah Silva Juniperhall · Juniperhall · 2557.00

### Money · Juniperhall

Table `b0886_cash`.

- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Food Truck Tracker cash 1 · Isabella Pereira Juniperhall · Juniperhall · 2496.00
- Food Truck Tracker cash 2 · Leo Silva Juniperhall · Juniperhall · 2520.00
- Food Truck Tracker cash 3 · Maya Pereira Juniperhall · Juniperhall · 2544.00
- Food Truck Tracker cash 4 · Owen Silva Juniperhall · Juniperhall · 2568.00

### Crew · Santiago

Table `b0886_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Food Truck Tracker crew 1 · Mateo Pereira Juniperhall · Juniperhall · 2507.00
- Food Truck Tracker crew 2 · Sofia Silva Juniperhall · Juniperhall · 2531.00
- Food Truck Tracker crew 3 · Camila Pereira Juniperhall · Juniperhall · 2555.00
- Food Truck Tracker crew 4 · Andre Silva Juniperhall · Juniperhall · 2579.00

### Suppliers · Food Truck Tracker

Table `b0886_supply`.

- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Food Truck Tracker supply 1 · Lucia Pereira Juniperhall · Juniperhall · 2518.00
- Food Truck Tracker supply 2 · Diego Silva Juniperhall · Juniperhall · 2542.00
- Food Truck Tracker supply 3 · Valentina Pereira Juniperhall · Juniperhall · 2566.00
- Food Truck Tracker supply 4 · Noah Silva Juniperhall · Juniperhall · 2590.00

### Diary · Juniperhall

Table `b0886_diary`.

- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Food Truck Tracker diary 1 · Isabella Pereira Juniperhall · Juniperhall · 2529.00
- Food Truck Tracker diary 2 · Leo Silva Juniperhall · Juniperhall · 2553.00
- Food Truck Tracker diary 3 · Maya Pereira Juniperhall · Juniperhall · 2577.00
- Food Truck Tracker diary 4 · Owen Silva Juniperhall · Juniperhall · 2601.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperhall Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Juniperhall | manager@food-truck-tracker.test | password | Money, crew, and suppliers |
| Sofia Silva Juniperhall | staff@food-truck-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Food Truck Tracker**. The first sample already there is “Food Truck Tracker record 1 · Mateo Pereira Juniperhall · Juniperhall”.
3. The lead checks **Money · Juniperhall** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Food Truck Tracker**.
5. The day closes with a line on **Diary · Juniperhall**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperhall uses it for the desk assistant: draft a reply, summarize **Diary · Juniperhall**, or turn a local business note into a customer message in the language of Chile.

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

Juniperhall uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `JUNI-0886`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Food Truck Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Food Truck Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperhall in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

