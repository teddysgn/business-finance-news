# WebNews Project

## Recent Updates

### Footer Dynamic Data Implementation

Footer.blade.php now uses dynamic data from MasterController and News_Setting database. The footer includes:

#### Features:

-   **Site Information**: Dynamic site name, logo, description from settings
-   **Contact Info**: Email, phone, address, hotline from database
-   **Social Media**: Facebook, Twitter, YouTube, Instagram, TikTok links
-   **Management**: Editor-in-chief, deputy editors, license information
-   **Quick Links**: Dynamic category links + static policy pages
-   **Back to Top**: Smooth scroll to top functionality
-   **Mobile App**: iOS/Android download links (if configured)

#### Database Settings Added:

```
- site_name, site_description, site_keywords
- contact_email, contact_phone, contact_address, contact_hotline
- social_facebook, social_twitter, social_youtube, social_instagram, social_tiktok
- editor_in_chief, deputy_editor_1, deputy_editor_2
- license_number, license_date
- copyright_text, copyright_disclaimer
- about_url, terms_url, privacy_url, advertising_url, careers_url, contact_url
- mobile_app_ios, mobile_app_android
- google_analytics_id, facebook_pixel_id
```

#### Usage:

```bash
# Run seeder to populate footer settings
php artisan db:seed --class=NewsSettingSeeder

# Settings are automatically loaded in MasterController
# and available in all views via $master variable
```

#### Footer Structure:

1. **About Section**: Logo, site description, social media links
2. **Contact Section**: Address, phone, email, hotline
3. **Management Section**: Editors, license information
4. **Quick Links**: Home, categories, policy pages
5. **Copyright**: Dynamic copyright text with current year
6. **Security Badges**: DMCA, SSL, Government verification
7. **Mobile Apps**: Download links (optional)
8. **Back to Top**: Floating button with smooth scroll

All data is now dynamic and can be managed through the admin panel or database settings.

---

## Installation
