const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
   .js('resources/js/saloes.js', 'public/js')
   .js('resources/js/servico.js', 'public/js')
   .postCss('resources/css/app.css', 'public/css')
   .postCss('resources/css/saloes.css', 'public/css')
   .postCss('resources/css/servico.css', 'public/css')
   .copyDirectory('resources/imagens', 'public/imagens')
   .version(); 