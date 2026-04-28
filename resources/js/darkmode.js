// Dark Mode Manager
class DarkModeManager {
    constructor() {
        this.darkModeToggle = document.getElementById('darkModeToggle');
        this.body = document.body;
        this.init();
    }

    init() {
        // Load saved preference or default to light mode
        const savedTheme = localStorage.getItem('theme') || 'light';
        this.setTheme(savedTheme);

        // Add event listener to toggle button
        if (this.darkModeToggle) {
            this.darkModeToggle.addEventListener('click', () => this.toggleDarkMode());
        }

        // Listen for system theme changes
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    this.setTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
    }

    toggleDarkMode() {
        const currentTheme = this.body.classList.contains('dark-mode') ? 'dark' : 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        this.setTheme(newTheme);
        localStorage.setItem('theme', newTheme);
    }

    setTheme(theme) {
        if (theme === 'dark') {
            this.body.classList.add('dark-mode');
            this.body.classList.remove('light-mode');
            // Invert icon colors using CSS filters instead of changing src
            if (this.darkModeToggle) {
                this.darkModeToggle.style.filter = 'invert(1)';
                this.darkModeToggle.alt = 'Light Mode';
            }
        } else {
            this.body.classList.add('light-mode');
            this.body.classList.remove('dark-mode');
            // Remove filter for light mode
            if (this.darkModeToggle) {
                this.darkModeToggle.style.filter = 'none';
                this.darkModeToggle.alt = 'Dark Mode';
            }
        }

        // Dispatch custom event for theme change
        window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme } }));
    }

    getCurrentTheme() {
        return this.body.classList.contains('dark-mode') ? 'dark' : 'light';
    }

    // Method to check if dark mode is active
    isDarkMode() {
        return this.getCurrentTheme() === 'dark';
    }
}

// Initialize dark mode manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.darkModeManager = new DarkModeManager();
});

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DarkModeManager;
}
