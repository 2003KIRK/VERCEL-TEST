// ==================== SYSTEM START ====================
console.log('🔥 HOMEPAGE.JS STARTED - ENHANCED VERSION');

// API Helper with cache prevention
const API_BASE_URL = '/TESDA-ATTENDANCE/php/';

async function apiFetch(endpoint, options = {}) {
    const url = `${API_BASE_URL}${endpoint}?_=${Date.now()}`;
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'Cache-Control': 'no-cache, no-store, must-revalidate',
            'Pragma': 'no-cache',
            'Expires': '0'
        }
    };
    
    try {
        const response = await fetch(url, { ...defaultOptions, ...options });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM loaded');

    debugElements();
    checkLoginStatus();
    loadDashboardData();
    initLanguageToggle();
    startLiveTime();
    setupNavigation();
    
    // Initialize attendance module
    initAttendanceModule();
});

// ==================== GLOBAL ====================
let currentUser = null;
let attendanceRefreshInterval = null;
let isRecordingAttendance = false; // Prevent double submissions

// ==================== DEBUG ====================
function debugElements() {
    console.log('--- DEBUG ---');
    console.log('Sidebar:', !!document.querySelector('.sidebar'));
    console.log('Sections:', document.querySelectorAll('.content-section').length);
}

// ==================== NAVIGATION ====================
function setupNavigation() {
    const sidebar = document.querySelector('.sidebar');

    if (!sidebar) {
        console.error('❌ Sidebar not found');
        return;
    }

    sidebar.addEventListener('click', function(e) {
        const li = e.target.closest('li');
        if (!li) return;

        const page = li.getAttribute('data-page');
        if (!page) return;

        // Handle logout directly without going through navigateTo
        if (page === 'logout') {
            logout();
            return;
        }

        navigateTo(page);
    });
}
function navigateTo(page) {
    console.log('➡️ Navigate:', page);

    // Handle logout FIRST before trying to find sections
    if (page === 'logout') {
        logout();
        return;
    }

    // Active state
    document.querySelectorAll('.sidebar li').forEach(li => li.classList.remove('active'));
    document.querySelectorAll(`[data-page="${page}"]`).forEach(li => li.classList.add('active'));

    // Hide all
    document.querySelectorAll('.content-section').forEach(sec => sec.style.display = 'none');

    const targetId = page === 'attendance-time' ? 'attendance-content' : page + '-content';
    const section = document.getElementById(targetId);

    if (!section) {
        console.error('❌ Section not found:', targetId);
        return;
    }

    section.style.display = 'block';

    switch(page) {
        case 'home':
            loadDashboardData();
            refreshHomeSummary();
            break;

        case 'schedule':
            loadScheduleScript();
            break;

        case 'attendance-time':
            loadAttendance();
            break;

        case 'profile':
            loadProfileData();
            break;

        case 'supervisor':
            loadSupervisorData();
            break;
    }
}
// ==================== LOGIN ====================
async function checkLoginStatus() {
    try {
        const data = await apiFetch('get_session.php');
        if (!data.logged_in) {
            window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
            return;
        }
        currentUser = data;
        updateUsernameDisplays(data.full_name);
    } catch (error) {
        console.error('Login check error:', error);
        window.location.href = '/TESDA-ATTENDANCE/html/IDLE_home.html';
    }
}

// ==================== DASHBOARD ====================// ==================== DASHBOARD ====================
async function loadDashboardData() {
    try {
        const data = await apiFetch('get_dashboard_data.php');
        if (data.success) {
            updateDashboardUI(data);
        }
    } catch (err) {
        console.error('Dashboard error:', err);
    }
}

function updateDashboardUI(data) {
    updateUsernameDisplays(data.user.full_name);
    document.getElementById('required-hours').innerHTML = `${data.summary.required} <small>hrs</small>`;
    document.getElementById('completed-hours').innerHTML = `${data.summary.completed} <small>hrs</small>`;
    document.getElementById('remaining-hours').innerHTML = `${data.summary.remaining} <small>hrs</small>`;
}

