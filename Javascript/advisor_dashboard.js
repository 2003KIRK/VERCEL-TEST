// ==================== ADVISOR DASHBOARD ====================
console.log('📊 Advisor Dashboard Loading...');

let currentAdvisorId = null;

// Check login and advisor status
// Add this to your checkLogin function
async function checkLogin() {
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/get_session.php');
        const data = await response.json();
        
        console.log('Session data:', data);
        
        if (!data.logged_in) {
            window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
            return;
        }
        
        // Verify this is actually an advisor session
        if (!data.is_advisor && data.user_type !== 'admin' && data.user_type !== 'advisor') {
            console.error('Session corrupted: Not an advisor session');
            window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
            return;
        }
        
        // Check if user is an advisor (additional verification)
        const advisorCheck = await fetch('/TESDA-ATTENDANCE/php/check_advisor.php');
        const advisorData = await advisorCheck.json();
        
        console.log('Advisor check:', advisorData);
        
        if (!advisorData.is_advisor) {
            window.location.href = '/TESDA-ATTENDANCE/html/Homepage.html';
            return;
        }
        
        currentAdvisorId = advisorData.advisor_id;
        document.querySelector('.admin-header h1').innerHTML += ` - ${advisorData.advisor_name}`;
        
        // Load all data
        loadStudents();
        loadPatternTable();
        loadStudentSelect();
        
    } catch (error) {
        console.error('Login check error:', error);
        window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
    }
}

