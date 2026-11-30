// resources/js/grapesjs-editor.js
import grapesjs from 'grapesjs';
import 'grapesjs/dist/css/grapes.min.css';
import '../css/grapesjs-theme.css';
import gjsPresetWebpage from 'grapesjs-preset-webpage';

window.initGrapesJsBodyField = function ({
    containerId,
    initialHtml = '',
    initialCss = '',
    initialProject = null,
    uploadUrl = null,
    csrfToken = '',
    onChange,
}) {
    const editor = grapesjs.init({
        container: `#${containerId}`,
        height: '720px',
        width: 'auto',
        fromElement: false,
        storageManager: false,
        plugins: [gjsPresetWebpage],
        pluginsOpts: {
            [gjsPresetWebpage]: {
                // disattiva export/import HTML raw se vuoi che l'utente lavori solo nel campo body
                exportTemplate: false,
            },
        },
        deviceManager: {
            devices: [
                { name: 'Desktop', width: '' },
                { name: 'Tablet', width: '768px', widthMedia: '992px' },
                { name: 'Mobile', width: '375px', widthMedia: '575px' },
            ],
        },
        styleManager: {
            appendTo: '#gjs-styles',
            sectors: [
                {
                    name: 'Dimensioni e Spazi',
                    open: true,
                    buildProps: ['width', 'min-height', 'padding', 'margin'],
                },
                {
                    name: 'Tipografia',
                    open: false,
                    buildProps: ['font-family', 'font-size', 'font-weight', 'color', 'line-height', 'text-align'],
                },
                {
                    name: 'Sfondo e Bordi',
                    open: false,
                    buildProps: ['background-color', 'border', 'border-radius', 'box-shadow'],
                },
            ],
        },
        layerManager: {
            appendTo: '#gjs-layers',
        },
        blockManager: {
            appendTo: '#gjs-blocks',
        },
        traitManager: {
            appendTo: '#gjs-traits',
        },
        assetManager: uploadUrl
            ? {
                  upload: uploadUrl,
                  uploadName: 'file',
                  headers: {
                      'X-CSRF-TOKEN': csrfToken,
                      'Accept': 'application/json',
                  },
              }
            : {}
    });

    // Esempio di blocchi custom riutilizzabili nelle pagine
    editor.Blocks.add('hero-section', {
        label: 'Hero Banner',
        category: 'Sezioni',
        content: `
            <section style="padding: 48px 24px; text-align: center;">
                <h1>Titolo principale della pagina</h1>
                <p>Testo introduttivo breve per presentare il contenuto o la promozione.</p>
                <a href="#" style="display: inline-block; padding: 10px 20px; text-decoration: none;">Scopri di più</a>
            </section>
        `,
    });

    editor.Blocks.add('two-columns', {
        label: '2 Colonne',
        category: 'Layout',
        content: `
            <div style="display: flex; gap: 24px; flex-wrap: wrap;">
                <div style="flex: 1 1 280px;">Colonna sinistra</div>
                <div style="flex: 1 1 280px;">Colonna destra</div>
            </div>
        `,
    });

    editor.Blocks.add('accordion-item', {
        label: 'Voce Accordion',
        category: 'Componenti',
        content: `
            <details class="gjs-accordion" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; margin-bottom: 10px; background: #ffffff;">
                <summary style="font-weight: 600; cursor: pointer; list-style: none;">
                    Domanda o titolo della sezione
                </summary>
                <div style="margin-top: 10px; color: #374151;">
                    <p>Inserisci qui il contenuto o la risposta dettagliata per questa voce.</p>
                </div>
            </details>
        `,
    });
    
    editor.Blocks.add('accordion-group', {
        label: 'Gruppo Accordion (3 voci)',
        category: 'Componenti',
        content: `
            <div class="gjs-accordion-group" style="display: flex; flex-direction: column; gap: 10px;">
                <details class="gjs-accordion" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; background: #ffffff;">
                    <summary style="font-weight: 600; cursor: pointer;">Prima voce dell'accordion</summary>
                    <div style="margin-top: 10px;"><p>Contenuto della prima sezione.</p></div>
                </details>
                <details class="gjs-accordion" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; background: #ffffff;">
                    <summary style="font-weight: 600; cursor: pointer;">Seconda voce dell'accordion</summary>
                    <div style="margin-top: 10px;"><p>Contenuto della seconda sezione.</p></div>
                </details>
                <details class="gjs-accordion" style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; background: #ffffff;">
                    <summary style="font-weight: 600; cursor: pointer;">Terza voce dell'accordion</summary>
                    <div style="margin-top: 10px;"><p>Contenuto della terza sezione.</p></div>
                </details>
            </div>
        `,
    });    

    if (initialProject) {
        editor.loadProjectData(initialProject);
    } else if (initialHtml) {
        editor.setComponents(initialHtml);
        if (initialCss) {
            editor.setStyle(initialCss);
        }
    }

    const sync = () => {
        if (typeof onChange === 'function') {
            onChange({
                html: editor.getHtml(),
                css: editor.getCss(),
                project: editor.getProjectData(),
            });
        }
    };

    editor.on('update', sync);

    return editor;
};