// ==================== UPDATE HOURS DISPLAY (NEW FUNCTION) ====================
function updateHoursDisplay(data) {
    const requiredEl = document.getElementById('required-hours');
    const completedEl = document.getElementById('completed-hours');
    const remainingEl = document.getElementById('remaining-hours');
    
    if (requiredEl && completedEl && remainingEl) {
        // Get required hours from database (from root level, not inside summary)
        let required = 500; // Default fallback
        if (data && data.required_hours) {
            required = data.required_hours;
        } else if (data && data.summary && data.summary.required_hours) {
            required = data.summary.required_hours;
        }
        
        // Get completed hours from attendance summary
        let completed = 0;
        if (data && data.summary && data.summary.total_hours_rendered) {
            completed = data.summary.total_hours_rendered;
        }
        
        // Calculate remaining
        let remaining = Math.max(0, required - completed);
        
        // Update displays
        requiredEl.innerHTML = Math.floor(required) + ' <small>hrs</small>';
        completedEl.innerHTML = Math.floor(completed) + ' <small>hrs</small>';
        remainingEl.innerHTML = Math.floor(remaining) + ' <small>hrs</small>';
        
        console.log(`Hours updated: Required=${required}, Completed=${completed}, Remaining=${remaining}`);
    }
}
// ==================== REFRESH HOME SUMMARY ====================
// ==================== REFRESH HOME SUMMARY ====================
async function refreshHomeSummary() {
    try {
        const data = await apiFetch('get_attendance.php');
        
        if (data.success && data.summary) {
            // Update home page summary cards
            const totalDaysEl = document.getElementById('total-days-worked');
            const totalHoursEl = document.getElementById('total-hours-rendered');
            const attendanceRateEl = document.getElementById('attendance-rate');
            const lateCountEl = document.getElementById('late-count');
            
            if (totalDaysEl) totalDaysEl.textContent = data.summary.total_days_worked;
            if (totalHoursEl) totalHoursEl.textContent = data.summary.total_hours_formatted;
            if (attendanceRateEl) attendanceRateEl.textContent = data.summary.attendance_rate + '%';
            if (lateCountEl) lateCountEl.textContent = data.summary.late_count;
            
            // Use required hours from database (data.required_hours from get_attendance.php)
            const required = data.required_hours || 500;
            const completed = data.summary.total_hours_rendered || 0;
            const remaining = Math.max(0, required - completed);
            
            // Update OJT hours display
            const requiredEl = document.getElementById('required-hours');
            const completedEl = document.getElementById('completed-hours');
            const remainingEl = document.getElementById('remaining-hours');
            
            if (requiredEl) requiredEl.innerHTML = Math.floor(required) + ' <small>hrs</small>';
            if (completedEl) completedEl.innerHTML = Math.floor(completed) + ' <small>hrs</small>';
            if (remainingEl) remainingEl.innerHTML = Math.floor(remaining) + ' <small>hrs</small>';
            
            console.log(`📊 Home Summary: Required=${required}, Completed=${completed}, Remaining=${remaining}`);
            
            // Update recent records
            if (data.logs && data.logs.length > 0) {
                const recentBody = document.getElementById('recent-records');
                if (recentBody) {
                    let html = '';
                    const recentLogs = data.logs.slice(0, 5);
                    recentLogs.forEach(log => {
                        let hoursDisplay = '—';
                        if (log.total_hours_rendered && log.total_hours_rendered > 0) {
                            const hours = Math.floor(log.total_hours_rendered);
                            const minutes = Math.round((log.total_hours_rendered - hours) * 60);
                            hoursDisplay = `${hours}h ${minutes}m`;
                        } else if (log.time_in && log.time_out) {
                            const time_in = new Date('1970-01-01T' + log.time_in);
                            const time_out = new Date('1970-01-01T' + log.time_out);
                            const mins = (time_out - time_in) / 60000;
                            const hrs = Math.floor(mins / 60);
                            const minsRemain = Math.round(mins % 60);
                            if (hrs > 0 || minsRemain > 0) {
                                hoursDisplay = `${hrs}h ${minsRemain}m`;
                            }
                        }
                        
                        let statusClass = '';
                        if (log.status === 'Late') statusClass = 'status-late-badge';
                        else if (log.status === 'On Time') statusClass = 'status-ontime-badge';
                        else if (log.status && log.status.includes('Completed')) statusClass = 'status-completed-badge';
                        
                        html += `
                             <tr>
                                <td>${formatDateShort(log.log_date)}</td>
                                <td>${log.time_in_formatted || '—'}</td>
                                <td>${log.time_out_formatted || '—'}</td>
                                <td>${hoursDisplay}</td>
                                <td><span class="${statusClass}">${log.status || '—'}</span></td>
                             </tr>
                        `;
                    });
                    recentBody.innerHTML = html;
                }
            }
        }
    } catch (error) {
        console.error('Error refreshing home summary:', error);
    }
}

