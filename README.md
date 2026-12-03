# Brightdock

Istanbul is where Brightdock put Wholesale Control Panel. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Brightdock](docs/screenshots/dashboard.svg)

Wholesale Control Panel is the wholesale desk Brightdock runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightdock
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0806`
- Three roles: owner, lead, and floor
- Sample rows that name Brightdock and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 906 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightdock uses Wholesale Control Panel to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0806`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightdock only.

## Books

### Wholesale Control Panel

Table `b0806_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Wholesale Control Panel record 1 · Omar Qureshi Brightdock · Brightdock · 954.00
- Wholesale Control Panel record 2 · Layla Haddad Brightdock · Brightdock · 978.00
- Wholesale Control Panel record 3 · Hassan Qureshi Brightdock · Brightdock · 1002.00
- Wholesale Control Panel record 4 · Yara Haddad Brightdock · Brightdock · 1026.00

### Accounts · Wholesale Control Panel

Table `b0806_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Wholesale Control Panel party 1 · Karim Qureshi Brightdock · Brightdock · 965.00
- Wholesale Control Panel party 2 · Hiba Haddad Brightdock · Brightdock · 989.00
- Wholesale Control Panel party 3 · Samir Qureshi Brightdock · Brightdock · 1013.00
- Wholesale Control Panel party 4 · Dina Haddad Brightdock · Brightdock · 1037.00

### Money · Brightdock

Table `b0806_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Wholesale Control Panel cash 1 · Rashid Qureshi Brightdock · Brightdock · 976.00
- Wholesale Control Panel cash 2 · Salma Haddad Brightdock · Brightdock · 1000.00
- Wholesale Control Panel cash 3 · Farid Qureshi Brightdock · Brightdock · 1024.00
- Wholesale Control Panel cash 4 · Amira Haddad Brightdock · Brightdock · 1048.00

### Crew · Istanbul

Table `b0806_crew`.

- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale Control Panel crew 1 · Omar Qureshi Brightdock · Brightdock · 987.00
- Wholesale Control Panel crew 2 · Layla Haddad Brightdock · Brightdock · 1011.00
- Wholesale Control Panel crew 3 · Hassan Qureshi Brightdock · Brightdock · 1035.00
- Wholesale Control Panel crew 4 · Yara Haddad Brightdock · Brightdock · 1059.00

### Suppliers · Wholesale Control Panel

Table `b0806_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Wholesale Control Panel supply 1 · Karim Qureshi Brightdock · Brightdock · 998.00
- Wholesale Control Panel supply 2 · Hiba Haddad Brightdock · Brightdock · 1022.00
- Wholesale Control Panel supply 3 · Samir Qureshi Brightdock · Brightdock · 1046.00
- Wholesale Control Panel supply 4 · Dina Haddad Brightdock · Brightdock · 1070.00

### Diary · Brightdock

Table `b0806_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Wholesale Control Panel diary 1 · Rashid Qureshi Brightdock · Brightdock · 1009.00
- Wholesale Control Panel diary 2 · Salma Haddad Brightdock · Brightdock · 1033.00
- Wholesale Control Panel diary 3 · Farid Qureshi Brightdock · Brightdock · 1057.00
- Wholesale Control Panel diary 4 · Amira Haddad Brightdock · Brightdock · 1081.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightdock Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Brightdock | manager@wholesale-control-panel.test | password | Money, crew, and suppliers |
| Layla Haddad Brightdock | staff@wholesale-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Control Panel**. The first sample already there is “Wholesale Control Panel record 1 · Omar Qureshi Brightdock · Brightdock”.
3. The lead checks **Money · Brightdock** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Wholesale Control Panel**.
5. The day closes with a line on **Diary · Brightdock**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightdock uses it for the desk assistant: draft a reply, summarize **Diary · Brightdock**, or turn a wholesale note into a customer message in the language of Turkey.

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

Brightdock uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `BRIG-0806`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightdock in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

