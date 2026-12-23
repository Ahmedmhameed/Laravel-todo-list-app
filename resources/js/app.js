import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import modalDialog from './dialog';
import statusMenu from './status-menu';

Alpine.plugin(collapse);
Alpine.data('modalDialog', modalDialog);
Alpine.data('statusMenu', statusMenu);

window.Alpine = Alpine;
Alpine.start();
