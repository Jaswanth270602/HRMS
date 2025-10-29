# 🚀 Quick Start Guide - AGDP HRMS

Get your HRMS system up and running in 5 minutes!

---

## ⚡ Fast Setup (Development)

Open your terminal in the project directory and run these commands:

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Database setup (using SQLite for quick start)
# The .env is already configured for SQLite by default
php artisan migrate
php artisan db:seed

# 4. Create storage link
php artisan storage:link

# 5. Start the server
php artisan serve
```

Open your browser and navigate to: **http://localhost:8000**

---

## 🔑 Login Credentials

Use any of these admin accounts:

```
Email: jaswanth@agdpfintech.com
Password: password123

OR

Email: npriya@agdpfintech.com
Password: password123

OR

Email: rajesh.n@agdpfintech.com
Password: password123

OR

Email: usha.r@agdpfintech.com
Password: password123
```

---

## ✅ What You Get Out of the Box

After setup, you'll have a fully functional HRMS with:

### 1. **Dashboard**
- Next holiday widget
- Who's on leave today
- Upcoming birthdays
- Clock in/out widget
- Leave balance summary
- Admin statistics (if admin user)

### 2. **Attendance Module**
- **Tab 1:** Attendance logs with clock in/out times
- **Tab 2:** Leave application form
- **Tab 3:** Leave analytics
- **Tab 4:** Holiday calendar

### 3. **Employee Management** (Admin Only)
- Add, edit, and manage employees
- Role assignment (Admin/Employee)
- Employee profiles

### 4. **Payroll Module**
- Salary structure configuration
- Payslip generation (attendance-based)
- PDF download
- Tax regime settings

### 5. **Documents Module**
- Upload PF, UAN, PAN, Aadhaar
- Educational certificates
- Offer letters
- Secure storage

---

## 📋 Quick Tasks to Try

### As Admin:

1. **Add a New Employee**
   - Go to "Employees" → "Add New Employee"
   - Fill in details, use code EMP005
   - Default password: password123

2. **Configure Salary Structure**
   - Go to "Payroll" → "Salary Structures"
   - Add structure for an employee
   - Enter annual CTC (e.g., 1600000)

3. **Generate Payslip**
   - Go to "Payroll" → "Generate Payslip"
   - Select employee, month, year
   - View and download PDF

4. **Approve Leave Requests**
   - Go to "Leaves" → "Pending Requests"
   - Approve or reject applications

### As Employee:

1. **Mark Attendance**
   - From Dashboard, click "Clock In"
   - Later, click "Clock Out"

2. **Apply for Leave**
   - Go to "Attendance" → "Leave Application" tab
   - Fill form and submit

3. **Upload Documents**
   - Go to "Documents"
   - Upload PAN, Aadhaar, etc.

4. **View Payslips**
   - Go to "Payroll" → "My Payslips"
   - Download as PDF

---

## 🎨 UI Features

The system includes a professional, Keka HR-inspired UI with:

- **Clean Dashboard Layout** with widgets
- **Responsive Design** (works on mobile/tablet/desktop)
- **Professional Color Scheme** (soft blues, clean whites)
- **Smooth Animations** and transitions
- **Bootstrap Icons** throughout
- **Tabbed Interfaces** for better organization

---

## 🔧 Customization

### Change Company Details:

1. Login as admin
2. Go to "Payroll" → "Settings"
3. Update company name, payslip footer, tax regime

### Add More Holidays:

1. Edit `database/seeders/HolidaysSeeder.php`
2. Add new holiday entries
3. Run: `php artisan db:seed --class=HolidaysSeeder`

### Change Salary Breakdown:

Edit calculation logic in:
`app/Http/Controllers/PayrollController.php` → `storeSalaryStructure()` method

---

## 📱 System Requirements

**Minimum:**
- PHP 8.2+
- MySQL 5.7+ or SQLite
- Composer
- Node.js 16+

**Recommended for Production:**
- PHP 8.3
- MySQL 8.0+
- Nginx or Apache
- SSL Certificate (HTTPS)

---

## 🆘 Common Issues & Solutions

### Issue: "Class not found" errors
```bash
composer dump-autoload
php artisan config:clear
```

### Issue: Storage link not working
```bash
php artisan storage:link
```

### Issue: Migrations fail
```bash
php artisan migrate:fresh --seed
```

### Issue: CSS not loading
```bash
php artisan cache:clear
php artisan view:clear
```

---

## 📚 Next Steps

1. **Read the full README.md** for detailed documentation
2. **Change default passwords** for security
3. **Configure email settings** in `.env` for notifications
4. **Set up backups** for production
5. **Customize modules** as per your needs

---

## 🎯 Key Features Highlights

✅ **Role-Based Access Control** - Admin & Employee roles  
✅ **Attendance Tracking** - Clock in/out with hours calculation  
✅ **Leave Management** - Apply, approve, track leaves  
✅ **Payroll System** - Attendance-based salary calculation  
✅ **Document Management** - Secure upload and storage  
✅ **Holiday Calendar** - Pre-loaded with 2025 holidays  
✅ **Professional UI** - Clean, modern, responsive  
✅ **Secure** - CSRF protection, validation, authorization  

---

## 📞 Support

For any issues or questions:

**Admins:**
- Jaswanth: jaswanth@agdpfintech.com / pjaswanthkumar270602@gmail.com
- Priya: npriya@agdpfintech.com / nasampriya8@gmail.com
- Rajesh: rajesh.n@agdpfintech.com / nasamrajeshreddy@gmail.com
- Usha: usha.r@agdpfintech.com / usharudra73@gmail.com

---

## 🎉 You're All Set!

Your AGDP HRMS is ready to use. Login and explore all the features!

**Remember:** This is a production-quality system. All validation, error handling, and security measures are already implemented.

Happy managing! 🚀

