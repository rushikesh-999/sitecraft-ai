# Architectural Decisions & Tradeoffs (`DECISIONS.md`)

## 1. Key Technical Choices

### Modular LLM Abstraction (`AiProviderInterface` + `AiManager`)

- Implemented `App\Contracts\AiProviderInterface` with `GeminiProvider` and `OpenAiProvider` behind `AiManager`.
- Gemini is the default provider. The provider can be switched through the `AI_PROVIDER` environment configuration.
- Both providers support structured JSON generation and return standardized success/error responses.
- Gemini includes retry handling for temporary API and network errors. OpenAI currently uses basic API error handling without retries.

**Why:** Keeps the AI integration modular and makes it easier to switch providers without changing the website-generation workflow.

**Demo Mode Fallback:** When live AI generation is unavailable or fails, `WebsiteGeneratorService` can fall back to deterministic Demo Mode content. Demo Mode is clearly distinguished from live AI-generated content.

### Prompt Guardrails and Verified Business Data

1. **Prompt Guardrails:** The LLM receives business information such as submitted form details, extracted PDF text, accessible URL snippets, and available research information. Instructions discourage inventing business facts such as contact details, prices, opening hours, and reviews.
2. **Deterministic Post-Validation:** The website-generation service reapplies selected verified business information server-side after generation, including contact details, social links, logo and gallery information, and location-related data.

**Why:** AI-generated content should not be treated as the authoritative source for business facts. Important business information is taken from stored business records wherever supported by the implementation.

### Business Research and Edge Cases

- **Social Sites Blocking Scraping:** `BusinessResearchService` attempts to inspect submitted website and social URLs. It detects common HTTP blocking responses (`401`, `403`, `429`), login-wall redirects, and social pages with no readable metadata. Blocked sources are reported with guidance to provide information through Owner Notes or uploaded documents.
- **Conflicting Sources:** Phone numbers and email addresses are collected from the submitted form, extracted PDF text, accessible URLs, and optional web-search snippets. Different values trigger a clarification workflow so the user can resolve conflicts.
- **Multiple Businesses with the Same Name:** When configured Serper search returns multiple Places candidates, the application stores them for user clarification before proceeding.
- **Optional Web Search:** Serper integration is implemented but requires `SERPER_API_KEY`. Without the key, research uses submitted information, uploaded PDF text, and accessible URLs. Live Serper search was not enabled in the current demo configuration.
- **Basic URL Safety:** `BusinessResearchService::isSafePublicUrl()` allows HTTP/HTTPS URLs and rejects localhost and detected private/reserved IP addresses. This is a basic safeguard, not comprehensive SSRF protection.

### Preserving Manual User Edits

- `website_sections.is_user_edited` tracks sections edited by the user.
- Full-website regeneration skips manually edited sections by default unless the user explicitly chooses to overwrite them.

### PDF Text Extraction

- Uses `smalot/pdfparser` to extract selectable text from uploaded PDF documents.
- Extracted text is normalized and limited to 100,000 characters.
- Scanned image-only PDFs are reported as empty because OCR is not implemented.

### Frontend Stack

- Built with **Laravel Blade and Bootstrap 5**, rather than introducing a separate SPA build step.
- This keeps the application architecture relatively simple and makes local setup easier for evaluation.

## 2. What Was Cut for Internship Scope

- **Authentication / Multi-Tenancy:** The current application is designed as a single-workspace builder without a complete user authentication and business-ownership workflow.
- **OCR for Scanned PDFs:** `smalot/pdfparser` extracts selectable text from digital PDFs. Scanned image-only PDFs are flagged rather than processed using OCR.
- **Async Queue Workers:** Research and generation run synchronously inside web requests. Background processing and live progress updates are future improvements.
- **Advanced SSRF Protection:** Basic URL validation is implemented, but additional protections such as robust redirect validation and DNS-rebinding defenses are not included.
- **Custom Domain Mapping and Drag-and-Drop Reordering:** Public websites use the application's `/sites/{slug}` publishing route. Custom domain mapping and advanced drag-and-drop layout editing are outside the current scope.

## 3. What's Next

1. **Laravel Queues and Live Progress:** Move web research and AI generation into background jobs with status polling.
2. **Multimodal Gemini Extraction:** Explore image-based extraction for scanned menus and storefront photos.
3. **Authentication and Role Access:** Add Laravel authentication and business ownership so multiple users can manage their own projects.
4. **Additional Templates and Custom Domains:** Introduce more website themes and custom-domain mapping.
5. **Automated Testing:** Expand coverage for provider failures, research conflicts, PDF extraction, manual edit preservation, and publishing workflows.