# Karunesh Remedies - Modern Pharmaceutical Website

A modern, corporate pharmaceutical website built with **HTML5**, **Tailwind CSS**, **Vanilla JavaScript**, and **PHP** for Apache/cPanel hosting.

## 📋 Project Overview

This is a complete website rebuild for Karunesh Remedies pharmaceutical company featuring:

- ✅ Modern corporate pharmaceutical branding
- ✅ Responsive design (mobile-first)
- ✅ Global client trust-focused UI
- ✅ SEO-optimized pages
- ✅ Secure contact forms with CSRF protection
- ✅ Fast loading & production-ready
- ✅ No Node.js dependencies (PHP-only backend)
- ✅ Apache/cPanel ready

---

## 🗂️ Project Structure

```
public_html/
├── index.php                      # Main router/entry point
├── .htaccess                      # Apache configuration
├── tailwind.config.js             # Tailwind CSS config
├── src/
│   └── input.css                  # Tailwind source CSS
│
├── includes/
│   ├── header.php                 # HTML head & navigation
│   ├── footer.php                 # Footer & closing tags
│   ├── nav.php                    # Navigation bar
│   ├── seo.php                    # SEO metadata
│   └── functions.php              # Utility functions
│
├── pages/
│   ├── home.php                   # Homepage
│   ├── about-us.php               # Company info
│   ├── services.php               # Services page
│   ├── products.php               # Products overview
│   ├── quality-control.php        # Quality assurance
│   ├── projects.php               # Case studies
│   ├── careers.php                # Recruitment
│   ├── contact-us.php             # Contact form
│   └── blog.php                   # News & blog
│
├── products/
│   ├── bulk-drug-api.php          # Bulk drugs info
│   ├── api-intermediates.php      # API products
│   └── manufacturing.php          # Manufacturing services
│
├── forms/
│   ├── contact-submit.php         # Contact handler
│   └── newsletter-submit.php      # Newsletter handler
│
├── assets/
│   ├── css/
│   │   └── tailwind.min.css       # Compiled Tailwind CSS
│   ├── js/
│   │   └── main.js                # Frontend JavaScript
│   ├── images/                    # Images folder
│   └── fonts/                     # Custom fonts (if needed)
│
├── TAILWIND_SETUP.md              # CSS build instructions
└── README.md                       # This file
```

---

## 🚀 Quick Start

### Prerequisites

- PHP 8.0+ (for Apache/cPanel)
- Apache web server
- cPanel account (for deployment)
- Modern browser (Chrome, Firefox, Safari, Edge)

### Local Development

1. **Clone/Download the project**
   ```bash
   cd /path/to/project/kp/public_html
   ```

2. **For quick testing with CDN CSS** (no build required):
   - Files are ready to use immediately
   - CSS uses Tailwind CDN or pre-compiled CSS
   - Just open `index.php` in your browser

3. **For production with optimized CSS**:
   - See [TAILWIND_SETUP.md](TAILWIND_SETUP.md) for build instructions
   - Pre-compiled CSS is included in `assets/css/tailwind.min.css`

### Deployment to cPanel

1. **Compress the project**
   ```bash
   zip -r karunesh-remedies.zip public_html/
   ```

2. **Upload via cPanel File Manager**
   - Login to cPanel
   - Go to File Manager → public_html/
   - Upload `karunesh-remedies.zip`
   - Extract the files

3. **Configure permissions**
   ```bash
   chmod 755 public_html
   chmod 644 public_html/*.php
   chmod 755 public_html/forms
   ```

4. **Update email settings** in `forms/contact-submit.php`:
   - Change `info@karuneshremedies.in` to your actual email
   - Update phone numbers and address in page files

---

## 🎨 Design System

### Color Palette (Professional API Manufacturing)

| Color | HEX | Usage |
|-------|-----|-------|
| Primary Cyan | `#1B93AA` | Main brand color, buttons & links |
| Secondary Yellow | `#E7E640` | Accent elements, highlights |
| Slate 900 | `#0F172A` | Headings |
| Slate 700 | `#475569` | Body text |
| Light Gray | `#F8FAFC` | Background |

### Typography

- **Primary Font**: Inter (via Google Fonts) - Body text
- **Heading Font**: Montserrat - Headlines and titles
- **Accent Font**: Playfair Display - Decorative/elegant text
- **Fallback**: system-ui, sans-serif
- **Weights**: 300, 400, 500, 600, 700, 800

---

## 📄 Pages & Features

### Core Pages

1. **Home** - Hero section, trust indicators, CTA
2. **About Us** - Company story, mission, vision, values, team
3. **Services** - Service offerings, process, capabilities
4. **Products** - Product categories with detailed pages
5. **Quality Control** - Testing methods, certifications
6. **Projects** - Case studies and success stories
7. **Careers** - Job listings, company culture
8. **Contact Us** - Contact form with CSRF protection
9. **Blog** - Industry news and updates

### Product Sub-Pages