// ==================== FORMAT DATE SHORT ====================
function formatDateShort(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

// ==================== PROFILE DATA ====================
async function loadProfileData() {
    try {
        const data = await apiFetch('get_session.php');
        if (data.logged_in) {
            document.getElementById('profile-fullname').textContent = data.full_name || 'Not set';
            document.getElementById('profile-email').textContent = data.email || 'Not set';
            document.getElementById('profile-school').textContent = data.school || 'Not set';
            document.getElementById('profile-position').textContent = data.position || 'Not set';
            document.getElementById('profile-supervisor').textContent = data.advisor || 'Not set';
        }
    } catch (error) {
        console.error('Error loading profile:', error);
    }
}

// ==================== SUPERVISOR DATA ====================
async function loadSupervisorData() {
    try {
        const data = await apiFetch('get_user_schedule.php?month=' + (new Date().getMonth() + 1));
        if (data.success && data.assignment) {
            document.getElementById('supervisor-name').textContent = data.assignment.supervisor_name || 'Not assigned';
            document.getElementById('supervisor-position').textContent = data.assignment.supervisor_position || 'Not set';
            document.getElementById('supervisor-email').textContent = data.assignment.supervisor_email || 'Not available';
            document.getElementById('supervisor-contact').textContent = data.assignment.supervisor_contact || 'Not available';
        }
    } catch (error) {
        console.error('Error loading supervisor:', error);
    }
}

// ==================== USERNAME ====================
function updateUsernameDisplays(name) {
    const ids = ['username-display','sidebar-username'];
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = name;
    });
    const title = document.getElementById('dashboard-title');
    if (title) title.innerHTML = `${name}, Dashboard`;
}

// ==================== SCHEDULE ====================
function loadScheduleScript() {
    if (window.scheduleJsLoaded) {
        if (window.refreshScheduleData) {
            window.refreshScheduleData();
        }
        return;
    }
    const script = document.createElement('script');
    script.src = '/TESDA-ATTENDANCE/Javascript/schedule.js';
    script.onload = () => {
        window.scheduleJsLoaded = true;
        if (window.initializeSchedule) {
            window.initializeSchedule();
        }
    };
    document.head.appendChild(script);
}

// ==================== ENHANCED ATTENDANCE SYSTEM ====================

// Initialize Attendance Module
function initAttendanceModule() {
    console.log('📊 Attendance module initializing...');
    
    // Load attendance logs
    loadAttendanceLogs();
    
    // Check today's status
    checkTodayAttendance();
    
    // Update button states
    updateAttendanceButtons();
    
    // Set up auto-refresh every 30 seconds
    if (attendanceRefreshInterval) {
        clearInterval(attendanceRefreshInterval);
    }
    attendanceRefreshInterval = setInterval(() => {
        const attendanceSection = document.getElementById('attendance-content');
        if (attendanceSection && attendanceSection.style.display !== 'none') {
            loadAttendanceLogs();
            checkTodayAttendance();
            updateAttendanceButtons();
        }
        const homeSection = document.getElementById('home-content');
        if (homeSection && homeSection.style.display !== 'none') {
            refreshHomeSummary();
        }
    }, 30000);
    
    console.log('✅ Attendance module ready');
}

// LOAD ATTENDANCE with summary
async function loadAttendance() {
    console.log('📊 Loading attendance with summary...');
    await loadAttendanceLogs();
}

