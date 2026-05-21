// ===== GLASSMORPHISM SIDEBAR SCRIPT =====
// Version: 3.0 | Modern Glass Design

// ===== SIDEBAR TOGGLE =====
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('minimized');
        mainContent.classList.remove('expanded');
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        
        if (sidebar.classList.contains('active')) {
            document.querySelectorAll('.sidebar-menu li.open').forEach(li => {
                li.classList.remove('open');
            });
        }
    } else {
        sidebar.classList.toggle('minimized');
        mainContent.classList.toggle('expanded');
        
        closeAllPopups();
        
        document.querySelectorAll('.sidebar-menu li.open').forEach(li => {
            li.classList.remove('open');
        });
    }
}

// ===== CLOSE SIDEBAR MOBILE =====
function closeSidebarMobile() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
}

// ===== POPUP MENU SYSTEM =====
const sidebar = document.getElementById('sidebar');
const sidebarMenu = document.getElementById('sidebarMenu');
const popupContainer = document.getElementById('popupMenuContainer');

let hoverTimeout;
let activeMenuId = null;

function initPopups() {
    const menuItems = document.querySelectorAll('.has-submenu');
    
    menuItems.forEach(item => {
        const submenu = item.querySelector('.sidebar-submenu');
        const menuId = item.getAttribute('data-menu');
        
        if (submenu) {
            const popup = document.createElement('div');
            popup.className = 'popup-submenu';
            popup.id = `popup-${menuId}`;
            popup.innerHTML = submenu.innerHTML;
            
            popup.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        closeSidebarMobile();
                    }
                });
            });
            
            if (popupContainer) {
                popupContainer.appendChild(popup);
            }
            
            item.addEventListener('mouseenter', function() {
                if (!sidebar.classList.contains('minimized')) return;

                clearTimeout(hoverTimeout);

                if (activeMenuId && activeMenuId !== menuId) {
                    hidePopup(activeMenuId);
                }

                activeMenuId = menuId;
                showPopup(menuId, item);
            });

            item.addEventListener('mouseleave', function() {
                if (!sidebar.classList.contains('minimized')) return;

                hoverTimeout = setTimeout(() => {
                    hidePopup(menuId);
                    activeMenuId = null; 
                }, 300);
            });

            popup.addEventListener('mouseenter', function() {
                clearTimeout(hoverTimeout);
            });

            popup.addEventListener('mouseleave', function() {
                hoverTimeout = setTimeout(() => {
                    hidePopup(menuId);
                    activeMenuId = null;
                }, 300);
            });
        }
    });
}

function showPopup(menuId, targetElement) {
    const popup = document.getElementById(`popup-${menuId}`);
    if (!popup) return;
    
    const rect = targetElement.getBoundingClientRect();
    const sidebar = document.getElementById('sidebar');
    
    // Posisi relatif terhadap sidebar minimized
    popup.style.top = `${rect.top + window.scrollY}px`;
    popup.style.left = `${sidebar.offsetWidth + 10}px`; // Dynamic offset
    
    // Prevent popup going off-screen vertically
    const viewportHeight = window.innerHeight;
    const popupHeight = popup.offsetHeight;
    
    if (rect.top + popupHeight > viewportHeight) {
        popup.style.top = `${viewportHeight - popupHeight - 20}px`;
    }
    
    popup.classList.add('active');
}

function hidePopup(menuId) {
    const popup = document.getElementById(`popup-${menuId}`);
    if (popup) {
        popup.classList.remove('active');
    }
}

function closeAllPopups() {
    document.querySelectorAll('.popup-submenu').forEach(popup => {
        popup.classList.remove('active');
    });
    activeMenuId = null;
    clearTimeout(hoverTimeout);
}

// ===== SUBMENU TOGGLE =====
document.querySelectorAll('.toggle-submenu').forEach(button => {
    button.addEventListener('click', function(e) {
        if (!sidebar.classList.contains('minimized')) {
            e.preventDefault();
            const parentLi = this.parentElement;
            parentLi.classList.toggle('open');
        }
    });
});

// ===== USER DROPDOWN (DENGAN CHECK NULL) =====
function toggleDropdown() {
    const dropdown = document.getElementById('dropdownMenu');
    const userProfile = document.getElementById('userProfile');
    if (dropdown && userProfile) {
        dropdown.classList.toggle('show');
        userProfile.classList.toggle('active');
    }
}

document.addEventListener('click', function(event) {
    const userProfile = document.getElementById('userProfile');
    const dropdown = document.getElementById('dropdownMenu');
    
    if (userProfile && dropdown && !userProfile.contains(event.target)) {
        dropdown.classList.remove('show');
        userProfile.classList.remove('active');
    }
});

document.querySelectorAll('.sidebar-submenu a').forEach(link => {
    link.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            closeSidebarMobile();
        }
    });
});

// Initialize popups on page load
document.addEventListener('DOMContentLoaded', initPopups);

// ===== DATATABLES RESPONSIVE FIX =====
// Redraw table when sidebar state changes (optional)
function refreshDataTable() {
    if ($.fn.DataTable.isDataTable('#dataIndex')) {
        $('#dataIndex').DataTable().columns.adjust().responsive.recalc();
    }
}

// Call after sidebar toggle animation completes
const originalToggleSidebar = toggleSidebar;
toggleSidebar = function() {
    originalToggleSidebar();
    setTimeout(refreshDataTable, 450); // Match CSS transition duration (0.4s)
};
