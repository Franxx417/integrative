<?php
// Test Laravel loading
echo "<h1>Testing Laravel</h1>";

try {
    require __DIR__ . '/laravel_app/vendor/autoload.php';
    echo "<p>✅ Autoload successful</p>";
    
    $app = require_once __DIR__ . '/laravel_app/bootstrap/app.php';
    echo "<p>✅ Laravel app loaded</p>";
    
    // Test if we can access routes
    $_SERVER['REQUEST_URI'] = '/test';
    $_SERVER['REQUEST_METHOD'] = 'GET';
    
    use Illuminate\Http\Request;
    $request = Request::capture();
    
    $response = $app->handle($request);
    echo "<p>✅ Laravel request handled</p>";
    echo "<p>Response: " . $response->getContent() . "</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
}
?>
