// Teacher Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Teacher-specific initialization
    setupTeacherFeatures();
});

// Setup teacher-specific features
function setupTeacherFeatures() {
    // Setup assignment creation modal
    setupAssignmentModal();
    
    // Setup grading functionality
    setupGradingFeatures();
    
    console.log('Teacher dashboard initialized');
}

// Setup assignment creation modal
function setupAssignmentModal() {
    const saveAssignmentBtn = document.getElementById('saveAssignmentBtn');
    if (saveAssignmentBtn) {
        saveAssignmentBtn.addEventListener('click', function() {
            createAssignment();
        });
    }
}

// Create new assignment
function createAssignment() {
    const title = document.getElementById('assignmentTitle').value;
    const classSelect = document.getElementById('assignmentClass').value;
    const description = document.getElementById('assignmentDescription').value;
    const dueDate = document.getElementById('assignmentDueDate').value;
    const points = document.getElementById('assignmentPoints').value;
    
    // Validate form
    if (!title || !classSelect || !description || !dueDate || !points) {
        DashboardUtils.showAlert('Please fill in all required fields.', 'danger');
        return;
    }
    
    // Create assignment object
    const assignment = {
        id: Date.now(),
        title: title,
        class: classSelect,
        description: description,
        dueDate: dueDate,
        points: parseInt(points),
        createdAt: new Date().toISOString(),
        status: 'active'
    };
    
    // Save assignment (in a real app, this would be sent to server)
    saveAssignment(assignment);
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('createAssignmentModal'));
    modal.hide();
    
    // Show success message
    DashboardUtils.showAlert('Assignment created successfully!', 'success');
    
    // Reset form
    document.getElementById('createAssignmentForm').reset();
}

// Save assignment to localStorage (simulate database)
function saveAssignment(assignment) {
    let assignments = JSON.parse(localStorage.getItem('assignments') || '[]');
    assignments.push(assignment);
    localStorage.setItem('assignments', JSON.stringify(assignments));
}

// Setup grading features
function setupGradingFeatures() {
    // Add event listeners for grading buttons
    const gradeButtons = document.querySelectorAll('.grade-assignment');
    gradeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const assignmentId = this.dataset.assignmentId;
            openGradingModal(assignmentId);
        });
    });
}

// Open grading modal
function openGradingModal(assignmentId) {
    // This would open a modal for grading
    console.log('Opening grading modal for assignment:', assignmentId);
    DashboardUtils.showAlert('Grading modal would open here.', 'info');
}

// Grade an assignment
function gradeAssignment(assignmentId, studentId, grade, comments) {
    // Save grade to localStorage (simulate database)
    let grades = JSON.parse(localStorage.getItem('grades') || '[]');
    
    const gradeRecord = {
        assignmentId: assignmentId,
        studentId: studentId,
        grade: grade,
        comments: comments,
        gradedAt: new Date().toISOString(),
        gradedBy: getCurrentUserType()
    };
    
    grades.push(gradeRecord);
    localStorage.setItem('grades', JSON.stringify(grades));
    
    DashboardUtils.showAlert('Grade saved successfully!', 'success');
}

// Mark attendance
function markAttendance(classId, studentId, status) {
    // Save attendance to localStorage (simulate database)
    let attendance = JSON.parse(localStorage.getItem('attendance') || '[]');
    
    const attendanceRecord = {
        classId: classId,
        studentId: studentId,
        status: status, // 'present', 'absent', 'late'
        date: new Date().toISOString(),
        markedBy: getCurrentUserType()
    };
    
    attendance.push(attendanceRecord);
    localStorage.setItem('attendance', JSON.stringify(attendance));
    
    DashboardUtils.showAlert('Attendance marked successfully!', 'success');
}

// Send message to students
function sendMessage(recipients, subject, message) {
    // Save message to localStorage (simulate database)
    let messages = JSON.parse(localStorage.getItem('messages') || '[]');
    
    const messageRecord = {
        id: Date.now(),
        from: getCurrentUserType(),
        recipients: recipients,
        subject: subject,
        message: message,
        sentAt: new Date().toISOString(),
        status: 'sent'
    };
    
    messages.push(messageRecord);
    localStorage.setItem('messages', JSON.stringify(messages));
    
    DashboardUtils.showAlert('Message sent successfully!', 'success');
}

// Get current user type
function getCurrentUserType() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    return currentUser ? currentUser.userType : null;
}

// Export teacher-specific functions
window.TeacherUtils = {
    createAssignment,
    gradeAssignment,
    markAttendance,
    sendMessage
}; 