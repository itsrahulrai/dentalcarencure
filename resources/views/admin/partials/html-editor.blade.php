@push('styles')
<style>
    .code-editor-shell {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #1e1e1e;
    }
    .code-editor-shell.fullscreen-editor {
        position: fixed;
        inset: 14px;
        z-index: 1095;
        display: flex;
        flex-direction: column;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.55);
    }
    .note-editor.note-frame.fullscreen {
        position: fixed !important;
        inset: 0 !important;
        z-index: 1095 !important;
        background: #ffffff !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .note-editor.note-frame.fullscreen .note-editing-area,
    .note-editor.note-frame.fullscreen .note-editable {
        background: #ffffff !important;
    }
    .code-editor-toolbar {
        background: #0a1628;
        color: #cbd5e1;
        padding: 8px 12px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .code-editor-toolbar .btn-ide {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #e2e8f0;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 6px;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .code-editor-toolbar .btn-ide:hover,
    .code-editor-toolbar .btn-ide.active {
        background: #f97316;
        border-color: #f97316;
        color: #ffffff;
    }
    .code-editor-toolbar .ide-divider {
        width: 1px;
        height: 18px;
        background: rgba(255, 255, 255, 0.15);
        margin: 0 2px;
    }
    .editor-split-wrap {
        display: flex;
        width: 100%;
        height: 540px;
    }
    .editor-split-wrap .editor-pane {
        flex: 1;
        min-width: 0;
        height: 100%;
    }
    .monaco-box {
        width: 100%;
        height: 100%;
    }
    .editor-split-wrap .preview-pane {
        display: none;
        width: 48%;
        height: 100%;
        border-left: 2px solid #0a1628;
        background: #ffffff;
    }
    .editor-split-wrap.split-active .preview-pane {
        display: block;
    }
    .editor-split-wrap .preview-pane iframe {
        width: 100%;
        height: 100%;
        border: 0;
        background: #fff;
    }
    .code-editor-shell.fullscreen-editor .editor-split-wrap {
        height: calc(100vh - 108px) !important;
        flex: 1;
    }
    .code-editor-statusbar {
        background: #007acc;
        color: #ffffff;
        font-size: 11.5px;
        padding: 4px 14px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .code-editor-statusbar kbd {
        background: rgba(0, 0, 0, 0.25) !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #fff;
    }
    .sub-code-shell {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        height: 220px;
        background: #1e1e1e;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/emmet-monaco-es@5.5.0/dist/emmet-monaco.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.49.0/min/vs/loader.min.js"></script>
<script>
$(function() {
    let htmlEditor = null;
    let headEditor = null;
    let scriptEditor = null;
    let summernoteInit = false;
    let isDarkTheme = true;
    let isWrapped = true;
    let minimapEnabled = true;
    let fontSize = 13;
    let splitActive = false;
    let subEditorsInit = false;

    const bodyTextarea = document.getElementById('body_html');
    const headTextarea = document.getElementById('extra_head');
    const scriptTextarea = document.getElementById('extra_scripts');

    function updateStatusBar() {
        if (!htmlEditor) return;
        const pos = htmlEditor.getPosition();
        const sel = htmlEditor.getSelection();
        const model = htmlEditor.getModel();
        const lines = model.getLineCount();
        const chars = model.getValueLength();
        const kb = (chars / 1024).toFixed(1);
        const selLen = sel && !sel.isEmpty() ? model.getValueInRange(sel).length : 0;

        $('#htmlCursorPos').text('Ln ' + pos.lineNumber + ', Col ' + pos.column + (selLen ? ' (' + selLen + ' selected)' : ''));
        $('#htmlDocStats').text(lines + ' lines · ' + kb + ' KB');
    }

    function updateLivePreview() {
        if (!splitActive || !htmlEditor) return;
        const iframe = document.getElementById('htmlLivePreview');
        if (!iframe) return;
        const baseUrl = @json(url('/') . '/');
        iframe.srcdoc = '<!DOCTYPE html><html><head><base href="' + baseUrl + '">' +
            '<link rel="stylesheet" href="libraries/bootstrap/bootstrap.min.css">' +
            '<link rel="stylesheet" href="style.css">' +
            '<style>body{padding:16px;background:#fff;}</style></head><body>' +
            htmlEditor.getValue() + '</body></html>';
    }

    function syncToTextarea() {
        if (htmlEditor && bodyTextarea) {
            bodyTextarea.value = htmlEditor.getValue();
        }
        if (headEditor && headTextarea) {
            headTextarea.value = headEditor.getValue();
        }
        if (scriptEditor && scriptTextarea) {
            scriptTextarea.value = scriptEditor.getValue();
        }
    }

    require.config({ paths: { vs: 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.49.0/min/vs' } });
    require(['vs/editor/editor.main'], function() {
        if (window.emmetMonaco && typeof window.emmetMonaco.emmetHTML === 'function') {
            window.emmetMonaco.emmetHTML(monaco);
        }

        htmlEditor = monaco.editor.create(document.getElementById('monacoHtmlContainer'), {
            value: bodyTextarea ? bodyTextarea.value : '',
            language: 'html',
            theme: 'vs-dark',
            fontSize: fontSize,
            wordWrap: 'on',
            automaticLayout: true,
            minimap: { enabled: true },
            bracketPairColorization: { enabled: true },
            autoClosingTags: true,
            autoClosingBrackets: 'always',
            formatOnPaste: true,
            scrollBeyondLastLine: false,
            smoothScrolling: true,
            tabSize: 4
        });

        htmlEditor.onDidChangeModelContent(function() {
            syncToTextarea();
            updateStatusBar();
            updateLivePreview();
        });

        htmlEditor.onDidChangeCursorPosition(updateStatusBar);
        htmlEditor.onDidChangeCursorSelection(updateStatusBar);
        updateStatusBar();

        // F11 fullscreen shortcut inside Monaco
        htmlEditor.addCommand(monaco.KeyCode.F11, function() {
            $('#btnFullscreenHtml').trigger('click');
        });

        // Ctrl+S / Cmd+S to save form directly from editor
        htmlEditor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.KeyS, function() {
            syncToTextarea();
            const form = bodyTextarea ? bodyTextarea.closest('form') : null;
            if (form) form.requestSubmit();
        });
    });

    // Toolbar controls
    $('#btnUndoHtml').on('click', () => htmlEditor && htmlEditor.trigger('toolbar', 'undo'));
    $('#btnRedoHtml').on('click', () => htmlEditor && htmlEditor.trigger('toolbar', 'redo'));
    $('#btnFormatHtml').on('click', () => htmlEditor && htmlEditor.getAction('editor.action.formatDocument').run());
    $('#btnCommentHtml').on('click', () => htmlEditor && htmlEditor.getAction('editor.action.commentLine').run());
    $('#btnFoldAll').on('click', () => htmlEditor && htmlEditor.getAction('editor.foldAll').run());
    $('#btnUnfoldAll').on('click', () => htmlEditor && htmlEditor.getAction('editor.unfoldAll').run());
    $('#btnFindHtml').on('click', () => htmlEditor && htmlEditor.getAction('actions.find').run());
    $('#btnReplaceHtml').on('click', () => htmlEditor && htmlEditor.getAction('editor.action.startFindReplaceAction').run());
    $('#btnCmdPalette').on('click', () => {
        if (htmlEditor) {
            htmlEditor.focus();
            htmlEditor.getAction('editor.action.quickCommand').run();
        }
    });

    $('#btnMinimapToggle').on('click', function() {
        minimapEnabled = !minimapEnabled;
        if (htmlEditor) htmlEditor.updateOptions({ minimap: { enabled: minimapEnabled } });
        $(this).toggleClass('active', minimapEnabled);
    });

    $('#btnWrapToggle').on('click', function() {
        isWrapped = !isWrapped;
        if (htmlEditor) htmlEditor.updateOptions({ wordWrap: isWrapped ? 'on' : 'off' });
        $(this).toggleClass('active', isWrapped);
    });

    $('#btnThemeToggle').on('click', function() {
        isDarkTheme = !isDarkTheme;
        if (window.monaco) monaco.editor.setTheme(isDarkTheme ? 'vs-dark' : 'vs');
        $(this).toggleClass('active', !isDarkTheme);
    });

    $('#btnFontDown').on('click', function() {
        if (fontSize > 10) {
            fontSize--;
            if (htmlEditor) htmlEditor.updateOptions({ fontSize: fontSize });
            $('#htmlFontLabel').text(fontSize + 'px');
        }
    });

    $('#btnFontUp').on('click', function() {
        if (fontSize < 24) {
            fontSize++;
            if (htmlEditor) htmlEditor.updateOptions({ fontSize: fontSize });
            $('#htmlFontLabel').text(fontSize + 'px');
        }
    });

    $('#btnCopyHtml').on('click', function() {
        if (!htmlEditor) return;
        navigator.clipboard.writeText(htmlEditor.getValue()).then(() => {
            const btn = $(this);
            const orig = btn.html();
            btn.html('<i class="fa-solid fa-check"></i>');
            setTimeout(() => btn.html(orig), 1400);
        });
    });

    $('#btnSplitPreview').on('click', function() {
        splitActive = !splitActive;
        $('#editorSplitWrap').toggleClass('split-active', splitActive);
        $(this).toggleClass('active', splitActive);
        if (htmlEditor) htmlEditor.layout();
        updateLivePreview();
    });

    $('#btnFullscreenHtml').on('click', function() {
        $('#htmlEditorShell').toggleClass('fullscreen-editor');
        $(this).find('i').toggleClass('fa-expand fa-compress');
        if (htmlEditor) htmlEditor.layout();
    });

    // Snippets
    $('.snippet-insert').on('click', function(e) {
        e.preventDefault();
        if (!htmlEditor) return;
        const map = {
            row: '<div class="row">\n    <div class="col-md-6">\n        \n    </div>\n    <div class="col-md-6">\n        \n    </div>\n</div>\n',
            img: '<img src="images/your-image.jpg" alt="Dental Care" class="img-responsive" />\n',
            btn: '<a href="#" class="btn btn-primary">Book Appointment</a>\n',
            section: '<section class="container-fluid">\n    <div class="container">\n        <h2>Section Heading</h2>\n        <p>Section content goes here.</p>\n    </div>\n</section>\n'
        };
        const text = map[$(this).data('snippet')] || '';
        const selection = htmlEditor.getSelection();
        htmlEditor.executeEdits('snippet', [{ range: selection, text: text, forceMoveMarkers: true }]);
        htmlEditor.focus();
    });

    // Extra Head & Extra Scripts Monaco Editors
    $('[data-bs-target="#tab-head-scripts"]').on('shown.bs.tab', function() {
        if (!subEditorsInit && window.monaco) {
            const theme = isDarkTheme ? 'vs-dark' : 'vs';
            if (headTextarea) {
                const headDiv = document.createElement('div');
                headDiv.className = 'monaco-box';
                headTextarea.classList.add('d-none');
                headTextarea.parentNode.insertBefore(headDiv, headTextarea);
                headEditor = monaco.editor.create(headDiv, {
                    value: headTextarea.value,
                    language: 'html',
                    theme: theme,
                    fontSize: 13,
                    wordWrap: 'on',
                    automaticLayout: true,
                    minimap: { enabled: false },
                    scrollBeyondLastLine: false
                });
                headEditor.onDidChangeModelContent(syncToTextarea);
            }
            if (scriptTextarea) {
                const scriptDiv = document.createElement('div');
                scriptDiv.className = 'monaco-box';
                scriptTextarea.classList.add('d-none');
                scriptTextarea.parentNode.insertBefore(scriptDiv, scriptTextarea);
                scriptEditor = monaco.editor.create(scriptDiv, {
                    value: scriptTextarea.value,
                    language: 'javascript',
                    theme: theme,
                    fontSize: 13,
                    wordWrap: 'on',
                    automaticLayout: true,
                    minimap: { enabled: false },
                    scrollBeyondLastLine: false
                });
                scriptEditor.onDidChangeModelContent(syncToTextarea);
            }
            subEditorsInit = true;
        }
        if (headEditor) headEditor.layout();
        if (scriptEditor) scriptEditor.layout();
    });

    // Summernote 2-way sync
    function initSummernote() {
        syncToTextarea();
        if (!summernoteInit) {
            $('#summernote-editor').summernote({
                height: 450,
                callbacks: {
                    onChange: function(contents) {
                        $('#body_html').val(contents);
                    }
                }
            });
            summernoteInit = true;
        }
        $('#summernote-editor').summernote('code', $('#body_html').val());
    }

    @if (!empty($initVisualByDefault))
        initSummernote();
    @endif

    $('[data-bs-target="#tab-html"]').on('shown.bs.tab', function() {
        if (htmlEditor && bodyTextarea) {
            if (htmlEditor.getValue() !== bodyTextarea.value) {
                htmlEditor.setValue(bodyTextarea.value);
            }
            htmlEditor.layout();
            updateStatusBar();
        }
    });

    $('#btn-visual-tab').on('shown.bs.tab', function() {
        initSummernote();
    });

    $('form').on('submit', syncToTextarea);
});
</script>
@endpush