async function loadAttendanceLogs() {
    try {
        const data = await apiFetch('get_attendance.php');
        console.log('📥 Attendance Data:', data);

        if (data.success) {
            renderAttendanceLogs(data.logs || []);
            if (data.summary) {
                updateAttendanceSummaryCards(data.summary);
            }
            window.attendanceSummary = data.summary;
            window.attendanceLogs = data.logs;
            updateRecentRecords(data.logs || []);
            refreshHomeSummary();
            return data;
        }
    } catch (error) {
        console.error('❌ Load error:', error);
        showNotification('Error loading attendance data', 'error');
    }
}

// RENDER ATTENDANCE TABLE
function renderAttendanceLogs(logs) {
    const tbody = document.getElementById('attendance-logs-body');
    if (!tbody) return;

    if (!logs || logs.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; padding: 40px;"><i class="fas fa-calendar-day"></i> No attendance records yet</td></tr>`;
        return;
    }

    let html = '';
    logs.forEach(log => {
        let rowClass = '';
        let statusBadgeClass = '';
        
        if (log.status === 'Late') {
            rowClass = 'late-row';
            statusBadgeClass = 'status-late';
        } else if (log.status === 'On Time') {
            statusBadgeClass = 'status-ontime';
        } else if (log.status && log.status.includes('Completed')) {
            statusBadgeClass = 'status-completed';
        }
        
        let hoursDisplay = '—';
        if (log.total_hours_rendered && log.total_hours_rendered > 0) {
            const hours = Math.floor(log.total_hours_rendered);
            const minutes = Math.round((log.total_hours_rendered - hours) * 60);
            hoursDisplay = `${hours}h ${minutes}m`;
        } else if (log.time_in && log.time_out) {
            const time_in = new Date('1970-01-01T' + log.time_in);
            const time_out = new Date('1970-01-01T' + log.time_out);
            const diffMins = (time_out - time_in) / 60000;
            const hours = Math.floor(diffMins / 60);
            const minutes = Math.round(diffMins % 60);
            if (hours > 0 || minutes > 0) hoursDisplay = `${hours}h ${minutes}m`;
        }
        
        let lateIndicator = '';
        if (log.is_late == 1) {
            lateIndicator = `<span class="late-badge" title="Late by ${log.late_minutes} minutes">⚠️ +${log.late_minutes}m</span>`;
        }
        
        html += `
            <tr class="${rowClass}">
                <td>${formatDate(log.log_date)}</td>
                <td>${log.day_of_week || '—'}</td>
                <td>${log.time_in_formatted || '—'}</td>
                <td>${log.time_out_formatted || '—'}</td>
                <td>${hoursDisplay}</td>
                <td><span class="status-badge ${statusBadgeClass}">${log.status || '—'} ${lateIndicator}</span></td>
            </tr>
        `;
    });
    tbody.innerHTML = html;
}

// UPDATE SUMMARY CARDS
function updateAttendanceSummaryCards(summary) {
    const daysEl = document.getElementById('att-days-worked');
    if (daysEl) daysEl.textContent = summary.total_days_worked;
    const hoursEl = document.getElementById('att-total-hours');
    if (hoursEl) hoursEl.textContent = summary.total_hours_formatted;
    const onTimeEl = document.getElementById('att-ontime-count');
    if (onTimeEl) onTimeEl.textContent = summary.on_time_count;
    const lateEl = document.getElementById('att-late-count');
    if (lateEl) lateEl.textContent = summary.late_count;
    
    const totalDaysHome = document.getElementById('total-days-worked');
    if (totalDaysHome) totalDaysHome.textContent = summary.total_days_worked;
    const totalHoursHome = document.getElementById('total-hours-rendered');
    if (totalHoursHome) totalHoursHome.textContent = summary.total_hours_formatted;
    const attendanceRate = document.getElementById('attendance-rate');
    if (attendanceRate) attendanceRate.textContent = `${summary.attendance_rate}%`;
    const lateCountHome = document.getElementById('late-count');
    if (lateCountHome) lateCountHome.textContent = summary.late_count;
    
    updateCompletedHours(summary.total_hours_rendered);
}

