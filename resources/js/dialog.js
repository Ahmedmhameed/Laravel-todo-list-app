/*
 * The focus of a dialog (G55), used by x-dialog.panel. Opening moves the focus in, Tab and
 * Shift+Tab stay inside the dialog on top, and closing gives the focus back to the control that
 * opened it.
 */
const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex]:not([tabindex="-1"])';

const open = [];

const visible = (node) => node.isConnected && node.getClientRects().length > 0;

export default () => ({
    shown: false,
    panel: null,
    opener: null,

    followDialog(isOpen) {
        if (isOpen === this.shown) {
            return;
        }
        this.shown = isOpen;
        this.panel ??= this.$root;

        if (isOpen) {
            this.opener = document.activeElement;
            open.push(this.panel);
            this.whenShown(() => this.focusInside());

            return;
        }

        open.splice(open.indexOf(this.panel), 1);
        requestAnimationFrame(() => this.giveFocusBack());
    },

    /* x-show reveals the dialog a moment after its state changes. */
    whenShown(run, tries = 30) {
        requestAnimationFrame(() => {
            if (visible(this.panel)) {
                run();
            } else if (tries > 0 && this.shown) {
                this.whenShown(run, tries - 1);
            }
        });
    },

    items() {
        return [...this.panel.querySelectorAll(FOCUSABLE)].filter(visible);
    },

    focusInside() {
        if (!this.panel.contains(document.activeElement)) {
            (this.items()[0] ?? this.panel).focus();
        }
    },

    trapTab(event) {
        if (event.key !== 'Tab' || open.at(-1) !== this.panel) {
            return;
        }

        const items = this.items();
        const first = items[0] ?? this.panel;
        const last = items.at(-1) ?? this.panel;
        const at = document.activeElement;
        let next = null;

        if (!this.panel.contains(at)) {
            next = event.shiftKey ? last : first;
        } else if (event.shiftKey && (at === first || at === this.panel)) {
            next = last;
        } else if (!event.shiftKey && (at === last || items.length === 0)) {
            next = first;
        }

        if (next) {
            event.preventDefault();
            next.focus();
        }
    },

    /* The opener may have gone: a menu item whose menu closed, or a button of a closed dialog. */
    giveFocusBack() {
        const opener = this.opener;
        const host = opener?.closest?.('[data-dialog]');

        if (!opener || (host && !open.includes(host))) {
            return;
        }

        if (visible(opener)) {
            opener.focus();
        } else {
            opener.closest?.('[data-menu]')?.querySelector('[data-menu-toggle]')?.focus();
        }
    },
});
