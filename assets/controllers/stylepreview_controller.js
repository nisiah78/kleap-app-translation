import {Controller} from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["preview"];

    connect() {
        const _this = this;
        const inputs = this.element.querySelectorAll('input');

        inputs.forEach(function (el) {
            el.addEventListener("change", (e) => {
                _this.updatePreview()
            });
            el.addEventListener("keyup", (e) => {
                _this.updatePreview()
            });
        });
    }

    updatePreview() {
        const inputs = this.element.querySelectorAll('input:not(.hidden)');
        let css = '';

        inputs.forEach(function (el) {
            const key = el.closest('.property')?.querySelector('[data-key]');
            if (key) {
                css += '--' + key.dataset.key + ': ' + el.value + ';';
            }
        });

        this.previewTarget.style = css;
    }
}
