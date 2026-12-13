# Product Q&A: features

- **ID**: `product-qa` · **Free**: `modules/product-qa/` · **Pro**: `shopglut-pro/modules/product-qa/`
- Placement rule (3 Dec 2026): offered free by any compared plugin → Free; only sold by them → Pro.
- Comparison table: `docs/product-qa-competitors.html`

## Free
Questions in a tab or other places; ask / answer permissions; moderation; buyer and store marks; votes;
FAQ library (categories, drag order, per-product, starter sets, help page, view counts, helpful votes);
styles, icons, colours; search; shortcodes `shopglut_product_qa`, `shopglut_faqs`, `shopglut_qa_form`,
`shopglut_qa_all`; blocks; Elementor widgets; CAPTCHA, consent, honeypot, rate limit; editable emails;
product edit screen; AI FAQ writing; CSV import / export; backup; FAQPage data.

## Pro
Best answer; publish as FAQ; `shopglut_ask`; past buyers; card counts; branded email; placeholders;
nested FAQs; groups (`shopglut_faq_group`); shop / category / cart / checkout / course / variation FAQs;
extra styles; `shopglut_faq_search`; report with searches; form suggestions; AI drafts; spreadsheet import
with undo.

## Tests
PHP script on the local site, 3 Dec: 52 checks passed (mail blocked; CAPTCHA reply and AI faked).
Not checked: browser (admin screens, front-end scripts, styles), Elementor, course and form plugins, a real
CAPTCHA or AI provider, cron timing, Excel files saved by Excel.

## Not built
AJAX load of questions. (Divi module, comments on FAQs, setup wizard, down-votes and custom button
text were added 10 December.)

10 December: the features of five other plugins that were missing were added. Full list:
`docs/product-qa-plugins/shopglut-product-qa.md`.
