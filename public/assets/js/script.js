let sidebarOpen = true;
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    if (window.innerWidth <= 768) {
        sidebar.classList.toggle('mobile-open');
    } else {
        sidebarOpen = !sidebarOpen;
        if (sidebarOpen) {
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
        } else {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        }
    }
}
function toggleSubmenu(submenuId, link) {
    const submenu = document.getElementById(submenuId);
    const arrow = link.querySelector('.dropdown-arrow');
    document.querySelectorAll('.submenu').forEach(menu => {
        if (menu.id !== submenuId) {
            menu.classList.remove('show');
            const otherLink = menu.previousElementSibling;
            const otherArrow = otherLink.querySelector('.dropdown-arrow');
            if (otherArrow) otherArrow.classList.remove('rotated');
        }
    });
    submenu.classList.toggle('show');
    if (arrow) arrow.classList.toggle('rotated');
}
function setActiveLink(clickedLink) {
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        link.classList.remove('active');
    });
    clickedLink.classList.add('active');
}
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    const allDropdowns = document.querySelectorAll('.dropdown-menu');
    allDropdowns.forEach(menu => {
        if (menu.id !== dropdownId) {
            menu.classList.remove('show');
        }
    });
    dropdown.classList.toggle('show');
}
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !event.target.closest('.sidebar-toggle')) {
        sidebar.classList.remove('mobile-open');
    }
    if (!event.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});
window.addEventListener('resize', function() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('collapsed', 'mobile-open');
        mainContent.classList.remove('expanded');
    } else {
        sidebar.classList.remove('mobile-open');
        if (sidebarOpen) {
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
        }
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to content
    document.querySelector('.content-area').classList.add('fade-in');
});