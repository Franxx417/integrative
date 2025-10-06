<?php
// Debug file to check what's happening
echo "<h1>Debug Upload Status</h1>";

echo "<h2>Current Directory:</h2>";
echo "<p>" . getcwd() . "</p>";

echo "<h2>Files in current directory:</h2>";
$files = scandir('.');
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        echo "- " . $file . "<br>";
    }
}

echo "<h2>Laravel App Structure:</h2>";
echo "<ul>";
echo "<li>laravel_app directory: " . (is_dir('laravel_app') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>laravel_app/public directory: " . (is_dir('laravel_app/public') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>laravel_app/public/index.php: " . (file_exists('laravel_app/public/index.php') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>laravel_app/public/.htaccess: " . (file_exists('laravel_app/public/.htaccess') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>laravel_app/vendor: " . (is_dir('laravel_app/vendor') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "</ul>";

echo "<h2>Test Direct Access:</h2>";
echo "<p><a href='laravel_app/public/'>Test Laravel Public Direct</a></p>";
echo "<p><a href='laravel_app/public/index.php'>Test Laravel Public Index Direct</a></p>";

echo "<h2>Test Forward:</h2>";
echo "<p><a href='index.php'>Test Root Index (Forward)</a></p>";

echo "<h2>Static Assets Test:</h2>";
echo "<p><a href='laravel_app/public/css/styles.css'>Test CSS</a></p>";
echo "<p><a href='laravel_app/public/js/script.js'>Test JS</a></p>";
echo "<p><a href='laravel_app/public/images/logo.png'>Test Image</a></p>";
?>
