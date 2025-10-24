// tailwind.config.js
module.exports = {
    content: [
        // WAJIB: Mencakup semua file Blade di resources/views
        './resources/views/**/*.blade.php', 
        
        // WAJIB: Path standar untuk Blade Components Laravel
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            // ...
        },
    },
    plugins: [
        // ...
    ],
}