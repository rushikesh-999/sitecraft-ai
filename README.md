# SiteCraft AI — AI Builds My Website

SiteCraft AI/ DemoSite is a Laravel-based web application that helps business owners create, edit, and publish websites using their business information, uploaded documents, images, and AI-generated content.

The application is branded **DemoSite** in its current interface.

## Key Features

- **Dashboard:** Tracks total, published, and draft websites with links to edit, preview, and publish.
- **Business Details:** Collects business name, city, category, description, contact information, social media links, and Google Business Profile URL.
- **Document and Image Uploads:** Supports PDF menus, price lists, brochures, business logos, and photos.
- **PDF Text Extraction:** Extracts readable text from uploaded PDFs using `smalot/pdfparser`.
- **Fact-First Content Generation:** Uses supplied business information and available source material to generate website content without intentionally inventing business details.
- **AI and Demo Modes:** Supports AI-generated content through the configured provider and a clearly labelled Demo Mode fallback.
- **Website Preview and Editing:** Allows users to preview generated websites and edit individual sections.
- **Section Regeneration:** Supports regenerating website sections using AI or Demo Mode.
- **Publishing:** Generates public website URLs using unique slugs and supports published and draft website statuses.
- **Database Persistence:** Saves business details, uploaded-file metadata, websites, and website sections in MySQL.

## Technology Stack

- **Backend:** Laravel 13, PHP 8.3+
- **Database:** MySQL 8
- **Frontend:** Blade templates, Bootstrap 5, Bootstrap Icons
- **PDF Processing:** `smalot/pdfparser`
- **AI Integration:** Google Gemini API
- **Optional Web Search:** Serper API

## Installation and Local Setup

### 1. Clone the repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
cd sitecraft-ai
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment variables

```bash
copy .env.example .env
php artisan key:generate
```

Update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sitecraft_ai
DB_USERNAME=root
DB_PASSWORD=
```

Create the `sitecraft_ai` database in MySQL before running migrations.

### 4. Configure AI

Add your Gemini API key to `.env`:

```env
AI_PROVIDER=gemini
GEMINI_API_KEY=your_gemini_api_key
GEMINI_MODEL=gemini-3.5-flash-lite
```

Optional web search configuration:

```env
SERPER_API_KEY=your_serper_api_key
```

Never commit real API keys or passwords to GitHub.

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Configure public file storage

```bash
php artisan storage:link
```

### 7. Start the application

```bash
php artisan serve
```

Open:

`http://127.0.0.1:8000`

## AI Configuration

The application uses Google Gemini for AI content generation.

- `AI_PROVIDER` selects the configured AI provider.
- `GEMINI_API_KEY` stores the Gemini API key.
- `GEMINI_MODEL` specifies the Gemini model.
- `SERPER_API_KEY` optionally enables web search.

When an AI API key is unavailable, the application can use its labelled Demo Mode fallback. When web search is not configured, research is limited to the available user-provided sources and uploaded documents.

## Database Structure

| Table | Purpose |
|---|---|
| `businesses` | Business details, contact information, links, and research information |
| `business_files` | Uploaded documents, images, file metadata, and extracted text |
| `websites` | Website title, slug, status, generation mode, and related configuration |
| `website_sections` | Website sections, content, ordering, visibility, and editing information |

## Running Tests

```bash
php artisan test
```

## Screenshots

Add screenshots of the following application pages to `docs/screenshots/`:

- Dashboard
- Business details form
- Website editor and preview
- Published website
- Settings and AI configuration

## Demo Video

The assignment demonstration should cover:

1. Creating a website for a real business.
2. Uploading business documents and images.
3. Generating website content.
4. Editing and regenerating sections.
5. Publishing the website.
6. Demonstrating the public URL.
7. Repeating the workflow for a second real business.

## Security Notes

- Keep API keys and database passwords in `.env`.
- Do not commit `.env` to GitHub.
- Provide `.env.example` with placeholder values only.
- Do not include private business documents or credentials in the public repository.

## Future Improvements

- More extensive automated testing.
- Improved external-source verification.
- Additional AI provider integrations.
- Better handling of missing or conflicting business information.
- Further improvements to website themes and customization.