// Load students under this advisor
async function loadStudents() {
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/get_advisor_students.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Students data:', data);
        
        if (data.success) {
            const tbody = document.getElementById('students-list');
            const totalStudentsEl = document.getElementById('total-students');
            const totalHoursEl = document.getElementById('total-hours');
            
            totalStudentsEl.textContent = data.students.length;
            
            let totalCompleted = 0;
            let html = '';
            
            if (data.students.length === 0) {
                html = '<tr><td colspan="7" class="loading-text">No students assigned to you yet.</td></tr>';
            } else {
                data.students.forEach(student => {
                    totalCompleted += student.completed_hours;
                    html += `
                        <tr id="student-row-${student.id}">
                            <td>${student.full_name}</td>
                            <td>${student.school || '—'}</td>
                            <td>${student.position || '—'}</td>
                            <td class="required-hours-cell">
                                <span class="hours-display">${student.required_hours}</span>
                                <input type="number" class="hours-input" value="${student.required_hours}" style="display:none;" min="0" max="1000">
                            </td>
                            <td>${Math.floor(student.completed_hours)} hrs</td>
                            <td>${Math.floor(student.remaining_hours)} hrs</td>
                            <td>
                                <button class="edit-btn" onclick="editHours(${student.id})">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="save-btn" onclick="saveHours(${student.id})" style="display:none;">
                                    <i class="fas fa-save"></i> Save
                                </button>
                                <button class="cancel-btn" onclick="cancelEdit(${student.id})" style="display:none;">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            
            totalHoursEl.textContent = Math.floor(totalCompleted);
            tbody.innerHTML = html;
        } else {
            showMessage('Error loading students: ' + (data.message || 'Unknown error'), 'error');
        }
    } catch (error) {
        console.error('Error loading students:', error);
        showMessage('Error loading students: ' + error.message, 'error');
        document.getElementById('students-list').innerHTML = '<tr><td colspan="7" class="loading-text">Error loading students. Please refresh the page.</td></tr>';
    }
}

// Edit hours function
function editHours(studentId) {
    const row = document.getElementById(`student-row-${studentId}`);
    const displaySpan = row.querySelector('.hours-display');
    const input = row.querySelector('.hours-input');
    const editBtn = row.querySelector('.edit-btn');
    const saveBtn = row.querySelector('.save-btn');
    const cancelBtn = row.querySelector('.cancel-btn');
    
    displaySpan.style.display = 'none';
    input.style.display = 'inline-block';
    editBtn.style.display = 'none';
    saveBtn.style.display = 'inline-block';
    cancelBtn.style.display = 'inline-block';
}

// Cancel edit
function cancelEdit(studentId) {
    const row = document.getElementById(`student-row-${studentId}`);
    const displaySpan = row.querySelector('.hours-display');
    const input = row.querySelector('.hours-input');
    const editBtn = row.querySelector('.edit-btn');
    const saveBtn = row.querySelector('.save-btn');
    const cancelBtn = row.querySelector('.cancel-btn');
    
    // Reset input to original value
    input.value = displaySpan.textContent;
    
    displaySpan.style.display = 'inline-block';
    input.style.display = 'none';
    editBtn.style.display = 'inline-block';
    saveBtn.style.display = 'none';
    cancelBtn.style.display = 'none';
}

// Save hours function
// Save hours function
async function saveHours(studentId) {
    const row = document.getElementById(`student-row-${studentId}`);
    const input = row.querySelector('.hours-input');
    const newHours = parseInt(input.value);
    
    if (isNaN(newHours) || newHours < 0) {
        showMessage('Please enter a valid number of hours', 'error');
        return;
    }
    
    // Disable buttons while saving
    const saveBtn = row.querySelector('.save-btn');
    const cancelBtn = row.querySelector('.cancel-btn');
    const originalText = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    cancelBtn.disabled = true;
    
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/update_student_hours.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ student_id: studentId, required_hours: newHours })
        });
        
        const data = await response.json();
        console.log('Save response:', data);
        
        if (data.success) {
            showMessage('Hours updated successfully!', 'success');
            // Reload the students list to show updated values
            loadStudents();
        } else {
            showMessage('Error: ' + data.message, 'error');
            // Revert to original value
            cancelEdit(studentId);
        }
    } catch (error) {
        console.error('Error saving hours:', error);
        showMessage('Error saving hours: ' + error.message, 'error');
        // Revert to original value
        cancelEdit(studentId);
    } finally {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
        cancelBtn.disabled = false;
    }
}

// Load pattern table
function loadPatternTable() {
    const pattern = [
        { week: 'Week 1', days: ['Onsite', 'Onsite', 'Onsite', 'Rest', 'WFH', 'WFH'] },
        { week: 'Week 2', days: ['WFH', 'Onsite', 'Onsite', 'Onsite', 'Rest', 'WFH'] },
        { week: 'Week 3', days: ['WFH', 'WFH', 'Onsite', 'Onsite', 'Onsite', 'Rest'] },
        { week: 'Week 4', days: ['Rest', 'WFH', 'WFH', 'Onsite', 'Onsite', 'Onsite'] }
    ];
    
    const tbody = document.getElementById('pattern-table');
    let html = '';
    
    pattern.forEach(week => {
        html += '<tr>';
        html += `<td><strong>${week.week}</strong></td>`;
        week.days.forEach(day => {
            let dayClass = '';
            if (day === 'Onsite') dayClass = 'onsite';
            else if (day === 'WFH') dayClass = 'wfh';
            else if (day === 'Rest') dayClass = 'rest';
            html += `<td class="${dayClass}">${day}</td>`;
        });
        html += '</tr>';
    });
    
    tbody.innerHTML = html;
}
// Verify advisor session
async function verifyAdvisorSession() {
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/get_session.php');
        const data = await response.json();
        
        console.log('Session verification:', data);
        
        if (!data.logged_in) {
            window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
            return false;
        }
        
        if (!data.is_advisor && !data.is_admin) {
            console.error('User is not an advisor');
            window.location.href = '/TESDA-ATTENDANCE/html/Homepage.html';
            return false;
        }
        
        return true;
    } catch (error) {
        console.error('Session verification error:', error);
        return false;
    }
}
// Load student select dropdown for reports
async function loadStudentSelect() {
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/get_advisor_students.php');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('report-student');
            let options = '<option value="">Select a student...</option>';
            
            data.students.forEach(student => {
                options += `<option value="${student.id}">${student.full_name}</option>`;
            });
            
            select.innerHTML = options;
        }
    } catch (error) {
        console.error('Error loading students for report:', error);
    }
}

// Load attendance report
async function loadAttendanceReport() {
    const studentId = document.getElementById('report-student').value;
    
    if (!studentId) {
        showMessage('Please select a student', 'error');
        return;
    }
    
    try {
        const response = await fetch(`/TESDA-ATTENDANCE/php/get_student_attendance.php?student_id=${studentId}`);
        const data = await response.json();
        
        if (data.success) {
            displayAttendanceReport(data);
        } else {
            showMessage('Error loading report: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Error loading report:', error);
        showMessage('Error loading report', 'error');
    }
}

// Display attendance report
function displayAttendanceReport(data) {
    const container = document.getElementById('attendance-report');
    
    if (!data.logs || data.logs.length === 0) {
        container.innerHTML = '<p class="loading-text">No attendance records found for this student.</p>';
        return;
    }
    
    let html = `
        <h3>${data.student_name} - Attendance Summary</h3>
        <div class="stats-summary" style="margin-bottom: 20px;">
            <div class="stat-badge">
                <i class="fas fa-calendar-check"></i>
                <span>${data.summary.total_days_worked}</span> Days Worked
            </div>
            <div class="stat-badge">
                <i class="fas fa-clock"></i>
                <span>${data.summary.total_hours_formatted}</span> Total Hours
            </div>
            <div class="stat-badge">
                <i class="fas fa-chart-line"></i>
                <span>${data.summary.attendance_rate}%</span> Attendance Rate
            </div>
            <div class="stat-badge">
                <i class="fas fa-exclamation-triangle"></i>
                <span>${data.summary.late_count}</span> Late Days
            </div>
        </div>
        
        <div class="table-container">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Hours</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    data.logs.forEach(log => {
        let statusClass = '';
        if (log.status === 'Late') statusClass = 'status-late';
        else if (log.status === 'On Time') statusClass = 'status-ontime';
        else if (log.status && log.status.includes('Completed')) statusClass = 'status-completed';
        
        html += `
            <tr>
                <td>${formatDate(log.log_date)}</td>
                <td>${log.day_of_week || '—'}</td>
                <td>${log.time_in_formatted || '—'}</td>
                <td>${log.time_out_formatted || '—'}</td>
                <td>${log.hours_display || '—'}</td>
                <td><span class="status-badge ${statusClass}">${log.status || '—'}</span></td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    container.innerHTML = html;
}

// Update schedule time
// Update schedule time with session verification
async function updateScheduleTime() {
    const month = document.getElementById('schedule-month').value;
    const startTime = document.getElementById('start-time').value;
    const endTime = document.getElementById('end-time').value;
    
    // Disable button to prevent double-click
    const updateBtn = event.target;
    const originalText = updateBtn.innerHTML;
    updateBtn.disabled = true;
    updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    
    try {
        const response = await fetch('/TESDA-ATTENDANCE/php/update_schedule_time.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                month: month, 
                start_time: startTime, 
                end_time: endTime 
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showMessage('Schedule time updated successfully!', 'success');
            
            // Optional: Reload the page to refresh session data
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showMessage('Error: ' + data.message, 'error');
            // If unauthorized, redirect to login
            if (data.message.includes('Unauthorized') || data.message.includes('Not logged in')) {
                setTimeout(() => {
                    window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
                }, 2000);
            }
        }
    } catch (error) {
        console.error('Error updating schedule:', error);
        showMessage('Error updating schedule. Please try again.', 'error');
    } finally {
        updateBtn.disabled = false;
        updateBtn.innerHTML = originalText;
    }
}

// Format date
function formatDate(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

// Show message
function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = message;
    messageDiv.className = `message ${type}`;
    messageDiv.style.display = 'block';
    
    setTimeout(() => {
        messageDiv.style.display = 'none';
        messageDiv.className = 'message';
    }, 3000);
}

// Navigation tabs
function initNavigation() {
    const tabs = document.querySelectorAll('.nav-tab');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const tabName = tab.getAttribute('data-tab');
            
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            
            // Show corresponding section
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active-section');
            });
            
            document.getElementById(`${tabName}-section`).classList.add('active-section');
        });
    });
}

// Logout function
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = '/TESDA-ATTENDANCE/php/logout.php';
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('✅ Advisor Dashboard Initialized');
    checkLogin();
    initNavigation();
});