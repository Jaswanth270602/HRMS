# AGDP HRMS - Human Resource Management System

A comprehensive, production-ready HRMS portal built with Laravel 12 for **AGDP Fintech Private Limited**. This system provides a complete solution for managing employees, attendance, leaves, payroll, and documents with a professional, Keka HR-inspired UI.

---

## 📋 Table of Contents

1. [Features](#features)
2. [Technology Stack](#technology-stack)
3. [Installation](#installation)
4. [Configuration](#configuration)
5. [Folder Structure](#folder-structure)
6. [Modules & Functionality](#modules--functionality)
7. [User Roles](#user-roles)
8. [Database Schema](#database-schema)
9. [Extending & Scaling](#extending--scaling)
10. [Security](#security)
11. [Troubleshooting](#troubleshooting)

---

## ✨ Features

### Core Modules

1. **Dashboard**
   - **Real-time Indian clock** displaying IST (updates every second)
   - Real-time statistics (Total employees, present today, on leave, pending requests)
   - Next upcoming holiday widget with full holiday calendar
   - Who's on leave today
   - Upcoming birthdays (next 7 days)
   - **Web clock-in/out widget** with live time display
   - Leave balance summary

2. **Attendance Management**
   - Four-tab interface:
     - **Attendance Logs**: Monthly attendance with clock in/out times
     - **Leave Application**: Apply for leaves (Casual, Earned, Sick, Free Half-Day)
     - **Leave Analytics**: Visual representation of leave usage
     - **Holidays**: Complete holiday calendar with type filters
   - Automatic hours calculation
   - Real-time attendance marking
   - **Free Half-Day Leave**: 0.5 days per month (separate from regular leave quota, does not carry forward)

3. **Employee Management** (Admin Only)
   - Complete CRUD operations for employees
   - Employee profiles with designation, contact details
   - Role-based access (Admin/Employee)
   - Employee onboarding workflow
   - Active/Inactive status management

4. **Salary & Payroll**
   - **Admin Salary Management**: Edit individual employee salary components (PF, Tax, allowances, etc.)
   - Salary structure configuration per employee
   - Automated payslip generation based on attendance
   - **Professional payslip format** with company branding (AGDP Fintech Pvt Ltd)
   - Detailed CTC breakdown (Basic, HRA, Conveyance, Medical, LTA, Other Allowances, Performance Bonus)
   - **Comprehensive Deductions**:
     - Provident Fund (12% of basic, capped at ₹1,800)
     - Professional Tax (state-wise)
     - **TDS (Auto-calculated)** based on new tax regime slabs
     - ESI (if applicable for gross ≤ ₹21,000)
   - Employer contributions tracking (Employer PF, Employer ESI)
   - Attendance-based prorated salary calculation
   - **PDF payslip download** with proper rupee symbol (Rs.)
   - Tax regime selection (Old/New)
   - Company logo and customizable footer notes
   - **Sample payslips** generated for last 3 months (seeded data)

5. **Documents Module**
   - Secure document upload and storage
   - **Organized document categories** with dedicated upload sections:
     - Aadhaar Card
     - PAN Card
     - 10th Certificate
     - Inter/12th Certificate  
     - Degree Certificate
     - PF Number
     - UAN (Universal Account Number)
     - Offer Letter
     - Other Documents
   - File management (Upload, Download, Delete)
   - EPFO portal link integration
   - Document notes and metadata
   - Admin can view all employee documents

7. **Profile Management**
   - User profile with complete personal information
   - Profile picture upload
   - Password change functionality
   - View employment details (employee code, department, joining date)
   - Update personal email, mobile, city, date of birth
   - Company settings (Admin only)

8. **UI/UX Enhancements**
   - **Breadcrumb Navigation**: Context-aware breadcrumbs on all pages for easy navigation
   - **Improved Sidebar**: Fixed text visibility issues with proper contrast for designation and labels
   - Professional color scheme with clear visual hierarchy
   - Responsive design for all screen sizes
   - Bootstrap 5.3 modern components
   - Smooth transitions and animations

---

## 🛠️ Technology Stack

### Backend
- **Laravel 12.x** - PHP Framework
- **PHP 8.2+** - Server-side language
- **MySQL/SQLite** - Database
- **Carbon** - Date/time manipulation

### Frontend
- **Bootstrap 5.3** - UI Framework
- **Bootstrap Icons** - Icon library
- **jQuery** - JavaScript library
- **Inter Font** - Typography

### Additional Libraries
- **Laravel Sanctum** - API authentication (if needed)
- **barryvdh/laravel-dompdf** - PDF generation for payslips
- **Custom NumberHelper** - Number to words conversion (Indian numbering system) without intl extension dependency

---

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL (or use SQLite for development)

### Step-by-Step Installation

```bash
# 1. Clone or navigate to the project directory
cd agdp-hrms

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure database in .env
# For SQLite (default):
DB_CONNECTION=sqlite

# For MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=agdp_hrms
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Run migrations
php artisan migrate

# 8. Seed the database with initial data
php artisan db:seed

# 9. Create storage link for document uploads
php artisan storage:link

# 10. Build frontend assets (if using Vite)
npm run build

# 11. Start the development server
php artisan serve
```

The application will be available at `http://localhost:8000`

### Default Admin Credentials

After seeding, use these credentials to login:

```
Admin:
Email: priya@agdpfintech.com
Password: password123

Employees:
- jaswanth@agdpfintech.com / password123 (Senior Software Engineer)
- raja@agdpfintech.com / password123 (Junior Software Developer)
- usha@agdpfintech.com / password123 (Junior Software Developer)
```

**⚠️ Important:** Change these passwords immediately after first login in production!

---

## ⚙️ Configuration

### Timezone Configuration

The system is configured for **Indian Standard Time (IST)** by default. This is set in `config/app.php`:

```php
'timezone' => 'Asia/Kolkata',
```

All timestamps, attendance records, and payslips will use IST.

### Environment Variables

Key configuration options in `.env`:

```env
APP_NAME="AGDP HRMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-domain.com

# Database
DB_CONNECTION=mysql
DB_DATABASE=agdp_hrms

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-password
```

### Company Settings

Admins can configure:
- Company name and logo
- Payslip footer notes
- Tax regime (Old/New)

Access: `Dashboard → Payroll → Settings`

---

## 📁 Folder Structure

```
agdp-hrms/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php      # Authentication logic
│   │   │   ├── DashboardController.php      # Dashboard with widgets
│   │   │   ├── AttendanceController.php     # Attendance & clock in/out
│   │   │   ├── LeaveController.php          # Leave management
│   │   │   ├── EmployeeController.php       # Employee CRUD
│   │   │   ├── PayrollController.php        # Salary & payslip generation
│   │   │   └── DocumentController.php       # Document management
│   │   └── Middleware/
│   │       └── AdminMiddleware.php          # Admin role protection
│   └── Models/
│       ├── User.php                         # User model with relationships
│       ├── Employee.php                     # Employee details
│       ├── Attendance.php                   # Attendance records
│       ├── Leave.php                        # Leave applications
│       ├── Holiday.php                      # Holiday calendar
│       ├── Payroll.php                      # Payslip records
│       ├── SalaryStructure.php              # Salary components
│       ├── Document.php                     # Document storage
│       └── CompanySetting.php               # Company configuration
│
├── database/
│   ├── migrations/                          # Database schema
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_10_29_051151_add_role_to_users_table.php
│   │   ├── 2025_10_29_051237_create_employees_table.php
│   │   ├── 2025_10_29_051258_create_attendances_table.php
│   │   ├── 2025_10_29_051309_create_leaves_table.php
│   │   ├── 2025_10_29_051320_create_holidays_table.php
│   │   ├── 2025_10_29_051330_create_payrolls_table.php
│   │   ├── 2025_10_29_051343_create_documents_table.php
│   │   ├── 2025_10_29_051352_create_salary_structures_table.php
│   │   └── 2025_10_29_051401_create_company_settings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php               # Main seeder
│       ├── AdminUsersSeeder.php             # Admin users (4 admins)
│       ├── CompanySettingsSeeder.php        # Company defaults
│       └── HolidaysSeeder.php               # 2025 holidays
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                # Main layout with sidebar
│       ├── auth/
│       │   └── login.blade.php              # Login page
│       ├── dashboard/
│       │   └── index.blade.php              # Dashboard with all widgets
│       ├── attendance/
│       │   └── index.blade.php              # 4-tab attendance interface
│       ├── documents/
│       │   └── index.blade.php              # Document management
│       └── (additional views as needed)
│
├── routes/
│   └── web.php                              # All application routes
│
├── public/
│   ├── css/
│   │   └── app.css                          # Custom Keka-inspired styles
│   └── storage/ → storage/app/public        # Symlinked storage
│
└── README.md                                # This file
```

---

## 🧩 Modules & Functionality

### 1. Dashboard Module

**Location:** `app/Http/Controllers/DashboardController.php`

**Features:**
- Displays admin statistics (total employees, present today, on leave, pending requests)
- Next holiday widget with modal for all holidays
- List of employees on leave today
- Upcoming birthdays (next 7 days)
- Web clock-in/out functionality
- Leave balance summary

**Logic:**
- Uses Carbon for date calculations
- Queries holidays, leaves, attendances, and users
- Filters birthdays within 7-day window
- Calculates leave usage per type (Casual, Earned, Half-day)

### 2. Attendance Management

**Location:** `app/Http/Controllers/AttendanceController.php`

**Four Tabs:**

#### Tab 1: Attendance Logs
- Displays current month's attendance
- Shows clock-in time, clock-out time, hours worked
- Status indicators (Present, Absent, Half-day, On Leave)

#### Tab 2: Leave Application
- Form to apply for leaves
- Leave types: Casual, Earned, Half-day, Sick, Other
- Tracks application status: Pending → Approved/Rejected
- Admin can approve/reject with comments

#### Tab 3: Leave Analytics
- Visual summary of leave usage
- Breakdown by type (Casual, Earned, Half-day)
- Remaining leave balance

#### Tab 4: Holidays
- Complete holiday calendar for the year
- Holiday types: Office, Academic, Optional
- Sortable and filterable

**Clock In/Out Logic:**
- Creates attendance record with current date and time
- Prevents duplicate clock-ins for the same day
- Calculates hours worked on clock-out
- Updates attendance status

### 3. Employee Management

**Location:** `app/Http/Controllers/EmployeeController.php`

**Admin Features:**
- View all active employees
- Create new employee with:
  - Personal details (name, email, mobile, designation)
  - Employee code (unique identifier)
  - Department and joining date
  - Role assignment (Admin/Employee)
- Edit employee information
- Deactivate employees (soft delete)
- Default password: `password123`

**Employee Profile Fields:**
- Name, Email (domain), Personal Email
- Mobile number
- Designation (e.g., Senior Software Engineer)
- City
- Date of Birth
- Profile Picture (optional)
- Role (Admin/Employee)
- Active status

### 4. Salary & Payroll

**Location:** `app/Http/Controllers/PayrollController.php`

**Salary Structure:**
Based on CTC (Cost to Company):
- Basic Salary: 40% of CTC (monthly)
- HRA: 20% of CTC (monthly)
- Conveyance: ₹1,600 fixed
- Medical Allowance: ₹1,250 fixed
- LTA: 3.3% of CTC (monthly)
- Other Allowances: Remaining amount

**Deductions:**
- Provident Fund: 12% of Basic Salary
- Professional Tax: ₹200 fixed
- Employer PF: Matches employee PF

**Payslip Generation:**
- Admin generates payslips per employee per month
- Attendance-based salary calculation:
  ```
  Adjusted Gross = (Monthly Gross / Days in Month) × Present Days
  Net Salary = Adjusted Gross - Deductions
  ```
- Payslip format matches provided example
- PDF download functionality
- Status: Draft → Generated → Paid

**Tax Engine:**
- User can select Old or New tax regime
- Configurable in payroll settings

### 5. Documents Module

**Location:** `app/Http/Controllers/DocumentController.php`

**Document Types:**
- PF Number
- UAN (Universal Account Number)
- PAN Card
- Aadhaar Card
- 10th Certificate
- Inter/12th Certificate
- Degree Certificate
- Offer Letter
- Other

**Features:**
- Upload documents (PDF, JPG, PNG, DOC, DOCX, max 10MB)
- Add notes to documents
- Download documents
- Delete documents
- Admin can view all employee documents
- Link to EPFO portal for PF status check

**Storage:**
Documents are stored in `storage/app/public/documents/{user_id}/`

---

## 👥 User Roles

### Admin
**Permissions:**
- Full access to all modules
- Employee management (Create, Edit, Deactivate)
- Leave approval/rejection
- Salary structure configuration
- Payslip generation
- View all employees' documents
- System settings configuration

### Employee
**Permissions:**
- View own dashboard
- Clock in/out
- View own attendance logs
- Apply for leaves
- View own leave analytics
- View own payslips
- Upload/manage own documents
- View holidays and company information

**Role Enforcement:**
Implemented via `AdminMiddleware` which checks user role on protected routes.

---

## 🗄️ Database Schema

### Users Table
```sql
- id
- name
- email (unique)
- password (hashed)
- role (admin/employee)
- mobile
- personal_email
- designation
- city
- date_of_birth
- profile_picture
- is_active (boolean)
- timestamps
```

### Employees Table
```sql
- id
- user_id (foreign key)
- employee_code (unique)
- department
- joining_date
- emergency_contact
- address
- blood_group
- marital_status
- timestamps
```

### Attendances Table
```sql
- id
- user_id (foreign key)
- date
- clock_in (time)
- clock_out (time)
- hours_worked (decimal)
- status (present/absent/half_day/on_leave)
- notes
- unique(user_id, date) - Prevents duplicates
- timestamps
```

### Leaves Table
```sql
- id
- user_id (foreign key)
- leave_type (casual/earned/half_day/sick/other)
- start_date
- end_date
- total_days
- reason (text)
- status (pending/approved/rejected)
- approved_by (foreign key to users)
- admin_comments
- approved_at (timestamp)
- timestamps
```

### Holidays Table
```sql
- id
- name
- date
- type (academic/office/optional)
- description
- year
- timestamps
```

### Salary Structures Table
```sql
- id
- user_id (foreign key, unique per user)
- basic_salary (decimal)
- hra (decimal)
- conveyance (decimal)
- medical_allowance (decimal)
- lta (decimal)
- other_allowances (decimal)
- provident_fund (decimal)
- professional_tax (decimal)
- employer_pf (decimal)
- performance_bonus (decimal)
- ctc (decimal) - Annual CTC
- is_active (boolean)
- timestamps
```

### Payrolls Table
```sql
- id
- user_id (foreign key)
- salary_structure_id (foreign key)
- month (integer 1-12)
- year (integer)
- working_days
- present_days
- gross_salary (decimal)
- deductions (decimal)
- net_salary (decimal)
- generated_date
- status (draft/generated/paid)
- unique(user_id, month, year) - One payslip per month
- timestamps
```

### Documents Table
```sql
- id
- user_id (foreign key)
- document_type (enum)
- document_name
- file_path
- file_size
- upload_date
- notes
- timestamps
```

### Company Settings Table
```sql
- id
- company_name
- company_logo
- address
- contact_email
- contact_phone
- website
- payslip_footer_note
- tax_regime (old/new)
- timestamps
```

---

## 🚀 Extending & Scaling

### Adding New Features

#### 1. Adding a New Leave Type

**Step 1:** Update migration:
```php
// database/migrations/..._create_leaves_table.php
$table->enum('leave_type', ['casual', 'earned', 'half_day', 'sick', 'maternity', 'other']);
```

**Step 2:** Update views:
```blade
<!-- resources/views/attendance/index.blade.php -->
<option value="maternity">Maternity Leave</option>
```

**Step 3:** Update leave balance logic in controllers if needed.

#### 2. Adding Email Notifications

**Step 1:** Install Laravel Mail
```bash
composer require laravel/mail
```

**Step 2:** Configure `.env` with SMTP details

**Step 3:** Create notification in `LeaveController`:
```php
use Illuminate\Support\Facades\Mail;

// After leave approval
Mail::to($leave->user->email)->send(new LeaveApprovedMail($leave));
```

#### 3. Adding Performance Reviews Module

**Step 1:** Create migration:
```bash
php artisan make:migration create_reviews_table
```

**Step 2:** Define schema:
```php
Schema::create('reviews', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('reviewer_id')->constrained('users');
    $table->date('review_date');
    $table->text('comments');
    $table->integer('rating');
    $table->timestamps();
});
```

**Step 3:** Create Model, Controller, Views following existing patterns.

### Scaling Considerations

#### For Larger Teams (100+ employees):

1. **Database Optimization:**
   - Add indexes on frequently queried columns:
   ```php
   $table->index('user_id');
   $table->index(['date', 'status']);
   ```
   
2. **Caching:**
   - Cache dashboard statistics:
   ```php
   $stats = Cache::remember('dashboard_stats', 300, function() {
       return ['total_employees' => User::count(), ...];
   });
   ```

3. **Queue Jobs:**
   - Move payslip generation to queues:
   ```php
   dispatch(new GeneratePayslip($user, $month, $year));
   ```

4. **Pagination:**
   - Already implemented on list views
   - Adjust per-page count in controllers

5. **API Development:**
   - Use Laravel Sanctum for mobile app integration
   - Create API routes in `routes/api.php`

### Multi-Tenancy

For managing multiple companies:

1. Add `company_id` to all relevant tables
2. Implement tenant isolation in models:
   ```php
   protected static function booted()
   {
       static::addGlobalScope('company', function (Builder $builder) {
           $builder->where('company_id', auth()->user()->company_id);
       });
   }
   ```

---

## 🔒 Security

### Implemented Security Features

1. **Authentication:**
   - Laravel's built-in authentication
   - Password hashing with bcrypt
   - Session management

2. **Authorization:**
   - Role-based access control (Admin/Employee)
   - Middleware protection on sensitive routes
   - Resource ownership verification

3. **CSRF Protection:**
   - Laravel's CSRF tokens on all forms
   - Automatically included in Blade templates

4. **Input Validation:**
   - Server-side validation on all form submissions
   - Sanitization of user inputs

5. **File Upload Security:**
   - File type validation (PDF, images, documents only)
   - File size limits (10MB max)
   - Stored outside public directory

### Best Practices

1. **Change Default Passwords:**
   ```bash
   # After first login, change admin passwords
   ```

2. **Environment Security:**
   ```bash
   # Never commit .env file
   # Use strong APP_KEY
   php artisan key:generate
   ```

3. **HTTPS in Production:**
   ```php
   // In AppServiceProvider.php
   if($this->app->environment('production')) {
       URL::forceScheme('https');
   }
   ```

4. **Regular Backups:**
   ```bash
   # Backup database daily
   mysqldump -u root agdp_hrms > backup_$(date +%Y%m%d).sql
   ```

5. **Update Dependencies:**
   ```bash
   composer update
   npm update
   ```

---

## 🐛 Troubleshooting

### Common Issues

#### 1. "Class not found" errors

**Solution:**
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

#### 2. Storage link not working

**Solution:**
```bash
php artisan storage:link
# If on Windows with permission issues, create manually:
mklink /D public\storage ..\storage\app\public
```

#### 3. Migration errors

**Solution:**
```bash
# Reset and re-run migrations
php artisan migrate:fresh --seed
```

#### 4. CSS/JS not loading

**Solution:**
```bash
# Clear cache
php artisan cache:clear
php artisan view:clear

# Rebuild assets
npm run build
```

#### 5. Attendance duplicate error

**Issue:** User tries to clock in twice same day

**Solution:** Already handled in controller with error message. If database error occurs, check unique constraint on attendances table.

### Debugging

Enable debug mode in development:
```env
APP_DEBUG=true
APP_ENV=local
```

View logs:
```bash
tail -f storage/logs/laravel.log
```

---

## 📞 Support & Contact

For issues, questions, or feature requests:

**Primary Admins:**
- Palavalasa Jaswanth Kumar: jaswanth@agdpfintech.com
- Nasam Priya: npriya@agdpfintech.com
- Nasam Rajesh Reddy: rajesh.n@agdpfintech.com
- Rudra Usha: usha.r@agdpfintech.com

**Company:** AGDP Fintech Private Limited

---

## 📝 License

This HRMS system is proprietary software developed for AGDP Fintech Private Limited. All rights reserved.

---

## 🎉 Acknowledgments

- UI Design inspired by Keka HR
- Built with Laravel Framework
- Bootstrap for responsive design
- Icons by Bootstrap Icons

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap Documentation](https://getbootstrap.com/docs)
- [Carbon Documentation](https://carbon.nesbot.com/docs)

---

**Version:** 1.2.0  
**Last Updated:** October 29, 2025  
**Built by:** AI Assistant for AGDP Fintech Private Limited

---

## 🆕 Recent Updates (v1.2.0)

### New Features
1. **Admin Salary Editor**: Full control over employee salary components with middleware protection
2. **Enhanced Leave System**: Free half-day leave (0.5/month) separate from regular leave quota
3. **TDS Auto-Calculation**: Intelligent tax calculation based on new regime slabs
4. **Breadcrumb Navigation**: Context-aware breadcrumbs across all pages
5. **PDF Enhancements**: Proper rupee symbol rendering (Rs.) in payslip downloads
6. **UI/UX Improvements**: Fixed sidebar text contrast and visibility issues

### Technical Improvements
- Added `PayrollCalculationService` for centralized payroll logic
- Created custom `NumberHelper` class for number-to-words (no intl extension needed)
- Added `free_half_day_months_used` tracking in leave_balances table
- Enhanced salary structure with detailed breakdowns (basic, HRA, conveyance, etc.)
- Implemented proper TDS, PF, ESI, and professional tax calculations
- Added employer contributions tracking

### Bug Fixes
- Fixed migration order for salary_structures and payrolls tables
- Resolved `Number::spell()` intl extension dependency
- Fixed DomPDF class not found issue
- Improved leave approval workflow with history view
- Enhanced document organization with clear categories
