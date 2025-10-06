<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Dashboard - E-Consultation Editor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        /* Fallback styles in case external CSS doesn't load */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f8f9fa; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px 0; }
        .sidebar-header h1 { padding: 0 20px; margin-bottom: 30px; font-size: 24px; }
        .nav-menu { list-style: none; }
        .nav-item { margin-bottom: 5px; }
        .nav-item a { display: block; padding: 12px 20px; color: #bdc3c7; text-decoration: none; transition: all 0.3s; cursor: pointer; }
        .nav-item.active a, .nav-item a:hover { background: #34495e; color: white; }
        .main-content { flex: 1; padding: 30px; }
        .section-editor { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .section-editor:not(.active) { display: none; }
        .section-editor.active { display: block; }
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
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .editor-actions { display: flex; gap: 15px; }
        .file-upload-area { border: 2px dashed #ddd; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; }
        .file-upload-area:hover { border-color: #3498db; background: #f8f9ff; }
        .upload-placeholder { position: relative; display: inline-block; }
        .upload-placeholder img { max-width: 200px; border-radius: 8px; }
        .upload-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); color: white; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; border-radius: 8px; }
        .upload-placeholder:hover .upload-overlay { opacity: 1; }
        .success-message { background: #d4edda; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; display: none; }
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
            <div class="success-message" id="success-message"></div>

            <!-- Hero Section Editor -->
            <div class="section-editor active" id="hero-editor">
                <div class="editor-header">
                    <h2>Modify Hero/Banner Section</h2>
                </div>
                
                <div class="editor-content">
                    <form action="dashboard-simple.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="update_hero">
                        
                        <div class="editor-row">
                            <div class="editor-col">
                                <h3>Upload Banner Image</h3>
                                <div class="file-upload-area" onclick="document.getElementById('hero-image-upload').click()">
                                    <input type="file" id="hero-image-upload" name="hero_image" accept="image/*" style="display: none;" onchange="previewImage(this, 'hero-preview')">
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
                            <button type="button" class="btn btn-secondary" onclick="window.open('https://bragas-midterm-act4.free.nf/act-4/index.php', '_blank')">Preview Changes</button>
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
                    <form action="dashboard-simple.php" method="POST">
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
                    <form action="dashboard-simple.php" method="POST" enctype="multipart/form-data">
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
                                    <input type="file" id="about-image-upload" name="about_image" accept="image/*" style="display: none;" onchange="previewImage(this, 'about-preview')">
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
                    <form action="dashboard-simple.php" method="POST">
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
                    <form action="dashboard-simple.php" method="POST">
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
                    <form action="dashboard-simple.php" method="POST">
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

    <script src="js/dashboard-js.js"></script>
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
            
            console.log('Dashboard initialized successfully!');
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
        
        // Handle form submissions
        <?php
        if ($_POST) {
            $action = $_POST['action'] ?? '';
            $message = '';
            
            // Handle file uploads
            if (isset($_FILES)) {
                foreach ($_FILES as $key => $file) {
                    if ($file['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/images/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }
                        
                        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                        $filename = uniqid($key . '_') . '.' . $extension;
                        $upload_path = $upload_dir . $filename;
                        
                        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                            $message = ucfirst(str_replace('_', ' ', $action)) . ' completed successfully! Image uploaded.';
                        }
                    }
                }
            }
            
            if (!$message) {
                $message = ucfirst(str_replace('_', ' ', $action)) . ' completed successfully!';
            }
            
            echo "
            document.addEventListener('DOMContentLoaded', function() {
                const successMsg = document.getElementById('success-message');
                successMsg.textContent = '" . addslashes($message) . "';
                successMsg.style.display = 'block';
                setTimeout(() => {
                    successMsg.style.display = 'none';
                }, 5000);
            });
            ";
        }
        ?>
    </script>
</body>
</html>
