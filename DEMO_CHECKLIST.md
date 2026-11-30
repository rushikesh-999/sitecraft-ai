# 5-Minute Demo Video Checklist

Target length: **4:30 – 5:00 minutes**. Keep your `.env` configured with a valid `GEMINI_API_KEY` (and optionally `SERPER_API_KEY`) before recording.

## Preparation (Before Recording)
- [ ] Start MySQL in Laragon and verify `php artisan migrate` & `php artisan storage:link` are complete.
- [ ] Prepare 2 real local businesses you can verify publicly (for example, a neighborhood cafe/bakery and a local clinic/salon), plus one real PDF menu/brochure and 2–3 real photos.
- [ ] Open `http://127.0.0.1:8000` in your browser.

## Scene 1 — Dashboard Overview (0:00 – 0:30)
- [ ] Show the DemoSite dashboard (`Total`, `Published`, `Drafts` live from MySQL) and Settings page showing Gemini configured (without showing your API key).

## Scene 2 — Real Business #1: Full Intake + PDF + Edge Cases (0:30 – 2:30)
- [ ] Click **+ Create New Website**.
- [ ] Enter Business Name, City, Category/Description, an Instagram URL (to show blocked scraping handling), and upload a real PDF menu/price list + logo + photos.
- [ ] Click **Save Business & Continue**.
- [ ] Point out the **PDF Text Extracted** preview on the Business Project page.
- [ ] Click **Run Research & Check Facts**:
  - Highlight how Instagram blocking is reported honestly (`Blocked Scraping`) without fabricating data.
  - If conflicting phone numbers or multiple matching businesses appear, resolve them in the **Clarification Needed** box.
- [ ] Click **Generate Website**.

## Scene 3 — Preview, Edit, Regenerate & Publish (2:30 – 3:45)
- [ ] Show the responsive **Live Preview**.
- [ ] Switch to **Edit & Regenerate Sections**:
  - Edit one section (e.g., About) and save — highlight the **Manually Edited (Preserved)** badge.
  - Regenerate a different section (e.g., Hero) with an instruction like `"Make it punchier"`.
  - Optionally show **Regenerate Entire Website** preserving the edited section.
- [ ] Click **Publish Website** and open the public URL (`/sites/...`) in an incognito/new tab to prove it works without login.

## Scene 4 — Real Business #2 & Wrap-Up (3:45 – 5:00)
- [ ] Create a **second real business** with a different mix of inputs (e.g., Business Name + City + Website/Google Business URL + minimal info) to show how missing sections (like Pricing or Gallery) are omitted rather than invented.
- [ ] Generate, tweak a section or slug, publish, and return to the **Dashboard** showing updated live MySQL counts.