# Student Management System

A modern, well-styled student management system built with PHP and MySQL. This system provides a complete CRUD (Create, Read, Update, Delete) interface for managing student records.

## Features

- **Dashboard**: Overview of student statistics and quick actions
- **Student Management**: Add, edit, delete, and search students
- **Modern UI**: Clean, responsive design with sidebar navigation
- **Form Validation**: Client and server-side validation
- **Flash Messages**: User-friendly notifications
- **Search Functionality**: Search students by name, email, or course
- **Status Tracking**: Track student status (Active, Inactive, Graduated)
- **Course Management**: Organize students by course

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP, WAMP, or similar local server environment
- Web browser

## Installation

### Step 1: Set up the Database

1. Start your XAMPP/WAMP server (Apache and MySQL)
2. Open your web browser and navigate to:
   ```
   http://localhost/student management/setup_database.php
   ```
3. This will automatically create the database and table with sample data

### Step 2: Access the System

1. Navigate to the main page:
   ```
   http://localhost/student management/home.php
   ```
2. Or go directly to the student list:
   ```
   http://localhost/student management/index.php
   ```

## File Structure

```
student management/
├── setup_database.php    # Database setup script
├── db.php               # Database connection and helper functions
├── home.php             # Dashboard page
├── index.php            # Student list page
├── add.php              # Add new student form
├── edit.php             # Edit student form
├── delete.php           # Delete confirmation page
├── style.css            # Stylesheet
└── README.md            # This file
```

## Database Schema

### Students Table

| Column           | Type          | Description                    |
|------------------|---------------|--------------------------------|
| id               | INT(11)       | Primary key, auto-increment    |
| name             | VARCHAR(100)  | Student's full name            |
| email            | VARCHAR(100)  | Student's email (unique)       |
| age              | INT(3)        | Student's age                  |
| course           | VARCHAR(100)  | Course name                    |
| phone            | VARCHAR(20)   | Phone number                   |
| address          | TEXT          | Student's address              |
| enrollment_date  | DATE          | Date of enrollment             |
| status           | ENUM          | Active, Inactive, Graduated    |
| created_at       | TIMESTAMP     | Record creation timestamp      |
| updated_at       | TIMESTAMP     | Record update timestamp        |

## Usage

### Adding a Student

1. Click "Add New Student" from the dashboard or sidebar
2. Fill in the required fields (Name, Email, Age, Course)
3. Optionally add phone, address, and status
4. Click "Save Student"

### Editing a Student

1. Go to the Students list
2. Click the edit icon (pencil) next to the student
3. Modify the information
4. Click "Update Student"

### Deleting a Student

1. Go to the Students list
2. Click the delete icon (trash) next to the student
3. Confirm the deletion on the confirmation page
4. Click "Yes, Delete Student"

### Searching for Students

1. Use the search box on the Students page
2. Enter a name, email, or course name
3. Click "Search" or press Enter
4. Click the X button to clear the search

## Features in Detail

### Dashboard
- Total student count
- Active student count
- Graduated student count
- Course distribution chart
- Recent students list
- Quick action buttons

### Student List
- Sortable table with all student information
- Avatar display with initials
- Status badges (Active, Inactive, Graduated)
- Course badges
- Edit and delete action buttons
- Search functionality

### Forms
- Input validation
- Error messages
- Pre-filled data on edit
- Reset form button
- Responsive layout

### Styling
- Modern gradient sidebar
- Card-based layout
- Smooth animations
- Responsive design for mobile devices
- Custom scrollbars
- Font Awesome icons

## Security Features

- SQL injection prevention using prepared statements
- XSS protection using htmlspecialchars
- Input validation and sanitization
- Session-based flash messages
- CSRF protection through form validation

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## Customization

### Changing Colors

Edit the CSS variables in `style.css`:

```css
:root {
    --primary-color: #1e3a8a;
    --primary-dark: #1e40af;
    --primary-light: #3b82f6;
    /* ... more colors */
}
```

### Adding More Courses

Edit the course options in `add.php` and `edit.php`:

```php
<option value="Your Course">Your Course</option>
```

### Modifying Database Connection

Edit `db.php` to change database credentials:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";
```

## Troubleshooting

### Database Connection Error

- Ensure MySQL is running
- Check database credentials in `db.php`
- Run `setup_database.php` to create the database

### Page Not Found

- Ensure Apache is running
- Check the URL path
- Verify files are in the correct directory

### Styles Not Loading

- Check if `style.css` exists
- Clear browser cache
- Check file permissions

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please refer to the documentation or contact the developer.

---

**Version**: 1.0  
**Last Updated**: 2024
