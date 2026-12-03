# Northforge

Production Control Panel is the operating desk Northforge uses in Madrid for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Northforge](docs/screenshots/dashboard.svg)

Production Control Panel is the manufacturing desk Northforge runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0201`
- Three roles: owner, lead, and floor
- Sample rows that name Northforge and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 301 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northforge uses Production Control Panel to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0201`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northforge only.

## Books

### Production Control Panel

Table `b0201_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Production Control Panel record 1 · Elena Berg Northforge · Northforge · 3859.00
- Production Control Panel record 2 · Jonas Rossi Northforge · Northforge · 3883.00
- Production Control Panel record 3 · Ines Berg Northforge · Northforge · 3907.00
- Production Control Panel record 4 · Hugo Rossi Northforge · Northforge · 3931.00

### Accounts · Production Control Panel

Table `b0201_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Production Control Panel party 1 · Greta Berg Northforge · Northforge · 3870.00
- Production Control Panel party 2 · Luca Rossi Northforge · Northforge · 3894.00
- Production Control Panel party 3 · Freya Berg Northforge · Northforge · 3918.00
- Production Control Panel party 4 · Mateo Rossi Northforge · Northforge · 3942.00

### Money · Northforge

Table `b0201_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Production Control Panel cash 1 · Clara Berg Northforge · Northforge · 3881.00
- Production Control Panel cash 2 · Soren Rossi Northforge · Northforge · 3905.00
- Production Control Panel cash 3 · Petra Berg Northforge · Northforge · 3929.00
- Production Control Panel cash 4 · Nolan Rossi Northforge · Northforge · 3953.00

### Crew · Madrid

Table `b0201_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Production Control Panel crew 1 · Elena Berg Northforge · Northforge · 3892.00
- Production Control Panel crew 2 · Jonas Rossi Northforge · Northforge · 3916.00
- Production Control Panel crew 3 · Ines Berg Northforge · Northforge · 3940.00
- Production Control Panel crew 4 · Hugo Rossi Northforge · Northforge · 3964.00

### Suppliers · Production Control Panel

Table `b0201_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Production Control Panel supply 1 · Greta Berg Northforge · Northforge · 3903.00
- Production Control Panel supply 2 · Luca Rossi Northforge · Northforge · 3927.00
- Production Control Panel supply 3 · Freya Berg Northforge · Northforge · 3951.00
- Production Control Panel supply 4 · Mateo Rossi Northforge · Northforge · 3975.00

### Diary · Northforge

Table `b0201_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Production Control Panel diary 1 · Clara Berg Northforge · Northforge · 3914.00
- Production Control Panel diary 2 · Soren Rossi Northforge · Northforge · 3938.00
- Production Control Panel diary 3 · Petra Berg Northforge · Northforge · 3962.00
- Production Control Panel diary 4 · Nolan Rossi Northforge · Northforge · 3986.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Northforge | manager@production-control-panel.test | password | Money, crew, and suppliers |
| Jonas Rossi Northforge | staff@production-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Production Control Panel**. The first sample already there is “Production Control Panel record 1 · Elena Berg Northforge · Northforge”.
3. The lead checks **Money · Northforge** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Production Control Panel**.
5. The day closes with a line on **Diary · Northforge**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northforge uses it for the desk assistant: draft a reply, summarize **Diary · Northforge**, or turn a manufacturing note into a customer message in the language of Spain.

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

Northforge uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `NORT-0201`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Production Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Production Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northforge in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

