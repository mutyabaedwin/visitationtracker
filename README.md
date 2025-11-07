# Visitation Tracking System

## Project Overview

The **Visitation Tracking System** is a comprehensive web-based application designed to manage, monitor, and track visitors in residential facilities such as dormitories, apartment complexes, student housing, or senior living communities. Built with Laravel 8, this system provides secure, real-time visitor management with administrative oversight capabilities.

---

## Purpose and Use Case

### Primary Purpose
This system was developed to:
1. **Enhance Security**: Monitor and control who enters the facility by maintaining detailed visitor logs
2. **Ensure Compliance**: Enforce visiting policies including time restrictions, daily visitor limits per room, and verification requirements
3. **Provide Accountability**: Create an auditable trail of all visitor activity for security and liability purposes
4. **Streamline Operations**: Automate visitor registration and reduce manual paperwork
5. **Protect Residents**: Ensure residents know who is visiting them and verify visitor identity

### Target Use Cases

#### 1. **Student Dormitories & University Housing**
- Track visitors to student rooms
- Enforce campus security policies
- Monitor after-hours visitors
- Limit the number of guests per room
- Verify visitor identity and purpose

#### 2. **Senior Living Communities**
- Monitor visitors to ensure resident safety
- Track family member visits
- Maintain visiting hour compliance (9:00 AM onwards)
- Generate reports for family members and facility management
- Alert staff to unusual visitor patterns

#### 3. **Residential Apartment Complexes**
- Control building access
- Track visitor frequency to identify security concerns
- Provide residents with visitor logs
- Generate occupancy and traffic reports

#### 4. **Corporate Residential Facilities**
- Employee housing visitor management
- Compliance with company security policies
- Visitor verification before entry
- Daily and weekly visitor analytics

---

## Key Features

### Visitor Management
- **Self-Service Registration**: Visitors can register themselves with personal details (name, phone, address)
- **Resident Verification**: System verifies the resident being visited exists and matches room number
- **Time Restrictions**: Entry only permitted from 9:00 AM onwards
- **Daily Visitor Limits**: Each room has a maximum of 5 visitors per day (configurable)
- **Terms & Policy Acceptance**: Visitors must read and accept facility policies before entry
- **Sign-Out Tracking**: Visitors can sign out when leaving

### Administrative Features
- **Admin Authentication**: Secure admin login with photo upload capability
- **Dashboard Analytics**: Real-time statistics showing:
  - Total residents and visitors
  - Verified vs unverified visitors
  - Daily visitor trends (last 7 days)
  - Top visited rooms
  - Rooms at visitor capacity
- **Resident Management**: Add, edit, and delete resident records
- **Room Capacity Monitoring**: Track room occupancy and visitor limits
- **Reports**:
  - Weekly visitor reports with charts
  - Monthly visitor reports with trend analysis
  - Export capabilities for record-keeping

### Security & Compliance
- **Visitor Verification**: Track which visitors have been verified
- **Time Tracking**: Log exact check-in times
- **Policy Enforcement**: 
  - 9:00 AM minimum entry time
  - Maximum 5 visitors per room per day
  - Mandatory terms acceptance
- **Audit Trail**: Complete history of all visitor activities
- **Data Privacy**: Visitor information protected and used only for security purposes

---

## Business Problem Solved

### Before This System
- **Manual Logbooks**: Error-prone, hard to search, easily lost
- **No Verification**: Visitors could provide false information
- **No Limits**: Rooms could be overcrowded with visitors
- **No Analytics**: No way to track patterns or generate reports
- **Security Gaps**: No way to know who was in the building at any time
- **Policy Violations**: Difficult to enforce visiting hours and limits

### After This System
- **Digital Records**: Searchable, permanent, backed-up visitor logs
- **Real-Time Verification**: Instant validation of resident information
- **Automatic Enforcement**: System prevents policy violations automatically
- **Actionable Insights**: Charts and reports for informed decision-making
- **Enhanced Security**: Know exactly who is visiting, when, and where
- **Compliance Proof**: Auditable records for liability protection

---

## Look & Feel - Design System

### Visual Identity

The Visitation Tracking System features a **modern, professional design** with a strong emphasis on security and trustworthiness. The visual language combines contemporary gradient design with glassmorphism effects to create an engaging, premium user experience.

### Color Palette

