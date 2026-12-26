import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import './functions'
import { initMenu } from './menu';
import './floating-contact';

window.Alpine = Alpine

Alpine.plugin(collapse)

document.addEventListener('DOMContentLoaded', () => {
  initMenu();
  Alpine.start()
})
