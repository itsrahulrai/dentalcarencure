<div class="code-editor-shell" id="htmlEditorShell">
    <div class="code-editor-toolbar">
        <div class="d-flex flex-wrap align-items-center gap-1">
            <span class="badge me-1" style="background:#007acc;"><i class="fa-solid fa-code me-1"></i>VS Code</span>
            <button type="button" class="btn-ide" id="btnUndoHtml" title="Undo (Ctrl+Z)"><i class="fa-solid fa-rotate-left"></i></button>
            <button type="button" class="btn-ide" id="btnRedoHtml" title="Redo (Ctrl+Y)"><i class="fa-solid fa-rotate-right"></i></button>
            <span class="ide-divider"></span>
            <button type="button" class="btn-ide" id="btnFormatHtml" title="Format Document (Shift+Alt+F)">
                <i class="fa-solid fa-wand-magic-sparkles"></i><span class="d-none d-xl-inline"> Format</span>
            </button>
            <button type="button" class="btn-ide" id="btnCommentHtml" title="Toggle Comment (Ctrl+/)"><i class="fa-solid fa-slash"></i></button>
            <button type="button" class="btn-ide" id="btnFoldAll" title="Fold All"><i class="fa-solid fa-compress"></i></button>
            <button type="button" class="btn-ide" id="btnUnfoldAll" title="Unfold All"><i class="fa-solid fa-expand-arrows-alt"></i></button>
            <span class="ide-divider"></span>
            <div class="dropdown d-inline-block">
                <button type="button" class="btn-ide dropdown-toggle" data-bs-toggle="dropdown" title="Insert HTML Snippet">
                    <i class="fa-solid fa-cube"></i><span class="d-none d-xl-inline"> Snippets</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark shadow-sm small">
                    <li><a class="dropdown-item snippet-insert" data-snippet="section" href="#">Section Container</a></li>
                    <li><a class="dropdown-item snippet-insert" data-snippet="row" href="#">Bootstrap 2-Column Row</a></li>
                    <li><a class="dropdown-item snippet-insert" data-snippet="img" href="#">Responsive Image</a></li>
                    <li><a class="dropdown-item snippet-insert" data-snippet="btn" href="#">CTA Button</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-1">
            <button type="button" class="btn-ide" id="btnFindHtml" title="Find (Ctrl+F)"><i class="fa-solid fa-magnifying-glass"></i></button>
            <button type="button" class="btn-ide" id="btnReplaceHtml" title="Find & Replace (Ctrl+H)"><i class="fa-solid fa-right-left"></i></button>
            <button type="button" class="btn-ide" id="btnCmdPalette" title="Command Palette (F1)"><i class="fa-solid fa-terminal"></i></button>
            <span class="ide-divider"></span>
            <button type="button" class="btn-ide active" id="btnMinimapToggle" title="Toggle Minimap"><i class="fa-solid fa-map"></i></button>
            <button type="button" class="btn-ide" id="btnFontDown" title="Decrease Font Size">A-</button>
            <button type="button" class="btn-ide" id="btnFontUp" title="Increase Font Size">A+</button>
            <button type="button" class="btn-ide active" id="btnWrapToggle" title="Toggle Word Wrap"><i class="fa-solid fa-text-width"></i></button>
            <button type="button" class="btn-ide" id="btnThemeToggle" title="Switch Dark / Light Theme"><i class="fa-solid fa-circle-half-stroke"></i></button>
            <button type="button" class="btn-ide" id="btnCopyHtml" title="Copy All HTML"><i class="fa-regular fa-copy"></i></button>
            <span class="ide-divider"></span>
            <button type="button" class="btn-ide" id="btnSplitPreview" title="Live Split Preview">
                <i class="fa-solid fa-columns"></i> Preview
            </button>
            <button type="button" class="btn-ide" id="btnFullscreenHtml" title="Fullscreen (F11)"><i class="fa-solid fa-expand"></i></button>
        </div>
    </div>

    <div class="editor-split-wrap" id="editorSplitWrap">
        <div class="editor-pane">
            <div id="monacoHtmlContainer" class="monaco-box"></div>
            <textarea name="body_html" id="body_html" class="d-none">{{ $value }}</textarea>
        </div>
        <div class="preview-pane">
            <iframe id="htmlLivePreview" title="Live HTML Preview"></iframe>
        </div>
    </div>

    <div class="code-editor-statusbar">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <span><kbd class="bg-dark border border-secondary px-1">Tab</kbd> Emmet</span>
            <span><kbd class="bg-dark border border-secondary px-1">Ctrl+S</kbd> Save</span>
            <span><kbd class="bg-dark border border-secondary px-1">F1</kbd> Commands</span>
            <span><kbd class="bg-dark border border-secondary px-1">Alt+Click</kbd> Multi-Cursor</span>
        </div>
        <div class="d-flex align-items-center gap-3 tabular-nums">
            <span id="htmlFontLabel">13px</span>
            <span id="htmlDocStats">0 lines · 0.0 KB</span>
            <span id="htmlCursorPos">Ln 1, Col 1</span>
        </div>
    </div>
</div>
