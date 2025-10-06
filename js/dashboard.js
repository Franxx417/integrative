// Dashboard JavaScript Functionality
class WebsiteDashboard {
    constructor() {
        this.currentSection = 'hero';
        this.originalHTML = '';
        this.init();
    }

    init() {
        this.loadOriginalHTML();
        this.setupNavigation();
        this.setupFileUploads();
        this.setupUpdateButtons();
        this.loadCurrentData();
    }

    // Load the original HTML content
    async loadOriginalHTML() {
        try {
            const response = await fetch('index.html');
            this.originalHTML = await response.text();
        } catch (error) {
            console.error('Error loading original HTML:', error);
        }
    }

    // Setup sidebar navigation
    setupNavigation() {
        const navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const section = item.dataset.section;
                this.switchSection(section);
            });
        });
    }

    // Switch between different sections
    switchSection(section) {
        // Update navigation
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-section="${section}"]`).classList.add('active');

        // Update content
        document.querySelectorAll('.section-editor').forEach(editor => {
            editor.classList.remove('active');
        });
        document.getElementById(`${section}-editor`).classList.add('active');

        this.currentSection = section;
    }

    // Setup file upload functionality
    setupFileUploads() {
        // Hero image upload
        const heroUpload = document.getElementById('hero-image-upload');
        const heroPlaceholder = document.getElementById('hero-upload-placeholder');
        const heroPreview = document.getElementById('hero-preview');

        if (heroPlaceholder && heroUpload) {
            heroPlaceholder.addEventListener('click', () => {
                heroUpload.click();
            });

            heroUpload.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        heroPreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // About image upload
        const aboutUpload = document.getElementById('about-image-upload');
        const aboutPlaceholder = document.getElementById('about-upload-placeholder');
        const aboutPreview = document.getElementById('about-preview');

        if (aboutPlaceholder && aboutUpload) {
            aboutPlaceholder.addEventListener('click', () => {
                aboutUpload.click();
            });

            aboutUpload.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        aboutPreview.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    // Setup update buttons
    setupUpdateButtons() {
        // Hero section update
        const updateHeroBtn = document.getElementById('update-hero');
        if (updateHeroBtn) {
            updateHeroBtn.addEventListener('click', () => {
                this.updateHeroSection();
            });
        }

        // Stats section update
        const updateStatsBtn = document.getElementById('update-stats');
        if (updateStatsBtn) {
            updateStatsBtn.addEventListener('click', () => {
                this.updateStatsSection();
            });
        }

        // About section update
        const updateAboutBtn = document.getElementById('update-about');
        if (updateAboutBtn) {
            updateAboutBtn.addEventListener('click', () => {
                this.updateAboutSection();
            });
        }

        // How it works section update
        const updateHowBtn = document.getElementById('update-how');
        if (updateHowBtn) {
            updateHowBtn.addEventListener('click', () => {
                this.updateHowSection();
            });
        }

        // Doctors section update
        const updateDoctorsBtn = document.getElementById('update-doctors');
        if (updateDoctorsBtn) {
            updateDoctorsBtn.addEventListener('click', () => {
                this.updateDoctorsSection();
            });
        }

        // Testimonials section update
        const updateTestimonialsBtn = document.getElementById('update-testimonials');
        if (updateTestimonialsBtn) {
            updateTestimonialsBtn.addEventListener('click', () => {
                this.updateTestimonialsSection();
            });
        }

        // Preview changes button
        const previewBtn = document.getElementById('preview-changes');
        if (previewBtn) {
            previewBtn.addEventListener('click', () => {
                this.previewChanges();
            });
        }
    }

    // Load current data from the HTML file
    loadCurrentData() {
        // This would typically load data from the actual HTML file
        // For now, we'll use the default values already set in the HTML
        console.log('Current data loaded');
    }

    // Update Hero Section
    async updateHeroSection() {
        const button = document.getElementById('update-hero');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const heroData = {
            title: document.getElementById('hero-title').value,
            subtitle: document.getElementById('hero-subtitle').value,
            buttonText: document.getElementById('hero-button-text').value,
            image: document.getElementById('hero-preview').src
        };

        try {
            await this.updateHTMLFile('hero', heroData);
            this.showMessage('Hero section updated successfully!', 'success');
        } catch (error) {
            this.showMessage('Error updating hero section: ' + error.message, 'error');
        } finally {
            button.textContent = originalText;
            button.disabled = false;
        }
    }

    // Update Stats Section
    async updateStatsSection() {
        const button = document.getElementById('update-stats');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const statsData = {
            title: document.getElementById('stats-title').value,
            subtitle: document.getElementById('stats-subtitle').value,
            stats: [
                {
                    value: document.getElementById('stat1-value').value,
                    label: document.getElementById('stat1-label').value
                },
                {
                    value: document.getElementById('stat2-value').value,
                    label: document.getElementById('stat2-label').value
                },
                {
                    value: document.getElementById('stat3-value').value,
                    label: document.getElementById('stat3-label').value
                },
                {
                    value: document.getElementById('stat4-value').value,
                    label: document.getElementById('stat4-label').value
                }
            ]
        };

        try {
            await this.updateHTMLFile('stats', statsData);
            this.showMessage('Stats section updated successfully!', 'success');
        } catch (error) {
            this.showMessage('Error updating stats section: ' + error.message, 'error');
        } finally {
            button.textContent = originalText;
            button.disabled = false;
        }
    }

    // Update About Section
    updateAboutSection() {
        const button = document.getElementById('update-about');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const aboutData = {
            title: document.getElementById('about-title').value,
            description1: document.getElementById('about-description1').value,
            description2: document.getElementById('about-description2').value,
            image: document.getElementById('about-preview').src
        };

        setTimeout(() => {
            this.updateHTMLFile('about', aboutData);
            this.showMessage('About section updated successfully!', 'success');
            button.textContent = originalText;
            button.disabled = false;
        }, 1500);
    }

    // Update How it Works Section
    updateHowSection() {
        const button = document.getElementById('update-how');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const howData = {
            title: document.getElementById('how-title').value,
            steps: [
                {
                    title: document.getElementById('step1-title').value,
                    description: document.getElementById('step1-desc').value
                },
                {
                    title: document.getElementById('step2-title').value,
                    description: document.getElementById('step2-desc').value
                },
                {
                    title: document.getElementById('step3-title').value,
                    description: document.getElementById('step3-desc').value
                },
                {
                    title: document.getElementById('step4-title').value,
                    description: document.getElementById('step4-desc').value
                }
            ]
        };

        setTimeout(() => {
            this.updateHTMLFile('how', howData);
            this.showMessage('How it Works section updated successfully!', 'success');
            button.textContent = originalText;
            button.disabled = false;
        }, 1500);
    }

    // Update Doctors Section
    updateDoctorsSection() {
        const button = document.getElementById('update-doctors');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const doctorsData = {
            title: document.getElementById('doctors-title').value,
            subtitle: document.getElementById('doctors-subtitle').value
        };

        setTimeout(() => {
            this.updateHTMLFile('doctors', doctorsData);
            this.showMessage('Doctors section updated successfully!', 'success');
            button.textContent = originalText;
            button.disabled = false;
        }, 1500);
    }

    // Update Testimonials Section
    updateTestimonialsSection() {
        const button = document.getElementById('update-testimonials');
        const originalText = button.textContent;
        
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        const testimonialsData = {
            title: document.getElementById('testimonials-title').value
        };

        setTimeout(() => {
            this.updateHTMLFile('testimonials', testimonialsData);
            this.showMessage('Testimonials section updated successfully!', 'success');
            button.textContent = originalText;
            button.disabled = false;
        }, 1500);
    }

    // Update HTML file
    async updateHTMLFile(section, data) {
        try {
            // In Laravel, this would be handled by form submission or AJAX to Laravel routes
            console.log(`Updating ${section} section:`, data);
            
            // Store the updated data in localStorage as backup
            const updatedSections = JSON.parse(localStorage.getItem('updatedSections') || '{}');
            updatedSections[section] = data;
            localStorage.setItem('updatedSections', JSON.stringify(updatedSections));

            return { success: true };
        } catch (error) {
            console.error(`Error updating ${section} section:`, error);
            throw error;
        }
    }

    // Preview changes
    previewChanges() {
        // Open the main website in a new tab
        window.open('/', '_blank');
    }

    // Show success/error messages
    showMessage(text, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.message');
        existingMessages.forEach(msg => msg.remove());

        // Create new message
        const message = document.createElement('div');
        message.className = `message ${type}`;
        message.textContent = text;

        // Insert at the top of the current editor
        const activeEditor = document.querySelector('.section-editor.active .editor-content');
        if (activeEditor) {
            activeEditor.insertBefore(message, activeEditor.firstChild);
        }

        // Auto-remove after 3 seconds
        setTimeout(() => {
            message.remove();
        }, 3000);
    }

    // Export current configuration
    exportConfig() {
        const config = {
            hero: {
                title: document.getElementById('hero-title')?.value || '',
                subtitle: document.getElementById('hero-subtitle')?.value || '',
                buttonText: document.getElementById('hero-button-text')?.value || ''
            },
            stats: {
                title: document.getElementById('stats-title')?.value || '',
                subtitle: document.getElementById('stats-subtitle')?.value || '',
                stats: [
                    {
                        value: document.getElementById('stat1-value')?.value || '',
                        label: document.getElementById('stat1-label')?.value || ''
                    },
                    {
                        value: document.getElementById('stat2-value')?.value || '',
                        label: document.getElementById('stat2-label')?.value || ''
                    },
                    {
                        value: document.getElementById('stat3-value')?.value || '',
                        label: document.getElementById('stat3-label')?.value || ''
                    },
                    {
                        value: document.getElementById('stat4-value')?.value || '',
                        label: document.getElementById('stat4-label')?.value || ''
                    }
                ]
            }
            // Add other sections as needed
        };

        const dataStr = JSON.stringify(config, null, 2);
        const dataBlob = new Blob([dataStr], { type: 'application/json' });
        const url = URL.createObjectURL(dataBlob);
        
        const link = document.createElement('a');
        link.href = url;
        link.download = 'website-config.json';
        link.click();
        
        URL.revokeObjectURL(url);
    }

    // Import configuration
    importConfig(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const config = JSON.parse(e.target.result);
                this.loadConfigData(config);
                this.showMessage('Configuration imported successfully!', 'success');
            } catch (error) {
                this.showMessage('Error importing configuration file.', 'error');
            }
        };
        reader.readAsText(file);
    }

    // Load configuration data into form fields
    loadConfigData(config) {
        if (config.hero) {
            const heroTitle = document.getElementById('hero-title');
            const heroSubtitle = document.getElementById('hero-subtitle');
            const heroButtonText = document.getElementById('hero-button-text');
            
            if (heroTitle) heroTitle.value = config.hero.title || '';
            if (heroSubtitle) heroSubtitle.value = config.hero.subtitle || '';
            if (heroButtonText) heroButtonText.value = config.hero.buttonText || '';
        }

        if (config.stats) {
            const statsTitle = document.getElementById('stats-title');
            const statsSubtitle = document.getElementById('stats-subtitle');
            
            if (statsTitle) statsTitle.value = config.stats.title || '';
            if (statsSubtitle) statsSubtitle.value = config.stats.subtitle || '';
            
            if (config.stats.stats) {
                config.stats.stats.forEach((stat, index) => {
                    const valueField = document.getElementById(`stat${index + 1}-value`);
                    const labelField = document.getElementById(`stat${index + 1}-label`);
                    if (valueField) valueField.value = stat.value || '';
                    if (labelField) labelField.value = stat.label || '';
                });
            }
        }

        // Load other sections as needed
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const dashboard = new WebsiteDashboard();
    
    // Make dashboard globally available for debugging
    window.dashboard = dashboard;
});

// Utility functions
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function validateImageFile(file) {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    const maxSize = 5 * 1024 * 1024; // 5MB

    if (!allowedTypes.includes(file.type)) {
        return { valid: false, error: 'Please select a valid image file (JPEG, PNG, GIF, or WebP).' };
    }

    if (file.size > maxSize) {
        return { valid: false, error: 'File size must be less than 5MB.' };
    }

    return { valid: true };
}
