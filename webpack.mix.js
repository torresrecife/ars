const mix = require('laravel-mix');

mix
    .js('resources/js/app.js', 'public/build/js')
    .scripts([
        'js/modules/helpers.js',
        'js/modules/setores.js',
        'js/modules/usuarios.js',
        'js/modules/semanas.js',
        'js/modules/regioes.js',
        'js/modules/clientes.js',
        'js/modules/andamentos.js',
        'js/modules/metas.js',
        'js/modules/painel.js',
        'js/modules/relatorio.js',
    ], 'public/build/js/ars-modules.js')
    .scripts([
        'js/jFilterXCel2003.js',
        'js/modules/details.js',
    ], 'public/build/js/ars-details.js')
    .sass('resources/sass/app.scss', 'public/build/css')
    .copy('node_modules/tui-image-editor/dist/tui-image-editor.min.js', 'public/vendor/tui-image-editor/tui-image-editor.min.js')
    .copy('node_modules/tui-image-editor/dist/tui-image-editor.min.css', 'public/vendor/tui-image-editor/tui-image-editor.min.css')
    .copyDirectory('node_modules/tui-image-editor/dist/svg', 'public/vendor/tui-image-editor/svg')
    .options({
        processCssUrls: false,
    });

if (!mix.inProduction()) {
    mix.sourceMaps();
}
