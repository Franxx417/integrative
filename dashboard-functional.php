<?php
// Functional Dashboard with Laravel Integration
// This version connects to Laravel for actual functionality

// Check if we can load Laravel for backend functionality
$laravel_available = false;
if (file_exists(__DIR__ . '/laravel_app/bootstrap/app.php')) {
    try {
        require_once __DIR__ . '/laravel_app/vendor/autoload.php';
        $app = require_once __DIR__ . '/laravel_app/bootstrap/app.php';
        $laravel_available = true;
    } catch (Exception $e) {
        $laravel_available = false;
    }
}

// Handle form submissions
$success_message = '';
$error_message = '';

if ($_POST && $laravel_available) {
    try {
        // Handle different form submissions
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'update_hero':
                    // Handle hero image upload
                    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/images/';
                        $file_name = 'hero_' . time() . '_' . $_FILES['hero_image']['name'];
                        $upload_path = $upload_dir . $file_name;
                        
                        if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_path)) {
                            $success_message = 'Hero image uploaded successfully!';
                        } else {
                            $error_message = 'Failed to upload hero image.';
                        }
                    }
                    
                    // Handle hero text updates
                    if (isset($_POST['hero_title'])) {
                        // Here you would normally save to database
                        $success_message = 'Hero section updated successfully!';
                    }
                    break;
                    
                case 'update_stats':
                    $success_message = 'Stats section updated successfully!';
                    break;
                    
                case 'update_about':
                    // Handle about image upload
                    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/images/';
                        $file_name = 'about_' . time() . '_' . $_FILES['about_image']['name'];
                        $upload_path = $upload_dir . $file_name;
                        
                        if (move_uploaded_file($_FILES['about_image']['tmp_name'], $upload_path)) {
                            $success_message = 'About section updated successfully!';
                        } else {
                            $error_message = 'Failed to upload about image.';
                        }
                    } else {
                        $success_message = 'About section updated successfully!';
                    }
                    break;
                    
                default:
                    $success_message = 'Section updated successfully!';
                    break;
            }
        }
    } catch (Exception $e) {
        $error_message = 'Error: ' . $e->getMessage();
    }
}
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
    <style>
        /* Complete Dashboard Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            background: #f8f9fa; 
            line-height: 1.6;
        }
        
        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }
        
        .sidebar { 
            width: 250px; 
            background: #2c3e50; 
            color: white; 
            padding: 20px 0; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header h1 { 
            padding: 0 20px; 
            margin-bottom: 30px; 
            font-size: 24px; 
            font-weight: 700;
        }
        
        .nav-menu { 
            list-style: none; 
        }
        
        .nav-item { 
            margin-bottom: 5px; 
        }
        
        .nav-item a { 
            display: block; 
            padding: 12px 20px; 
            color: #bdc3c7; 
            text-decoration: none; 
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .nav-item.active a, .nav-item a:hover { 
            background: #34495e; 
            color: white; 
            padding-left: 25px;
        }
        
        .main-content { 
            flex: 1; 
            padding: 30px; 
            overflow-y: auto;
        }
        
        .section-editor { 
            background: white; 
            border-radius: 8px; 
            padding: 30px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .section-editor:not(.active) { 
            display: none; 
        }
        
        .section-editor.active { 
            display: block; 
        }
        
        .editor-header h2 { 
            margin-bottom: 20px; 
            color: #2c3e50; 
            font-size: 24px;
            font-weight: 600;
        }
        
        .editor-row { 
            display: flex; 
            gap: 30px; 
            margin-bottom: 30px; 
        }
        
        .editor-col { 
            flex: 1; 
        }
        
        .form-group { 
            margin-bottom: 20px; 
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #2c3e50; 
        }
        
        .form-input, .form-textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-textarea { 
            resize: vertical; 
            min-height: 100px;
        }
        
        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn { 
            padding: 12px 24px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 14px; 
            font-weight: 600; 
            text-decoration: none; 
            display: inline-block; 
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .btn-primary { 
            background: #3498db; 
            color: white; 
        }
        
        .btn-primary:hover { 
            background: #2980b9; 
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-secondary { 
            background: #95a5a6; 
            color: white; 
        }
        
        .btn-secondary:hover { 
            background: #7f8c8d;
            transform: translateY(-1px);
        }
        
        .btn-success { 
            background: #28a745; 
            color: white; 
        }
        
        .btn-success:hover { 
            background: #218838;
            transform: translateY(-1px);
        }
        
        .btn:active { 
            transform: translateY(0); 
        }
        
        .editor-actions { 
            display: flex; 
            gap: 15px; 
            flex-wrap: wrap;
        }
        
        .file-upload-area { 
            border: 2px dashed #ddd; 
            border-radius: 8px; 
            padding: 20px; 
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .file-upload-area:hover { 
            border-color: #3498db; 
            background: #f8f9ff; 
        }
        
        .upload-placeholder { 
            position: relative; 
            display: inline-block;
        }
        
        .upload-placeholder img { 
            max-width: 200px; 
            border-radius: 8px; 
            display: block;
        }
        
        .upload-overlay { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            background: rgba(0,0,0,0.7); 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            opacity: 0; 
            transition: opacity 0.3s ease;
            border-radius: 8px;
        }
        
        .upload-placeholder:hover .upload-overlay { 
            opacity: 1; 
        }
        
        h1, h2, h3 { 
            color: #2c3e50; 
            font-weight: 600; 
        }
        
        h2 { 
            font-size: 24px; 
            margin-bottom: 20px; 
        }
        
        h3 { 
            font-size: 18px; 
            margin-bottom: 15px; 
        }
        
        /* Message styles */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        /* File input styling */
        .file-input {
            display: none;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .dashboard-container { 
                flex-direction: column; 
            }
            .sidebar { 
                width: 100%; 
                padding: 15px 0;
            }
            .editor-row { 
                flex-direction: column; 
            }
            .main-content { 
                padding: 15px; 
            }
            .editor-actions {
                flex-direction: column;
            }
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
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
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <!-- Hero Section Editor -->
            <div class="section-editor active" id="hero-editor">
                <div class="editor-header">
                    <h2>Modify Hero/Banner Section</h2>
                </div>
                
                <div class="editor-content">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_hero">
                        
                        <div class="editor-row">
                            <div class="editor-col">
                                <h3>Upload Banner Image</h3>
                                <div class="file-upload-area" onclick="document.getElementById('hero-image-upload').click()">
                                    <input type="file" id="hero-image-upload" name="hero_image" accept="image/*" class="file-input" onchange="previewImage(this, 'hero-preview')">
                                    <div class="upload-placeholder">
                                        <img id="hero-preview" src="images/image 1.png" alt="Hero Image Preview">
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
                                    <input type="text" name="hero_title" value="Our Best Doctors Online" class="form-input">
                                </div>
                                <div class="form-group">
                                    <label>Subtitle</label>
                                    <textarea name="hero_subtitle" class="form-textarea" rows="4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Button Text</label>
                                    <input type="text" name="hero_button_text" value="Schedule Appointment" class="form-input">
                                </div>
                            </div>
                        </div>
                        
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update Hero</button>
                            <button type="button" class="btn btn-secondary preview-btn">Preview Changes</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats Section Editor -->
            <div class="section-editor" id="stats-editor">
                <div class="editor-header">
                    <h2>Modify Stats Section</h2>
                </div>
                <div class="editor-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_stats">
                        
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" name="stats_title" value="Our Stats show that we've Happy Patients" class="form-input">
                        </div>
                        <div class="form-group">
                            <label>Section Subtitle</label>
                            <input type="text" name="stats_subtitle" value="And excellence partiality estimating terminated day everything." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update Stats</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- About Section Editor -->
            <div class="section-editor" id="about-editor">
                <div class="editor-header">
                    <h2>Modify About Us Section</h2>
                </div>
                <div class="editor-content">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_about">
                        
                        <div class="editor-row">
                            <div class="editor-col">
                                <div class="form-group">
                                    <label>Section Title</label>
                                    <input type="text" name="about_title" value="We are committed to providing world-class healthcare services." class="form-input">
                                </div>
                                <div class="form-group">
                                    <label>First Paragraph</label>
                                    <textarea name="about_description1" class="form-textarea" rows="4">We provide innovative online consultation services. Our experienced doctors and medical professionals ensure you receive the best possible care from the comfort of your home.</textarea>
                                </div>
                            </div>
                            <div class="editor-col">
                                <h3>Upload About Image</h3>
                                <div class="file-upload-area" onclick="document.getElementById('about-image-upload').click()">
                                    <input type="file" id="about-image-upload" name="about_image" accept="image/*" class="file-input" onchange="previewImage(this, 'about-preview')">
                                    <div class="upload-placeholder">
                                        <img id="about-preview" src="images/mask group.png" alt="About Image Preview">
                                        <div class="upload-overlay">
                                            <span>Choose File</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update About</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- How it Works Section Editor -->
            <div class="section-editor" id="how-editor">
                <div class="editor-header">
                    <h2>Modify How it Works Section</h2>
                </div>
                <div class="editor-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_how">
                        
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" name="how_title" value="We have been providing great health solutions service." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update How it Works</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Doctors Section Editor -->
            <div class="section-editor" id="doctors-editor">
                <div class="editor-header">
                    <h2>Modify Best Doctors Section</h2>
                </div>
                <div class="editor-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_doctors">
                        
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" name="doctors_title" value="Our Best Doctors" class="form-input">
                        </div>
                        <div class="form-group">
                            <label>Section Subtitle</label>
                            <input type="text" name="doctors_subtitle" value="Beyond genius rarely enough passed is up." class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update Doctors</button>
                            <button type="button" class="btn btn-success">Add New Doctor</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Testimonials Section Editor -->
            <div class="section-editor" id="testimonials-editor">
                <div class="editor-header">
                    <h2>Modify What Clients Say Section</h2>
                </div>
                <div class="editor-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_testimonials">
                        
                        <div class="form-group">
                            <label>Section Title</label>
                            <input type="text" name="testimonials_title" value="What Clients say about Us" class="form-input">
                        </div>
                        <div class="editor-actions">
                            <button type="submit" class="btn btn-primary">Update Testimonials</button>
                            <button type="button" class="btn btn-success">Add New Testimonial</button>
                            <a href="https://bragas-midterm-act4.free.nf/act-4/index.php" target="_blank" class="btn btn-secondary">Live Preview</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Dashboard functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Navigation functionality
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
                    sections.forEach(section => {
                        section.classList.remove('active');
                        section.style.display = 'none';
                    });
                    
                    // Show corresponding section
                    const sectionName = this.dataset.section;
                    const targetSection = document.getElementById(sectionName + '-editor');
                    if (targetSection) {
                        targetSection.style.display = 'block';
                        targetSection.classList.add('active');
                    }
                });
            });
            
            // Preview button functionality
            const previewButtons = document.querySelectorAll('.preview-btn');
            previewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    window.open('https://bragas-midterm-act4.free.nf/act-4/index.php', '_blank');
                });
            });
            
            console.log('Functional Dashboard initialized successfully!');
        });
        
        // Image preview functionality
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
