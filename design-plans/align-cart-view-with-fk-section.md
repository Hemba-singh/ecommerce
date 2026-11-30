# Align cart and checkout containers with .fk-section

Written against: unavailable (no git repository in workspace)

## Evidence chain

- Surface: `cart_view.php` (lines 14–72)
- Problem: `cart_view.php` wraps the shopping cart table (lines 16–31) and the "Checkout & Shipping Details" panel (lines 39–72) in legacy AdminLTE `.box.box-solid` / `.box-header.with-border` / `.box-body` markup instead of the storefront `.fk-section` / `.fk-section-header` / `.fk-section-title` card pattern.
- Design evidence: `includes/header.php` lines 256–274 define `.fk-section` (`background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 16px; border-radius: 2px;`), `.fk-section-header`, and `.fk-section-title`; sibling storefront pages (`index.php` lines 114–118, `category.php` lines 47–50, `search.php` lines 20 & 31, `product.php` line 53) use `.fk-section` for all main content panels.
- Owner: `cart_view.php`
- Scope and affected surfaces: `cart_view.php` (cart table card and checkout & shipping details card)
- Uncertainty: none

## Design decision

Replace the AdminLTE `.box.box-solid`, `.box-header.with-border`, and `.box-body` wrappers in `cart_view.php` with `.fk-section`, `.fk-section-header`, `.fk-section-title`, and a padded content wrapper (`style="padding: 15px 20px;"`) so that the cart and checkout cards share the exact surface elevation, border radius, and header treatment of all other storefront pages.

## Reuse

- `.fk-section`, `.fk-section-header`, `.fk-section-title` in `includes/header.php` (lines 256–274)
- Exemplars:
  - `category.php` lines 47–50 (`.fk-section` with `.fk-section-header` and `.fk-section-title`)
  - `index.php` lines 114–118 & 176 (`.fk-section` with `.fk-section-header` and `padding: 20px` body)

## Changes

1. `cart_view.php`
   - Change:
     - On lines 15–31, move the "Your Cart" heading into a `.fk-section` card using `<div class="fk-section-header"><h2 class="fk-section-title">Your Cart</h2></div>` and wrap `<table class="table table-bordered">` in `<div style="padding: 15px 20px; overflow-x: auto;">` (replacing `<h1 class="page-header">YOUR CART</h1>`, `<div class="box box-solid">`, and `<div class="box-body">`).
     - On lines 39–72, replace `<div class="box box-solid">` with `<div class="fk-section">`, replace `<div class="box-header with-border"><h4 class="box-title"><b>Checkout &amp; Shipping Details</b></h4></div>` with `<div class="fk-section-header"><h2 class="fk-section-title">Checkout &amp; Shipping Details</h2></div>`, and replace `<div class="box-body">` with `<div style="padding: 20px;">`.
     - On line 9, add `style="padding-top: 15px;"` to `<div class="container">` (matching `index.php`, `category.php`, `search.php`, `product.php`) and remove the outer `<section class="content">` wrapper if redundant, or preserve grid spacing so top padding matches sibling `.fk-section` pages.
   - Preserve: `#tbody` ID and table column structure (`cart_details.php` / `getDetails()` AJAX injection), `#paypal-button` container and PayPal script, `sales.php` POST form (`phone`, `payment_method`, `shipping_address`, `notes`, `place_order`), `$_SESSION['error']` alert rendering, logged-out login prompt, and `includes/sidebar.php` column (`col-sm-3`).
   - Verify: Load `cart_view.php` logged in and logged out; confirm both cards render with `.fk-section` white card styling, cart items populate into `#tbody`, quantity `+`/`-`/delete buttons work, and both "Place Order" and PayPal buttons remain functional.

## Scope

- Inherit: `cart_view.php`
- Verify: `cart_view.php` (empty cart, populated cart, logged-in checkout view, logged-out prompt)
- Exclude: `includes/sidebar.php` (shared sidebar still uses `.box.box-solid` across multiple pages — separate decision), `includes/header.php` CSS, and `sales.php` backend logic

## Validation

- Product: Users viewing `cart_view.php` see cart items and checkout details styled consistently with the rest of the storefront and can update quantities or place an order.
- Interface: Inspect `cart_view.php` at desktop (≥992px) and mobile (<768px) viewports; confirm `.fk-section` cards align with `.col-sm-3` sidebar and table remains usable without horizontal overflow breaking the card.
- System: Confirm `cart_view.php` uses `.fk-section`, `.fk-section-header`, and `.fk-section-title` from `includes/header.php` with no new custom CSS classes.
- Repository: `C:\xampp\php\php.exe -l cart_view.php` → `No syntax errors detected in cart_view.php`

## Stop conditions

- Stop if `cart_view.php` has unmigrated AdminLTE JS hooks targeting `.box` or `.box-body` (none observed in `cart_view.php` lines 95–234), or if `#tbody` AJAX output assumes `.box-body` styling.

## Design documentation

- After acceptance and validation: none
