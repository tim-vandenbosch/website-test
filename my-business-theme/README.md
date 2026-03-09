# My Business Theme

A professional, responsive WordPress theme with pre-built pages for **Home**, **Services** (Hosting, Website Building, Intranets) and **About**. Designed to be easily extensible so you can add more services in the future without touching core theme files.

---

## Quick Start

1. Copy the `my-business-theme` folder into `wp-content/themes/`.
2. Activate the theme in **Appearance → Themes**.
3. All pages are created automatically on activation:
   - **Home** (set as the static front page)
   - **Services** (overview page)
     - **Hosting** (child of Services)
     - **Website Building** (child of Services)
     - **Intranets** (child of Services)
   - **About**
4. A **Primary Menu** is also created and assigned automatically.

---

## Adding More Services

Services are defined in `functions.php` via the `mbt_get_services()` function. To add a new service without editing the theme, hook into the `mbt_services` filter — for example in a child theme's `functions.php` or a custom plugin:

```php
add_filter( 'mbt_services', function ( array $services ) : array {
    $services[] = [
        'title'       => __( 'Cloud Solutions', 'my-business-theme' ),
        'slug'        => 'cloud-solutions',
        'icon'        => '☁️',
        'description' => __( 'Scalable cloud infrastructure for your business.', 'my-business-theme' ),
    ];
    return $services;
} );
```

After adding the filter, run the helper function once to create the new page:

```php
add_action( 'init', function () {
    $services_page = get_page_by_path( 'services' );
    mbt_maybe_create_page(
        __( 'Cloud Solutions', 'my-business-theme' ),
        'cloud-solutions',
        __( 'Scalable cloud infrastructure for your business.', 'my-business-theme' ),
        $services_page ? $services_page->ID : 0,
        'template-service.php'
    );
} );
```

### Adding features to new service pages

Each service page uses `template-service.php`, which reads a per-service feature list from the `mbt_service_features` filter:

```php
add_filter( 'mbt_service_features', function ( array $features, string $slug ) : array {
    if ( 'cloud-solutions' === $slug ) {
        $features['cloud-solutions'] = [
            [ 'title' => 'Auto-scaling',   'body' => 'Resources scale with demand automatically.' ],
            [ 'title' => 'Global CDN',     'body' => 'Content delivered from edge nodes worldwide.' ],
        ];
    }
    return $features;
}, 10, 2 );
```

---

## Template Hierarchy

| URL / page      | Template file           |
|-----------------|-------------------------|
| Home (front)    | `front-page.php`        |
| /services/      | `page-services.php`     |
| /about/         | `page-about.php`        |
| Any service     | `template-service.php`  |
| Any other page  | `page.php`              |
| Fallback        | `index.php`             |

---

## Theme Customisation

| Customise      | Where                                           |
|----------------|-------------------------------------------------|
| Colours / fonts | CSS custom properties at the top of `style.css` |
| Site logo      | **Appearance → Customize → Site Identity**      |
| Navigation     | **Appearance → Menus**                          |
| Widgets        | **Appearance → Widgets** (Sidebar widget area)  |
