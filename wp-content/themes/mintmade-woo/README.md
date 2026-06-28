# Mintmade — WooCommerce Child Theme

A clean, editorial child theme for WooCommerce, built on **Storefront**.  
Designed to match the Mintmade brand: neutral palette, generous spacing, subtle transitions.

---

## Requirements

| Dependency     | Version |
|----------------|---------|
| WordPress      | 6.4+    |
| WooCommerce    | 8.0+    |
| Storefront     | 4.0+    |
| PHP            | 8.0+    |

---

## Installation

1. Install and activate **Storefront** (parent theme) from Appearance → Themes.
2. Upload the `mintmade-woo/` folder to `/wp-content/themes/`.
3. Activate **Mintmade** from Appearance → Themes.
4. Install and activate **WooCommerce** if not already active.

---

## File Structure

```
mintmade-woo/
├── style.css                          # Theme declaration + all CSS
├── functions.php                      # Setup, hooks, WooCommerce config
├── assets/
│   └── js/
│       └── mintmade.js                # Scroll header, filter toggle, newsletter AJAX
├── inc/
│   └── mintmade-footer.php            # Footer template part
└── woocommerce/
    ├── archive-product.php            # Main shop page template
    ├── content-product.php            # Product card template
    ├── mintmade-shop-hero.php         # Hero banner (main shop page only)
    ├── mintmade-sidebar.php           # Filter sidebar
    └── loop/
        └── loop-start.php             # Product grid <ul>
```

---

## Customizer Options

Go to **Appearance → Customize → Shop Hero Banner**:

| Setting              | Default                                    |
|----------------------|--------------------------------------------|
| Eyebrow text         | "New arrivals — SS25"                     |
| Hero heading         | "Worn well, worn often."                  |
| Hero subtext         | "Seasonless pieces for quiet days…"        |
| Hero background image| *(none — gradient fallback)*               |
| CTA button text      | "Shop the collection"                      |

### Social Links
Add to `Appearance → Customize → Theme Options`:
- `mintmade_instagram`
- `mintmade_pinterest`
- `mintmade_tiktok`

---

## Sidebars / Widget Areas

Register a sidebar named **`shop-filters`** to control exactly which filter widgets appear. If not registered, the theme auto-renders:
- Product Categories
- Price Filter
- Colour attribute (if `pa_colour` taxonomy exists)
- Size attribute (if `pa_size` taxonomy exists)

**To register in your site's plugin or a custom snippet:**
```php
register_sidebar( array(
    'name'          => 'Shop Filters',
    'id'            => 'shop-filters',
    'before_widget' => '<div class="widget">',
    'after_widget'  => '</div>',
    'before_title'  => '<p class="widget-title">',
    'after_title'   => '</p>',
) );
```

---

## Navigation Menus

Register these locations in Appearance → Menus:

| Location         | Used in              |
|------------------|----------------------|
| `primary`        | Header nav           |
| `footer-company` | Footer "Company" col |

---

## Newsletter

The footer and hero forms POST to `admin-ajax.php` via `mintmade_newsletter_handler()`.  
Connect your ESP (Mailchimp, Klaviyo, etc.) inside `functions.php` at the marked `// TODO` comment.

---

## Product Grid Columns

Defaults: **4 columns** on desktop → **2** on tablet → **2** on mobile → **1** at 375px.

Override programmatically:
```php
add_filter( 'loop_shop_columns', fn() => 3 );
```

Or via CSS variable in a child-of-child:
```css
:root { --grid-cols: 3; }
```

---

## Responsive Breakpoints

| Breakpoint | Behaviour                                   |
|------------|---------------------------------------------|
| 1280px     | 3-column grid, 2-column footer              |
| 1024px     | Narrow sidebar (200px), hero image hidden   |
| 768px      | Sidebar collapses, filter toggle appears    |
| 480px      | 2-column grid, footer stacks                |
| 375px      | 1-column grid, add-to-cart always visible   |

---

## Extending

All major output is hooked — override by priority without editing core files:

```php
// Remove the shop hero on category pages (already filtered, but example)
remove_action( 'woocommerce_before_shop_loop', 'mintmade_shop_hero', 1 );

// Change products per page
add_filter( 'loop_shop_per_page', fn() => 16 );

// Add a custom badge (e.g. "Bestseller") to cards
add_action( 'woocommerce_before_shop_loop_item_title', function() {
    global $product;
    if ( $product->is_featured() ) {
        echo '<span class="product-badge" style="background:#1c1a17;color:#f7f4f0;">Bestseller</span>';
    }
}, 12 );
```
