# TexEurop Website — User Manual

> **Version:** 1.0  
> **Platform:** Laravel 13.8 / PHP 8.3+ / MySQL  
> **Last Updated:** August 2026

---

## 1. Overview

TexEurop is a B2B information website for the Bangladesh-based garments industry, connecting foreign buyers with Bangladeshi garment manufacturers.

**Tech Stack:** Laravel 13.8, PHP 8.3+, MySQL, Blade, Tailwind CSS v4, Vite 8

**Key Features:**
- Public website with product catalog, supplier directory, careers, certifications
- Admin panel with full CMS, RBAC, DPP system, SOC monitoring
- Multi-language support (EN, RU, DE, FR, IT)
- Digital Product Passport (EU-compliant) with QR codes
- Security: 2FA, CAPTCHA, IP blocking, CSP, honeypot

---

## 2. Getting Started

### Installation

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate && php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

### Default Admin Credentials

| Field | Value |
|-------|-------|
| URL | `http://your-domain.com/admin` |
| Email | `admin@texeurop.com` |
| Password | `password` |

> Change the default password immediately after first login.

---

## 3. Admin Panel

### Sidebar Sections

| Section | Modules |
|---------|---------|
| System | Dashboard, Users, Roles/RBAC, Form Builder, Ban Manager |
| Content | Posts, Page Builder, Menu Builder, Notices, Translations, Content Blocks |
| Appearance | Website Setup, Hero Slider, Header Banner, Footer Layout |
| Media | Image Albums, Single Images, Video Gallery |
| Product Catalog | Categories, Products, Documents, DPP (Buyers, Categories, Subcategories, Suppliers) |
| Communications | Clients, Awards, Contact Details, Subscribers, Submissions |
| Careers | Job Circulars, Resumes |
| Design & Layout | Section Manager, Theme Customizer, Image Optimization, Developer Dashboard, Templates |
| Integrations | Social Planner |
| SOC | SOC Dashboard |

> Menu visibility is permission-based. Users only see modules they have access to.

---

## 4. Public Website Routes

| Route | Description |
|-------|-------------|
| `/` | Homepage |
| `/catalog` | Product catalog |
| `/catalog/{slug}` | Category products |
| `/contact` | Contact page |
| `/careers` | Job listings |
| `/careers/{id}` | Job detail |
| `/industry` | Industry overview |
| `/supplier-directory` | Supplier search |
| `/supply-chain` | Supply chain info |
| `/certifications` | Certifications listing |
| `/certifications/{id}/{slug}` | Certification detail |
| `/partners/{slug}` | Client detail |
| `/resources` | News, blog, downloads |
| `/sustainability` | Sustainability page |
| `/dpp/{uid}` | Public DPP (QR scan) |
| `/dpp/{uid}/tag` | Printable QR tag |
| `/{slug}` | Dynamic pages |
| `/lang/{locale}` | Language switch |

---

## 5. Content Management

- **Blog Posts** — Create/edit/delete with draft/published status and featured images
- **Page Builder** — Visual layout builder with multiple column layouts and SEO metadata
- **Menu Builder** — Create navigation menus with nested items
- **Content Blocks** — Reusable content organized by groups (sustainability, certifications, offices)
- **Translations** — Manage multi-language translations with scan and auto-fill
- **Hero Slider** — Create/reorder slides with Ken Burns animation
- **Section Manager** — Enable/disable and reorder homepage sections
- **Theme Customizer** — Customize site-wide colors (primary, accent, text, background)
- **Image Albums** — Create albums with multiple images, alt text, and sort order

---

## 6. User & Role Management (RBAC)

### Built-in Roles

| Role | Description |
|------|-------------|
| `super-admin` | Full system access (cannot be deleted) |
| `editor` | Content management access (cannot be deleted) |
| `moderator` | Content moderation access (cannot be deleted) |

### Creating a Role

1. Navigate to **Roles > Create**
2. Enter display name (auto-generates system name)
3. Select permissions from the grid (30+ permission types)
4. Click **Create Role**

### User CRUD Operations

| Operation | Permission Required |
|-----------|-------------------|
| List users | `view-users` |
| Create user | `create-users` |
| Edit user | `edit-users` |
| Delete user | `delete-users` |
| View activity | `edit-users` |
| Reset password | `edit-users` |

**User Features:** Activity logging, ban support, 2FA via email OTP, MAC binding

**Permission Resolution:** Dual format (route: `view-posts`, dot: `post.read`). Super Admin bypasses all checks.

---

## 7. Digital Product Passport (DPP)

### Creating a Passport

1. Navigate to **DPP > Create**
2. Select buyer, enter passport UID
3. Fill product details (name, SKU, category)
4. Add materials with supplier info
5. Add certifications with validity dates
6. Save

### DPP Import (Excel)

1. Download the Excel template from **DPP > Import**
2. Fill in product data
3. Upload and system validates/imports

### Supporting Entities

| Entity | Path |
|--------|------|
| Buyers | Admin > DPP > Buyers |
| Categories | Admin > DPP > Categories |
| Subcategories | Admin > DPP > Subcategories |
| Suppliers | Admin > DPP > Suppliers |

### Public DPP

QR codes link to `/dpp/{passport_uid}` showing product info, materials, supply chain, certifications, and environmental footprint.

---

## 8. Security Operations Center (SOC)

| Feature | Description |
|---------|-------------|
| Visitor Log | Track visitors with IP, browser, OS |
| Download Log | Monitor file download activity |
| Security Log/Test | Run vulnerability scans |
| Performance | Website performance testing |
| Image Optimization | Batch optimize uploaded images |
| DNS Speed | DNS resolution testing |
| Web Crawler | Crawl and archive website content |
| IP Blocking | Block IPs or countries |
| VPN Toggle | Enable/disable VPN detection |

---

## 9. Developer Dashboard

| Feature | Description |
|---------|-------------|
| Table Browser | View table structures and data with inline CRUD |
| Migrations | Run pending migrations |
| Seeders | Run database seeders |
| Security Settings | Toggle security headers, CSP |
| Mail/SMS Settings | Configure SMTP |
| Maintenance Mode | Toggle maintenance mode |
| MySQL Status | View/kill queries, optimize tables |

---

## 10. Troubleshooting

| Issue | Solution |
|-------|----------|
| Blank page | Check `storage/logs/laravel.log`, ensure `APP_DEBUG=true` |
| CSRF token mismatch | Clear browser cookies, ensure form has `@csrf` |
| Images not loading | Run `php artisan storage:link` |
| 500 Server Error | Check PHP 8.3+, run `composer install` |
| Database connection | Verify `.env` DB settings, ensure MySQL is running |
| View not found | Run `php artisan view:clear && php artisan view:cache` |
| Route not defined | Run `php artisan route:cache` |
| Permission denied | Check user roles and permissions in admin panel |

### Clear All Caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

---

## 11. Helpers Reference

| Helper | Usage |
|--------|-------|
| `__t('key', 'fallback')` | Translation helper with fallback |
| `cb('key')` | Get content block field by key |
| `cbGroup('group')` | Get all content blocks in a group |
| `cbFirst('group')` | Get first content block in a group |
| `optimizeUploadedImage($file, $path)` | Upload and optimize image |

---

*End of User Manual*
