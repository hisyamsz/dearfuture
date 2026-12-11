import './bootstrap';
import Alpine from 'alpinejs';
import { adminDeliveries, adminModeration, adminSettings } from './components/admin-console';
import { homeShowcase } from './components/home-showcase';
import { letterComposer } from './components/letter-composer';
import { letterOpener } from './components/letter-opener';
import { DearFutureLock } from './components/secret-phrase-lock';
import { initSuminagashiDrift } from './components/suminagashi-drift';

window.Alpine = Alpine;
window.DearFutureLock = DearFutureLock;

Alpine.data('homeShowcase', homeShowcase);
Alpine.data('letterComposer', letterComposer);
Alpine.data('letterOpener', letterOpener);
Alpine.data('adminDeliveries', adminDeliveries);
Alpine.data('adminModeration', adminModeration);
Alpine.data('adminSettings', adminSettings);

document.addEventListener('DOMContentLoaded', () => {
    initSuminagashiDrift();
});

Alpine.start();
