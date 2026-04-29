// ==================== DEBUG FUNCTION ====================
function debugElements() {
    console.log('🔍 CHECKING ELEMENTS:');
    console.log('- prev-month (by ID):', document.getElementById('prev-month'));
    console.log('- next-month (by ID):', document.getElementById('next-month'));
    console.log('- .nav-btn (class):', document.querySelectorAll('.nav-btn').length);
    console.log('- calendar-days:', document.getElementById('calendar-days'));
    console.log('- weekly-schedule-body:', document.getElementById('weekly-schedule-body'));
    console.log('- username-header:', document.getElementById('username-header'));
    console.log('- work-days:', document.getElementById('work-days'));
    console.log('- assigned-company:', document.getElementById('assigned-company'));
    console.log('- position:', document.getElementById('position'));
    console.log('- supervisor:', document.getElementById('supervisor'));
}

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('📅 Schedule page loaded - LIVE MODE');
    
    // Debug elements
    setTimeout(() => {
        debugElements();
    }, 100);
    
    // Load username from URL or session
    loadUserInfo();
    
    // Initialize calendar with CURRENT date
    initializeCalendar();
    
    // Load schedule data from database (will auto-generate if needed)
    loadScheduleData();
    
    // Add calendar navigation
    initCalendarNav();
});

// ==================== GLOBAL VARIABLES ====================
let currentMonth;
let currentYear;
let currentMonthName;
let currentMonthData = null;
let currentDate = new Date();

// Months array for display
const monthNames = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
];

// Default time slots per month (will be overridden by database)
let monthTimeSlots = {
    1: '7:00 AM - 4:00 PM',   // January
    2: '9:00 AM - 6:00 PM',   // February
    3: '8:00 AM - 5:00 PM',   // March
    4: '7:00 AM - 4:00 PM',   // April
    5: '9:00 AM - 6:00 PM',   // May
    6: '8:00 AM - 5:00 PM',   // June
    7: '7:00 AM - 4:00 PM',   // July
    8: '9:00 AM - 6:00 PM',   // August
    9: '8:00 AM - 5:00 PM',   // September
    10: '7:00 AM - 4:00 PM',  // October
    11: '9:00 AM - 6:00 PM',  // November
    12: '8:00 AM - 5:00 PM'   // December
};

// Store custom schedule times from database
let customScheduleTimes = {};

// Work type colors for visual representation
const workTypeColors = {
    'Onsite': '#1e4a2f',
    'WFH': '#2e8b57',
    'Rest': '#b34141',
    'Weekend': '#888888'
};

// ==================== INITIALIZE CALENDAR WITH CURRENT DATE ====================
function initializeCalendar() {
    currentDate = new Date();
    currentMonth = currentDate.getMonth() + 1;
    currentYear = currentDate.getFullYear();
    currentMonthName = monthNames[currentMonth - 1];
    
    const urlParams = new URLSearchParams(window.location.search);
    const monthParam = urlParams.get('month');
    const yearParam = urlParams.get('year');
    
    if (monthParam && yearParam) {
        currentMonth = parseInt(monthParam);
        currentYear = parseInt(yearParam);
        currentMonthName = monthNames[currentMonth - 1];
    }
    
    updateMonthDisplay();
    console.log(`📆 Calendar initialized to: ${currentMonthName} ${currentYear}`);
}

function updateMonthDisplay() {
    const monthElements = document.querySelectorAll('.current-month, #month-display, #current-month-display');
    monthElements.forEach(el => {
        if (el) el.textContent = `${currentMonthName} ${currentYear}`;
    });
    
    const calendarHeader = document.querySelector('.calendar-header h2');
    if (calendarHeader) {
        calendarHeader.innerHTML = `<i class="fas fa-calendar-alt"></i> ${currentMonthName} ${currentYear}`;
    }
    
    const scheduleMonth = document.getElementById('schedule-month');
    if (scheduleMonth) {
        scheduleMonth.textContent = `${currentMonthName} ${currentYear}`;
    }
}

