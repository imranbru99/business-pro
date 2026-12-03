# Fablewest

Paris is where Fablewest put Business Pro. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Fablewest](docs/screenshots/dashboard.svg)

Business Pro is the local business desk Fablewest runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fablewest
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0982`
- Three roles: owner, lead, and floor
- Sample rows that name Fablewest and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 1082 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fablewest uses Business Pro to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0982`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fablewest only.

## Books

### Business Pro

Table `b0982_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Business Pro record 1 · Elena Novak Fablewest · Fablewest · 4298.00
- Business Pro record 2 · Jonas Vogel Fablewest · Fablewest · 4322.00
- Business Pro record 3 · Ines Novak Fablewest · Fablewest · 4346.00
- Business Pro record 4 · Hugo Vogel Fablewest · Fablewest · 4370.00

### Accounts · Business Pro

Table `b0982_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Amount** (`money_amount`, decimal)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Business Pro party 1 · Greta Novak Fablewest · Fablewest · 4309.00
- Business Pro party 2 · Luca Vogel Fablewest · Fablewest · 4333.00
- Business Pro party 3 · Freya Novak Fablewest · Fablewest · 4357.00
- Business Pro party 4 · Mateo Vogel Fablewest · Fablewest · 4381.00

### Money · Fablewest

Table `b0982_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Pro cash 1 · Clara Novak Fablewest · Fablewest · 4320.00
- Business Pro cash 2 · Soren Vogel Fablewest · Fablewest · 4344.00
- Business Pro cash 3 · Petra Novak Fablewest · Fablewest · 4368.00
- Business Pro cash 4 · Nolan Vogel Fablewest · Fablewest · 4392.00

### Crew · Paris

Table `b0982_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Pro crew 1 · Elena Novak Fablewest · Fablewest · 4331.00
- Business Pro crew 2 · Jonas Vogel Fablewest · Fablewest · 4355.00
- Business Pro crew 3 · Ines Novak Fablewest · Fablewest · 4379.00
- Business Pro crew 4 · Hugo Vogel Fablewest · Fablewest · 4403.00

### Suppliers · Business Pro

Table `b0982_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Pro supply 1 · Greta Novak Fablewest · Fablewest · 4342.00
- Business Pro supply 2 · Luca Vogel Fablewest · Fablewest · 4366.00
- Business Pro supply 3 · Freya Novak Fablewest · Fablewest · 4390.00
- Business Pro supply 4 · Mateo Vogel Fablewest · Fablewest · 4414.00

### Diary · Fablewest

Table `b0982_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Business Pro diary 1 · Clara Novak Fablewest · Fablewest · 4353.00
- Business Pro diary 2 · Soren Vogel Fablewest · Fablewest · 4377.00
- Business Pro diary 3 · Petra Novak Fablewest · Fablewest · 4401.00
- Business Pro diary 4 · Nolan Vogel Fablewest · Fablewest · 4425.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fablewest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Fablewest | manager@business-pro.test | password | Money, crew, and suppliers |
| Jonas Vogel Fablewest | staff@business-pro.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Pro**. The first sample already there is “Business Pro record 1 · Elena Novak Fablewest · Fablewest”.
3. The lead checks **Money · Fablewest** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Business Pro**.
5. The day closes with a line on **Diary · Fablewest**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fablewest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fablewest uses it for the desk assistant: draft a reply, summarize **Diary · Fablewest**, or turn a local business note into a customer message in the language of France.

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

Fablewest uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `FABL-0982`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Pro stay readable in the local script. A post, a knowledge article, or a record title from **Business Pro** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fablewest in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

