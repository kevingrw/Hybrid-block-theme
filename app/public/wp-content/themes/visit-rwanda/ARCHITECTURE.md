# Visit Rwanda — Hybrid Block Theme Architecture

## Overview

Visit Rwanda is a custom **hybrid block theme** for WordPress 6.9.4, built to showcase Rwanda's wildlife, culture, and landscapes. It combines the modern WordPress block system (`theme.json`) with classic PHP template rendering to get the best of both worlds.

**Theme type:** Hybrid (Block + Classic)
**WordPress version:** 6.9.4
**PHP requirement:** 7.4+

---

## What Makes It Hybrid?

| Layer | Approach | Purpose |
|-------|----------|---------|
| Design tokens | Block (`theme.json`) | Colors, fonts, spacing, layout widths — single source of truth |
| Page rendering | Classic PHP | Template hierarchy with loops, conditionals, custom queries |
| Content editing | Block editor (Gutenberg) | All post/page content authored with blocks |
| Reusable sections | Block patterns | Hero banner, highlights grid — block markup registered via PHP |
| Theme logic | Classic `functions.php` | Menus, scripts, image sizes, user auth, login page styles |

A **pure block theme** uses HTML templates in `templates/` and the full Site Editor. A **pure classic theme** has no `theme.json`. This theme takes the design-system benefits of block themes while keeping the rendering flexibility of classic PHP templates.

---

## Color Palette (Nature/Safari)

| Token | Hex | Usage |
|-------|-----|-------|
| `primary` | `#2D5016` | Deep forest green — headings, links, buttons |
| `secondary` | `#8B6914` | Warm gold — accents, hover states, category badges |
| `accent` | `#5C3D2E` | Earth brown — hover states, secondary actions |
| `light` | `#F5F0E8` | Warm cream — section backgrounds, auth pages |
| `dark` | `#1A1A1A` | Near-black — body text, footer background |
| `white` | `#FFFFFF` | Pure white — page backgrounds, cards |

These are defined in `theme.json` and WordPress generates CSS custom properties:
```css
var(--wp--preset--color--primary)   /* #2D5016 */
var(--wp--preset--color--secondary) /* #8B6914 */
/* etc. */
```

---

## Typography

| Role | Font Family | Weight | Source |
|------|-------------|--------|--------|
| Headings | Playfair Display | 400, 600, 700 | Google Fonts |
| Body | Inter | 400, 500, 600 | Google Fonts |

Defined in `theme.json` as `fontFamilies` and loaded via `functions.php`.

---

## File Structure

```
visit-rwanda/
├── style.css                   # Theme metadata (name, version, description)
├── theme.json                  # Design system — colors, fonts, spacing, layout
├── functions.php               # Theme setup, auth, login styles, patterns
│
├── header.php                  # Sticky nav bar + auth state links
├── footer.php                  # Dark footer + Unsplash attribution
│
├── front-page.php              # Homepage: hero, highlights, CTA, latest posts
├── home.php                    # Blog archive: header banner + post card grid
├── single.php                  # Single blog post: hero image, content, tags, nav
├── page.php                    # Generic page template
├── page-login.php              # Custom frontend login form
├── page-register.php           # Custom frontend registration form
├── author.php                  # Author profile: avatar, bio, post grid
├── 404.php                     # Not found page
├── index.php                   # Fallback template
│
├── assets/
│   └── css/
│       └── theme.css           # All component styles (~1200 lines)
│
├── inc/
│   └── template-tags.php       # Helper functions (posted_on, posted_by)
│
└── patterns/
    ├── hero.php                # Full-width hero block pattern
    └── highlights.php          # 3-column card block pattern
```

**Total: 18 files**

---

## Template Hierarchy

```
Incoming Request             → Template File Used
───────────────────────────  → ─────────────────────
Homepage (static front)      → front-page.php
Blog posts page              → home.php
Single blog post             → single.php
Static page                  → page.php
Page with slug "login"       → page-login.php
Page with slug "register"    → page-register.php
Author archive               → author.php
404 Not Found                → 404.php
Any other fallback           → index.php
```

All templates call `get_header()` and `get_footer()` for shared structure.

---

## Component Breakdown

### 1. Header (`header.php`)
- **Sticky** positioning with z-index layering
- Site branding with text logo ("Visit Rwanda" in Playfair Display)
- Primary navigation menu (`wp_nav_menu`)
- Mobile hamburger toggle with JS (3-bar icon → slide-down menu)
- **Auth state links:**
  - Logged out: "Sign In" + "Register" buttons
  - Logged in: "Write a Post" (gold button) + "Dashboard" link

### 2. Homepage (`front-page.php`)
- **Hero section:** Full-viewport Unsplash background with dark overlay, heading, subtitle, CTA button
- **Highlights grid:** 3 cards (Wildlife & Gorillas, Culture & Heritage, Landscapes & Nature) with images, titles, descriptions
- **CTA section:** Green overlay background with call-to-action
- **Latest posts:** `WP_Query` pulling 3 most recent published posts in card grid

### 3. Blog Archive (`home.php`)
- **Page header:** Unsplash background banner with title/subtitle
- **Post grid:** 3-column responsive grid of post cards
- Each card: featured image, category badges, title, date, excerpt, "Read More" link
- Pagination at bottom

