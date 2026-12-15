

import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import Chart from 'chart.js/auto';

Alpine.plugin(persist);

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();
