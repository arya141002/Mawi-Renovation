# MawiRenovation - Professional Construction Services Website

A professional, responsive landing page for MawiRenovation, a construction services company based in Malaysia.

## Features

- **Bootstrap 5 Powered** - Professional, modern design with Bootstrap framework
- **Fully Responsive** - Mobile-first design that works on all devices
- **Database Integration** - MySQL database with PHP backend
- **Admin Panel** - Complete content management system
- **WhatsApp Integration** - Floating chat button for instant communication
- **Dynamic Content** - Services, projects, testimonials managed through database
- **SEO Optimized** - Proper meta tags and semantic HTML
- **Performance Optimized** - Fast loading with optimized assets
- **Smooth Animations** - Professional hover effects and scroll animations
- **Accessibility Ready** - WCAG compliant design

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Libraries**: Font Awesome 6.4
- **Fonts**: Google Fonts (Poppins)

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone or Download** the project files to your web server directory

2. **Create Database**
   ```sql
   CREATE DATABASE mawirenovation;
   ```

3. **Import Database Schema**
   ```bash
   mysql -u your_username -p mawirenovation < database/mawirenovation.sql
   ```

4. **Configure Database Connection**
   Edit `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'mawirenovation');
   ```

5. **Set Permissions**
   Make sure the web server has read/write permissions for:
   - All PHP files
   - Assets directory

## Project Structure

```
mawirenovation/
├── admin/              # Admin panel files
│   ├── dashboard.php
│   ├── services.php
│   ├── projects.php
│   ├── testimonials.php
│   ├── settings.php
│   ├── login.php
│   └── logout.php
├── assets/             # Frontend assets
│   ├── css/
│   │   ├── style.css
│   │   └── responsive.css
│   ├── js/
│   │   ├── main.js
│   │   └── admin.js
│   └── images/         # Image assets
├── config/
│   └── database.php    # Database configuration
├── database/
│   └── mawirenovation.sql  # Database schema
├── index.php           # Main landing page
└── README.md
```

## Admin Panel Access

**URL**: `/admin/login.php`

**Default Credentials**:
- Username: `admin`
- Password: `mawirenovation123`

### Admin Features

- Dashboard with statistics
- Service management (add/edit/delete)
- Project portfolio management
- Testimonial management
- Company settings configuration
- Responsive admin interface

## Customization

### Changing Colors
Edit the CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #27ae60;
}
```

### Adding New Services
1. Login to admin panel
2. Go to Services section
3. Click "Add New Service"
4. Fill in service details with Font Awesome icon class

### Updating Contact Information
1. Login to admin panel
2. Go to Settings section
3. Update company information
4. Save changes

## WhatsApp Integration

The floating WhatsApp button is automatically configured with your company's WhatsApp number. To update:

1. In admin panel → Settings
2. Update the WhatsApp number
3. The button will automatically use the new number

## SEO Features

- Proper meta tags for title and description
- Semantic HTML structure
- Mobile-responsive design
- Fast loading times
- Clean URL structure

## Performance Optimization

- Minified CSS and JavaScript
- Image optimization
- Database query optimization
- Caching ready structure
- Lazy loading for images

## Security Features

- Admin authentication
- SQL injection prevention (prepared statements)
- XSS protection (HTML escaping)
- Secure session management

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Support

For technical support or customization requests, please contact the development team.

## License

This project is proprietary software for MawiRenovation. All rights reserved.

---

**Developed with ❤️ for MawiRenovation**