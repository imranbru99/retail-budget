# Driftlane

Nairobi is where Driftlane put Retail Budget. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Driftlane](docs/screenshots/dashboard.svg)

Retail Budget is the retail desk Driftlane runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftlane
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0030`
- Three roles: owner, lead, and floor
- Sample rows that name Driftlane and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 130 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftlane uses Retail Budget to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0030`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftlane only.

## Books

### Retail Budget

Table `b0030_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Planned** (`planned_amt`, decimal)
- **Variance** (`variance_amt`, decimal)
- **Owner** (`owner_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Budget record 1 · Amara Boateng · Driftlane · 610.00
- Retail Budget record 2 · Chika Osei · Driftlane · 634.00
- Retail Budget record 3 · Kwame Boateng · Driftlane · 658.00
- Retail Budget record 4 · Amina Osei · Driftlane · 682.00

### Accounts · Retail Budget

Table `b0030_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Contact** (`contact_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Retail Budget party 1 · Jelani Boateng · Driftlane · 621.00
- Retail Budget party 2 · Zuri Osei · Driftlane · 645.00
- Retail Budget party 3 · Kofi Boateng · Driftlane · 669.00
- Retail Budget party 4 · Ayo Osei · Driftlane · 693.00

### Money · Driftlane

Table `b0030_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Budget cash 1 · Imani Boateng · Driftlane · 632.00
- Retail Budget cash 2 · Thabo Osei · Driftlane · 656.00
- Retail Budget cash 3 · Nia Boateng · Driftlane · 680.00
- Retail Budget cash 4 · Sefu Osei · Driftlane · 704.00

### Crew · Nairobi

Table `b0030_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Retail Budget crew 1 · Amara Boateng Driftlane · Driftlane · 643.00
- Retail Budget crew 2 · Chika Osei Driftlane · Driftlane · 667.00
- Retail Budget crew 3 · Kwame Boateng Driftlane · Driftlane · 691.00
- Retail Budget crew 4 · Amina Osei Driftlane · Driftlane · 715.00

### Suppliers · Retail Budget

Table `b0030_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Retail Budget supply 1 · Jelani Boateng Driftlane · Driftlane · 654.00
- Retail Budget supply 2 · Zuri Osei Driftlane · Driftlane · 678.00
- Retail Budget supply 3 · Kofi Boateng Driftlane · Driftlane · 702.00
- Retail Budget supply 4 · Ayo Osei Driftlane · Driftlane · 726.00

### Diary · Driftlane

Table `b0030_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Retail Budget diary 1 · Imani Boateng Driftlane · Driftlane · 665.00
- Retail Budget diary 2 · Thabo Osei Driftlane · Driftlane · 689.00
- Retail Budget diary 3 · Nia Boateng Driftlane · Driftlane · 713.00
- Retail Budget diary 4 · Sefu Osei Driftlane · Driftlane · 737.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftlane Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Driftlane | manager@retail-budget.test | password | Money, crew, and suppliers |
| Chika Osei Driftlane | staff@retail-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Budget**. The first sample already there is “Retail Budget record 1 · Amara Boateng · Driftlane”.
3. The lead checks **Money · Driftlane** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Retail Budget**.
5. The day closes with a line on **Diary · Driftlane**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftlane uses it for the desk assistant: draft a reply, summarize **Diary · Driftlane**, or turn a retail note into a customer message in the language of Kenya.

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

Driftlane uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `DRIF-0030`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Budget stay readable in the local script. A post, a knowledge article, or a record title from **Retail Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftlane in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