function updateCompletedHours(totalHours) {
    const completedEl = document.getElementById('completed-hours');
    const remainingEl = document.getElementById('remaining-hours');
    if (completedEl) {
        const required = 500;
        const completed = totalHours || 0;
        const remaining = Math.max(0, required - completed);
        completedEl.innerHTML = `${Math.floor(completed)} <small>hrs</small>`;
        if (remainingEl) remainingEl.innerHTML = `${Math.floor(remaining)} <small>hrs</small>`;
    }
}

function updateRecentRecords(logs) {
    const recentBody = document.getElementById('recent-records');
    if (!recentBody) return;
    if (!logs || logs.length === 0) {
        recentBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">No records found</td></tr>';
        return;
    }
    const recentLogs = logs.slice(0, 5);
    let html = '';
    recentLogs.forEach(log => {
        let hoursDisplay = '—';
        if (log.total_hours_rendered && log.total_hours_rendered > 0) {
            const hours = Math.floor(log.total_hours_rendered);
            const minutes = Math.round((log.total_hours_rendered - hours) * 60);
            hoursDisplay = `${hours}h ${minutes}m`;
        } else if (log.time_in && log.time_out) {
            const time_in = new Date('1970-01-01T' + log.time_in);
            const time_out = new Date('1970-01-01T' + log.time_out);
            const mins = (time_out - time_in) / 60000;
            const hrs = Math.floor(mins / 60);
            const minsRemain = Math.round(mins % 60);
            if (hrs > 0 || minsRemain > 0) hoursDisplay = `${hrs}h ${minsRemain}m`;
        }
        let statusClass = '';
        if (log.status === 'Late') statusClass = 'status-late-badge';
        else if (log.status === 'On Time') statusClass = 'status-ontime-badge';
        else if (log.status && log.status.includes('Completed')) statusClass = 'status-completed-badge';
        html += `
            <tr>
                <td>${formatDateShort(log.log_date)}</td>
                <td>${log.time_in_formatted || '—'}</td>
                <td>${log.time_out_formatted || '—'}</td>
                <td>${hoursDisplay}</td>
                <td><span class="${statusClass}">${log.status || '—'}</span></td>
            </tr>
        `;
    });
    recentBody.innerHTML = html;
}

// CHECK TODAY'S ATTENDANCE STATUS
async function checkTodayAttendance() {
    try {
        const data = await apiFetch('get_attendance.php');
        if (data.success && data.logs) {
            const today = new Date().toISOString().split('T')[0];
            const todayLog = data.logs.find(log => log.log_date === today);
            const statusMessage = document.getElementById('today-status-message');
            const statusText = document.getElementById('attendance-status-text');
            
            // Add schedule info if available
            if (data.today_schedule_start && statusMessage) {
                const scheduleInfo = document.createElement('div');
                scheduleInfo.className = 'schedule-info';
                scheduleInfo.style.fontSize = '12px';
                scheduleInfo.style.marginTop = '5px';
                scheduleInfo.style.color = '#666';
                scheduleInfo.innerHTML = `📅 Today's schedule: ${data.today_schedule_start} start time`;
                if (!statusMessage.querySelector('.schedule-info')) {
                    statusMessage.appendChild(scheduleInfo);
                }
            }
            
            if (todayLog) {
                if (todayLog.time_in && !todayLog.time_out) {
                    if (statusMessage) statusMessage.innerHTML = `<span class="status-working">🟢 Currently Working (Timed in at ${todayLog.time_in_formatted})</span>${statusMessage.querySelector('.schedule-info')?.outerHTML || ''}`;
                    if (statusText) statusText.innerHTML = `You are currently working. Timed in at ${todayLog.time_in_formatted}. Don't forget to time out!`;
                } else if (todayLog.time_in && todayLog.time_out) {
                    let hoursDisplay = '—';
                    if (todayLog.total_hours_rendered && todayLog.total_hours_rendered > 0) {
                        const hours = Math.floor(todayLog.total_hours_rendered);
                        const minutes = Math.round((todayLog.total_hours_rendered - hours) * 60);
                        hoursDisplay = `${hours}h ${minutes}m`;
                    }
                    if (statusMessage) statusMessage.innerHTML = `<span class="status-completed">✅ Completed (${hoursDisplay} worked)</span>${statusMessage.querySelector('.schedule-info')?.outerHTML || ''}`;
                    if (statusText) statusText.innerHTML = `You have completed today's shift. Total hours: ${hoursDisplay}`;
                } else {
                    if (statusMessage) statusMessage.innerHTML = `<span class="status-late">${todayLog.status}</span>${statusMessage.querySelector('.schedule-info')?.outerHTML || ''}`;
                    if (statusText) statusText.innerHTML = `You timed in at ${todayLog.time_in_formatted}. ${todayLog.status === 'Late' ? 'You were late today.' : 'You were on time.'}`;
                }
            } else {
                if (statusMessage) statusMessage.innerHTML = `<span class="status-not-started">⏰ Not yet timed in</span>${statusMessage.querySelector('.schedule-info')?.outerHTML || ''}`;
                if (statusText) statusText.innerHTML = 'You have not timed in today. Click Time In to start your day.';
            }
        }
    } catch (error) {
        console.error('Error checking today attendance:', error);
    }
}

