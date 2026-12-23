/*
 * The status menu of a task (G46), used by the list and the board. Its root is the <details>, so
 * the button toggles it without any script here.
 */
export default () => ({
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
