/*
 * The status menu of a task (G46), used by the list and the board. Its root is the <details>, so
 * the button toggles it without any script here.
 */
export default () => ({
    up: false,
    floating: false,
    expanded: false,

    toggled() {
        this.expanded = this.$root.open;
        this.flip(false);
        this.sink();

        if (!this.$root.open) {
            return;
        }

        this.$nextTick(() => {
            this.place();
            this.$nextTick(() => {
                if (!this.floating) {
                    this.$root.querySelector('[role=menu]').scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }
            });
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
        const noRoomBelow = bottom - button.bottom < needed;
        const roomAbove = button.top - top >= needed;
        this.flip(noRoomBelow && roomAbove);

        if (noRoomBelow && !roomAbove) {
            this.float();
        }
    },

    /*
     * The class is set here as well as through `up`: Alpine applies its binding only after the
     * menu has been scrolled into view, which would still find it pointing downward.
     */
    flip(up) {
        this.up = up;
        const menu = this.$root.querySelector('[role=menu]');
        menu?.classList?.toggle('bottom-full', up);
        menu?.classList?.toggle('mb-1', up);
    },

    /*
     * On a short screen the scrolling box around the button can be too small for the menu on
     * either side. It then opens in the top layer, placed against the window.
     */
    float() {
        const menu = this.$root.querySelector('[role=menu]');

        if (!menu.showPopover) {
            return;
        }

        this.floating = true;
        menu.setAttribute('popover', 'manual');
        menu.showPopover();
        this.position();
    },

    position() {
        const button = this.$root.querySelector('summary').getBoundingClientRect();
        const menu = this.$root.querySelector('[role=menu]');
        const height = menu.offsetHeight;
        const below = button.bottom + 4;
        const wanted = below + height <= window.innerHeight ? below : button.top - height - 4;
        const top = Math.max(4, Math.min(wanted, window.innerHeight - height - 4));
        const left = Math.max(4, Math.min(button.left, window.innerWidth - menu.offsetWidth - 4));

        Object.assign(menu.style, { position: 'fixed', inset: 'auto', top: `${top}px`, left: `${left}px`, margin: '0', color: 'inherit' });
    },

    sink() {
        if (!this.floating) {
            return;
        }

        const menu = this.$root.querySelector('[role=menu]');
        this.floating = false;
        menu.hidePopover();
        menu.removeAttribute('popover');
        Object.assign(menu.style, { position: '', inset: '', top: '', left: '', margin: '', color: '' });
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
        } else if (this.floating) {
            this.position();
        }
    },
});
