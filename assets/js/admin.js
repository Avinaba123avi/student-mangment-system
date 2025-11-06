// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Admin-specific initialization
    setupNavigation();
    setupStudentManagement();
    setupTeacherManagement();
    setupReports();
});

// Setup navigation between sections
function setupNavigation() {
    const navLinks = document.querySelectorAll('.nav-link[data-section]');
    const contentSections = document.querySelectorAll('.content-section');

    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetSection = link.getAttribute('data-section');

            // Update active states
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');

            contentSections.forEach(section => {
                section.classList.remove('active');
                if (section.id === targetSection) {
                    section.classList.add('active');
                }
            });
        });
    });
}

// Setup student management
function setupStudentManagement() {
    const addStudentBtn = document.getElementById('addStudentBtn');
    const studentsTableBody = document.getElementById('studentsTableBody');

    // Sample data - replace with actual data from your backend
    const students = [
        { id: 1, name: 'John Doe', email: 'john@example.com', class: '10A' },
        { id: 2, name: 'Jane Smith', email: 'jane@example.com', class: '10B' }
    ];

    // Display students
    function displayStudents() {
        studentsTableBody.innerHTML = students.map(student => `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.class}</td>
                <td>
                    <button class="btn btn-sm btn-primary edit-student" data-id="${student.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-student" data-id="${student.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    displayStudents();
}

// Setup teacher management
function setupTeacherManagement() {
    const addTeacherBtn = document.getElementById('addTeacherBtn');
    const teachersTableBody = document.getElementById('teachersTableBody');

    // Sample data - replace with actual data from your backend
    const teachers = [
        { id: 1, name: 'Prof. Johnson', email: 'johnson@example.com', subject: 'Mathematics' },
        { id: 2, name: 'Dr. Williams', email: 'williams@example.com', subject: 'Science' }
    ];

    // Display teachers
    function displayTeachers() {
        teachersTableBody.innerHTML = teachers.map(teacher => `
            <tr>
                <td>${teacher.id}</td>
                <td>${teacher.name}</td>
                <td>${teacher.email}</td>
                <td>${teacher.subject}</td>
                <td>
                    <button class="btn btn-sm btn-primary edit-teacher" data-id="${teacher.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-teacher" data-id="${teacher.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    displayTeachers();
}

// Setup reports
function setupReports() {
    // Initialize charts if Charts.js is loaded
    if (typeof Chart !== 'undefined') {
        // Student Performance Chart
        const studentPerformanceCtx = document.getElementById('studentPerformanceChart');
        if (studentPerformanceCtx) {
            new Chart(studentPerformanceCtx, {
                type: 'bar',
                data: {
                    labels: ['Class A', 'Class B', 'Class C', 'Class D'],
                    datasets: [{
                        label: 'Average Score',
                        data: [85, 78, 92, 88],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }

        // Attendance Chart
        const attendanceCtx = document.getElementById('attendanceChart');
        if (attendanceCtx) {
            new Chart(attendanceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Present', 'Absent', 'Late'],
                    datasets: [{
                        data: [85, 10, 5],
                        backgroundColor: [
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                }
            });
        }
    }
    setupStudentManagement();
    
    // Setup teacher management
    setupTeacherManagement();
    
    // Setup course management
    setupCourseManagement();
    
    // Setup class management
    setupClassManagement();
    
    console.log('Admin dashboard initialized');
}

// Setup student management
function setupStudentManagement() {
    const saveStudentBtn = document.getElementById('saveStudentBtn');
    if (saveStudentBtn) {
        saveStudentBtn.addEventListener('click', function() {
            addStudent();
        });
    }
}

// Add new student
function addStudent() {
    const firstName = document.getElementById('studentFirstName').value;
    const lastName = document.getElementById('studentLastName').value;
    const email = document.getElementById('studentEmail').value;
    const phone = document.getElementById('studentPhone').value;
    const department = document.getElementById('studentDepartment').value;
    const year = document.getElementById('studentYear').value;
    const address = document.getElementById('studentAddress').value;
    
    // Validate form
    if (!firstName || !lastName || !email || !department || !year) {
        DashboardUtils.showAlert('Please fill in all required fields.', 'danger');
        return;
    }
    
    // Create student object
    const student = {
        id: 'STU' + Date.now(),
        firstName: firstName,
        lastName: lastName,
        fullName: `${firstName} ${lastName}`,
        email: email,
        phone: phone,
        department: department,
        year: year,
        address: address,
        status: 'active',
        createdAt: new Date().toISOString(),
        userType: 'student'
    };
    
    // Save student (in a real app, this would be sent to server)
    saveStudent(student);
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
    modal.hide();
    
    // Show success message
    DashboardUtils.showAlert('Student added successfully!', 'success');
    
    // Reset form
    document.getElementById('addStudentForm').reset();
}

// Save student to localStorage (simulate database)
function saveStudent(student) {
    let students = JSON.parse(localStorage.getItem('students') || '[]');
    students.push(student);
    localStorage.setItem('students', JSON.stringify(students));
}

// Setup teacher management
function setupTeacherManagement() {
    // Add event listeners for teacher management buttons
    const addTeacherBtn = document.querySelector('[data-bs-target="#addTeacherModal"]');
    if (addTeacherBtn) {
        addTeacherBtn.addEventListener('click', function() {
            // This would open the add teacher modal
            console.log('Add teacher modal would open');
        });
    }
}

// Add new teacher
function addTeacher(teacherData) {
    const teacher = {
        id: 'TCH' + Date.now(),
        ...teacherData,
        status: 'active',
        createdAt: new Date().toISOString(),
        userType: 'teacher'
    };
    
    let teachers = JSON.parse(localStorage.getItem('teachers') || '[]');
    teachers.push(teacher);
    localStorage.setItem('teachers', JSON.stringify(teachers));
    
    DashboardUtils.showAlert('Teacher added successfully!', 'success');
}

// Setup course management
function setupCourseManagement() {
    // Add event listeners for course management buttons
    const addCourseBtn = document.querySelector('[data-bs-target="#addCourseModal"]');
    if (addCourseBtn) {
        addCourseBtn.addEventListener('click', function() {
            // This would open the add course modal
            console.log('Add course modal would open');
        });
    }
}

// Add new course
function addCourse(courseData) {
    const course = {
        id: 'CRS' + Date.now(),
        ...courseData,
        status: 'active',
        createdAt: new Date().toISOString()
    };
    
    let courses = JSON.parse(localStorage.getItem('courses') || '[]');
    courses.push(course);
    localStorage.setItem('courses', JSON.stringify(courses));
    
    DashboardUtils.showAlert('Course added successfully!', 'success');
}

// Setup class management
function setupClassManagement() {
    // Add event listeners for class management buttons
    const createClassBtn = document.querySelector('[data-bs-target="#createClassModal"]');
    if (createClassBtn) {
        createClassBtn.addEventListener('click', function() {
            // This would open the create class modal
            console.log('Create class modal would open');
        });
    }
}

// Create new class
function createClass(classData) {
    const classRecord = {
        id: 'CLS' + Date.now(),
        ...classData,
        status: 'active',
        createdAt: new Date().toISOString()
    };
    
    let classes = JSON.parse(localStorage.getItem('classes') || '[]');
    classes.push(classRecord);
    localStorage.setItem('classes', JSON.stringify(classes));
    
    DashboardUtils.showAlert('Class created successfully!', 'success');
}

// Get system statistics
function getSystemStats() {
    const students = JSON.parse(localStorage.getItem('students') || '[]');
    const teachers = JSON.parse(localStorage.getItem('teachers') || '[]');
    const courses = JSON.parse(localStorage.getItem('courses') || '[]');
    const classes = JSON.parse(localStorage.getItem('classes') || '[]');
    
    return {
        totalStudents: students.length,
        totalTeachers: teachers.length,
        totalCourses: courses.length,
        totalClasses: classes.length
    };
}

// Generate reports
function generateReport(reportType, filters = {}) {
    let reportData = {};
    
    switch (reportType) {
        case 'student_enrollment':
            reportData = generateStudentEnrollmentReport(filters);
            break;
        case 'course_performance':
            reportData = generateCoursePerformanceReport(filters);
            break;
        case 'attendance_summary':
            reportData = generateAttendanceSummaryReport(filters);
            break;
        case 'grade_distribution':
            reportData = generateGradeDistributionReport(filters);
            break;
    }
    
    return reportData;
}

// Generate student enrollment report
function generateStudentEnrollmentReport(filters) {
    const students = JSON.parse(localStorage.getItem('students') || '[]');
    
    // Filter students based on criteria
    let filteredStudents = students;
    if (filters.department) {
        filteredStudents = filteredStudents.filter(s => s.department === filters.department);
    }
    if (filters.year) {
        filteredStudents = filteredStudents.filter(s => s.year === filters.year);
    }
    
    // Group by department
    const departmentStats = {};
    filteredStudents.forEach(student => {
        if (!departmentStats[student.department]) {
            departmentStats[student.department] = 0;
        }
        departmentStats[student.department]++;
    });
    
    return {
        totalStudents: filteredStudents.length,
        departmentStats: departmentStats,
        students: filteredStudents
    };
}

// Generate course performance report
function generateCoursePerformanceReport(filters) {
    const courses = JSON.parse(localStorage.getItem('courses') || '[]');
    const grades = JSON.parse(localStorage.getItem('grades') || '[]');
    
    // Calculate average grades per course
    const courseStats = {};
    courses.forEach(course => {
        const courseGrades = grades.filter(g => g.courseId === course.id);
        const totalGrade = courseGrades.reduce((sum, g) => sum + g.grade, 0);
        const averageGrade = courseGrades.length > 0 ? totalGrade / courseGrades.length : 0;
        
        courseStats[course.id] = {
            courseName: course.name,
            totalStudents: courseGrades.length,
            averageGrade: averageGrade,
            highestGrade: Math.max(...courseGrades.map(g => g.grade), 0),
            lowestGrade: Math.min(...courseGrades.map(g => g.grade), 100)
        };
    });
    
    return courseStats;
}

// Generate attendance summary report
function generateAttendanceSummaryReport(filters) {
    const attendance = JSON.parse(localStorage.getItem('attendance') || '[]');
    
    // Calculate attendance statistics
    const totalRecords = attendance.length;
    const presentCount = attendance.filter(a => a.status === 'present').length;
    const absentCount = attendance.filter(a => a.status === 'absent').length;
    const lateCount = attendance.filter(a => a.status === 'late').length;
    
    return {
        totalRecords: totalRecords,
        presentCount: presentCount,
        absentCount: absentCount,
        lateCount: lateCount,
        attendanceRate: totalRecords > 0 ? (presentCount / totalRecords) * 100 : 0
    };
}

// Generate grade distribution report
function generateGradeDistributionReport(filters) {
    const grades = JSON.parse(localStorage.getItem('grades') || '[]');
    
    // Calculate grade distribution
    const gradeRanges = {
        'A (90-100)': 0,
        'B (80-89)': 0,
        'C (70-79)': 0,
        'D (60-69)': 0,
        'F (0-59)': 0
    };
    
    grades.forEach(grade => {
        if (grade.grade >= 90) gradeRanges['A (90-100)']++;
        else if (grade.grade >= 80) gradeRanges['B (80-89)']++;
        else if (grade.grade >= 70) gradeRanges['C (70-79)']++;
        else if (grade.grade >= 60) gradeRanges['D (60-69)']++;
        else gradeRanges['F (0-59)']++;
    });
    
    return {
        totalGrades: grades.length,
        gradeDistribution: gradeRanges,
        averageGrade: grades.length > 0 ? grades.reduce((sum, g) => sum + g.grade, 0) / grades.length : 0
    };
}

// Update system settings
function updateSystemSettings(settings) {
    localStorage.setItem('systemSettings', JSON.stringify(settings));
    DashboardUtils.showAlert('System settings updated successfully!', 'success');
}

// Get system settings
function getSystemSettings() {
    return JSON.parse(localStorage.getItem('systemSettings') || '{}');
}

// Export admin-specific functions
window.AdminUtils = {
    addStudent,
    addTeacher,
    addCourse,
    createClass,
    getSystemStats,
    generateReport,
    updateSystemSettings,
    getSystemSettings
}; 