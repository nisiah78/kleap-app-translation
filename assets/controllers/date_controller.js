import {Controller} from '@hotwired/stimulus';
import AirDatepicker from 'air-datepicker/air-datepicker';
import localeFr from 'air-datepicker/locale/fr';
import 'air-datepicker/air-datepicker.css';

export default class extends Controller {
    static values = {
        timeonly: Boolean,
        format: String,
        minhours: String,
        maxhours: String,
        hoursstep: String,
        minutesstep: String,
        startdate: String,
    }

    picker = null;

    connect() {
        this.picker = new AirDatepicker(this.element, {
            container: document.body, // required for stimulus
            locale: localeFr,
            timepicker: this.timeonlyValue,
            onlyTimepicker: this.timeonlyValue,
            dateFormat: this.formatValue,
            minHours: this.minhoursValue,
            maxHours: this.maxhoursValue,
            hoursStep: this.hoursstepValue,
            minutesStep: this.minutesstepValue,
            startDate: this.startdateValue,
            onSelect: () => {
                this.picker.$el.dispatchEvent(new Event('change', {bubbles: true}));
            }
        });
    }

    disconnect() {
        this.picker.destroy();
    }
}
