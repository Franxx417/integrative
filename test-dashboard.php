<?php
// Simple test file to check if PHP is working and routes are accessible
echo "<h1>Dashboard Test Page</h1>";
echo "<p>PHP is working correctly!</p>";
echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Server info: " . $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' . "</p>";
echo "<p>Document root: " . $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' . "</p>";

// Test if Laravel is accessible
echo "<h2>Laravel Test</h2>";
try {
    require __DIR__ . '/laravel_app/public/index.php';
} catch (Exception $e) {
    echo "<p style='color: red;'>Laravel Error: " . $e->getMessage() . "</p>";
}
?>
