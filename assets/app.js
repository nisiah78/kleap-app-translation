import './bootstrap.js';
import './styles/app.scss';

// start the Stimulus application
import './bootstrap';

import {initFlowbite} from 'flowbite';

document.addEventListener('turbo:render', () => {
    initFlowbite();
});