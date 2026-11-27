import Alpine from 'alpinejs';
import projectSlider from './project-slider';

import './smooth-scroll';
import './motion';
import './cursor';
import './navbar.js';
import './tech-marquee.js';
import './work.js';
import './certs.js';
import './skills.js';

window.Alpine = Alpine;
Alpine.data('projectSlider', projectSlider);
Alpine.start();