#### Primary Colors
- **Purple Gradient**: `#667eea` (Lighter Purple) → `#764ba2` (Deeper Purple)
  - Used for: Primary buttons, headers, navigation highlights, charts
  - Represents: Security, professionalism, trust
  
- **Green Gradient**: `#11998e` → `#38ef7d`
  - Used for: Success messages, verified status, positive metrics
  - Represents: Approval, safety, completion

- **Pink/Orange Gradient**: `#f093fb` → `#f5576c` / `#fa709a` → `#fee140`
  - Used for: Warnings, capacity alerts, attention-grabbing elements
  - Represents: Caution, important notifications

#### Background & Gradients
- **Animated Background**: Multi-layered gradient background that slowly shifts between purple tones
- **Glassmorphism Cards**: Semi-transparent white cards (`rgba(255,255,255,0.95)`) with backdrop blur
- **Gradient Overlays**: Subtle gradient overlays on card headers and interactive elements

### Typography

- **Font Family**: `'Poppins', sans-serif` (Google Fonts)
  - **Light (300)**: Subtitles and descriptions
  - **Regular (400)**: Body text
  - **Medium (500)**: Labels and secondary headers
  - **Semi-Bold (600)**: Section titles and important text
  - **Bold (700)**: Main headings and statistics

- **Font Sizes**:
  - Main Titles: `2.5rem - 2.8rem`
  - Section Headers: `1.35rem - 2rem`
  - Statistics: `2.75rem` (large numerical displays)
  - Body Text: `1rem - 1.05rem`
  - Small Labels: `0.85rem - 0.95rem`

### Layout Structure

#### 1. **Header Section**
- **Logo Display**: Circular security badge image (120px × 120px) with white border and shadow
  - Default image: `SECURITY.jpg` stored in `public/storage/admins/`
  - Hover effect: Scales and rotates on interaction
  
- **Main Title**: "Visitation Tracking System" with shield icon
  - White text with shadow for contrast
  - Animated fade-in entrance

- **Subtitle**: "Secure & Smart Visitor Management"
  - Light, elegant typography

#### 2. **Navigation Bar**
- **Design**: Glass-morphic navbar with semi-transparent white background
  - Rounded corners (`border-radius: 15px`)
  - Backdrop blur for depth
  - Centered with 95% max-width
  
- **Menu Items**:
  - Residents (with people icon)
  - Visitors (dropdown: Sign In / Sign Out)
  - Dashboard (speedometer icon)
  - Reports (dropdown: Weekly / Monthly) - Admin only
  - Admin Profile (avatar with dropdown)

- **Hover Effects**:
  - Purple gradient background on hover
  - Smooth color transitions
  - Underline animation
  - Lift effect (translates upward)

#### 3. **Dashboard Layout**

##### Stats Cards (Top Section)
- **4-Column Grid** (responsive: collapses to 2 columns on tablets, 1 on mobile)
- Each card features:
  - **Gradient Icon Badge**: 56px × 56px colored icon container
  - **Large Number Display**: Gradient text (2.75rem font size)
  - **Descriptive Label**: Uppercase, tracked letters
  - **Hover Effect**: Lifts up with enhanced shadow

- Card Colors:
  1. **Total Residents** - Purple gradient
  2. **Total Visitors** - Green gradient  
  3. **Verified** - Pink gradient
  4. **Unverified** - Orange/Yellow gradient

##### Charts Section
- **Doughnut Chart** (Overview):
  - Residents vs Visitors comparison
  - 65% cutout for modern donut appearance
  - Purple and green color scheme
  - Interactive tooltips with percentages

- **Bar Charts**:
  - Verification Status (Verified/Unverified)
  - Residents by Room (Top 10)
  - Visitors by Room (Top 10)
  - Rounded corners on bars
  - Gradient fills
  - Hover tooltips with detailed information

- **Line Chart** (Daily Visitors - Last 7 Days):
  - Smooth curved line (`tension: 0.4`)
  - Purple gradient fill underneath
  - Large hover points with white borders
  - Interactive date labels

##### Room Details Table
- **Styled Headers**: Purple gradient background with white text
- **Row Highlighting**: 
  - Normal rows: Light hover effect
  - At-Limit Rows: Pink/orange gradient background with left border accent
- **Status Badges**: Rounded gradient badges for capacity status
- **Icons**: Bootstrap icons for visual clarity

#### 4. **Visitor Registration Form**