### 4. Single Post (`single.php`)
- **Hero image:** Full-width featured image (500px max height, `object-fit: cover`)
- **Post header:** Categories, title, date + author meta
- **Content:** `the_content()` with styled typography (blockquotes, headings, images)
- **Tags:** Styled tag links in footer
- **Post navigation:** Previous/next post links
- **Comments:** Standard WordPress comment template

### 5. Auth System
- **Registration:** Frontend form → `visit_rwanda_handle_registration()` → `wp_create_user()` with Contributor role
- **Login:** Frontend form → `visit_rwanda_handle_login()` → `wp_signon()`
- **Security:** Nonce verification, input sanitization, transient-based error messages
- **WP Login page:** Custom CSS via `login_enqueue_scripts` hook — Rwanda hills background, green overlay, themed form
- **Redirect:** Logged-in users hitting `/login/` or `/register/` are sent to homepage

### 6. Author Profiles (`author.php`)
- **Header:** Gravatar avatar (120px, circular), display name, bio, published post count
- **Post grid:** Same card layout as blog archive, filtered to author's posts

### 7. Block Patterns
Registered under the `visit-rwanda` category:
- **`visit-rwanda/hero`** — Cover block with heading, paragraph, button
- **`visit-rwanda/highlights`** — Group block with 3 columns, each containing image + heading + paragraph

### 8. Footer (`footer.php`)
- **Top section:** Brand name + tagline (left) and footer nav menu (right)
- **Bottom section:** Copyright + Unsplash attribution
- Dark background (`#1A1A1A`) with light text
- Mobile: stacks vertically

---

## Styling Architecture

```
theme.json
  └── Generates CSS custom properties (--wp--preset--color--*, --wp--preset--font-family--*, etc.)

style.css
  └── Theme metadata only (no styles)

assets/css/theme.css
  └── All component styles organized by section:
      ├── Reset & Base
      ├── Layout (.container)
      ├── Buttons (.btn variants)
      ├── Header & Navigation
      ├── Hero Section
      ├── Section Titles
      ├── Highlights Grid
      ├── CTA Section
      ├── Page Headers
      ├── Post Grid & Cards
      ├── Single Post
      ├── Latest Posts
      ├── Pagination
      ├── 404 Page
      ├── Footer
      ├── Auth Pages (Login / Register)
      ├── Author Profile
      ├── Header Auth Links
      └── WP Block Editor Overrides

functions.php (inline)
  └── wp-login.php page styles via login_enqueue_scripts hook
```

**Responsive breakpoints:**
- `960px` — Post grid drops from 3 to 2 columns
- `768px` — Mobile nav, single-column grids, stacked footer
- `600px` — Author profile stacks, post navigation stacks
- `782px` — Admin bar offset adjustment

---

## User Roles & Content Flow

```
                    ┌──────────────┐
                    │   Visitor    │
                    └──────┬───────┘
                           │
                    Clicks "Register"
                           │
                    ┌──────▼───────┐
                    │  Contributor │  (default role)
                    └──────┬───────┘
                           │
                    Writes blog post
                    (WP Admin → Posts → Add New)
                           │
                    ┌──────▼───────┐
                    │   Pending    │  (awaits review)
                    │   Review     │
                    └──────┬───────┘
                           │
                    Admin approves
                           │
                    ┌──────▼───────┐
                    │  Published   │  (visible on blog)
                    └──────────────┘
```

**Contributor capabilities:**
- Write and edit their own posts
- Cannot publish directly
- Cannot upload media (admin must add images)
- Cannot edit other users' posts

---

## Image Strategy

| Context | Source | Method |
|---------|--------|--------|
| Hero backgrounds | Unsplash | Direct URL in templates |
| Highlight cards | Unsplash | Direct URL in templates |
| Blog header | Unsplash | Direct URL in templates |
| CTA background | Unsplash | Direct URL in templates |
| WP Login background | Unsplash | Direct URL in functions.php |
| Blog post images | User uploads | `wp-content/uploads/` via media library |

Unsplash images are free to use under the [Unsplash License](https://unsplash.com/license). Attribution is provided in the footer.

---

## Setup Instructions

### 1. Activate Theme
WP Admin → Appearance → Themes → "Visit Rwanda" → Activate

### 2. Create Required Pages
| Page Title | Slug | Template |
|-----------|------|----------|
| Home | `home` (or any) | — (set as static front page) |
| Blog | `blog` | — (set as posts page) |
| About Rwanda | `about-rwanda` | Default |
| Contact | `contact` | Default |
| Login | `login` | Login Page |
| Register | `register` | Register Page |

### 3. Configure Reading Settings
WP Admin → Settings → Reading:
- "Your homepage displays" → **A static page**
- Homepage → select "Home"
- Posts page → select "Blog"

### 4. Create Navigation Menu
WP Admin → Appearance → Menus:
- Create "Primary Menu" with: Home, About Rwanda, Blog, Contact
- Assign to "Primary Menu" location
- Optionally create "Footer Menu" for footer links

### 5. Start Blogging
- WP Admin → Posts → Add New
- Add a featured image (recommended: 1200x675px)
- Write content using the block editor
- Publish

---

## Dependencies

| Dependency | Type | Purpose |
|-----------|------|---------|
| WordPress 6.0+ | Core | Block patterns, theme.json v2/v3 support |
| PHP 7.4+ | Runtime | Null coalescing, typed properties |
| Google Fonts CDN | External | Playfair Display + Inter font loading |
| Unsplash CDN | External | Showcase images (hero, highlights, backgrounds) |

No plugins required. No build tools needed. No JavaScript frameworks.
