// UI Manager - Consolidated UI functionality
class UIManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupProfileDropdown();
        this.setupModalHandlers();
        this.setupSidebarToggle();
        this.setupFullscreenToggle();
        this.setupNotificationHandlers();
        this.setupKeyboardShortcuts();
        this.setupClickOutsideHandlers();
    }

    // Profile Dropdown Management
    setupProfileDropdown() {
        this.toggleProfileModification = () => {
            const modificationContainer = document.querySelector('.profile-modification-container');
            
            if (modificationContainer) {
                // toggle show/hide with animation
                if (modificationContainer.classList.contains('show')) {
                    modificationContainer.classList.remove('show');
                } else {
                    modificationContainer.classList.add('show');
                }
            }
        };

        // Expose to global scope for Blade template
        window.toggleProfileModification = this.toggleProfileModification;
    }

    // Modal Handlers
    setupModalHandlers() {
        // Generic modal functions
        window.openAddStudentModal = function() {
            const modal = document.getElementById('addStudentModal');
            if (modal) modal.classList.add('show');
        };

        window.closeAddStudentModal = () => {
            const modal = document.getElementById('addStudentModal');
            if (modal) modal.classList.remove('show');
        };

        // Close modals on escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                this.closeAllModals();
                this.closeAllDropdowns();
            }
        });
    }

    // Sidebar Toggle
    setupSidebarToggle() {
        const sidebarToggle = document.getElementById('SideBarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                this.toggleSidebar();
            });
        }
    }

    toggleSidebar() {
        const sidebar = document.querySelector('.sidebar-main-container');
        const rightbar = document.querySelector('.rightbar-main-container');
        const navbar = document.querySelector('.navbar');
        
        if (sidebar && rightbar && navbar) {
            const isCollapsed = sidebar.classList.contains('collapsed');
            
            if (isCollapsed) {
                // Expand sidebar
                sidebar.classList.remove('collapsed');
                rightbar.classList.remove('expanded');
                navbar.classList.remove('expanded');
            } else {
                // Collapse sidebar
                sidebar.classList.add('collapsed');
                rightbar.classList.add('expanded');
                navbar.classList.add('expanded');
            }
            
            // Save sidebar state to localStorage
            localStorage.setItem('sidebarCollapsed', !isCollapsed);
            
            // Dispatch custom event for sidebar state change
            window.dispatchEvent(new CustomEvent('sidebarStateChanged', { 
                detail: { collapsed: !isCollapsed } 
            }));
        }
    }

    // Fullscreen Toggle
    setupFullscreenToggle() {
        const fullscreenToggle = document.getElementById('ZoomToggle');
        if (fullscreenToggle) {
            fullscreenToggle.addEventListener('click', () => {
                this.toggleFullscreen();
            });
        }
    }

    toggleFullscreen() {
        if (!document.fullscreenElement) {
            // Enter fullscreen
            document.documentElement.requestFullscreen().then(() => {
                document.body.classList.add('fullscreen');
                this.showToast('Entered fullscreen mode (Press ESC to exit)', 'info');
            }).catch(err => {
                console.error('Error attempting to enable fullscreen:', err);
                this.showToast('Could not enter fullscreen mode', 'error');
            });
        } else {
            // Exit fullscreen
            document.exitFullscreen().then(() => {
                document.body.classList.remove('fullscreen');
                this.showToast('Exited fullscreen mode', 'info');
            }).catch(err => {
                console.error('Error attempting to exit fullscreen:', err);
            });
        }
    }

    // Notification Handlers
    setupNotificationHandlers() {
        const notifImage = document.querySelector('.notif-image');
        if (notifImage) {
            notifImage.addEventListener('click', () => {
                this.toggleNotifications();
            });
        }
    }

    toggleNotifications() {
        const notifBox = document.querySelector('.notif-box-container');
        if (notifBox) {
            notifBox.style.display = notifBox.style.display === 'block' ? 'none' : 'block';
        }
    }

    // Keyboard Shortcuts
    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (event) => {
            // Ctrl/Cmd + D for dark mode toggle
            if ((event.ctrlKey || event.metaKey) && event.key === 'd') {
                event.preventDefault();
                if (window.darkModeManager) {
                    window.darkModeManager.toggleDarkMode();
                }
            }

            // Ctrl/Cmd + B for sidebar toggle
            if ((event.ctrlKey || event.metaKey) && event.key === 'b') {
                event.preventDefault();
                this.toggleSidebar();
            }

            // F11 for fullscreen toggle
            if (event.key === 'F11') {
                event.preventDefault();
                this.toggleFullscreen();
            }

            // Escape to close dropdowns and modals
            if (event.key === 'Escape') {
                this.closeAllDropdowns();
                this.closeAllModals();
            }
        });
    }

    // Click Outside Handlers
    setupClickOutsideHandlers() {
        document.addEventListener('click', (event) => {
            // Close profile dropdown when clicking outside
            const modificationContainer = document.querySelector('.profile-modification-container');
            const profileContainer = document.querySelector('.profile-container');
            
            if (modificationContainer && profileContainer) {
                if (!modificationContainer.contains(event.target) && !profileContainer.contains(event.target)) {
                    modificationContainer.classList.remove('show');
                }
            }

            // Close other dropdowns
            this.closeAllDropdowns(event.target);
        });
    }

    // Utility Methods
    closeAllModals() {
        document.querySelectorAll('.modal.show, [class*="modal"].show').forEach(modal => {
            modal.classList.remove('show');
        });
    }

    closeAllDropdowns(exceptElement = null) {
        document.querySelectorAll('.dropdown.show, [class*="dropdown"].show').forEach(dropdown => {
            if (!exceptElement || !dropdown.contains(exceptElement)) {
                dropdown.classList.remove('show');
            }
        });

        // Close specific dropdowns
        const dropdowns = ['studentDropdown', 'courseDropdown', 'instructorDropdown'];
        dropdowns.forEach(id => {
            const dropdown = document.getElementById(id);
            if (dropdown && (!exceptElement || !dropdown.contains(exceptElement))) {
                dropdown.classList.remove('show');
            }
        });
    }

    // Loading Screen Management
    showLoadingScreen() {
        const loadingScreen = document.getElementById('loadingScreen');
        if (loadingScreen) {
            loadingScreen.style.display = 'flex';
        }
    }

    hideLoadingScreen() {
        const loadingScreen = document.getElementById('loadingScreen');
        if (loadingScreen) {
            loadingScreen.style.display = 'none';
        }
    }

    // Toast Notification System
    showToast(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.textContent = message;
        
        // Add to container or create one
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        
        container.appendChild(toast);
        
        // Auto remove
        setTimeout(() => {
            toast.classList.add('toast-hiding');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }, duration);
    }

    // Form Validation Helper
    validateForm(formElement) {
        const inputs = formElement.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
            } else {
                input.classList.remove('error');
            }
        });
        
        return isValid;
    }

    // Smooth Scroll
    smoothScrollTo(element, offset = 0) {
        const target = typeof element === 'string' ? document.querySelector(element) : element;
        if (target) {
            const targetPosition = target.offsetTop - offset;
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    }

    // Initialize saved preferences
    loadSavedPreferences() {
        // Load sidebar state
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed');
        const sidebar = document.querySelector('.sidebar-main-container');
        const rightbar = document.querySelector('.rightbar-main-container');
        const navbar = document.querySelector('.navbar');
        
        if (sidebar && rightbar && navbar) {
            if (sidebarCollapsed === 'true') {
                sidebar.classList.add('collapsed');
                rightbar.classList.add('expanded');
                navbar.classList.add('expanded');
            } else {
                sidebar.classList.remove('collapsed');
                rightbar.classList.remove('expanded');
                navbar.classList.remove('expanded');
            }
        }

        // Load theme preference (handled by darkmode.js)
        // Other preferences can be added here
    }
}

// Initialize UI Manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.uiManager = new UIManager();
    window.uiManager.loadSavedPreferences();
});

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = UIManager;
}