- **Card-Based Layout**: White card with purple gradient header
- **Section Organization**:
  - Personal Information (name, email, phone, address)
  - Entry Time (with 9 AM restriction)
  - Resident Being Visited (name and room)
  
- **Form Controls**:
  - **Floating Labels**: Labels that float above input on focus
  - **Purple Accents**: Border color changes to purple on focus
  - **Icon Prefixes**: Bootstrap icons beside each label
  
- **Visiting Section**: 
  - Highlighted box with dashed border
  - Light purple gradient background
  - Groups resident verification fields

- **Terms & Policy Modal**:
  - **Full-Screen Overlay**: Dark backdrop with blur
  - **Large Modal**: 90% width (max 1200px)
  - **Scrollable Content**: Custom purple scrollbar
  - **Styled Sections**: Each policy section has colored icon and border
  - **Gradient Buttons**: Accept and Close buttons with hover effects

#### 5. **Residents Directory**

- **Header Bar**: 
  - Title with icon
  - Export button (admin only)
  - Glass-morphic card design

- **Table Features**:
  - **Photo Column**: 70px × 70px rounded images with shadow
  - **Placeholder Icons**: Purple gradient circle for residents without photos
  - **Action Buttons**: Edit and Delete with gradient styling
  - **Room Badges**: Purple gradient badges displaying room numbers
  - **Hover Effects**: Row scale and background tint on hover

#### 6. **Weekly/Monthly Reports**

- **Chart Display**: Line chart showing visitor trends
- **Top Rooms List**: Badge-based list with visit counts
- **Recent Visits Table**: 
  - Date, Check-in Time, Visitor Details
  - Status badges (On Time / Late)
  - Bootstrap-styled responsive table

### Images & Icons

#### Image Types
1. **Security Logo** (`SECURITY.jpg`):
   - Main site logo displayed in header
   - Circular with border and shadow
   - 120px diameter

2. **Admin Photos**:
   - Uploaded by administrators
   - Stored in `public/storage/admins/`
   - Displayed as 40px circular avatars in navbar
   - Fallback SVG gradient icon if no photo

3. **Resident Photos**:
   - 70px × 70px rounded square images
   - Purple gradient placeholder if missing
   - Photo upload during resident registration

#### Icon System
- **Bootstrap Icons v1.11.1**: Comprehensive icon set used throughout
- Common icons:
  - `bi-shield-check`: Security/verification
  - `bi-people-fill`: Residents
  - `bi-person-badge`: Visitors
  - `bi-speedometer2`: Dashboard
  - `bi-graph-up`: Reports/analytics
  - `bi-door-closed`: Rooms
  - `bi-clock`: Time-related functions
  - `bi-check-circle`: Success/approval
  - `bi-exclamation-triangle`: Warnings

### Animations & Transitions

#### Entrance Animations
- **Fade In Down**: Headers slide down while fading in
- **Fade In Up**: Content cards slide up while appearing
- **Slide In Right**: Alert messages slide from right
- **Scale In**: Logo pulses into view
- **Slide Down**: Dropdowns animate smoothly

#### Interactive Animations
- **Hover Effects**:
  - Cards: Lift upward (`translateY(-5px)`)
  - Buttons: Lift with enhanced shadow
  - Links: Underline expansion
  - Images: Scale and rotation
  
- **Background Animation**:
  - Gradient shifts across screen every 15 seconds
  - Creates dynamic, living background

#### Loading States
- Smooth transitions on all interactive elements
- `0.3s ease` timing for most transitions
- Cubic bezier curves for special effects

### Special Features

#### 1. **Animated Background Particles**
- **tsParticles**: Floating particle network
- White dots connected by lines
- Responsive to mouse hover and clicks
- Can toggle between particles and floating security icons

#### 2. **Security Icon Float Animation**
- Floating SVG security icons (shields, radar, pins, eyes)
- Curved motion paths across screen
- Randomized sizes, positions, and durations
- 15 concurrent animated icons

#### 3. **Background Mode Toggle**
- Fixed button in bottom-right corner
- Switch between particle network and security icons
- Preference saved to localStorage
- Smooth fade transitions

#### 4. **Glassmorphism Effects**
- Semi-transparent cards with backdrop blur
- Creates depth and modern aesthetic
- Maintains readability over animated background

#### 5. **Responsive Design**
- **Mobile-First**: Optimized for all screen sizes
- **Breakpoints**:
  - Desktop: Full 4-column layout
  - Tablet: 2-column cards
  - Mobile: Single column, adjusted font sizes
