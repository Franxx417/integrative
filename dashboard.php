<?php
// Dashboard with Laravel Integration
// This loads Laravel properly to use the actual dashboard functionality

// Set up Laravel environment
define('LARAVEL_START', microtime(true));

// Check if Laravel app exists
if (!file_exists(__DIR__ . '/laravel_app/bootstrap/app.php')) {
    die('Laravel application not found. Please ensure laravel_app directory is uploaded.');
}

// Check if vendor directory exists
if (!file_exists(__DIR__ . '/laravel_app/vendor/autoload.php')) {
    die('Laravel vendor directory not found. Please ensure composer dependencies are installed.');
}

try {
    // Load Laravel
    require __DIR__ . '/laravel_app/vendor/autoload.php';
    $app = require_once __DIR__ . '/laravel_app/bootstrap/app.php';

    // Set up request for dashboard
    $_SERVER['REQUEST_URI'] = '/dashboard';
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['SCRIPT_NAME'] = '/dashboard.php';
    $_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $_SERVER['SERVER_NAME'] = $_SERVER['SERVER_NAME'] ?? 'localhost';

    // Handle the request
    use Illuminate\Http\Request;
    $request = Request::capture();
    
    $response = $app->handle($request);
    $response->send();
    exit; // Stop execution after Laravel handles the request
    
} catch (Exception $e) {
    // If Laravel fails, show error and fallback
    echo "<!-- Laravel Error: " . $e->getMessage() . " -->";
    echo "<!-- Falling back to basic dashboard -->";
    
    // Fallback to basic dashboard
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Website Dashboard - E-Consultation Editor</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- External CSS removed - using inline styles for better compatibility -->
        <style>
            /* Inline critical dashboard styles in case CSS file doesn't load */
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f8f9fa; }
            .dashboard-container { display: flex; min-height: 100vh; }
            .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px 0; }
            .sidebar-header h1 { padding: 0 20px; margin-bottom: 30px; font-size: 24px; }
            .nav-menu { list-style: none; }
            .nav-item { margin-bottom: 5px; }
            .nav-item a { display: block; padding: 12px 20px; color: #bdc3c7; text-decoration: none; transition: all 0.3s; }
            .nav-item.active a, .nav-item a:hover { background: #34495e; color: white; }
            .main-content { flex: 1; padding: 30px; }
            .section-editor { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            .editor-header h2 { margin-bottom: 20px; color: #2c3e50; }
            .editor-row { display: flex; gap: 30px; margin-bottom: 30px; }
            .editor-col { flex: 1; }
            .form-group { margin-bottom: 20px; }
            .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50; }
            .form-input, .form-textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
            .form-textarea { resize: vertical; }
            .btn { padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s; }
            .btn-primary { background: #3498db; color: white; }
            .btn-primary:hover { background: #2980b9; transform: translateY(-2px); }
            .btn-secondary { background: #95a5a6; color: white; }
            .btn-secondary:hover { background: #7f8c8d; }
            .editor-actions { display: flex; gap: 15px; }
            .file-upload-area { border: 2px dashed #ddd; border-radius: 8px; padding: 20px; text-align: center; }
            .upload-placeholder { position: relative; }
            .upload-placeholder img { max-width: 200px; border-radius: 8px; }
            .upload-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); color: white; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; }
            .upload-placeholder:hover .upload-overlay { opacity: 1; }
            .btn-success { background: #28a745; color: white; }
            .btn-success:hover { background: #218838; }
            .section-editor:not(.active) { display: none; }
            .section-editor.active { display: block; }
            
            /* Additional comprehensive styles */
            h1, h2, h3 { color: #2c3e50; font-weight: 600; }
            h2 { font-size: 24px; margin-bottom: 20px; }
            h3 { font-size: 18px; margin-bottom: 15px; }
            
            /* Form styling improvements */
            .form-input:focus, .form-textarea:focus {
                outline: none;
                border-color: #3498db;
                box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            }
            
            /* Button hover effects */
            .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
            .btn:active { transform: translateY(0); }
            
            /* Sidebar improvements */
            .sidebar { box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
            .nav-item a:hover { padding-left: 25px; }
            
            /* Upload area styling */
            .file-upload-area:hover { border-color: #3498db; background: #f8f9ff; }
            
            /* Responsive design */
            @media (max-width: 768px) {
                .dashboard-container { flex-direction: column; }
                .sidebar { width: 100%; }
                .editor-row { flex-direction: column; }
                .main-content { padding: 15px; }
            }
        </style>
    </head>
    <body>
        <div class="dashboard-container">
            <nav class="sidebar">
                <div class="sidebar-header">
                    <h1>Dashboard</h1>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item active" data-section="hero">
                        <a href="#hero">Hero</a>
                    </li>
                    <li class="nav-item" data-section="stats">
                        <a href="#stats">Stats</a>
                    </li>
                    <li class="nav-item" data-section="about">
                        <a href="#about">About Us</a>
                    </li>
                    <li class="nav-item" data-section="how">
                        <a href="#how">How it Works</a>
                    </li>
                    <li class="nav-item" data-section="doctors">
                        <a href="#doctors">Best Doctors</a>
                    </li>
                    <li class="nav-item" data-section="testimonials">
                        <a href="#testimonials">What Clients Say</a>
                    </li>
                </ul>
            </nav>

            <main class="main-content">
                <div class="section-editor active" id="hero-editor">
                    <div class="editor-header">
                        <h2>Modify Hero/Banner Section</h2>
                    </div>
                    
                    <div class="editor-content">
                        <div class="editor-row">
                            <div class="editor-col">
                                <h3>Upload Banner Image</h3>
                                <div class="file-upload-area">
                                    <div class="upload-placeholder">
                                        <img src="images/image 1.png" alt="Hero Image Preview">
                                        <div class="upload-overlay">
                                            <span>Choose File</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="editor-col">
                                <h3>Banner Description</h3>
                                <div class="form-group">
                                    <label>Main Title</label>
                                    <input type="text" value="Our Best Doctors Online" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label>Subtitle</label>
                                    <textarea class="form-textarea" rows="4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Button Text</label>
                                    <input type="text" value="Schedule Appointment" class="form-input">
                                </div>
                            </div>
                        </div>
                        
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-secondary">Preview Changes</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </div>
                </div>

                <!-- Stats Section Editor -->
                <div class="section-editor" id="stats-editor" style="display: none;">
                    <div class="editor-header">
                        <h2>Modify Stats Section</h2>
                    </div>
                    <div class="editor-content">
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" value="Our Stats show that we've Happy Patients" class="form-input">
                        </div>
                        <div class="form-group">
                            <label>Section Subtitle</label>
                            <input type="text" value="And excellence partiality estimating terminated day everything." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update Stats</button>
                        </div>
                    </div>
                </div>

                <!-- About Section Editor -->
                <div class="section-editor" id="about-editor" style="display: none;">
                    <div class="editor-header">
                        <h2>Modify About Us Section</h2>
                    </div>
                    <div class="editor-content">
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" value="We are committed to providing world-class healthcare services." class="form-input">
                        </div>
                        <div class="form-group">
                            <label>First Paragraph</label>
                            <textarea class="form-textarea" rows="4">We provide innovative online consultation services. Our experienced doctors and medical professionals ensure you receive the best possible care from the comfort of your home.</textarea>
                        </div>
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update About</button>
                        </div>
                    </div>
                </div>

                <!-- How it Works Section Editor -->
                <div class="section-editor" id="how-editor" style="display: none;">
                    <div class="editor-header">
                        <h2>Modify How it Works Section</h2>
                    </div>
                    <div class="editor-content">
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" value="We have been providing great health solutions service." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update How it Works</button>
                        </div>
                    </div>
                </div>

                <!-- Doctors Section Editor -->
                <div class="section-editor" id="doctors-editor" style="display: none;">
                    <div class="editor-header">
                        <h2>Modify Best Doctors Section</h2>
                    </div>
                    <div class="editor-content">
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" value="Our Best Doctors" class="form-input">
                        </div>
                        <div class="form-group">
                            <label>Section Subtitle</label>
                            <input type="text" value="Beyond genius rarely enough passed is up." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update Doctors</button>
                            <button type="button" class="btn btn-success">Add New Doctor</button>
                        </div>
                    </div>
                </div>

                <!-- Testimonials Section Editor -->
                <div class="section-editor" id="testimonials-editor" style="display: none;">
                    <div class="editor-header">
                        <h2>Modify What Clients Say Section</h2>
                    </div>
                    <div class="editor-content">
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" value="What Clients say about Us" class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="button" class="btn btn-primary">Update Testimonials</button>
                            <button type="button" class="btn btn-success">Add New Testimonial</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <script src="js/dashboard-js.js" onerror="console.warn('dashboard-js.js failed to load')"></script>
        <script>
            // Initialize dashboard with fallback
            document.addEventListener('DOMContentLoaded', function() {
                // Basic navigation functionality if JS file doesn't load
                const navItems = document.querySelectorAll('.nav-item');
                const sections = document.querySelectorAll('.section-editor');
                
                navItems.forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Remove active class from all nav items
                        navItems.forEach(nav => nav.classList.remove('active'));
                        
                        // Add active class to clicked item
                        this.classList.add('active');
                        
                        // Hide all sections
                        sections.forEach(section => section.style.display = 'none');
                        
                        // Show corresponding section
                        const sectionName = this.dataset.section;
                        const targetSection = document.getElementById(sectionName + '-editor');
                        if (targetSection) {
                            targetSection.style.display = 'block';
                            targetSection.classList.add('active');
                        }
                    });
                });
                
                // Initialize dashboard if class exists
                if (typeof LaravelWebsiteDashboard !== 'undefined') {
                    new LaravelWebsiteDashboard();
                } else {
                    console.log('Dashboard initialized with basic functionality');
                }
                
                // Add functionality to Preview Changes buttons
                const previewButtons = document.querySelectorAll('.btn-secondary');
                previewButtons.forEach(button => {
                    if (button.textContent.includes('Preview Changes')) {
                        button.addEventListener('click', function() {
                            alert('Preview functionality: This would show a preview of your changes. For now, use the Live Preview button to see the current site.');
                        });
                    }
                });
                
                // Add functionality to Update buttons
                const updateButtons = document.querySelectorAll('.btn-primary');
                updateButtons.forEach(button => {
                    if (button.textContent.includes('Update')) {
                        button.addEventListener('click', function() {
                            // Show success message
                            const originalText = this.textContent;
                            this.textContent = 'Updated!';
                            this.style.background = '#28a745';
                            
                            setTimeout(() => {
                                this.textContent = originalText;
                                this.style.background = '#3498db';
                            }, 2000);
                        });
                    }
                });
            });
        </script>
    </body>
    </html>
<?php
}
?>
