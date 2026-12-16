# Apple Store Catalog Concept

A server-rendered PHP catalog concept with reusable header and footer partials, dynamic stock badges, responsive styling, and locally stored product photos. This is an independent student project and is not affiliated with Apple Inc. Product prices and stock counts are examples.

## Run locally

From this directory, start PHP's built-in development server:

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>. PHP must be installed locally.

The same project can be placed in an XAMPP `htdocs` folder and opened at `http://localhost/tech-store-catalog/`.

## GitHub Pages

GitHub Pages cannot execute PHP at request time. The included Actions workflow renders `index.php` to static HTML during deployment, then publishes that HTML with its stylesheet and local photos. The source remains a PHP project for local use and coursework.

## Product photos

The local WebP photos are sourced from Unsplash so the catalog does not depend on remote image embeds. They are included in `assets/`.
