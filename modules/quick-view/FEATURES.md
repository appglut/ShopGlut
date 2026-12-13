# Quick View: Feature Spec

> **2026-11-27:** the module is now in the free plugin with 10 free templates; ShopGlut Pro adds 10 more
> (`modules/quick-view` in ShopGlut Pro). Built so far: the card button on page designs, the popup or table, and
> the template choice. The rest of the plan below is not built.

# Quick View (Pro module): Feature Spec

- **ID**: `quick-view`
- **Status**: registered as "Coming soon" (`ShopGlut_Pro_Planned_Module`).
- **Type**: builder. Each layout is a popup design; settings hold the button and global options.
- **Referenced by free templates**: Shop & Archive ("Enable Quick View Button", "Select Quick View Layout",
  icon, colors, shown always or on hover).
- **Benchmarked against**: YITH Quick View (80k), WPC Smart Quick View (80k).

Tags: **[N]** new (no code exists yet).

---

## 1. Core
### Button
- On shop and archive cards: below add to cart, over the image on hover, or as an icon only; and by shortcode or block for any product. **[N]**
- Text, icon, uploaded icon, colors. **[N]**
- Limit to chosen categories; on or off on mobile. **[N]**

### Popup
- Modal window loaded by AJAX (`?action=shopglut_quick_view&product_id=`), with a skeleton loader. **[N]**
- Content switches: gallery (none, classic thumbnails, slider), title, rating, price, short or full
  description, add to cart, meta (SKU, categories, tags), "View full details" link. **[N]**
- **Variations** with **Variation Swatches** support (it runs the swatches renderer inside the popup), and
  the image changes when a variation is picked. **[N]**
- **AJAX add to cart** from the popup that opens the Side Cart (if it's on) or shows a notice. **[N]**
- Size (width, height), background, overlay color, close icon color. **[N]**
- Opening animations: fade, zoom, slide up, slide from the side. **[N]**
- Layout designs: image left / info right, stacked, full-screen on mobile. **[N]**

## 2. Advanced
- **Previous / next product navigation** inside the popup, following the current loop order. **[N]**
- **Side-panel mode** (opens as a drawer, not a modal) and **cascading section** mode (expands inline under the row). **[N]** (benchmark: YITH)
- **Gallery zoom / lightbox** inside the popup. **[N]**
- **Related products strip** in the popup. **[N]**
- **Badges, wishlist and compare buttons** inside the popup (when those modules are on). **[N]**
- **Product Custom Fields** inside the popup, with their prices added to the cart item (when that module is on). **[N]**
- **Deep link**: `#quick-view-ID` opens the popup on page load. **[N]**
- **Analytics**: quick view opens and resulting add-to-carts. **[N]**

### More options (found in the YITH Quick View and WPC Smart Quick View settings code)
- **Where the button shows**: shop and archive pages, **the cart page**, **the mini cart / Side Cart**, and by shortcode. **[N]** (WPC)
- **Button positions**: above the title, above or under add to cart, under the price or rating, or a shortcode only. **[N]**
- **View types**: popup, sidebar (left or right, with a heading), or a link to the product. **[N]**
- **Popup effects**:
  - fade
  - zoom in, zoom out
  - move from the top
  - move horizontally
  - slide from the bottom
  - newspaper
  - 3D unfold

  **[N]**
- **Content builder**: drag to reorder and show or hide each part:
  - title, rating, price, excerpt, add to cart, meta, description
  - additional information, attributes, dimensions, weight, availability
  - custom attribute, custom field, custom text or shortcode
  - wishlist and compare buttons
  - suggested, related, upsell or cross-sell products

  Hook points sit before and after every part. **[N]** (WPC)
- **Images**: product image only, gallery only, or both; image size; effect (none, zoom, fancybox). **[N]**
- **Add to cart behavior**: like the single product page (stays in the popup) or like the archive page (redirects or opens the cart). **[N]**
- **"View product details" button** with its own text. **[N]**
- **Next/previous** with the keyboard arrow keys. **[N]**
- **Password-protected products**: link to the product page so the password can be entered. **[N]**
- **Perfect-scrollbar** option for long content; a content background setting. **[N]**

### Pass 2: found in the QODE Quick View and Merchant code
- **Button types**: only icon, only text, or icon with text; a custom class; a Gutenberg block for the
  button; a shortcode builder ("Show shortcode snippet"). **[N]** (QODE)
- **Update the browser URL while the quick view is open** (Back closes it). **[N]** (Merchant)
- **Accessible close button** label ("Close quick view modal"). **[N]**

## 3. Acceptance checklist
- [ ] Simple, variable, grouped and external products work. Grouped and external products show their own buttons.
- [ ] WooCommerce's variation JS initializes again on each popup open, with no duplicate event bindings.
- [ ] Focus is trapped in the modal, Esc closes it, and focus returns to the button.
- [ ] Works on cards rendered by Shop & Archive layouts, Shop Filters' AJAX results and infinite scroll (delegated events).
