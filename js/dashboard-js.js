// Pure JavaScript Dashboard for Laravel Website Control
class LaravelWebsiteDashboard {
    constructor() {
        this.currentSection = 'hero';
        this.websiteWindow = null;
        this.contentConfig = this.loadConfig();
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupFileUploads();
        this.setupUpdateButtons();
        this.loadCurrentData();
        this.setupAutoSave();
    }

    // Load configuration from localStorage
    loadConfig() {
        const defaultConfig = {
            hero: {
                title: "Our Best Doctors Online",
                subtitle: "Lorem ipsum dolor sit amet, consectetur adipiscing elit.",
                buttonText: "Schedule Appointment",
                image: "images/image 1.png"
            },
            stats: {
                title: "Our Stats show that we've Happy Patients",
                subtitle: "And excellence partiality estimating terminated day everything.",
                stats: [
                    { value: "25,356", label: "Patients Served" },
                    { value: "6,050", label: "Consultations this week" },
                    { value: "21", label: "Locations" },
                    { value: "95%", label: "Success Rate" }
                ]
            },
            about: {
                title: "We are committed to providing world-class healthcare services.",
                description1: "We provide innovative online consultation services.",
                description2: "With years of experience in telemedicine, we have helped thousands.",
                image: "images/mask group.png"
            },
            how: {
                title: "We have been providing great health solutions service.",
                steps: [
                    { title: "Create Account", description: "Latter person am secure of estate genius at." },
                    { title: "Search Doctor", description: "Latter person am secure of estate genius at." },
                    { title: "Schedule Appointment", description: "Latter person am secure of estate genius at." },
                    { title: "Start Consultation", description: "Latter person am secure of estate genius at." }
                ]
            },
            doctors: {
                title: "Our Best Doctors",
                subtitle: "Beyond genius rarely enough passed is up.",
                doctors: []
            },
            testimonials: {
                title: "What Clients say about Us",
                testimonials: []
            }
        };

        const saved = localStorage.getItem('websiteConfig');
        return saved ? { ...defaultConfig, ...JSON.parse(saved) } : defaultConfig;
    }

