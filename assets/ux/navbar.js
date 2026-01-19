export class Navbar {
    constructor(navbarSelector = '#navbar-bottom', threshold = 70) {
        this.navbarSelector = navbarSelector;
        this.threshold = threshold;
        this.lastScrollTop = window.pageYOffset || document.documentElement.scrollTop;
        this.navbar = null;
    }

    init() {
        // Finde die Navbar
        this.navbar = document.querySelector(this.navbarSelector);

        // Initialisiere SlimSelect für alle entsprechenden Elemente
        this.initSlimSelect();

        // Initialisiere Scroll-Event, wenn Navbar vorhanden
        if (this.navbar) {
            this.initScrollBehavior();
        }

        return this.navbar !== null;
    }

    initSlimSelect() {
        // Prüfe ob SlimSelect verfügbar ist
        if (typeof SlimSelect !== 'undefined') {
            document.querySelectorAll('.slim-select').forEach((el) => {
                new SlimSelect({
                    select: el,
                    // Weitere SlimSelect-Optionen können hier hinzugefügt werden
                });
            });
        }
    }

    initScrollBehavior() {
        window.addEventListener('scroll', () => {
            this.handleScroll();
        });
    }

    handleScroll() {
        const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (Math.abs(currentScrollTop - this.lastScrollTop) <= this.threshold) {
            return;
        }

        if (currentScrollTop > this.lastScrollTop) {
            // Runterscrollen → ausblenden
            this.navbar.style.transform = 'translateY(100%)';
        } else {
            // Hochschrollen → einblenden
            this.navbar.style.transform = 'translateY(0)';
        }

        this.lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop;
    }

    // Methode zum manuellen Einblenden
    show() {
        if (this.navbar) {
            this.navbar.style.transform = 'translateY(0)';
        }
    }

    // Methode zum manuellen Ausblenden
    hide() {
        if (this.navbar) {
            this.navbar.style.transform = 'translateY(100%)';
        }
    }

    // Methode zum Zurücksetzen
    reset() {
        if (this.navbar) {
            this.navbar.style.transform = 'translateY(0)';
            this.lastScrollTop = 0;
        }
    }
}

// Default Export
export default Navbar;