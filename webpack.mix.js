const mix = require("laravel-mix");

mix.disableNotifications();
mix.browserSync({
    proxy: "localhost",
    notify: false,
    open: false,
});

mix.js("resources/js/admin.js", "public/js")
    .js("resources/js/site.js", "public/js")
    .css("resources/css/admin.css", "public/css")
    .css("resources/css/bootstrap.css", "public/css")
    .css("resources/css/root.css", "public/css")
    .css("resources/css/site-responsive.css", "public/css")
    .css("resources/css/site.css", "public/css")
    .sourceMaps();

mix.options({
    processCssUrls: false,
});