// UPDATE BUTTON STATES
async function updateAttendanceButtons() {
    const timeInBtn = document.getElementById('time-in-btn');
    const timeOutBtn = document.getElementById('time-out-btn');
    if (!timeInBtn || !timeOutBtn) return;
    try {
        const data = await apiFetch('get_attendance.php');
        if (data.success && data.logs) {
            const today = new Date().toISOString().split('T')[0];
            const todayLog = data.logs.find(log => log.log_date === today);
            if (todayLog) {
                if (todayLog.time_in && !todayLog.time_out) {
                    timeInBtn.disabled = true;
                    timeOutBtn.disabled = false;
                    timeInBtn.style.opacity = '0.5';
                    timeOutBtn.style.opacity = '1';
                } else if (todayLog.time_in && todayLog.time_out) {
                    timeInBtn.disabled = true;
                    timeOutBtn.disabled = true;
                    timeInBtn.style.opacity = '0.5';
                    timeOutBtn.style.opacity = '0.5';
                } else {
                    timeInBtn.disabled = false;
                    timeOutBtn.disabled = true;
                    timeInBtn.style.opacity = '1';
                    timeOutBtn.style.opacity = '0.5';
                }
            } else {
                timeInBtn.disabled = false;
                timeOutBtn.disabled = true;
                timeInBtn.style.opacity = '1';
                timeOutBtn.style.opacity = '0.5';
            }
        }
    } catch (error) {
        console.error('Error updating buttons:', error);
    }
}

