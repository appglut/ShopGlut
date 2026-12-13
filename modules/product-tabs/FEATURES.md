# Product Tabs: Feature Spec

- **ID**: `product-tabs` · **Plugin**: ShopGlut · **Code**: `modules/product-tabs/module.php`
- **Benchmarked against**: Custom Product Tabs for WooCommerce (80k), YITH Tab Manager, Product Tabs Manager (10k)

## Built (7 Nov)
- [x] Up to 3 global tabs
- [x] One custom tab per product
- [x] Rename Description, hide Additional information and Reviews

## Free: full
- [x] Unlimited global tabs (repeater): title, content (editor with shortcodes), priority
- [x] Unlimited custom tabs per product, in a "Tabs" panel of Product data
- [x] Saved tabs library: reuse a saved tab on many products
- [x] Reorder all tabs, including WooCommerce's own (priority numbers + drag in admin)
- [x] Global tab conditions: all products, categories, tags
- [x] Rename or hide default tabs per product (overrides the store setting)
- [x] Tab icon (Font Awesome name or image)
- [x] Mobile: tabs become an accordion under a chosen width
- [x] Works with the ShopGlut product page layouts
- [ ] Works in block themes (Product Details block): not browser tested
- [x] Empty tabs are not shown

## Pro
- [x] Conditions: product type, stock status, price range, user role, schedule (from / to)
- [x] Content types: FAQ (with FAQ schema), video, products grid, downloads / files, map, FormGlut form
- [x] Tab styles: vertical tabs, pills, underline, boxed; colours and fonts
- [x] Open a tab from a link (`#tab-name`) and scroll to it
- [x] Bulk add or remove a tab on many products (Products list bulk action)
- [x] Import / export tabs (JSON)

## Tests
- [ ] 10 global tabs + 5 product tabs, order kept on classic and block themes
- [ ] Accordion on mobile, keyboard navigation (arrow keys between tabs)

## 9 Dec 2026
- [x] Vertical layout, tab open at first, other plugins' tabs on the order page, WPML / Polylang strings. Full status: `shopglut-product-tabs-module.md`.
- [x] 12-09 second round: admin name, quick place, sample-table button, dashicon names, Gutenberg block, Elementor widget, HPOS, and in Pro Google fonts and spinner.
- [ ] Browser tests still open (see that file, section 4).
- [x] 27 tab designs (10 Free, 17 Pro) with one settings form that works on all; Pro: per product / category / tag. See `shopglut-product-tabs-module.md` section 3b.
