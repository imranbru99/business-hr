# Swiftpoint

Open Swiftpoint when the desk in Colombo needs Business HR handled beside payroll, vendors, and the week's cash.

![Dashboard of Swiftpoint](docs/screenshots/dashboard.svg)

Business HR is the local business desk Swiftpoint runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftpoint
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0925`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftpoint and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 1025 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftpoint uses Business HR to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0925`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftpoint only.

## Books

### Business HR

Table `b0925_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Business HR record 1 · Amina Akter Swiftpoint · Swiftpoint · 3215.00
- Business HR record 2 · Yusuf Ali Swiftpoint · Swiftpoint · 3239.00
- Business HR record 3 · Noor Akter Swiftpoint · Swiftpoint · 3263.00
- Business HR record 4 · Farid Ali Swiftpoint · Swiftpoint · 3287.00

### Accounts · Business HR

Table `b0925_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Business HR party 1 · Hana Akter Swiftpoint · Swiftpoint · 3226.00
- Business HR party 2 · Imran Ali Swiftpoint · Swiftpoint · 3250.00
- Business HR party 3 · Sadia Akter Swiftpoint · Swiftpoint · 3274.00
- Business HR party 4 · Rahim Ali Swiftpoint · Swiftpoint · 3298.00

### Money · Swiftpoint

Table `b0925_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Business HR cash 1 · Lamia Akter Swiftpoint · Swiftpoint · 3237.00
- Business HR cash 2 · Kabir Ali Swiftpoint · Swiftpoint · 3261.00
- Business HR cash 3 · Nusrat Akter Swiftpoint · Swiftpoint · 3285.00
- Business HR cash 4 · Tariq Ali Swiftpoint · Swiftpoint · 3309.00

### Crew · Colombo

Table `b0925_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)

Sample rows already loaded:

- Business HR crew 1 · Amina Akter Swiftpoint · Swiftpoint · 3248.00
- Business HR crew 2 · Yusuf Ali Swiftpoint · Swiftpoint · 3272.00
- Business HR crew 3 · Noor Akter Swiftpoint · Swiftpoint · 3296.00
- Business HR crew 4 · Farid Ali Swiftpoint · Swiftpoint · 3320.00

### Suppliers · Business HR

Table `b0925_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Business HR supply 1 · Hana Akter Swiftpoint · Swiftpoint · 3259.00
- Business HR supply 2 · Imran Ali Swiftpoint · Swiftpoint · 3283.00
- Business HR supply 3 · Sadia Akter Swiftpoint · Swiftpoint · 3307.00
- Business HR supply 4 · Rahim Ali Swiftpoint · Swiftpoint · 3331.00

### Diary · Swiftpoint

Table `b0925_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Business HR diary 1 · Lamia Akter Swiftpoint · Swiftpoint · 3270.00
- Business HR diary 2 · Kabir Ali Swiftpoint · Swiftpoint · 3294.00
- Business HR diary 3 · Nusrat Akter Swiftpoint · Swiftpoint · 3318.00
- Business HR diary 4 · Tariq Ali Swiftpoint · Swiftpoint · 3342.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftpoint Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Swiftpoint | manager@business-hr.test | password | Money, crew, and suppliers |
| Yusuf Ali Swiftpoint | staff@business-hr.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business HR**. The first sample already there is “Business HR record 1 · Amina Akter Swiftpoint · Swiftpoint”.
3. The lead checks **Money · Swiftpoint** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Business HR**.
5. The day closes with a line on **Diary · Swiftpoint**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftpoint uses it for the desk assistant: draft a reply, summarize **Diary · Swiftpoint**, or turn a local business note into a customer message in the language of Sri Lanka.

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

Swiftpoint uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `SWIF-0925`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business HR stay readable in the local script. A post, a knowledge article, or a record title from **Business HR** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftpoint in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

