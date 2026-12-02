# Silverlane

Oslo is where Silverlane put Vendor Manager Retail. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Silverlane](docs/screenshots/dashboard.svg)

Vendor Manager Retail is the retail desk Silverlane runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverlane
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0022`
- Three roles: owner, lead, and floor
- Sample rows that name Silverlane and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 122 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverlane uses Vendor Manager Retail to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0022`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverlane only.

## Books

### Vendor Manager Retail

Table `b0022_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Reference** (`reference_code`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Vendor Manager Retail record 1 · Elena Novak · Silverlane · 458.00
- Vendor Manager Retail record 2 · Jonas Vogel · Silverlane · 482.00
- Vendor Manager Retail record 3 · Ines Novak · Silverlane · 506.00
- Vendor Manager Retail record 4 · Hugo Vogel · Silverlane · 530.00

### Accounts · Vendor Manager Retail

Table `b0022_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Vendor Manager Retail party 1 · Greta Novak · Silverlane · 469.00
- Vendor Manager Retail party 2 · Luca Vogel · Silverlane · 493.00
- Vendor Manager Retail party 3 · Freya Novak · Silverlane · 517.00
- Vendor Manager Retail party 4 · Mateo Vogel · Silverlane · 541.00

### Money · Silverlane

Table `b0022_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Vendor Manager Retail cash 1 · Clara Novak · Silverlane · 480.00
- Vendor Manager Retail cash 2 · Soren Vogel · Silverlane · 504.00
- Vendor Manager Retail cash 3 · Petra Novak · Silverlane · 528.00
- Vendor Manager Retail cash 4 · Nolan Vogel · Silverlane · 552.00

### Crew · Oslo

Table `b0022_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Vendor Manager Retail crew 1 · Elena Novak Silverlane · Silverlane · 491.00
- Vendor Manager Retail crew 2 · Jonas Vogel Silverlane · Silverlane · 515.00
- Vendor Manager Retail crew 3 · Ines Novak Silverlane · Silverlane · 539.00
- Vendor Manager Retail crew 4 · Hugo Vogel Silverlane · Silverlane · 563.00

### Suppliers · Vendor Manager Retail

Table `b0022_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Vendor Manager Retail supply 1 · Greta Novak Silverlane · Silverlane · 502.00
- Vendor Manager Retail supply 2 · Luca Vogel Silverlane · Silverlane · 526.00
- Vendor Manager Retail supply 3 · Freya Novak Silverlane · Silverlane · 550.00
- Vendor Manager Retail supply 4 · Mateo Vogel Silverlane · Silverlane · 574.00

### Diary · Silverlane

Table `b0022_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Vendor Manager Retail diary 1 · Clara Novak Silverlane · Silverlane · 513.00
- Vendor Manager Retail diary 2 · Soren Vogel Silverlane · Silverlane · 537.00
- Vendor Manager Retail diary 3 · Petra Novak Silverlane · Silverlane · 561.00
- Vendor Manager Retail diary 4 · Nolan Vogel Silverlane · Silverlane · 585.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Silverlane | manager@vendor-manager-retail.test | password | Money, crew, and suppliers |
| Jonas Vogel Silverlane | staff@vendor-manager-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Vendor Manager Retail**. The first sample already there is “Vendor Manager Retail record 1 · Elena Novak · Silverlane”.
3. The lead checks **Money · Silverlane** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Vendor Manager Retail**.
5. The day closes with a line on **Diary · Silverlane**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverlane uses it for the desk assistant: draft a reply, summarize **Diary · Silverlane**, or turn a retail note into a customer message in the language of Norway.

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

Silverlane uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `SILV-0022`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Vendor Manager Retail stay readable in the local script. A post, a knowledge article, or a record title from **Vendor Manager Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverlane in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

