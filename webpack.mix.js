const mix = require("laravel-mix");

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

mix.setResourceRoot("../");
mix.js("resources/js/app.js", "public/js")
    .js("resources/js/loading.js", "public/js")
    .js("Modules/Home/Views/home.js", "public/js")
    .js("resources/js/select2.min.js", "public/js")
    .js("Modules/Master/Views/layout.js", "public/js")
    .js("Modules/News/Views/news.js", "public/js")
    .js("Modules/News/Views/detail.js", "public/js")
    .js("Modules/Admin/Views/assets/news.js", "public/js")
    .postCss("resources/css/app.css", "public/css")
    .postCss("resources/css/select2.min.css", "public/css")
    .postCss("resources/css/loading.css", "public/css")
    .postCss("Modules/Home/Views/home.css", "public/css")
    .postCss("Modules/Master/Views/layout.css", "public/css")
    .postCss("Modules/Admin/Views/assets/news.css", "public/css")
    .postCss("Modules/Admin/Views/assets/chart.css", "public/css")
    .postCss("Modules/Admin/Views/assets/banner.css", "public/css")
    .postCss("Modules/Admin/Views/assets/banner-group.css", "public/css")
    .postCss("Modules/Admin/Views/assets/add-news.css", "public/css")
    .postCss("Modules/Admin/Views/assets/category.css", "public/css")
    .postCss("Modules/Admin/Views/assets/user.css", "public/css")
    .postCss("Modules/Admin/Views/assets/video.css", "public/css")
    .postCss("Modules/Admin/Views/assets/add-category.css", "public/css")
    .postCss("Modules/Admin/Views/assets/styles.css", "public/css")
    .postCss("Modules/Admin/Views/assets/comment.css", "public/css")
    .options({
        postCss: [
            // require('postcss-import'),
            require("tailwindcss/nesting"),
            require("tailwindcss"),
            require("autoprefixer"),
            ...(mix.inProduction() ? [require("cssnano")] : []),
        ],
    })
    .extract()
    .autoload({
        jquery: ["$", "window.jQuery"],
    });
mix.webpackConfig({
    devtool: "source-map",
    stats: {
        children: true,
    },
});
if (mix.inProduction()) {
    mix.version();
}
mix.disableNotifications();
