import {Controller} from '@hotwired/stimulus';
import * as Turbo from "@hotwired/turbo";

export default class extends Controller {
    static targets = ['button', 'dialog'];

    static values = {
        url: String,
        method: String,
        removeElementAfterAction: String,
        reloadPageAfterSubmit: Boolean,
    }

    show() {
        this.dialogTarget.classList.remove('hidden');
    }

    hide() {
        this.dialogTarget.classList.add('hidden');
    }

    confirm() {
        const _this = this;
        fetch(this.urlValue, {
            method: this.methodValue,
            headers: {'X-Requested-With': 'XMLHttpRequest'},
        })
            .then((response) => {
                if (!response.ok) {
                    throw Error(response.statusText);
                }
                return response;
            })
            .then((data) => {
                if (_this.removeElementAfterActionValue) {
                    let el = document.querySelectorAll(_this.removeElementAfterActionValue);
                    el.forEach(e => e.remove());
                }
                this.dispatch('ok');
                if (_this.reloadPageAfterSubmitValue) {
                    Turbo.visit(document.location.href);
                }
            })
            .catch((error) => {
                console.error(error);
            });
    }
}
