/*
 * The status menu of a task (G46), used by the list and the board. Its root is the <details>, so
 * the button toggles it without any script here.
 */
export default () => ({
    up: false,

    toggled() {
        this.up = false;

        if (!this.$root.open) {
            return;
        }

        this.$nextTick(() => {
            this.place();
            this.$nextTick(() => this.$root.querySelector('[role=menu]').scrollIntoView({ block: 'nearest', inline: 'nearest' }));
        });
    },

    /*
     * Opens upward when the menu does not fit below the button and does fit above it. The room is
     * what the window and every scrolling box around the button leave visible.
     */
    place() {
        const button = this.$root.querySelector('summary').getBoundingClientRect();
        let top = 0;
        let bottom = window.innerHeight;

        for (let node = this.$root.parentElement; node && node !== document.body; node = node.parentElement) {
            if (getComputedStyle(node).overflowY !== 'visible') {
                const box = node.getBoundingClientRect();
                top = Math.max(top, box.top);
                bottom = Math.min(bottom, box.bottom);
            }
        }

        const needed = this.$root.querySelector('[role=menu]').offsetHeight + 4;
        this.up = bottom - button.bottom < needed && button.top - top >= needed;
    },

    close(refocus = false) {
        if (!this.$root.open) {
            return;
        }

        this.$root.open = false;

        if (refocus) {
            this.$root.querySelector('summary').focus({ preventScroll: true });
        }
    },

    /*
     * Closes once the button has been scrolled out of the area that was scrolled. Any scroll would
     * be too much: opening the menu scrolls it into view.
     */
    scrolled(event) {
        const page = event.target === document;
        const scroller = page ? document.documentElement : event.target;

        if (!this.$root.open || (!page && !scroller.contains(this.$root))) {
            return;
        }

        const button = this.$root.querySelector('summary').getBoundingClientRect();
        const area = page ? { top: 0, left: 0, bottom: window.innerHeight, right: window.innerWidth } : scroller.getBoundingClientRect();

        if (
            button.bottom <= Math.max(area.top, 0) ||
            button.top >= Math.min(area.bottom, window.innerHeight) ||
            button.right <= Math.max(area.left, 0) ||
            button.left >= Math.min(area.right, window.innerWidth)
        ) {
            this.close();
        }
    },
});