// ==================== GET TIME SLOT FOR MONTH (from database or default) ====================
function getTimeSlotForMonth(month) {
    // Check if custom time exists for this month
    if (customScheduleTimes[month]) {
        return customScheduleTimes[month];
    }
    // Otherwise use default
    return monthTimeSlots[month] || '8:00 AM - 5:00 PM';
}

// ==================== LOAD USER INFO ====================
function loadUserInfo() {
    const urlParams = new URLSearchParams(window.location.search);
    const username = urlParams.get('username');
    
    if (username) {
        const usernameEl = document.getElementById('username-header');
        if (usernameEl) usernameEl.textContent = username;
    } else {
        fetch('/TESDA-ATTENDANCE/php/get_session.php')
            .then(response => response.json())
            .then(data => {
                if (data.logged_in && data.full_name) {
                    const usernameEl = document.getElementById('username-header');
                    if (usernameEl) usernameEl.textContent = data.full_name;
                }
            })
            .catch(error => console.error('Error loading user:', error));
    }
}

// ==================== LOAD SCHEDULE DATA ====================
async function loadScheduleData() {
    showLoading();
    
    try {
        const response = await fetch(`/TESDA-ATTENDANCE/php/get_user_schedule.php?month=${currentMonth}&year=${currentYear}&t=${Date.now()}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('📊 Schedule data received:', data);
        
        // Load custom schedule times if available
        if (data.custom_schedule_times) {
            customScheduleTimes = data.custom_schedule_times;
            console.log('📅 Custom schedule times loaded:', customScheduleTimes);
        }
        
        if (data.success) {
            currentMonthData = data;
            updateAssignment(data.assignment);
            updateCalendar(data.calendar_days);
            updateWeeklySchedule(data.weekly_schedule);
            
            if (currentMonth === currentDate.getMonth() + 1 && currentYear === currentDate.getFullYear()) {
                setTimeout(() => highlightToday(), 100);
            }
        } else {
            console.error('Failed to load schedule:', data.message);
            showError(data.message || 'Failed to load schedule data');
            useFallbackSchedule();
        }
    } catch (error) {
        console.error('Error loading schedule:', error);
        showError('Error connecting to server. Using local schedule.');
        useFallbackSchedule();
    } finally {
        hideLoading();
    }
}

// ==================== USE FALLBACK SCHEDULE ====================
function useFallbackSchedule() {
    const generatedSchedule = generateScheduleFromPattern();
    updateWeeklySchedule(generatedSchedule);
    
    const calendarDays = {};
    generatedSchedule.forEach(item => {
        calendarDays[item.date_number] = {
            work_type: item.work_type,
            has_activity: item.work_type !== 'Rest' ? 1 : 0,
            is_work_day: item.work_type === 'Onsite' || item.work_type === 'WFH' ? 1 : 0
        };
    });
    updateCalendar(calendarDays);
    
    updateAssignment({
        work_days: '5 days',
        assigned_company: 'DLSU-D TESDA Center',
        position: 'OJT Trainee',
        supervisor_name: 'To be assigned'
    });
}

// ==================== HIGHLIGHT TODAY'S DATE ====================
function highlightToday() {
    const today = currentDate.getDate();
    const calendarDays = document.querySelectorAll('.calendar-day:not(.empty)');
    
    calendarDays.forEach(day => {
        const dayNumber = parseInt(day.querySelector('.day-number')?.textContent || day.textContent);
        if (dayNumber === today) {
            day.classList.add('today');
        }
    });
}

// ==================== UPDATE ASSIGNMENT ====================
function updateAssignment(assignment) {
    if (!assignment) return;
    
    const workDaysEl = document.getElementById('schedule-work-days') || document.getElementById('work-days');
    const companyEl = document.getElementById('schedule-assigned-company') || document.getElementById('assigned-company');
    const positionEl = document.getElementById('schedule-position') || document.getElementById('position');
    const supervisorEl = document.getElementById('schedule-supervisor') || document.getElementById('supervisor');
    
    if (workDaysEl) workDaysEl.textContent = assignment.work_days || 'Flexible Schedule';
    if (companyEl) companyEl.textContent = assignment.assigned_company || 'DLSU-D TESDA Center';
    if (positionEl) positionEl.textContent = assignment.position || 'OJT Trainee';
    if (supervisorEl) supervisorEl.textContent = assignment.supervisor_name || 'To be assigned';
}

// ==================== UPDATE CALENDAR ====================
function updateCalendar(calendarDays) {
    const calendarEl = document.getElementById('calendar-days');
    if (!calendarEl) return;
    
    let html = '';
    const firstDay = new Date(currentYear, currentMonth - 1, 1).getDay();
    let emptyCells = firstDay === 0 ? 6 : firstDay - 1;
    const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
    
    for (let i = 0; i < emptyCells; i++) {
        html += '<div class="calendar-day empty"></div>';
    }
    
    for (let day = 1; day <= daysInMonth; day++) {
        const dayData = calendarDays && calendarDays[day] ? calendarDays[day] : null;
        let workType = dayData ? dayData.work_type : getDefaultWorkType(day, currentMonth, currentYear);
        let bgColor = '';
        let textColor = '#000000';
        let displayText = '';
        let extraClass = '';
        
        switch(workType) {
            case 'Onsite':
                bgColor = '#2e7d32';
                textColor = '#ffffff';
                displayText = 'ONSITE';
                extraClass = ' onsite';
                break;
            case 'WFH':
                bgColor = '#81c784';
                textColor = '#1a4a2a';
                displayText = 'WFH';
                extraClass = ' wfh';
                break;
            case 'Rest':
                bgColor = '#9e9e9e';
                textColor = '#ffffff';
                displayText = 'REST';
                extraClass = ' rest';
                break;
            case 'Weekend':
                bgColor = '#f5f5f5';
                textColor = '#9e9e9e';
                displayText = 'OFF';
                extraClass = ' weekend';
                break;
            default:
                bgColor = '#ffffff';
                textColor = '#000000';
                displayText = '';
        }
        
        const isToday = (day === currentDate.getDate() && 
                        currentMonth === currentDate.getMonth() + 1 && 
                        currentYear === currentDate.getFullYear());
        
        if (isToday) extraClass += ' today';
        
        html += `
            <div class="calendar-day${extraClass}" style="background-color: ${bgColor};">
                <div class="work-type-label" style="color: ${textColor};">${displayText}</div>
                <div class="day-number" style="color: ${textColor};">${day}</div>
            </div>
        `;
    }
    
    calendarEl.innerHTML = html;
    console.log(`✅ Calendar updated for ${currentMonthName} ${currentYear}`);
}

function getDefaultWorkType(day, month, year) {
    const date = new Date(year, month - 1, day);
    const dayOfWeek = date.getDay();
    if (dayOfWeek === 0) return 'Weekend';
    return 'Onsite';
}

// ==================== UPDATE WEEKLY SCHEDULE ====================
function updateWeeklySchedule(schedule) {
    const tbody = document.getElementById('weekly-schedule-body');
    if (!tbody) return;
    
    console.log('Updating schedule with data:', schedule);
    
    if (!schedule || schedule.length === 0) {
        schedule = generateScheduleFromPattern();
    }
    
    let html = '';
    schedule.forEach(item => {
        let statusClass = '';
        let workTypeIcon = '';
        let workTypeText = '';
        let timeDisplay = '';
        
        // Get the actual time slot for this month (from database or default)
        const monthTime = getTimeSlotForMonth(currentMonth);
        
        switch(item.work_type) {
            case 'Onsite':
                workTypeIcon = '🏢';
                workTypeText = 'Onsite';
                statusClass = 'status-onsite';
                timeDisplay = monthTime;
                break;
            case 'WFH':
                workTypeIcon = '💻';
                workTypeText = 'WFH';
                statusClass = 'status-wfh';
                timeDisplay = 'Flexible';
                break;
            case 'Rest':
                workTypeIcon = '🏠';
                workTypeText = 'Rest Day';
                statusClass = 'status-rest';
                timeDisplay = '—';
                break;
            default:
                workTypeIcon = '📅';
                workTypeText = item.shift_type || 'Regular';
                timeDisplay = item.time_slot || monthTime;
        }
        
        html += `
            <tr>
                <td>${item.day_of_week || 'Monday'}</td>
                <td>${item.date_number || '—'}</td>
                <td class="schedule-time">${timeDisplay}</td>
                <td>${workTypeIcon} ${workTypeText}</td>
                <td><span class="status-badge ${statusClass}">${item.status || 'Scheduled'}</span></td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    console.log('✅ Weekly schedule updated for', currentMonthName);
}

// ==================== GENERATE SCHEDULE FROM PATTERN ====================
function generateScheduleFromPattern() {
    console.log('🔄 Generating schedule from pattern for', currentMonthName, currentYear);
    
    const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
    const schedule = [];
    
    const patterns = [
        ['Onsite', 'Onsite', 'Onsite', 'Rest', 'WFH', 'WFH'],
        ['WFH', 'Onsite', 'Onsite', 'Onsite', 'Rest', 'WFH'],
        ['WFH', 'WFH', 'Onsite', 'Onsite', 'Onsite', 'Rest'],
        ['Rest', 'WFH', 'WFH', 'Onsite', 'Onsite', 'Onsite']
    ];
    
    const dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(currentYear, currentMonth - 1, day);
        const dayOfWeek = date.getDay();
        
        if (dayOfWeek === 0) continue;
        
        const dayIndex = dayOfWeek - 1;
        const weekNumber = Math.floor((day - 1) / 7);
        const patternIndex = weekNumber % patterns.length;
        const workType = patterns[patternIndex][dayIndex];
        
        schedule.push({
            day_of_week: dayNames[dayIndex],
            date_number: day,
            time_slot: workType === 'Onsite' ? getTimeSlotForMonth(currentMonth) : 'Flexible Hours',
            shift_type: workType,
            work_type: workType,
            status: workType === 'Rest' ? 'Day Off' : 'Scheduled'
        });
    }
    
    return schedule;
}

// ==================== CALENDAR NAVIGATION ====================
function initCalendarNav() {
    console.log('🔧 Initializing calendar navigation...');
    
    let prevBtn = document.getElementById('prev-month');
    let nextBtn = document.getElementById('next-month');
    
    if (!prevBtn) prevBtn = document.querySelector('.nav-btn:first-child');
    if (!nextBtn) nextBtn = document.querySelector('.nav-btn:last-child');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            navigateMonth(-1);
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            navigateMonth(1);
        });
    }
}

