const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .copyDirectory('resources/css', 'public/css')
    .copyDirectory('resources/js/pages', 'public/js/pages')
    .copy('resources/js/password-toggle.js', 'public/js/password-toggle.js')
    .copyDirectory('resources/theme-assets', 'public/theme-assets');
