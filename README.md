# Boldforge

Boldforge in Accra: For manufacturing in Accra, Boldforge uses Manufacturing Survey instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Boldforge](docs/screenshots/dashboard.svg)

Manufacturing Survey is the manufacturing desk Boldforge runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldforge
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0216`
- Three roles: owner, lead, and floor
- Sample rows that name Boldforge and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 316 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldforge uses Manufacturing Survey to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0216`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldforge only.

## Books

### Manufacturing Survey

Table `b0216_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Manufacturing Survey record 1 · Amara Mwangi Boldforge · Boldforge · 4144.00
- Manufacturing Survey record 2 · Chika Okeke Boldforge · Boldforge · 4168.00
- Manufacturing Survey record 3 · Kwame Mwangi Boldforge · Boldforge · 4192.00
- Manufacturing Survey record 4 · Amina Okeke Boldforge · Boldforge · 4216.00

### Accounts · Manufacturing Survey

Table `b0216_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Manufacturing Survey party 1 · Jelani Mwangi Boldforge · Boldforge · 4155.00
- Manufacturing Survey party 2 · Zuri Okeke Boldforge · Boldforge · 4179.00
- Manufacturing Survey party 3 · Kofi Mwangi Boldforge · Boldforge · 4203.00
- Manufacturing Survey party 4 · Ayo Okeke Boldforge · Boldforge · 4227.00

### Money · Boldforge

Table `b0216_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Manufacturing Survey cash 1 · Imani Mwangi Boldforge · Boldforge · 4166.00
- Manufacturing Survey cash 2 · Thabo Okeke Boldforge · Boldforge · 4190.00
- Manufacturing Survey cash 3 · Nia Mwangi Boldforge · Boldforge · 4214.00
- Manufacturing Survey cash 4 · Sefu Okeke Boldforge · Boldforge · 4238.00

### Crew · Accra

Table `b0216_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manufacturing Survey crew 1 · Amara Mwangi Boldforge · Boldforge · 4177.00
- Manufacturing Survey crew 2 · Chika Okeke Boldforge · Boldforge · 4201.00
- Manufacturing Survey crew 3 · Kwame Mwangi Boldforge · Boldforge · 4225.00
- Manufacturing Survey crew 4 · Amina Okeke Boldforge · Boldforge · 4249.00

### Suppliers · Manufacturing Survey

Table `b0216_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Manufacturing Survey supply 1 · Jelani Mwangi Boldforge · Boldforge · 4188.00
- Manufacturing Survey supply 2 · Zuri Okeke Boldforge · Boldforge · 4212.00
- Manufacturing Survey supply 3 · Kofi Mwangi Boldforge · Boldforge · 4236.00
- Manufacturing Survey supply 4 · Ayo Okeke Boldforge · Boldforge · 4260.00

### Diary · Boldforge

Table `b0216_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Survey diary 1 · Imani Mwangi Boldforge · Boldforge · 4199.00
- Manufacturing Survey diary 2 · Thabo Okeke Boldforge · Boldforge · 4223.00
- Manufacturing Survey diary 3 · Nia Mwangi Boldforge · Boldforge · 4247.00
- Manufacturing Survey diary 4 · Sefu Okeke Boldforge · Boldforge · 4271.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldforge Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Boldforge | manager@manufacturing-survey.test | password | Money, crew, and suppliers |
| Chika Okeke Boldforge | staff@manufacturing-survey.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Survey**. The first sample already there is “Manufacturing Survey record 1 · Amara Mwangi Boldforge · Boldforge”.
3. The lead checks **Money · Boldforge** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Manufacturing Survey**.
5. The day closes with a line on **Diary · Boldforge**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldforge uses it for the desk assistant: draft a reply, summarize **Diary · Boldforge**, or turn a manufacturing note into a customer message in the language of Ghana.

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

Boldforge uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `BOLD-0216`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Survey stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Survey** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldforge in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