function navigateMonth(direction) {
    console.log(`🧭 Navigating ${direction > 0 ? 'forward' : 'backward'}`);
    
    currentMonth += direction;
    
    if (currentMonth < 1) {
        currentMonth = 12;
        currentYear--;
    } else if (currentMonth > 12) {
        currentMonth = 1;
        currentYear++;
    }
    
    currentMonthName = monthNames[currentMonth - 1];
    updateMonthDisplay();
    showLoading();
    
    const url = new URL(window.location);
    url.searchParams.set('month', currentMonth);
    url.searchParams.set('year', currentYear);
    window.history.pushState({}, '', url);
    
    const calendarEl = document.getElementById('calendar-days');
    if (calendarEl) {
        calendarEl.innerHTML = '<div style="grid-column: span 7; text-align: center; padding: 50px;">Loading calendar...</div>';
    }
    
    const timestamp = new Date().getTime();
    fetch(`/TESDA-ATTENDANCE/php/get_user_schedule.php?month=${currentMonth}&year=${currentYear}&_=${timestamp}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.custom_schedule_times) {
                    customScheduleTimes = data.custom_schedule_times;
                }
                
                if (data.calendar_days && Object.keys(data.calendar_days).length > 0) {
                    updateCalendar(data.calendar_days);
                } else {
                    const calendarDays = {};
                    if (data.weekly_schedule && data.weekly_schedule.length > 0) {
                        data.weekly_schedule.forEach(item => {
                            calendarDays[item.date_number] = {
                                work_type: item.work_type,
                                has_activity: item.work_type !== 'Rest' ? 1 : 0,
                                is_work_day: item.work_type === 'Onsite' || item.work_type === 'WFH' ? 1 : 0
                            };
                        });
                        updateCalendar(calendarDays);
                    } else {
                        const generatedSchedule = generateScheduleFromPattern();
                        updateWeeklySchedule(generatedSchedule);
                        const genCalendarDays = {};
                        generatedSchedule.forEach(item => {
                            genCalendarDays[item.date_number] = {
                                work_type: item.work_type,
                                has_activity: item.work_type !== 'Rest' ? 1 : 0,
                                is_work_day: item.work_type === 'Onsite' || item.work_type === 'WFH' ? 1 : 0
                            };
                        });
                        updateCalendar(genCalendarDays);
                    }
                }
                
                if (data.weekly_schedule && data.weekly_schedule.length > 0) {
                    updateWeeklySchedule(data.weekly_schedule);
                } else {
                    updateWeeklySchedule(generateScheduleFromPattern());
                }
                
                if (data.assignment) updateAssignment(data.assignment);
                
                if (currentMonth === currentDate.getMonth() + 1 && currentYear === currentDate.getFullYear()) {
                    setTimeout(() => highlightToday(), 100);
                }
            } else {
                useFallbackSchedule();
            }
        })
        .catch(error => {
            console.error('Error loading month:', error);
            useFallbackSchedule();
        })
        .finally(() => hideLoading());
}

function useFallbackSchedule() {
    console.log('Using fallback schedule...');
    
    const workDaysEl = document.getElementById('schedule-work-days') || document.getElementById('work-days');
    const companyEl = document.getElementById('schedule-assigned-company') || document.getElementById('assigned-company');
    const positionEl = document.getElementById('schedule-position') || document.getElementById('position');
    const supervisorEl = document.getElementById('schedule-supervisor') || document.getElementById('supervisor');
    
    if (workDaysEl) workDaysEl.textContent = 'Flexible Schedule';
    if (companyEl) companyEl.textContent = 'DLSU-D TESDA Center';
    if (positionEl) positionEl.textContent = 'OJT Trainee';
    if (supervisorEl) supervisorEl.textContent = 'To be assigned';
    
    const generatedSchedule = generateScheduleFromPattern();
    updateWeeklySchedule(generatedSchedule);
    
    const calendarDays = {};
    generatedSchedule.forEach(item => {
        calendarDays[item.date_number] = {
            work_type: item.work_type,
            has_activity: item.work_type !== 'Rest' ? 1 : 0,
            is_work_day: item.work_type === 'Onsite' || item.work_type === 'WFH' ? 1 : 0
        };
    });
    updateCalendar(calendarDays);
}

// ==================== LOADING INDICATOR ====================
function showLoading() {
    if (!document.getElementById('schedule-loading')) {
        const overlay = document.createElement('div');
        overlay.id = 'schedule-loading';
        overlay.innerHTML = '<div class="spinner"></div><p>Loading schedule...</p>';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        `;
        document.body.appendChild(overlay);
    }
}

function hideLoading() {
    const overlay = document.getElementById('schedule-loading');
    if (overlay) overlay.remove();
}

function showError(message) {
    console.error('❌ ' + message);
    const tbody = document.getElementById('weekly-schedule-body');
    if (tbody) {
        tbody.innerHTML = `
            <tr class="error-row">
                <td colspan="5" style="text-align: center; color: #b34141; padding: 30px;">
                    <i class="fas fa-exclamation-circle"></i> ${message}
                    <br><small>Using local schedule data instead</small>
                </td>
            </tr>
        `;
    }
}

// ==================== EXPORT FUNCTIONS ====================
window.initializeSchedule = function() {
    console.log('📅 Initializing schedule from homepage');
    loadUserInfo();
    initializeCalendar();
    loadScheduleData();
    initCalendarNav();
};

window.refreshScheduleData = function() {
    console.log('🔄 Refreshing schedule data');
    loadScheduleData();
};

window.loadScheduleData = loadScheduleData;
window.updateCalendar = updateCalendar;
window.updateWeeklySchedule = updateWeeklySchedule;
window.navigateMonth = navigateMonth;
window.generateScheduleFromPattern = generateScheduleFromPattern;

console.log('✅ schedule.js fully loaded and ready');