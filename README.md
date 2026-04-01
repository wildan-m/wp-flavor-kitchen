# Flavor Kitchen — Custom WordPress Theme

A fully hand-coded PHP WordPress theme for restaurants and cafes. Built from an HTML/CSS reference without any page builders (no Elementor, Divi, or WPBakery). Every template, form handler, and API endpoint is custom code.

## Features

- **Custom page templates** — Homepage (front-page.php), Menu, About, Contact, Reservations, plus default page and single post templates
- **Contact form with dual delivery** — Sends email to the site admin via `wp_mail()` and stores every submission in the database as a private custom post type, accessible from the WordPress dashboard
- **Reservation system** — Date/time/guest form with AJAX submission, database storage, and admin email notification
- **Menu Items custom post type** — Manage dishes from the WordPress admin with price, tags, categories, and featured images
- **Schema.org structured data** — JSON-LD markup for `Restaurant`, `LocalBusiness`, `Menu`, `MenuSection`, and `MenuItem` on relevant pages
- **REST API endpoint** — `GET /wp-json/flavor-kitchen/v1/menu` returns all menu items as JSON, with optional `?category=` filter. Individual items available at `/menu/{id}`
- **Responsive design** — Mobile-first CSS with breakpoints at 480px, 768px, and 1024px. Collapsible hamburger navigation on smaller screens
- **Theme Customizer integration** — Restaurant contact info, address, cuisine type, price range, and social media links are all editable from Appearance > Customize
- **No external dependencies** — No jQuery, no third-party CSS frameworks. Vanilla JavaScript for form handling, menu filtering, and navigation

## File Structure

```
flavor-kitchen/
├── style.css               # Theme stylesheet (CSS reset, layout, components, responsive)
├── functions.php           # Theme setup, CPTs, AJAX handlers, REST API, schema markup
├── header.php              # Site header with navigation
├── footer.php              # Site footer with hours, contact, social links
├── front-page.php          # Homepage template
├── page-menu.php           # Menu page template (Template Name: Menu)
├── page-about.php          # About page template (Template Name: About)
├── page-contact.php        # Contact page template (Template Name: Contact)
├── page-reservations.php   # Reservations template (Template Name: Reservations)
├── page.php                # Default page template
├── single.php              # Single post / menu item template
├── index.php               # Blog index / fallback template
├── 404.php                 # 404 error page
└── assets/
    └── js/
        └── main.js         # Navigation toggle, AJAX forms, menu filtering
```

## Setup

1. Upload the theme folder to `wp-content/themes/`
2. Activate the theme from Appearance > Themes
3. Create pages named "Menu", "About", "Contact", and "Reservations", then assign the corresponding page template to each
4. Set the "Menu" page template on the Menu page, "About" on the About page, etc.
5. Go to Settings > Reading and set the homepage to a static page (create a "Home" page)
6. Configure restaurant details under Appearance > Customize > Restaurant Information
7. Add menu items from the "Menu Items" section in the WordPress admin

## REST API

Retrieve menu items programmatically:

```
GET /wp-json/flavor-kitchen/v1/menu
GET /wp-json/flavor-kitchen/v1/menu?category=appetizers
GET /wp-json/flavor-kitchen/v1/menu/42
```

Response includes: `id`, `title`, `description`, `price`, `categories`, `tags`, `image`, `link`.

## Schema Markup

Every page includes `Restaurant` + `LocalBusiness` JSON-LD. The Menu page template additionally outputs a `Menu` schema with `MenuSection` and `MenuItem` entries generated from the actual menu item posts in the database.

## Requirements

- WordPress 6.0+
- PHP 7.4+
