// Dashboard JavaScript - Common functionality for all dashboards

// Check authentication on page load
document.addEventListener('DOMContentLoaded', function() {
    checkAuthentication();
    setupNavigation();
    setupLogout();
    loadUserInfo();
});

// Check if user is authenticated
function checkAuthentication() {
    const currentUser = localStorage.getItem('currentUser');
    if (!currentUser) {
        window.location.href = '../index.html';
        return;
    }
    
    const user = JSON.parse(currentUser);
    const currentPage = window.location.pathname;
    
    // Check if user is on the correct dashboard
    if (currentPage.includes('student.html') && user.userType !== 'student') {
        redirectToDashboard(user.userType);
    } else if (currentPage.includes('teacher.html') && user.userType !== 'teacher') {
        redirectToDashboard(user.userType);
    } else if (currentPage.includes('admin.html') && user.userType !== 'admin') {
        redirectToDashboard(user.userType);
    }
}

// Setup navigation functionality
function setupNavigation() {
    const navLinks = document.querySelectorAll('.nav-link[data-section]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links
            navLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Show corresponding section
            const sectionId = this.getAttribute('data-section');
            showSection(sectionId);
        });
    });
}

// Show specific section
function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => {
        section.classList.remove('active');
    });
    
    // Show target section
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
        
        // Load section content if it's empty
        if (targetSection.innerHTML.trim() === '') {
            loadSectionContent(sectionId);
        }
    }
}

// Load section content dynamically
function loadSectionContent(sectionId) {
    const section = document.getElementById(sectionId);
    const userType = getCurrentUserType();
    
    switch (sectionId) {
        case 'courses':
            loadCoursesSection(section, userType);
            break;
        case 'grades':
            loadGradesSection(section, userType);
            break;
        case 'attendance':
            loadAttendanceSection(section, userType);
            break;
        case 'assignments':
            loadAssignmentsSection(section, userType);
            break;
        case 'schedule':
            loadScheduleSection(section, userType);
            break;
        case 'profile':
            loadProfileSection(section, userType);
            break;
        case 'students':
            if (userType === 'admin' || userType === 'teacher') {
                loadStudentsSection(section, userType);
            }
            break;
        case 'teachers':
            if (userType === 'admin') {
                loadTeachersSection(section);
            }
            break;
        case 'classes':
            if (userType === 'admin' || userType === 'teacher') {
                loadClassesSection(section, userType);
            }
            break;
        case 'reports':
            if (userType === 'admin') {
                loadReportsSection(section);
            }
            break;
        case 'settings':
            loadSettingsSection(section, userType);
            break;
    }
}