- **Bulk Drug API** - Bulk pharmaceutical products
- **API Intermediates** - Advanced pharmaceutical ingredients
- **Manufacturing** - Contract manufacturing & custom synthesis

---

## 🔒 Security Features

### Implemented

- ✅ CSRF token protection on forms
- ✅ HTML entity escaping
- ✅ Input sanitization
- ✅ Email validation
- ✅ Apache security headers
- ✅ No sensitive data in code

### To Add

- Add rate limiting for forms
- Implement email verification
- Use environment variables for email configuration
- Add logging for form submissions

---

## 📱 Responsive Design

The website is fully responsive with breakpoints:
- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

All components are tested for:
- Touch interactions
- Small screens
- Fast loading
- SEO compatibility

---

## 🚀 Performance Optimization

### Included

- ✅ Minimized CSS (Tailwind)
- ✅ Gzip compression (.htaccess)
- ✅ Browser caching headers
- ✅ Lazy loading ready
- ✅ Semantic HTML

### To Implement

- Image optimization (WebP format)
- Lazy loading images
- Minify JavaScript
- CDN integration
- Database caching

---

## 📊 SEO Optimization

### Built-In

- ✅ Semantic HTML5
- ✅ Meta tags (title, description)
- ✅ Open Graph tags
- ✅ Schema.org Organization markup
- ✅ Mobile-friendly design
- ✅ Fast loading

### To Add

- XML sitemap
- robots.txt configuration
- Structured data for products
- Blog schema markup
- Breadcrumb navigation

---

## 🔧 Configuration

### Email Settings

Edit `forms/contact-submit.php`:
```php
$to = 'your-email@domain.com';  // Change this
```

### Company Information

Update in page files:
- Phone numbers
- Email addresses
- Company address
- Social media links
- Contact information

### Contact Form

The contact form includes:
- CSRF protection
- Email validation
- Sanitization
- Subject categorization
- Message formatting

---

## 📞 Contact Form Fields

- Full Name (required)
- Email (required, validated)
- Phone Number (optional)
- Company Name (optional)
- Subject (required, dropdown)
- Message (required)
- CSRF Token (automatic)

---

## 🎯 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

---

## 📈 Monitoring & Analytics

To add Google Analytics:

1. Add to `includes/header.php`:
```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_ID');
</script>
```

2. Replace `GA_ID` with your Google Analytics tracking ID

---

## 🛠️ Customization Guide

### Adding a New Page

1. Create `pages/new-page.php`
2. Add to `$allowed_pages` array in `index.php`
3. Add to navigation in `includes/nav.php`
4. Add page title/description in `includes/functions.php`

### Changing Colors

1. Edit color values in page CSS classes
2. Or update Tailwind config in `tailwind.config.js`
3. Rebuild CSS if using build process

### Adding Images

1. Place images in `assets/images/`
2. Reference as: `<?php echo ASSETS_URL; ?>/images/filename.png`
3. Optimize images before uploading

---

## 🐛 Troubleshooting

### Common Issues

**Pages not loading**
- Check PHP version (needs 8.0+)
- Verify `.htaccess` is in root
- Check file permissions (755 for dirs, 644 for files)

**Styling not showing**
- Build/download Tailwind CSS
- Check CSS file path in header.php
- Clear browser cache (Ctrl+Shift+Delete)

**Contact form not sending**
- Configure email address in `forms/contact-submit.php`
- Check server mail configuration
- Verify email spam filters

**Mobile menu not working**
- Check JavaScript is enabled
- Verify `assets/js/main.js` is loaded
- Check browser console for errors

---

## 📚 Resources

- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [PHP Documentation](https://www.php.net/manual/)
- [HTML5 Guide](https://developer.mozilla.org/en-US/docs/Web/HTML)
- [SEO Best Practices](https://developers.google.com/search)

---

## 📝 License & Credits

Built for: **Karunesh Remedies Pharmaceutical**

Technology Stack:
- HTML5
- Tailwind CSS 3
- Vanilla JavaScript
- PHP 8.x
- Apache Server

---

## ✅ Deployment Checklist

Before going live:

- [ ] Update all company information
- [ ] Add company logo & images
- [ ] Configure email addresses
- [ ] Test all forms
- [ ] Test responsive design
- [ ] Add Google Analytics
- [ ] Set up SSL certificate
- [ ] Configure email service
- [ ] Update robots.txt
- [ ] Add XML sitemap
- [ ] Test form submissions
- [ ] Verify mobile functionality
- [ ] Test on real devices
- [ ] Check page load speed
- [ ] Review SEO tags

---

## 🚀 Next Steps

1. **Customize Content**: Update all text, images, and branding
2. **Add Products**: Update product information and pricing
3. **Configure Email**: Set up form email handling
4. **Deploy**: Upload to cPanel/Apache server
5. **Monitor**: Set up analytics and error logging
6. **Promote**: SEO optimization and social media integration

---

## 📧 Support

For issues or questions:
- Contact: info@karuneshremedies.in
- Website: https://www.karuneshremedies.in/

---

**Last Updated**: December 2024
**Version**: 1.0.0
