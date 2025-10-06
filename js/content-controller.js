// Content Controller for Static Website
class ContentController {
    constructor() {
        this.config = this.loadConfig();
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.applyConfig());
        } else {
            this.applyConfig();
        }

        // Listen for messages from dashboard
        window.addEventListener('message', (event) => {
            if (event.data.type === 'UPDATE_CONTENT') {
                this.config = event.data.config;
                this.applyConfig();
                this.saveConfig();
            }
        });

        // Check for URL parameters (for preview mode)
        this.checkUrlConfig();

        // Notify dashboard that we're ready
        if (window.opener) {
            window.opener.postMessage({ type: 'CONTENT_READY' }, '*');
        }
    }

    // Load configuration from localStorage or URL
    loadConfig() {
        // First check URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const urlConfig = urlParams.get('config');
        if (urlConfig) {
            try {
                return JSON.parse(decodeURIComponent(urlConfig));
            } catch (e) {
                console.error('Invalid URL config:', e);
            }
        }

        // Then check localStorage
        const saved = localStorage.getItem('websiteConfig');
        if (saved) {
            try {
                return JSON.parse(saved);
            } catch (e) {
                console.error('Invalid saved config:', e);
            }
        }

        return null;
    }

    // Save configuration to localStorage
    saveConfig() {
        if (this.config) {
            localStorage.setItem('websiteConfig', JSON.stringify(this.config));
        }
    }

    // Check for URL configuration
    checkUrlConfig() {
        const urlParams = new URLSearchParams(window.location.search);
        const urlConfig = urlParams.get('config');
        if (urlConfig) {
            try {
                this.config = JSON.parse(decodeURIComponent(urlConfig));
                this.applyConfig();
            } catch (e) {
                console.error('Invalid URL config:', e);
            }
        }
    }

    // Apply configuration to the website
    applyConfig() {
        if (!this.config) return;
        
        console.log('Applying configuration to website:', this.config);

        this.updateHeroSection();
        this.updateStatsSection();
        this.updateAboutSection();
        this.updateHowSection();
        this.updateDoctorsSection();
        this.updateTestimonialsSection();
        
        // Trigger a custom event to notify that content has been updated
        window.dispatchEvent(new CustomEvent('contentUpdated', { detail: this.config }));
    }

    // Update Hero Section
    updateHeroSection() {
        if (!this.config.hero) return;

        const hero = this.config.hero;

        // Update title
        const titleElement = document.querySelector('#banner h1');
        if (titleElement && hero.title) {
            // Split title to maintain the accent spans
            const words = hero.title.split(' ');
            if (words.length >= 3) {
                titleElement.innerHTML = `
                    ${words.slice(0, -2).join(' ')} <span class="accent">${words[words.length - 2]}</span> <br />
                    <span class="accent">${words[words.length - 1]}</span>
                `;
            } else {
                titleElement.innerHTML = `<span class="accent">${hero.title}</span>`;
            }
        }

        // Update subtitle
        const subtitleElement = document.querySelector('#banner .subtitle');
        if (subtitleElement && hero.subtitle) {
            subtitleElement.textContent = hero.subtitle;
        }

        // Update button text
        const buttonElement = document.querySelector('#banner .btn-primary');
        if (buttonElement && hero.buttonText) {
            buttonElement.textContent = hero.buttonText;
        }

        // Update hero image
        const imageElement = document.querySelector('#banner .hero-img');
        if (imageElement && hero.image) {
            imageElement.src = hero.image;
            imageElement.onerror = function() {
                this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjQwMCIgaGVpZ2h0PSIzMDAiIGZpbGw9IiNmNWY3ZmIiLz48dGV4dCB4PSIyMDAiIHk9IjE1MCIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE4IiBmaWxsPSIjNjk3NTg2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iMC4zZW0iPkhlcm8gSW1hZ2U8L3RleHQ+PC9zdmc+';
            };
        }
    }

    // Update Stats Section
    updateStatsSection() {
        if (!this.config.stats) return;

        const stats = this.config.stats;

        // Update title
        const titleElement = document.querySelector('#stats h2');
        if (titleElement && stats.title) {
            titleElement.innerHTML = stats.title.replace(/\n/g, '<br/>');
        }

        // Update subtitle
        const subtitleElement = document.querySelector('#stats .subtitle');
        if (subtitleElement && stats.subtitle) {
            subtitleElement.textContent = stats.subtitle;
        }

        // Update individual stats
        if (stats.stats && Array.isArray(stats.stats)) {
            const statElements = document.querySelectorAll('#stats .stat');
            stats.stats.forEach((stat, index) => {
                if (statElements[index]) {
                    const valueElement = statElements[index].querySelector('.value');
                    const labelElement = statElements[index].querySelector('.label');
                    
                    if (valueElement && stat.value) {
                        valueElement.textContent = stat.value;
                    }
                    if (labelElement && stat.label) {
                        labelElement.textContent = stat.label;
                    }
                }
            });
        }
    }

    // Update About Section
    updateAboutSection() {
        if (!this.config.about) return;

        const about = this.config.about;

        // Update title
        const titleElement = document.querySelector('#about h2');
        if (titleElement && about.title) {
            titleElement.textContent = about.title;
        }

        // Update paragraphs
        const paragraphs = document.querySelectorAll('#about .about-copy p');
        if (paragraphs.length >= 2) {
            if (about.description1) {
                paragraphs[0].textContent = about.description1;
            }
            if (about.description2) {
                paragraphs[1].textContent = about.description2;
            }
        }

        // Update about image
        const imageElement = document.querySelector('#about .about-img');
        if (imageElement && about.image) {
            imageElement.src = about.image;
            imageElement.onerror = function() {
                this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjQwMCIgaGVpZ2h0PSIzMDAiIGZpbGw9IiNmNWY3ZmIiLz48dGV4dCB4PSIyMDAiIHk9IjE1MCIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE4IiBmaWxsPSIjNjk3NTg2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iMC4zZW0iPkFib3V0IEltYWdlPC90ZXh0Pjwvc3ZnPg==';
            };
        }
    }

    // Update How Section
    updateHowSection() {
        if (!this.config.how) return;

        const how = this.config.how;

        // Update title
        const titleElement = document.querySelector('#how h2');
        if (titleElement && how.title) {
            titleElement.textContent = how.title;
        }

        // Update steps
        if (how.steps && Array.isArray(how.steps)) {
            const stepElements = document.querySelectorAll('#how .step-card');
            how.steps.forEach((step, index) => {
                if (stepElements[index]) {
                    const titleElement = stepElements[index].querySelector('h4');
                    const descElement = stepElements[index].querySelector('p');
                    
                    if (titleElement && step.title) {
                        titleElement.innerHTML = step.title.replace(' ', '<br/>');
                    }
                    if (descElement && step.description) {
                        descElement.textContent = step.description;
                    }
                }
            });
        }
    }

    // Update Doctors Section
    updateDoctorsSection() {
        if (!this.config.doctors) return;

        const doctors = this.config.doctors;

        // Update title
        const titleElement = document.querySelector('#doctors h2');
        if (titleElement && doctors.title) {
            titleElement.textContent = doctors.title;
        }

        // Update subtitle
        const subtitleElement = document.querySelector('#doctors .subtitle');
        if (subtitleElement && doctors.subtitle) {
            subtitleElement.textContent = doctors.subtitle;
        }

        // Update doctors grid with dynamic content
        if (doctors.doctors && Array.isArray(doctors.doctors)) {
            const doctorsGrid = document.querySelector('#doctors .doctors-grid');
            if (doctorsGrid) {
                // Clear existing content
                doctorsGrid.innerHTML = '';
                
                // Create doctor cards dynamically
                doctors.doctors.forEach((doctor, index) => {
                    const doctorCard = document.createElement('article');
                    doctorCard.className = 'doctor-card';
                    
                    // Generate stars based on rating
                    const stars = '★'.repeat(Math.min(Math.max(doctor.rating || 5, 1), 5));
                    
                    doctorCard.innerHTML = `
                        <img class="doctor-img" src="${doctor.image || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgdmlld0JveD0iMCAwIDEyOCAxMjgiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjEyOCIgaGVpZ2h0PSIxMjgiIHJ4PSIxMiIgZmlsbD0iI2Y1ZjdmYiIvPjxjaXJjbGUgY3g9IjY0IiBjeT0iNDgiIHI9IjI2IiBmaWxsPSIjYjljN2Q2Ii8+PHJlY3QgeD0iMjQiIHk9IjgwIiB3aWR0aD0iODAiIGhlaWdodD0iMzIiIHJ4PSIxNiIgZmlsbD0iI2I5YzdkNiIvPjwvc3ZnPg=='}" alt="${doctor.name || 'Doctor'}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgdmlld0JveD0iMCAwIDEyOCAxMjgiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjEyOCIgaGVpZ2h0PSIxMjgiIHJ4PSIxMiIgZmlsbD0iI2Y1ZjdmYiIvPjxjaXJjbGUgY3g9IjY0IiBjeT0iNDgiIHI9IjI2IiBmaWxsPSIjYjljN2Q2Ii8+PHJlY3QgeD0iMjQiIHk9IjgwIiB3aWR0aD0iODAiIGhlaWdodD0iMzIiIHJ4PSIxNiIgZmlsbD0iI2I5YzdkNiIvPjwvc3ZnPg=='">
                        <div class="doctor-info">
                            <h4>${doctor.name || 'Doctor Name'}</h4>
                            <p class="specialty">(${doctor.specialty || 'Specialist'})</p>
                            <div class="stars">${stars}</div>
                            <p class="desc">${doctor.description || 'Professional medical practitioner.'}</p>
                        </div>
                        <div class="doctor-actions">
                            <button class="btn btn-primary">Book Now</button>
                            <button class="btn btn-ghost">View Details</button>
                        </div>
                    `;
                    
                    doctorsGrid.appendChild(doctorCard);
                });
                
                // Re-bind doctor card buttons
                this.bindDoctorButtons();
            }
        }
    }

    // Update Testimonials Section
    updateTestimonialsSection() {
        if (!this.config.testimonials) return;

        const testimonials = this.config.testimonials;

        // Update title
        const titleElement = document.querySelector('#testimonials h2');
        if (titleElement && testimonials.title) {
            titleElement.innerHTML = testimonials.title.replace(' about', '<br/>about');
        }

        // Update testimonials grid with dynamic content
        if (testimonials.testimonials && Array.isArray(testimonials.testimonials)) {
            const testimonialsGrid = document.querySelector('#testimonials .t-grid');
            if (testimonialsGrid) {
                // Clear existing content
                testimonialsGrid.innerHTML = '';
                
                // Create testimonial cards dynamically
                testimonials.testimonials.forEach((testimonial, index) => {
                    const testimonialCard = document.createElement('article');
                    testimonialCard.className = 't-card';
                    
                    // Generate stars based on rating
                    const stars = '★'.repeat(Math.min(Math.max(testimonial.rating || 5, 1), 5));
                    
                    testimonialCard.innerHTML = `
                        <h3 class="t-title">${testimonial.title || 'Great Experience'}</h3>
                        <p class="t-body">${testimonial.body || 'Excellent service and professional care.'}</p>
                        <div class="t-footer">
                            <div class="t-stars">${stars}</div>
                            <p class="t-author">${testimonial.author || 'Anonymous'}</p>
                        </div>
                    `;
                    
                    testimonialsGrid.appendChild(testimonialCard);
                });
            }
        }
    }

    // Bind doctor card buttons
    bindDoctorButtons() {
        // Wire doctor card buttons
        document.querySelectorAll('#doctors .doctor-actions .btn-primary').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.smoothScrollTo('#how');
            });
        });
        document.querySelectorAll('#doctors .doctor-actions .btn-ghost').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Doctor details coming soon.');
            });
        });
        
        // Handle image loading errors for doctor images
        document.querySelectorAll('#doctors .doctor-img').forEach(img => {
            // Image error handling is already included in the onerror attribute
        });
    }

    // Smooth scroll helper
    smoothScrollTo(selector) {
        const element = document.querySelector(selector);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Update specific section
    updateSection(sectionName, data) {
        if (!this.config) this.config = {};
        this.config[sectionName] = data;
        
        switch (sectionName) {
            case 'hero':
                this.updateHeroSection();
                break;
            case 'stats':
                this.updateStatsSection();
                break;
            case 'about':
                this.updateAboutSection();
                break;
            case 'how':
                this.updateHowSection();
                break;
            case 'doctors':
                this.updateDoctorsSection();
                break;
            case 'testimonials':
                this.updateTestimonialsSection();
                break;
        }
        
        this.saveConfig();
    }

    // Get current configuration
    getConfig() {
        return this.config;
    }

    // Reset to original content
    resetToOriginal() {
        localStorage.removeItem('websiteConfig');
        this.config = null;
        location.reload();
    }
}

// Initialize content controller
const contentController = new ContentController();

// Make it globally available for debugging
window.contentController = contentController;