// Load courses section
function loadCoursesSection(section, userType) {
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">My Courses</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card card border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Instructor</th>
                                        <th>Schedule</th>
                                        <th>Room</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>MATH101</td>
                                        <td>Introduction to Mathematics</td>
                                        <td>Dr. Smith</td>
                                        <td>Mon, Wed 9:00 AM</td>
                                        <td>Room 201</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>PHYS101</td>
                                        <td>Physics Fundamentals</td>
                                        <td>Dr. Johnson</td>
                                        <td>Tue, Thu 11:00 AM</td>
                                        <td>Lab 105</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">View</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>ENG201</td>
                                        <td>Advanced English</td>
                                        <td>Prof. Williams</td>
                                        <td>Mon, Wed 2:00 PM</td>
                                        <td>Room 305</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">View</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Load grades section
function loadGradesSection(section, userType) {
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Grades & Progress</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card card border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Assignment</th>
                                        <th>Grade</th>
                                        <th>Percentage</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>MATH101</td>
                                        <td>Quiz 1</td>
                                        <td>85/100</td>
                                        <td>85%</td>
                                        <td>2024-01-15</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>MATH101</td>
                                        <td>Assignment 1</td>
                                        <td>92/100</td>
                                        <td>92%</td>
                                        <td>2024-01-20</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>PHYS101</td>
                                        <td>Lab Report 1</td>
                                        <td>88/100</td>
                                        <td>88%</td>
                                        <td>2024-01-18</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Load attendance section
function loadAttendanceSection(section, userType) {
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Attendance</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card card border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2024-01-22</td>
                                        <td>MATH101</td>
                                        <td><span class="badge bg-success">Present</span></td>
                                        <td>9:00 AM</td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-22</td>
                                        <td>PHYS101</td>
                                        <td><span class="badge bg-success">Present</span></td>
                                        <td>11:00 AM</td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-22</td>
                                        <td>ENG201</td>
                                        <td><span class="badge bg-success">Present</span></td>
                                        <td>2:00 PM</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Load assignments section
function loadAssignmentsSection(section, userType) {
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Assignments</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card card border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Assignment</th>
                                        <th>Course</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Grade</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Essay on Shakespeare</td>
                                        <td>ENG201</td>
                                        <td>2024-01-25</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>-</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">Submit</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Math Problem Set 3</td>
                                        <td>MATH101</td>
                                        <td>2024-01-28</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>-</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">Submit</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Physics Lab Report</td>
                                        <td>PHYS101</td>
                                        <td>2024-01-30</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>-</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary">Submit</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Load schedule section
function loadScheduleSection(section, userType) {
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Class Schedule</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="dashboard-card card border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Monday</h5>
                                <div class="schedule-item mb-3 p-3 border rounded">
                                    <h6>MATH101 - Introduction to Mathematics</h6>
                                    <p class="text-muted mb-1">9:00 AM - 10:30 AM</p>
                                    <p class="text-muted mb-0">Room 201 | Dr. Smith</p>
                                </div>
                                <div class="schedule-item mb-3 p-3 border rounded">
                                    <h6>ENG201 - Advanced English</h6>
                                    <p class="text-muted mb-1">2:00 PM - 3:30 PM</p>
                                    <p class="text-muted mb-0">Room 305 | Prof. Williams</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>Tuesday</h5>
                                <div class="schedule-item mb-3 p-3 border rounded">
                                    <h6>PHYS101 - Physics Fundamentals</h6>
                                    <p class="text-muted mb-1">11:00 AM - 12:30 PM</p>
                                    <p class="text-muted mb-0">Lab 105 | Dr. Johnson</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Load profile section
function loadProfileSection(section, userType) {
    const user = JSON.parse(localStorage.getItem('currentUser'));
    
    section.innerHTML = `
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Profile</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="dashboard-card card border-0">
                    <div class="card-body text-center">
                        <img src="https://via.placeholder.com/150x150" class="rounded-circle mb-3" alt="Profile">
                        <h5>${user.name}</h5>
                        <p class="text-muted">${user.userType.charAt(0).toUpperCase() + user.userType.slice(1)}</p>
                        <p class="text-muted">${user.email}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="dashboard-card card border-0">
                    <div class="card-header bg-transparent">
                        <h5 class="card-title mb-0">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" value="${user.name}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="${user.email}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">User ID</label>
                                    <input type="text" class="form-control" value="${user.id}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">User Type</label>
                                    <input type="text" class="form-control" value="${user.userType}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Setup logout functionality
function setupLogout() {
    const logoutBtns = document.querySelectorAll('#logoutBtn, #logoutBtn2');
    
    logoutBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Clear user session
            localStorage.removeItem('currentUser');
            
            // Redirect to login page
            window.location.href = '../index.html';
        });
    });
}

// Load user information
function loadUserInfo() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    
    // Update user name in navbar
    const userNameElements = document.querySelectorAll('#studentName, #teacherName, #adminName');
    userNameElements.forEach(element => {
        if (element) {
            element.textContent = currentUser.name;
        }
    });
}

// Get current user type
function getCurrentUserType() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    return currentUser ? currentUser.userType : null;
}

// Redirect to appropriate dashboard
function redirectToDashboard(userType) {
    switch (userType) {
        case 'student':
            window.location.href = 'student.html';
            break;
        case 'teacher':
            window.location.href = 'teacher.html';
            break;
        case 'admin':
            window.location.href = 'admin.html';
            break;
        default:
            window.location.href = '../index.html';
    }
}

// Show alert message
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert alert at the top of main content
    const mainContent = document.querySelector('.main-content');
    mainContent.insertBefore(alertDiv, mainContent.firstChild);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Export functions for use in other modules
window.DashboardUtils = {
    showAlert,
    getCurrentUserType,
    redirectToDashboard,
    loadSectionContent
}; 