# Ivoryhall

Open Ivoryhall when the desk in Buenos Aires needs Cafe Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Ivoryhall](docs/screenshots/dashboard.svg)

Cafe Manager is the local business desk Ivoryhall runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivoryhall
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0885`
- Three roles: owner, lead, and floor
- Sample rows that name Ivoryhall and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 985 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivoryhall uses Cafe Manager to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0885`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivoryhall only.

## Books

### Cafe Manager

Table `b0885_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Cafe Manager record 1 · Mateo Duarte Ivoryhall · Ivoryhall · 2455.00
- Cafe Manager record 2 · Sofia Cunha Ivoryhall · Ivoryhall · 2479.00
- Cafe Manager record 3 · Camila Duarte Ivoryhall · Ivoryhall · 2503.00
- Cafe Manager record 4 · Andre Cunha Ivoryhall · Ivoryhall · 2527.00

### Accounts · Cafe Manager

Table `b0885_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Cafe Manager party 1 · Lucia Duarte Ivoryhall · Ivoryhall · 2466.00
- Cafe Manager party 2 · Diego Cunha Ivoryhall · Ivoryhall · 2490.00
- Cafe Manager party 3 · Valentina Duarte Ivoryhall · Ivoryhall · 2514.00
- Cafe Manager party 4 · Noah Cunha Ivoryhall · Ivoryhall · 2538.00

### Money · Ivoryhall

Table `b0885_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Cafe Manager cash 1 · Isabella Duarte Ivoryhall · Ivoryhall · 2477.00
- Cafe Manager cash 2 · Leo Cunha Ivoryhall · Ivoryhall · 2501.00
- Cafe Manager cash 3 · Maya Duarte Ivoryhall · Ivoryhall · 2525.00
- Cafe Manager cash 4 · Owen Cunha Ivoryhall · Ivoryhall · 2549.00

### Crew · Buenos Aires

Table `b0885_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Cafe Manager crew 1 · Mateo Duarte Ivoryhall · Ivoryhall · 2488.00
- Cafe Manager crew 2 · Sofia Cunha Ivoryhall · Ivoryhall · 2512.00
- Cafe Manager crew 3 · Camila Duarte Ivoryhall · Ivoryhall · 2536.00
- Cafe Manager crew 4 · Andre Cunha Ivoryhall · Ivoryhall · 2560.00

### Suppliers · Cafe Manager

Table `b0885_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Cafe Manager supply 1 · Lucia Duarte Ivoryhall · Ivoryhall · 2499.00
- Cafe Manager supply 2 · Diego Cunha Ivoryhall · Ivoryhall · 2523.00
- Cafe Manager supply 3 · Valentina Duarte Ivoryhall · Ivoryhall · 2547.00
- Cafe Manager supply 4 · Noah Cunha Ivoryhall · Ivoryhall · 2571.00

### Diary · Ivoryhall

Table `b0885_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Cafe Manager diary 1 · Isabella Duarte Ivoryhall · Ivoryhall · 2510.00
- Cafe Manager diary 2 · Leo Cunha Ivoryhall · Ivoryhall · 2534.00
- Cafe Manager diary 3 · Maya Duarte Ivoryhall · Ivoryhall · 2558.00
- Cafe Manager diary 4 · Owen Cunha Ivoryhall · Ivoryhall · 2582.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivoryhall Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Ivoryhall | manager@cafe-manager.test | password | Money, crew, and suppliers |
| Sofia Cunha Ivoryhall | staff@cafe-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Cafe Manager**. The first sample already there is “Cafe Manager record 1 · Mateo Duarte Ivoryhall · Ivoryhall”.
3. The lead checks **Money · Ivoryhall** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Cafe Manager**.
5. The day closes with a line on **Diary · Ivoryhall**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivoryhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivoryhall uses it for the desk assistant: draft a reply, summarize **Diary · Ivoryhall**, or turn a local business note into a customer message in the language of Argentina.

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

Ivoryhall uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `IVOR-0885`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Cafe Manager stay readable in the local script. A post, a knowledge article, or a record title from **Cafe Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivoryhall in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

