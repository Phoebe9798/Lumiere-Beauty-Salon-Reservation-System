# Lumière Beauty Salon - Staff Module

A comprehensive staff management system for Lumière Beauty Salon, built with HTML, CSS, JavaScript, and PHP/MySQL.

## Features

### Staff Dashboard
- **Welcome Screen**: Personalized greeting with staff name and role
- **Quick Overview**: Today's appointment statistics and performance metrics
- **Navigation**: Easy access to Daily Schedule and Performance pages
- **Profile Dropdown**: Quick access to profile settings and logout

### Daily Schedule Management
- **Date Picker**: Select any date to view appointments
- **Color-Coded Appointments**:
  - 🟢 Green: Booked and confirmed
  - 🔵 Blue: Completed (service finished successfully)
  - 🔴 Red: Cancelled or no-show
  - ⚪ Grey: Available/empty slots
- **Appointment Details**: Time, customer name, service, duration, and price
- **Status Updates**: Staff can mark appointments as completed, no-show, or cancelled
- **Real-time Updates**: Changes reflect immediately in the interface

### Performance Tracking
- **Key Metrics**:
  - Number of completed appointments
  - Monthly revenue generated
  - Customer ratings and reviews
  - Unique client count
- **Visual Charts**:
  - Monthly revenue trend (line chart)
  - Service distribution (pie chart)
- **Recent Activity**: Timeline of recent appointments and ratings
- **Performance Analytics**: Month-over-month comparisons

### Profile Management
- **Personal Information**: Update first name, last name, and phone number
- **Profile Image**: Upload and update staff profile picture
- **Password Management**: Secure password change with validation
- **Account Actions**: Data export and account deletion options
- **Form Validation**: Client-side and server-side validation

## Technology Stack

### Frontend
- **HTML5**: Semantic markup and accessibility
- **CSS3**: Custom properties, Flexbox, Grid, and responsive design
- **JavaScript**: Vanilla JS with modern ES6+ features
- **Chart.js**: Interactive charts for performance visualization
- **Font Awesome**: Professional icons
- **Google Fonts**: Playfair Display and Inter for typography

### Backend
- **PHP 8+**: Object-oriented programming with PDO
- **MySQL**: Relational database with optimized queries
- **Session Management**: Secure user authentication
- **API Endpoints**: RESTful architecture for data operations

### Database Schema
- **Staff**: Employee information and credentials
- **Services**: Salon services and pricing
- **Customers**: Client information and contact details
- **Appointments**: Booking records with status tracking
- **Ratings**: Customer feedback and ratings system

## Installation & Setup

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

### Installation Steps

1. **Clone or download the project files**
   ```bash
   # Place files in your web server's document root
   ```

2. **Create the database**
   ```sql
   -- Run the database_setup.sql file
   mysql -u root -p < database_setup.sql
   ```

3. **Configure database connection**
   ```php
   // Edit config.php with your database credentials
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'lumiere_salon');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   ```

4. **Set up the web server**
   - Point your web server to the project directory
   - Ensure PHP is properly configured
   - Set appropriate file permissions

5. **Access the application**
   - Navigate to `http://localhost/login.php`
   - Use demo credentials:
     - Email: `sarah.mitchell@lumiere.com`
     - Password: `password`

## File Structure

```
lumiere-staff-module/
├── index.html              # Staff dashboard (main page)
├── schedule.html           # Daily schedule management
├── performance.html        # Performance analytics
├── profile.html           # Profile settings
├── login.php              # Staff login page
├── config.php             # Database configuration
├── database_setup.sql     # Database schema and sample data
├── api/                   # API endpoints
│   ├── appointments.php   # Appointment management
│   ├── staff.php         # Staff profile management
│   └── performance.php   # Performance data
└── README.md             # This file
```

## Usage Guide

### Daily Operations
1. **Login** with staff credentials
2. **View Dashboard** for today's overview
3. **Check Schedule** for daily appointments
4. **Update Status** as services are completed
5. **Track Performance** through analytics