// RECORD ATTENDANCE (Time In/Out) - IMPROVED
async function recordAttendance(type) {
    console.log('⏱️ Recording:', type);
    
    if (isRecordingAttendance) {
        console.log('Already recording, please wait...');
        showNotification('Please wait, processing previous request...', 'warning');
        return;
    }
    
    const button = type === 'time_in' ? document.getElementById('time-in-btn') : document.getElementById('time-out-btn');
    if (!button) return;
    
    isRecordingAttendance = true;
    button.disabled = true;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    try {
        const response = await fetch(`${API_BASE_URL}record_attendance.php?_=${Date.now()}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Cache-Control': 'no-cache' },
            body: JSON.stringify({ type }),
            signal: AbortSignal.timeout(10000)
        });
        
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        const data = await response.json();
        console.log('✅ Response:', data);
        
        if (data.success) {
            showNotification(data.message, 'success');
            await loadAttendanceLogs();
            await checkTodayAttendance();
            await updateAttendanceButtons();
            if (type === 'time_out' && data.hours_rendered) showNotification(`Hours Rendered: ${data.hours_rendered}`, 'info');
            if (data.is_late) showNotification(`⚠️ You were late by ${data.late_minutes} minutes`, 'warning');
        } else {
            showNotification(data.message, 'error');
        }
    } catch (err) {
        console.error('❌ Error:', err);
        if (err.name === 'AbortError') {
            showNotification('Request timeout. Please try again.', 'error');
        } else {
            showNotification('Error connecting to server. Please try again.', 'error');
        }
    } finally {
        setTimeout(() => {
            button.disabled = false;
            button.innerHTML = originalText;
            isRecordingAttendance = false;
        }, 1000);
    }
}

// ==================== HELPER FUNCTIONS ====================

function formatDate(dateString) {
    if (!dateString) return '—';
    return new Date(dateString).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `<div class="notification-content"><i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'}"></i><span>${message}</span></div>`;
    notification.style.cssText = `position: fixed; top: 20px; right: 20px; padding: 12px 20px; background: ${type === 'success' ? '#4caf50' : type === 'error' ? '#f44336' : type === 'warning' ? '#ff9800' : '#2196f3'}; color: white; border-radius: 5px; z-index: 10000; animation: slideIn 0.3s ease; box-shadow: 0 2px 10px rgba(0,0,0,0.2); font-size: 14px; font-weight: 500;`;
    document.body.appendChild(notification);
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ==================== UTILITY FUNCTIONS ====================

f// ==================== LOGOUT FUNCTION ====================
// ==================== LOGOUT FUNCTION ====================
function logout() {
    console.log('🔴 Logout function called');
    
    if (confirm('Are you sure you want to logout?')) {
        console.log('✅ User confirmed logout');
        
        // Show notification
        showNotification('Logging out...', 'info');
        
        // Clear local storage
        try {
            localStorage.clear();
            sessionStorage.clear();
            console.log('✅ Storage cleared');
        } catch (e) {
            console.error('Error clearing storage:', e);
        }
        
        // Clear intervals
        if (attendanceRefreshInterval) {
            clearInterval(attendanceRefreshInterval);
            console.log('✅ Interval cleared');
        }
        
        // Clear any pending timeouts
        if (window.autoRefreshTimeout) {
            clearTimeout(window.autoRefreshTimeout);
        }
        
        // Redirect to logout page
        console.log('🚪 Redirecting to logout.php');
        window.location.href = '/TESDA-ATTENDANCE/php/logout.php';
    } else {
        console.log('❌ User cancelled logout');
    }
}

function initLanguageToggle() {
    const langItems = document.querySelectorAll('.lang-item');
    if (langItems.length) {
        langItems.forEach(btn => {
            btn.addEventListener('click', () => {
                langItems.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    }
}

function startLiveTime() {
    setInterval(() => {
        const now = new Date();
        const time = document.getElementById('live-time');
        const date = document.getElementById('live-date');
        if (time) {
            let h = now.getHours();
            const m = now.getMinutes().toString().padStart(2,'0');
            const ampm = h >= 12 ? 'pm' : 'am';
            h = h % 12 || 12;
            time.textContent = `${h}:${m} ${ampm}`;
        }
        if (date) date.textContent = now.toLocaleDateString();
    }, 1000);
}

function showLoading() {
    if (!document.getElementById('loading-overlay')) {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.innerHTML = '<div class="spinner"></div><p>Loading...</p>';
        overlay.style.cssText = `position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.9); display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 9999;`;
        document.body.appendChild(overlay);
    }
}

function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) overlay.remove();
}

function changeMonth(direction) {
    console.log(`Change month: ${direction > 0 ? 'Next' : 'Previous'}`);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
    .status-late { background: #ff9800 !important; color: #fff !important; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .status-ontime { background: #4caf50 !important; color: #fff !important; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .status-completed { background: #2196f3 !important; color: #fff !important; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .status-late-badge { background: #ff9800; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .status-ontime-badge { background: #4caf50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .status-completed-badge { background: #2196f3; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    .late-badge { display: inline-block; background: #f44336; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; margin-left: 5px; }
    .late-row { background: #fff3e0; }
    .status-working { background: #2196f3; padding: 5px 10px; border-radius: 5px; color: white; display: inline-block; }
    .status-not-started { background: #9e9e9e; padding: 5px 10px; border-radius: 5px; color: white; display: inline-block; }
`;
document.head.appendChild(style);

console.log('✅ Homepage.js fully loaded with enhanced features');