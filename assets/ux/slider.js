export class Slider {
    constructor(wrapperSelector = '#sliderWrapper', triggerSelector = '.slide-trigger') {
        this.wrapperSelector = wrapperSelector;
        this.triggerSelector = triggerSelector;
        this.currentIndex = null;
        this.$wrapper = null;
        this.$triggers = null;
        this.panels = [];
    }

    init() {
        // Prüfe, ob jQuery verfügbar ist
        if (typeof $ === 'undefined') {
            console.warn('jQuery not found, slider initialization skipped');
            return false;
        }

        // Finde die benötigten Elemente
        this.$wrapper = $(this.wrapperSelector);
        this.$triggers = $(this.triggerSelector);

        // Wenn keine Elemente gefunden werden, breche ab
        if (this.$wrapper.length === 0 || this.$triggers.length === 0) {
            console.log('Slider elements not found, skipping initialization');
            return false;
        }

        this.panels = this.$wrapper.children().toArray();
        this.setupEventListeners();
        this.setInitialHeight();

        console.log('Slider initialized successfully');
        return true;
    }

    setupEventListeners() {
        this.$triggers.each((index, trigger) => {
            $(trigger).on('click', (e) => {
                e.preventDefault();
                this.handleTriggerClick($(trigger));
            });
        });
    }

    handleTriggerClick($trigger) {
        const targetId = $trigger.data('target');
        const index = this.panels.findIndex(p => p.id === targetId);

        if (index === this.currentIndex) {
            // Panel war bereits offen → also schließen
            this.closeSlider();
        } else {
            // Neues Panel → anzeigen
            this.openSlider(index, $trigger);
        }
    }

    openSlider(index, $trigger) {
        this.$wrapper.css('transform', `translateX(-${index * 100}%)`);
        this.resetButtons();
        $trigger.addClass('active-button');
        this.$wrapper.parent().css('height', '48px');
        this.currentIndex = index;
    }

    closeSlider() {
        this.$wrapper.css('transform', 'translateX(0%)');
        this.$wrapper.parent().css('height', '0');
        this.resetButtons();
        this.currentIndex = null;
    }

    resetButtons() {
        this.$triggers.removeClass('active-button');
    }

    setInitialHeight() {
        this.$wrapper.parent().css('height', '0');
    }

    destroy() {
        // Entferne Event Listener
        if (this.$triggers) {
            this.$triggers.off('click');
        }
        // Setze Höhe zurück
        if (this.$wrapper) {
            this.$wrapper.parent().css('height', '');
        }
        this.currentIndex = null;
    }
}

// Default Export
export default Slider;