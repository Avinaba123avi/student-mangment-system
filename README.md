# Student Management System

A comprehensive web-based student management system built with HTML, CSS, Bootstrap 5, and JavaScript. This system provides separate dashboards for students, teachers, and administrators with role-based access control.

## Features

### 🔐 Authentication System
- Secure login with email and password
- Role-based access control (Student, Teacher, Admin)
- Remember me functionality
- Session management with localStorage

### 👨‍🎓 Student Dashboard
- **Dashboard Overview**: GPA, courses enrolled, attendance rate, pending assignments
- **My Courses**: View enrolled courses with schedules and instructors
- **Grades & Progress**: Track academic performance and assignment grades
- **Attendance**: View attendance records and history
- **Assignments**: Submit assignments and track due dates
- **Class Schedule**: View daily and weekly class schedules
- **Profile**: Manage personal information

### 👨‍🏫 Teacher Dashboard
- **Dashboard Overview**: Total classes, students, pending grades, today's classes
- **My Classes**: Manage assigned classes and view student lists
- **Students**: View and manage student information
- **Assignments**: Create and manage assignments
- **Grades**: Grade assignments and track student performance
- **Attendance**: Mark and track student attendance
- **Schedule**: View teaching schedule
- **Profile**: Manage teacher profile

### 👨‍💼 Admin Dashboard
- **Dashboard Overview**: System statistics and quick actions
- **Students**: Add, edit, and manage student records
- **Teachers**: Add, edit, and manage teacher records
- **Courses**: Create and manage course offerings
- **Classes**: Create and manage class sections
- **Reports**: Generate comprehensive system reports
- **Settings**: Configure system settings

## Demo Credentials

### Student Login
- **Email**: student@demo.com
- **Password**: password123
- **User Type**: Student

### Teacher Login
- **Email**: teacher@demo.com
- **Password**: password123
- **User Type**: Teacher

### Admin Login
- **Email**: admin@demo.com
- **Password**: password123
- **User Type**: Administrator

## File Structure

```
student-management-system/
├── index.html                 # Main login page
├── assets/
│   ├── css/
│   │   └── style.css         # Custom CSS styles
│   └── js/
│       ├── login.js          # Login functionality
│       ├── dashboard.js      # Common dashboard functions
│       ├── student.js        # Student-specific functions
│       ├── teacher.js        # Teacher-specific functions
│       └── admin.js          # Admin-specific functions
├── dashboard/
│   ├── student.html          # Student dashboard
│   ├── teacher.html          # Teacher dashboard
│   └── admin.html           # Admin dashboard
└── README.md                # Documentation
```

## Technologies Used

- **HTML5**: Semantic markup and structure
- **CSS3**: Custom styling and responsive design
- **Bootstrap 5**: UI framework for responsive design
- **JavaScript (ES6+)**: Client-side functionality and interactivity
- **Font Awesome**: Icons and visual elements
- **localStorage**: Client-side data persistence

## Key Features

### Responsive Design
- Mobile-first approach with Bootstrap 5
- Responsive navigation and layouts
- Touch-friendly interface

### Modern UI/UX
- Clean and professional design
- Intuitive navigation
- Consistent color scheme and typography
- Smooth animations and transitions

### Data Management
- Client-side data storage using localStorage
- Simulated database operations
- Data validation and error handling

### Security Features
- Role-based access control
- Session management
- Form validation
- Secure authentication flow

## Getting Started

1. **Clone or Download** the project files
2. **Open** `index.html` in a modern web browser
3. **Login** using the demo credentials above
4. **Explore** the different dashboards based on user type

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (iOS Safari, Chrome Mobile)

## Customization

### Adding New Features
1. **Student Features**: Add functions to `assets/js/student.js`
2. **Teacher Features**: Add functions to `assets/js/teacher.js`
3. **Admin Features**: Add functions to `assets/js/admin.js`
4. **Common Features**: Add functions to `assets/js/dashboard.js`

### Styling
- Modify `assets/css/style.css` for custom styling
- Bootstrap classes can be overridden
- CSS variables are defined in `:root` for easy theming

### Data Structure
The system uses localStorage to simulate a database. Data is stored in the following format:

```javascript
// Students
{
  id: "STU123",
  firstName: "John",
  lastName: "Doe",
  email: "john@example.com",
  department: "Computer Science",
  year: "2",
  status: "active"
}

// Teachers
{
  id: "TCH123",
  firstName: "Sarah",
  lastName: "Smith",
  email: "sarah@example.com",
  department: "Mathematics",
  status: "active"
}

// Courses
{
  id: "CRS123",
  name: "Introduction to Programming",
  code: "CS101",
  department: "Computer Science",
  credits: 3,
  status: "active"
}
```

## Future Enhancements

- **Backend Integration**: Connect to a real database (MySQL, PostgreSQL)
- **Real-time Updates**: WebSocket integration for live updates
- **File Upload**: Assignment submission with file uploads
- **Email Notifications**: Automated email alerts
- **Advanced Reporting**: Charts and analytics
- **Mobile App**: Native mobile application
- **API Development**: RESTful API for external integrations

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For questions or support, please open an issue in the repository or contact the development team.

---

**Note**: This is a demo system for educational purposes. In a production environment, proper security measures, server-side validation, and database integration would be required. 