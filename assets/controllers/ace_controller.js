import {Controller} from '@hotwired/stimulus';
import ace from "ace-builds/src-noconflict/ace";
import "ace-builds/webpack-resolver";
import "ace-builds/src-noconflict/mode-html";
import "ace-builds/src-noconflict/mode-yaml";
import "ace-builds/src-noconflict/mode-twig";
import "ace-builds/src-noconflict/mode-json";
import "ace-builds/src-noconflict/mode-apache_conf";
import "ace-builds/src-noconflict/mode-properties";
import "ace-builds/src-noconflict/ext-modelist";

export default class extends Controller {
    static targets = ['input', 'editor'];

    static values = {
        maxLines: {type: Number, default: Infinity},
        language: String,
        filename: String,
        readonly: Boolean,
    }

    connect() {
        const editor = ace.edit(this.editorTarget, {
            minLines: 5,
            maxLines: this.maxLinesValue,
            mode: this.languageValue ? "ace/mode/" + this.languageValue : (this.filenameValue ? getAceModeFromFilename(this.filenameValue) : "ace/mode/html"),
            showPrintMargin: false,
            displayIndentGuides: true,
            readOnly: this.readonlyValue,
        });
        editor.setTheme('ace/theme/monokai');
        if (this.hasInputTarget) {
            const input = this.inputTarget;
            editor.getSession().setValue(input.value);
            editor.getSession().on("change", function () {
                input.value = editor.getSession().getValue();
            });
        }
    }
}

function getAceModeFromFilename(path) {
    const res = path.substring(path.length - 4, path.length);
    if ('.env' === res) {
        return 'ace/mode/properties';
    }
    const modelist = ace.require("ace/ext/modelist");
    return modelist.getModeForPath(path).mode;
}