### Managing Appointments
1. Navigate to **Daily Schedule**
2. Select date using the date picker
3. View color-coded appointment list
4. Click action buttons to update status:
   - **Mark Complete**: Service finished successfully
   - **Mark No-Show**: Customer didn't arrive
   - **Cancel**: Appointment cancelled

### Performance Tracking
1. Go to **Performance** page
2. View key metrics cards
3. Analyze revenue trends and service distribution
4. Monitor recent activity timeline
5. Track customer ratings and feedback

### Profile Management
1. Click profile icon → Profile Settings
2. Update personal information
3. Change password securely
4. Upload profile picture
5. Export personal data if needed

## Design Philosophy

### User Experience
- **Intuitive Navigation**: Clear menu structure and breadcrumbs
- **Visual Hierarchy**: Important information prominently displayed
- **Responsive Design**: Works seamlessly on all devices
- **Accessibility**: WCAG 2.1 AA compliant with proper contrast ratios
- **Performance**: Optimized loading times and smooth interactions

### Visual Design
- **Elegant Aesthetic**: Soft, beauty salon-inspired color palette
- **Professional Typography**: Playfair Display for headings, Inter for body text
- **Consistent Styling**: Unified design system throughout
- **Micro-interactions**: Subtle animations for enhanced user engagement
- **Color Coding**: Intuitive status indicators for appointments

## Security Features

### Authentication
- **Secure Password Hashing**: bcrypt with cost factor 10
- **Session Management**: PHP sessions with secure configuration
- **Input Validation**: Server-side validation for all user inputs
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Protection**: Output escaping and sanitization

### Data Protection
- **Password Requirements**: Minimum 8 characters with complexity rules
- **Session Timeout**: Automatic logout after inactivity
- **Access Control**: Role-based permissions
- **Data Encryption**: Sensitive information protected
- **Audit Trail**: Activity logging for security monitoring

## Browser Compatibility

### Supported Browsers
- **Chrome**: 90+
- **Firefox**: 88+
- **Safari**: 14+
- **Edge**: 90+
- **Mobile Browsers**: iOS Safari, Chrome Mobile

### Responsive Breakpoints
- **Mobile**: 320px - 768px
- **Tablet**: 768px - 1024px
- **Desktop**: 1024px+

## Performance Optimization

### Frontend
- **Minified Assets**: Compressed CSS and JavaScript
- **Optimized Images**: WebP format with fallbacks
- **Lazy Loading**: Images loaded on demand
- **Caching Strategy**: Appropriate cache headers
- **CDN Integration**: External libraries from CDN

### Backend
- **Database Indexing**: Optimized queries with proper indexes
- **Connection Pooling**: Efficient database connections
- **Query Optimization**: Minimal database queries per request
- **Caching**: Result caching for frequently accessed data
- **Compression**: Gzip compression for API responses

## Future Enhancements

### Planned Features
- **Push Notifications**: Real-time appointment updates
- **Mobile App**: Native iOS and Android applications
- **Advanced Analytics**: Detailed performance insights
- **Integration**: POS system and calendar synchronization
- **Multi-language**: Internationalization support

### Technical Improvements
- **API Versioning**: Backward compatibility
- **Microservices**: Modular architecture
- **Cloud Deployment**: AWS/Azure integration
- **Monitoring**: Application performance monitoring
- **Testing**: Comprehensive test coverage

## Support & Maintenance

### Regular Maintenance
- **Security Updates**: Keep dependencies current
- **Database Backups**: Regular automated backups
- **Performance Monitoring**: System health checks
- **User Feedback**: Continuous improvement based on usage

### Troubleshooting
- **Common Issues**: Documented solutions in wiki
- **Error Logging**: Comprehensive error tracking
- **Support Channels**: Dedicated support system
- **Documentation**: Updated technical documentation

## License

This project is created for Lumière Beauty Salon as a proprietary staff management system. All rights reserved.

---

**Built with ❤️ for Lumière Beauty Salon**  
*Empowering staff with elegant, efficient tools*