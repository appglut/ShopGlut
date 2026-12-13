# Size Chart: Feature Spec

- **ID**: `size-chart` · **Plugin**: ShopGlut · **Code**: `modules/size-chart/module.php`
- **Benchmarked against**: Product Size Charts for WooCommerce (9k), Size Chart for WooCommerce by Multidots, CodeCanyon size chart plugins

## Built (7 Nov)
- [x] One chart as a text table (rows per line, cells split with `|`)
- [x] For all products or chosen categories
- [x] Own chart per product
- [x] Link opens the chart in a dialog

## Free: full
Built 2026-11-30. The feature list, what was tested and what is missing: `COMPETITOR-COMPARISON.md`.

## Pro
- [ ] Size finder: customer enters height, weight and fit → suggested size (rules per chart, no AI)
- [ ] AI size advisor (uses Connectors; listed in phase P3)
- [ ] Several charts per product shown as tabs inside the popup
- [ ] Chart by attribute / variation (different chart per colour or material)
- [ ] Chart styles (striped, bordered, highlight column on hover), colours
- [ ] Report: how often each chart is opened, by product

## Tests
- [ ] Chart rules: product override beats category beats store default
- [ ] cm ↔ inch conversion keeps ranges like 86–90