- **Touch-Optimized**: Smooth scrolling, touch-friendly buttons

### Accessibility Features

- **High Contrast**: Strong color contrasts for readability
- **Icon + Text Labels**: Visual and textual indicators
- **Hover States**: Clear feedback on interactive elements
- **Focus States**: Purple outline on form focus
- **Alt Text**: Images include descriptive alt attributes
- **ARIA Labels**: Proper labeling for screen readers

---

## Technical Stack

- **Framework**: Laravel 8
- **Frontend**: Blade Templates, Bootstrap 5.3.2, Chart.js
- **Database**: MySQL/MariaDB
- **Authentication**: Custom session-based admin authentication
- **Styling**: Custom CSS with Poppins font, gradient design, glassmorphism
- **Charts**: Chart.js v3 for interactive data visualization
- **Icons**: Bootstrap Icons v1.11.1
- **Animations**: tsParticles v2 for background effects
- **JavaScript**: Vanilla JS with Bootstrap Bundle

---

## Main Pages

### 1. **Admin Login** (`/login`)
**Purpose**: Secure administrator authentication
- **Content**:
  - Username and password input fields
  - Photo upload option for admin profile
  - Remember me checkbox
  - Login button with validation
- **Access**: Public (unauthenticated users)
- **Features**: Session-based authentication, photo storage, credential verification against config values

### 2. **Dashboard** (`/dashboard`)
**Purpose**: Real-time analytics and system overview
- **Content**:
  - **Statistics Cards** (4 cards at top):
    - Total Residents count
    - Total Visitors count
    - Verified Visitors count
    - Unverified Visitors count
  - **Overview Doughnut Chart**: Residents vs Visitors comparison
  - **Verification Status Bar Chart**: Verified vs Unverified breakdown
  - **Residents by Room Bar Chart**: Top 10 rooms by resident count with hover details
  - **Visitors by Room Bar Chart**: Top 10 most visited rooms with visitor names
  - **Daily Visitors Line Chart**: 7-day visitor trend analysis
  - **Room Details Table**: Complete room list with occupancy, capacity, and visitor limit status
- **Access**: Public
- **Features**: Interactive Chart.js visualizations, color-coded capacity warnings, real-time data

### 3. **Visitor Sign In** (`/visitors/create`)
**Purpose**: Self-service visitor registration and check-in
- **Content**:
  - **Personal Information Section**:
    - First name and other names
    - Email (optional)
    - Phone number
    - Physical address
    - Entry time picker (9:00 AM minimum)
  - **Resident Verification Section**:
    - Visited resident's first name and other names
    - Room number
  - **Terms & Policy Modal**:
    - 9 comprehensive policy sections (visiting hours, limits, conduct, security, privacy, liability)
    - Acceptance checkbox
    - Scrollable full-screen modal with custom styling
  - **Submit Button**: Registers visitor after validation
- **Access**: Public
- **Features**: Form validation, resident verification, time restriction enforcement, daily visitor limit check, terms acceptance requirement

### 4. **Visitor Sign Out** (`/visitors/sign-out`)
**Purpose**: Allow visitors to check out when leaving
- **Content**:
  - List of currently checked-in visitors
  - Sign-out button for each visitor
  - Confirmation messages
- **Access**: Public
- **Features**: Updates visitor time_out timestamp, completion tracking

### 5. **Residents Directory** (`/residents`)
**Purpose**: View and manage all registered residents
- **Content**:
  - **Header Section**:
    - Page title with icon
    - Export to Excel button (admin only)
  - **Residents Table**:
    - Photo column (70px rounded images or purple gradient placeholder)
    - Full name with clickable link
    - Phone number with icon
    - Room number badge
    - Action buttons (Edit, Delete)
  - **Pagination Controls**: Navigate through resident pages
  - **Success Banner**: "Add Another Resident" prompt after new addition
- **Access**: Public viewing, admin required for delete
- **Features**: Photo display, Excel export, responsive table, hover effects, inline delete with confirmation

### 6. **Add Resident** (`/residents/create`)
**Purpose**: Register new residents in the system
- **Content**:
  - **Form Fields**:
    - First name and other names
    - ID number
    - Phone number
    - Room number
    - Photo upload (optional)
  - **Submit Button**: Creates new resident record
- **Access**: Public
- **Features**: Photo upload with preview, form validation, database storage

