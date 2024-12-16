import {Controller} from '@hotwired/stimulus';
import {Modal} from 'flowbite';

export default class extends Controller {
    modal = null;

    connect() {
        const options = {
            placement: 'center',
            backdrop: 'static',
            backdropClasses: 'bg-gray-900 bg-opacity-50 dark:bg-opacity-80 fixed inset-0 z-40',
            closable: true,
        };
        this.modal = new Modal(this.element, options);

        document.querySelectorAll('[data-modal-open="' + this.element.id + '"]').forEach(el =>
            el.addEventListener('click', () => {
                this.modal.show();
            })
        );

        document.querySelectorAll('[data-modal-close="' + this.element.id + '"]').forEach(el =>
            el.addEventListener('click', () => {
                this.modal.hide();
            })
        );

        document.addEventListener('modal:close', () => {
            this.modal.hide();
        });
    }
}
