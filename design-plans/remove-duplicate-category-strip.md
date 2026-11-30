# Remove duplicate category navigation strip

Written against: unavailable (no git repository in workspace)

## Evidence chain

- Surface: `includes/navbar.php` (included by `index.php`, `category.php`, `search.php`, `product.php`, `cart_view.php`, `about.php`, `contact.php`, `page.php`, `profile.php`, `activate.php`)
- Problem: `includes/navbar.php` renders two identical `div.fk-cat-strip` blocks back-to-back below `header.fk-header` (lines 115–145 and lines 148–178), causing the category icon navigation strip ("Top Offers" plus every category from `category` table) to appear twice on every storefront page.
- Design evidence: `includes/header.php` lines 216–255 define `.fk-cat-strip`, `.fk-cat-list`, and `.fk-cat-icon` for a single horizontal category bar beneath the sticky header; `includes/navbar.php` lines 115–145 already render that bar once.
- Owner: `includes/navbar.php`
- Scope and affected surfaces: `includes/navbar.php` and all 10 storefront routes that include it (`index.php`, `category.php`, `search.php`, `product.php`, `cart_view.php`, `about.php`, `contact.php`, `page.php`, `profile.php`, `activate.php`)
- Uncertainty: none

## Design decision

Remove the duplicated second `<!-- Flipkart-style Category Strip -->` block (`includes/navbar.php` lines 148–178, plus the preceding blank lines 146–147) so that the category navigation strip renders once below `</header>`, preserving the single-strip navigation layout intended by `.fk-cat-strip`.

## Reuse

- `.fk-cat-strip`, `.fk-cat-list`, `.fk-cat-icon` in `includes/header.php` (lines 216–255)
- Exemplar: `includes/navbar.php` lines 115–145 (the first, retained `.fk-cat-strip` block)

## Changes

1. `includes/navbar.php`
   - Change: Delete lines 146–178 (the blank lines and the duplicate `<!-- Flipkart-style Category Strip -->` `<div class="fk-cat-strip">...</div>` block), leaving lines 115–145 intact as the sole category strip.
   - Preserve: Announcement bar (`akoimart-announcement`), sticky `header.fk-header` navbar, search form, user/login/More/Cart menus, and the first `div.fk-cat-strip` block (lines 115–145) including its `$iconMap` and `$navCategories` loop.
   - Verify: Inspect `includes/navbar.php` and confirm only one `<div class="fk-cat-strip">` element exists, and PHP syntax passes.

## Scope

- Inherit: All 10 storefront pages that include `includes/navbar.php` (`about.php`, `activate.php`, `cart_view.php`, `category.php`, `contact.php`, `index.php`, `page.php`, `product.php`, `profile.php`, `search.php`)
- Verify: `index.php` (with `#featured-products` anchor target for "Top Offers"), `category.php`, `product.php`, `search.php`, `cart_view.php`
- Exclude: Admin panel (`admin/`), CSS definitions in `includes/header.php` (no CSS changes needed), and `cart_view.php` `.box.box-solid` styling (separate finding)

## Validation

- Product: Storefront visitors see a single category strip ("Top Offers" and category links) directly below the sticky header.
- Interface: Check `index.php`, `category.php`, `product.php`, and `cart_view.php` at desktop (≥992px) and mobile (<768px) viewports; confirm only one `.fk-cat-strip` renders and wraps cleanly without vertical gap duplication.
- System: Confirm no other template file defines `.fk-cat-strip` or duplicates the category strip.
- Repository: `C:\xampp\php\php.exe -l includes/navbar.php` → `No syntax errors detected in includes/navbar.php`

## Stop conditions

- Stop if `includes/navbar.php` lines 115–178 have diverged from two identical `div.fk-cat-strip` blocks, or if another file injects a second `.fk-cat-strip` at runtime.

## Design documentation

- After acceptance and validation: none
