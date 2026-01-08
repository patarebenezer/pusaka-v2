const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

// mix.js('resources/js/app.js', 'public/js').postCss('resources/css/app.css', 'public/css', [
//     require('tailwindcss'),
//     require('autoprefixer'),
// ]);

mix.styles([
    'public/mobile/assets/css/style.css',
], 'public/mobile/bundle/app.css');

mix.scripts([
    'public/mobile/assets/js/vendor/modernizr-3.11.2.min.js',
    'public/mobile/assets/js/vendor/jquery-3.6.0.min.js',
    'public/mobile/assets/js/main.min.js'
], 'public/mobile/bundle/app.js');