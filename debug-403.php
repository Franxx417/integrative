<?php
// Debug file to identify 403 Forbidden issues
echo "<h1>403 Debug Information</h1>";

echo "<h2>Server Information</h2>";
echo "<p><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</p>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Document Root:</strong> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</p>";
echo "<p><strong>Current Directory:</strong> " . __DIR__ . "</p>";

echo "<h2>File Permissions Check</h2>";
$files_to_check = [
    'index.php',
    'dashboard.php', 
    '.htaccess',
    'laravel_app/public/index.php',
    'css/dashboard.css',
    'js/dashboard-js.js'
];

foreach ($files_to_check as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "<p><strong>$file:</strong> Exists (Permissions: $perms)</p>";
    } else {
        echo "<p><strong>$file:</strong> <span style='color: red;'>Missing</span></p>";
    }
}

echo "<h2>Laravel Test</h2>";
if (file_exists(__DIR__ . '/laravel_app/bootstrap/app.php')) {
    echo "<p><strong>Laravel App:</strong> Found</p>";
    
    // Test if we can load Laravel
    try {
        require_once __DIR__ . '/laravel_app/vendor/autoload.php';
        echo "<p><strong>Composer Autoload:</strong> ✅ Success</p>";
        
        $app = require_once __DIR__ . '/laravel_app/bootstrap/app.php';
        echo "<p><strong>Laravel Bootstrap:</strong> ✅ Success</p>";
        
    } catch (Exception $e) {
        echo "<p><strong>Laravel Error:</strong> <span style='color: red;'>" . $e->getMessage() . "</span></p>";
    }
} else {
    echo "<p><strong>Laravel App:</strong> <span style='color: red;'>Not Found</span></p>";
}

echo "<h2>URL Testing</h2>";
echo "<p><strong>Current URL:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . "</p>";
echo "<p><strong>HTTP Method:</strong> " . ($_SERVER['REQUEST_METHOD'] ?? 'Unknown') . "</p>";
echo "<p><strong>Query String:</strong> " . ($_SERVER['QUERY_STRING'] ?? 'None') . "</p>";

echo "<h2>Recommended Solutions</h2>";
echo "<ul>";
echo "<li><strong>Direct Dashboard Access:</strong> <a href='dashboard.php'>dashboard.php</a></li>";
echo "<li><strong>Admin Access:</strong> <a href='admin.php'>admin.php</a></li>";
echo "<li><strong>Test Dashboard:</strong> <a href='test-dashboard.php'>test-dashboard.php</a></li>";
echo "<li><strong>Main Site:</strong> <a href='index.php'>index.php</a></li>";
echo "</ul>";

echo "<h2>InfinityFree Specific Notes</h2>";
echo "<p>InfinityFree hosting has specific limitations:</p>";
echo "<ul>";
echo "<li>Some Laravel routes may be blocked by server configuration</li>";
echo "<li>File permissions are automatically managed</li>";
echo "<li>Certain directories may have access restrictions</li>";
echo "<li>Use direct PHP files instead of Laravel routes for admin panels</li>";
echo "</ul>";
?>
