# Sage ACF Vibe Trial - Performance Guidelines

## Overview
This document outlines performance best practices and optimization strategies for the Sage ACF Vibe Trial project. Follow these guidelines to ensure optimal frontend and backend performance.

## 1. Frontend Performance (Tailwind + Sage + ACF Blocks)

### Critical Rendering Path
```
resources/css/app.css (Tailwind directives pre-included)
├── Purge unused CSS in production
├── Critical CSS extraction for above-the-fold content
└── Preload key fonts & hero images
```

### Bundle Optimization (`resources/js/post-grid.js`)
```
✅ Use Vite for fast HMR & production builds
✅ Tree-shake unused JS imports
✅ Lazy-load dynamic-post-grid interactions
✅ Implement IntersectionObserver for icon-card-section animations
```

### ACF Block Performance
```
icon-card-section.php → icon-card-section.blade.php
├── Cache block output with transients (1hr TTL)
├── Limit repeater fields to 12 items max
└── Use `acf_register_block_type()` with `render_callback`

dynamic-post-grid.php → dynamic-post-grid.blade.php  
├── REST API pagination (inc/rest-api.php)
├── Virtual pagination (no page reloads)
└── Image optimization (WordPress core + ACF image sizes)
```

## 2. REST API Performance (inc/rest-api.php)

### Endpoint Optimization
```php
// Cache responses for 5 minutes
set_transient('post_grid_data', $data, 5 * MINUTE_IN_SECONDS);

// Query optimization
$posts = get_posts([
    'posts_per_page' => 12,
    'post_status' => 'publish',
    'no_found_rows' => true, // Critical for performance
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false
]);
```

### Rate Limiting
```
✅ 100 requests/minute per IP
✅ Cache identical requests
✅ Validate query parameters early
```

## 3. WordPress Core Optimizations

### Sage Theme Specific
```
✅ Composer autoloader optimization
✅ Sage 11 Vite builds (no Webpack bloat)
✅ preg_replace performance (PERFORMANCE.md monitoring)
```

### Database
```
✅ Index custom meta fields used in dynamic-post-grid
✅ Use `WP_Query` with `fields => 'ids'` when possible
✅ Object cache (Redis/Memcached recommended)
```

## 4. Production Checklist

```
[ ] Tailwind CSS purged (< 10KB gzipped)
[ ] JS bundle < 50KB gzipped  
[ ] LCP < 2.5s, FID < 100ms, CLS < 0.1
[ ] REST API responses < 200ms (cached)
[ ] ACF blocks render < 100ms each
[ ] PageSpeed Insights: 95+ mobile score
[ ] GTmetrix: A grade
```

## 5. Monitoring Commands

```bash
# Build for production
composer build

# Analyze bundle sizes
npx vite-bundle-analyzer dist/assets/

# REST API performance test
curl -w "%{time_total}\n" "https://yoursite.com/wp-json/vibe/v1/posts"
```

## 6. Quick Wins (Immediate Impact)

1. **Add to functions.php:**
```php
// Disable unnecessary WordPress features
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
add_filter('emoji_svg_url', '__return_false');
```

2. **Image Optimization:**
```
Add to ACF image fields: "large", "medium_large", "1536x1536", "2048x2048"
Use `wp_get_attachment_image_srcset()` in templates
```

3. **Critical CSS:**
```
Extract ~2KB above-the-fold styles from app.css
Inline in `<head>` via `wp_head` action
```

---

**Performance SLA Targets:**
- Homepage load: < 2s
- Block render time: < 100ms  
- REST API: < 200ms cached / < 500ms uncached
- Core Web Vitals: All green

Clone this repo and implement these optimizations to achieve production-ready performance!