    // Save configuration to localStorage
    saveConfig() {
        localStorage.setItem('websiteConfig', JSON.stringify(this.contentConfig));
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
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
        });
        document.querySelector(`[data-section="${section}"]`).classList.add('active');

        document.querySelectorAll('.section-editor').forEach(editor => {
            editor.classList.remove('active');
        });
        document.getElementById(`${section}-editor`).classList.add('active');

        this.currentSection = section;
    }

    // Setup file upload functionality
    setupFileUploads() {
        this.setupImageUpload('hero', 'hero-image-upload', 'hero-upload-placeholder', 'hero-preview');
        this.setupImageUpload('about', 'about-image-upload', 'about-upload-placeholder', 'about-preview');
    }

    setupImageUpload(section, uploadId, placeholderId, previewId) {
        const upload = document.getElementById(uploadId);
        const placeholder = document.getElementById(placeholderId);
        const preview = document.getElementById(previewId);

        if (!upload || !placeholder || !preview) return;

        placeholder.addEventListener('click', () => {
            upload.click();
        });

        upload.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                if (!file.type.startsWith('image/')) {
                    this.showMessage('Please select a valid image file.', 'error');
                    return;
                }
                
                if (file.size > 5 * 1024 * 1024) {
                    this.showMessage('Image size should be less than 5MB.', 'error');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    const dataUrl = e.target.result;
                    preview.src = dataUrl;
                    this.contentConfig[section].image = dataUrl;
                    this.saveConfig();
                    this.showMessage(`${section.charAt(0).toUpperCase() + section.slice(1)} image updated!`, 'success');
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Setup update buttons
    setupUpdateButtons() {
        const buttons = [
            { id: 'update-hero', fn: () => this.updateHeroSection() },
            { id: 'update-stats', fn: () => this.updateStatsSection() },
            { id: 'update-about', fn: () => this.updateAboutSection() },
            { id: 'update-how', fn: () => this.updateHowSection() },
            { id: 'update-doctors', fn: () => this.updateDoctorsSection() },
            { id: 'update-testimonials', fn: () => this.updateTestimonialsSection() },
            { id: 'preview-changes', fn: () => this.previewChanges() },
            { id: 'live-preview', fn: () => this.openLivePreview() },
            { id: 'preview-site', fn: () => this.openLivePreview() }
        ];

        buttons.forEach(({ id, fn }) => {
            const btn = document.getElementById(id);
            if (btn) btn.addEventListener('click', fn);
        });
    }

    // Setup auto-save functionality
    setupAutoSave() {
        const inputs = document.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            ['input', 'change', 'blur'].forEach(event => {
                input.addEventListener(event, () => {
                    clearTimeout(this.autoSaveTimeout);
                    this.autoSaveTimeout = setTimeout(() => {
                        this.collectCurrentData();
                        this.saveConfig();
                    }, 500);
                });
            });
        });
    }

    // Load current data into form fields
    loadCurrentData() {
        // Hero section
        const heroTitle = document.getElementById('hero-title');
        const heroSubtitle = document.getElementById('hero-subtitle');
        const heroButtonText = document.getElementById('hero-button-text');
        const heroPreview = document.getElementById('hero-preview');

        if (heroTitle) heroTitle.value = this.contentConfig.hero.title;
        if (heroSubtitle) heroSubtitle.value = this.contentConfig.hero.subtitle;
        if (heroButtonText) heroButtonText.value = this.contentConfig.hero.buttonText;
        if (heroPreview) heroPreview.src = this.contentConfig.hero.image;

        // Stats section
        const statsTitle = document.getElementById('stats-title');
        const statsSubtitle = document.getElementById('stats-subtitle');
        
        if (statsTitle) statsTitle.value = this.contentConfig.stats.title;
        if (statsSubtitle) statsSubtitle.value = this.contentConfig.stats.subtitle;
        
        this.contentConfig.stats.stats.forEach((stat, index) => {
            const valueField = document.getElementById(`stat${index + 1}-value`);
            const labelField = document.getElementById(`stat${index + 1}-label`);
            if (valueField) valueField.value = stat.value;
            if (labelField) labelField.value = stat.label;
        });

        // About section
        const aboutTitle = document.getElementById('about-title');
        const aboutDescription1 = document.getElementById('about-description1');
        const aboutDescription2 = document.getElementById('about-description2');
        const aboutPreview = document.getElementById('about-preview');

        if (aboutTitle) aboutTitle.value = this.contentConfig.about.title;
        if (aboutDescription1) aboutDescription1.value = this.contentConfig.about.description1;
        if (aboutDescription2) aboutDescription2.value = this.contentConfig.about.description2;
        if (aboutPreview) aboutPreview.src = this.contentConfig.about.image;

        // How section
        const howTitle = document.getElementById('how-title');
        if (howTitle) howTitle.value = this.contentConfig.how.title;
        
        this.contentConfig.how.steps.forEach((step, index) => {
            const titleField = document.getElementById(`step${index + 1}-title`);
            const descField = document.getElementById(`step${index + 1}-desc`);
            if (titleField) titleField.value = step.title;
            if (descField) descField.value = step.description;
        });

        // Doctors and Testimonials sections
        const doctorsTitle = document.getElementById('doctors-title');
        const doctorsSubtitle = document.getElementById('doctors-subtitle');
        const testimonialsTitle = document.getElementById('testimonials-title');

        if (doctorsTitle) doctorsTitle.value = this.contentConfig.doctors.title;
        if (doctorsSubtitle) doctorsSubtitle.value = this.contentConfig.doctors.subtitle;
        if (testimonialsTitle) testimonialsTitle.value = this.contentConfig.testimonials.title;
    }

    // Collect current data from form fields
    collectCurrentData() {
        // Hero section
        const heroTitle = document.getElementById('hero-title');
        const heroSubtitle = document.getElementById('hero-subtitle');
        const heroButtonText = document.getElementById('hero-button-text');
        const heroPreview = document.getElementById('hero-preview');

        if (heroTitle) this.contentConfig.hero.title = heroTitle.value;
        if (heroSubtitle) this.contentConfig.hero.subtitle = heroSubtitle.value;
        if (heroButtonText) this.contentConfig.hero.buttonText = heroButtonText.value;
        if (heroPreview) this.contentConfig.hero.image = heroPreview.src;

        // Stats section
        const statsTitle = document.getElementById('stats-title');
        const statsSubtitle = document.getElementById('stats-subtitle');
        
        if (statsTitle) this.contentConfig.stats.title = statsTitle.value;
        if (statsSubtitle) this.contentConfig.stats.subtitle = statsSubtitle.value;
        
        this.contentConfig.stats.stats.forEach((stat, index) => {
            const valueField = document.getElementById(`stat${index + 1}-value`);
            const labelField = document.getElementById(`stat${index + 1}-label`);
            if (valueField) stat.value = valueField.value;
            if (labelField) stat.label = labelField.value;
        });

        // About section
        const aboutTitle = document.getElementById('about-title');
        const aboutDescription1 = document.getElementById('about-description1');
        const aboutDescription2 = document.getElementById('about-description2');
        const aboutPreview = document.getElementById('about-preview');

        if (aboutTitle) this.contentConfig.about.title = aboutTitle.value;
        if (aboutDescription1) this.contentConfig.about.description1 = aboutDescription1.value;
        if (aboutDescription2) this.contentConfig.about.description2 = aboutDescription2.value;
        if (aboutPreview) this.contentConfig.about.image = aboutPreview.src;

        // How section
        const howTitle = document.getElementById('how-title');
        if (howTitle) this.contentConfig.how.title = howTitle.value;
        
        this.contentConfig.how.steps.forEach((step, index) => {
            const titleField = document.getElementById(`step${index + 1}-title`);
            const descField = document.getElementById(`step${index + 1}-desc`);
            if (titleField) step.title = titleField.value;
            if (descField) step.description = descField.value;
        });

        // Doctors and Testimonials sections
        const doctorsTitle = document.getElementById('doctors-title');
        const doctorsSubtitle = document.getElementById('doctors-subtitle');
        const testimonialsTitle = document.getElementById('testimonials-title');

        if (doctorsTitle) this.contentConfig.doctors.title = doctorsTitle.value;
        if (doctorsSubtitle) this.contentConfig.doctors.subtitle = doctorsSubtitle.value;
        if (testimonialsTitle) this.contentConfig.testimonials.title = testimonialsTitle.value;
    }

    // Update section methods
    async updateHeroSection() {
        await this.updateSection('update-hero', 'Hero section updated successfully!');
    }

    async updateStatsSection() {
        await this.updateSection('update-stats', 'Stats section updated successfully!');
    }

    async updateAboutSection() {
        await this.updateSection('update-about', 'About section updated successfully!');
    }

    async updateHowSection() {
        await this.updateSection('update-how', 'How it Works section updated successfully!');
    }

    async updateDoctorsSection() {
        await this.updateSection('update-doctors', 'Doctors section updated successfully!');
    }

    async updateTestimonialsSection() {
        await this.updateSection('update-testimonials', 'Testimonials section updated successfully!');
    }

    async updateSection(buttonId, successMessage) {
        const button = document.getElementById(buttonId);
        if (!button) return;

        const originalText = button.textContent;
        button.innerHTML = '<span class="loading"></span> Updating...';
        button.disabled = true;

        try {
            this.collectCurrentData();
            this.saveConfig();
            this.showMessage(successMessage, 'success');
        } catch (error) {
            this.showMessage('Error updating section: ' + error.message, 'error');
        } finally {
            button.textContent = originalText;
            button.disabled = false;
        }
    }

    // Preview changes
    previewChanges() {
        this.collectCurrentData();
        this.saveConfig();
        window.open('/', '_blank');
    }

    // Open live preview
    openLivePreview() {
        this.collectCurrentData();
        this.saveConfig();
        
        if (this.websiteWindow && !this.websiteWindow.closed) {
            this.websiteWindow.focus();
            this.websiteWindow.location.reload();
        } else {
            this.websiteWindow = window.open('/', 'livePreview', 'width=1200,height=800');
        }
    }

    // Show success/error messages
    showMessage(text, type) {
        const existingMessages = document.querySelectorAll('.message');
        existingMessages.forEach(msg => msg.remove());

        const message = document.createElement('div');
        message.className = `message ${type}`;
        message.textContent = text;

        const activeEditor = document.querySelector('.section-editor.active .editor-content');
        if (activeEditor) {
            activeEditor.insertBefore(message, activeEditor.firstChild);
        }

        setTimeout(() => {
            message.remove();
        }, 3000);
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const dashboard = new LaravelWebsiteDashboard();
    window.dashboard = dashboard;
});
