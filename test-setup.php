<?php
// Simple test to verify the setup
echo "<h1>ACT-4 Setup Test</h1>";
echo "<p>✅ Basic PHP is working!</p>";

echo "<h2>Directory Check:</h2>";
echo "<ul>";
echo "<li>Laravel App: " . (is_dir('laravel_app') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>Laravel Public: " . (is_dir('laravel_app/public') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>Laravel Vendor: " . (is_dir('laravel_app/vendor') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "<li>Laravel Public Index: " . (file_exists('laravel_app/public/index.php') ? '✅ EXISTS' : '❌ MISSING') . "</li>";
echo "</ul>";

echo "<h2>Test Links:</h2>";
echo "<p><a href='index.php'>Test Laravel App (via forward)</a></p>";
echo "<p><a href='laravel_app/public/'>Test Public Directory Direct</a></p>";

echo "<h2>Static Assets:</h2>";
echo "<p><a href='laravel_app/public/css/styles.css'>Test CSS</a></p>";
echo "<p><a href='laravel_app/public/js/script.js'>Test JS</a></p>";
echo "<p><a href='laravel_app/public/images/logo.png'>Test Image</a></p>";

echo "<h2>How it works:</h2>";
echo "<p>1. .htaccess redirects requests to /public/</p>";
echo "<p>2. index.php forwards to laravel_app/public/index.php</p>";
echo "<p>3. Laravel handles the rest!</p>";
?>