### 7. **Edit Resident** (`/residents/{id}/edit`)
**Purpose**: Update existing resident information
- **Content**:
  - Pre-filled form with current resident data
  - All editable fields (name, ID, phone, room, photo)
  - Update button
  - Current photo display if exists
- **Access**: Public
- **Features**: Photo replacement option, validation, database update

### 8. **Resident Details** (`/residents/{id}`)
**Purpose**: View complete information about a single resident
- **Content**:
  - Large photo display or placeholder
  - Full name and details
  - Room information
  - Visit history (if implemented)
  - Back to list button
- **Access**: Public
- **Features**: Detailed view, formatted information display

### 9. **Weekly Report** (`/reports/weekly`)
**Purpose**: Analyze visitor activity for the past 7 days
- **Content**:
  - **Daily Visitors Line Chart**: 7-day trend with dates and counts
  - **Most Visited Rooms Panel**: 
    - List of top rooms with visit counts
    - Badge-based display
  - **Recent Visits Table**:
    - Date and check-in time
    - Visitor name and phone
    - Visited person and room
    - Status badges (On Time / Late)
  - **Summary Alert**: Total visits count and policy reminder
- **Access**: Admin only
- **Features**: Chart.js visualization, filterable data, status indicators, responsive layout

### 10. **Monthly Report** (`/reports/monthly`)
**Purpose**: Analyze visitor activity for the past 30 days
- **Content**:
  - Monthly visitor trends chart
  - Top visited rooms for the month
  - Detailed visitor table with all monthly visits
  - Statistical summaries
- **Access**: Admin only
- **Features**: Extended date range analysis, monthly patterns, export capability

### 11. **Admin Management** (`/admin`)
**Purpose**: Manage administrator accounts
- **Content**:
  - List of all administrators
  - Admin details (username, photo, creation date)
  - Edit and delete options
  - Add new admin button
- **Access**: Admin only
- **Features**: Multi-admin support, photo management, credential updates

### 12. **Add Administrator** (`/admin/create`)
**Purpose**: Create new administrator accounts
- **Content**:
  - Username input
  - Password and confirmation
  - Photo upload
  - Submit button
- **Access**: Admin only
- **Features**: Password hashing, photo storage, duplicate username prevention

---

## Core Functionality

### For Visitors
1. Navigate to visitor registration page
2. Fill out personal information (name, phone, address)
3. Provide resident details (name and room number)
4. Select check-in time (9:00 AM or later)
5. Read and accept terms & conditions
6. Submit registration
7. System verifies resident exists
8. System checks daily visitor limit
9. Visitor is registered if all validations pass
10. Can sign out when leaving

### For Administrators
1. Login with credentials and photo
2. View real-time dashboard with:
   - Visitor and resident counts
   - Charts showing trends
   - Rooms at capacity
   - Daily visitor analytics
3. Manage residents (add, edit, delete)
4. Generate weekly/monthly reports
5. Monitor compliance with visiting policies
6. Export data for record-keeping

---

## Installation & Setup

```bash
# Clone repository
git clone <repository-url>
cd visitation

# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
DB_DATABASE=visitation_db
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Start development server
php artisan serve
```

Access the application at `http://localhost:8000`

### Default Admin Credentials
- Username: `admin` (configurable in `.env`)
- Password: `password` (configurable in `.env`)

---

## Configuration

### Visitor Limits
Edit `config/app.php`:
```php
'daily_visitor_limit' => env('DAILY_VISITOR_LIMIT', 5),
```

### Admin Credentials
Edit `.env`:
```
ADMIN_USER=admin
ADMIN_PASS=your_secure_password
```

### Visiting Hours
The system enforces 9:00 AM as the earliest entry time. To modify, edit the validation in `app/Http/Controllers/VisitorController.php`.

---

## Security Considerations

- Admin passwords should be changed from defaults
- HTTPS should be enabled in production
- Regular database backups recommended
- Visitor data stored securely and used only for authorized purposes
- Session-based authentication with secure cookies

---

## Future Enhancements

- Email notifications to residents when visitors arrive
- SMS alerts for visitor check-ins
- QR code generation for repeat visitors
- Photo capture for visitor identification
- Integration with physical access control systems
- Mobile app for residents to pre-approve visitors
- Real-time visitor tracking (currently in building)

---

## License

This project is proprietary software. All rights reserved.

---

## Support

For questions or issues, contact the system administrator.

---

**Built with Laravel 8** | **Last Updated: November 2025**
