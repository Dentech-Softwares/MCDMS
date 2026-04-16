// Toggle Profile Dropdown
window.toggleProfileDropdown = function(event) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    const dropdown = document.getElementById('profileDropdown');
    if (dropdown) {
        dropdown.classList.toggle('active');
    }
};

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const profileDropdown = document.getElementById('profileDropdown');
    const profileTrigger = document.getElementById('userProfileTrigger');

    // Profile Dropdown
    if (profileDropdown && profileDropdown.classList.contains('active')) {
        // If the click is NOT on the trigger AND NOT inside the dropdown
        if (profileTrigger && !profileTrigger.contains(event.target) && !profileDropdown.contains(event.target)) {
            profileDropdown.classList.remove('active');
        }
    }
});

// Sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.classList.toggle('active');
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#d32f2f';
            isValid = false;
        } else {
            input.style.borderColor = '#ddd';
        }
    });

    return isValid;
}

// Toggle recent activities
window.toggleRecent = function() {
    const activities = document.getElementById('recent-activities');
    const icon = document.getElementById('toggle-icon');
    if (activities) {
        const isHidden = activities.classList.toggle('hidden');
        if (icon) {
            icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    }
};

// Confirm delete action
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// DOMContentLoaded events
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.error-message, .success-message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 300);
        }, 5000);
    });

    // Update sidebar time
    const timeDisplay = document.getElementById('current-time');
    if (timeDisplay) {
        const updateTime = () => {
            const now = new Date();
            const day = now.getDate().toString().padStart(2, '0');
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const month = months[now.getMonth()];
            const year = now.getFullYear();
            let hours = now.getHours();
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            timeDisplay.textContent = `${day} ${month} ${year}, ${hours}:${minutes} ${ampm}`;
        };
        setInterval(updateTime, 60000);
        updateTime();
    }
});