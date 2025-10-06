$(function() {
  // Newsletter subscription handling
  $('.nl-btn').on('click', function(e) {
    e.preventDefault();
    
    // Add subscription form dynamically
    if (!$('.nl-form').length) {
      const $form = $(`
        <form class="nl-form">
          <input type="email" placeholder="Enter your email" required>
          <button type="submit" class="btn btn-primary">Subscribe</button>
        </form>
      `);
      
      $(this).replaceWith($form);
      
      // Handle form submission
      $form.on('submit', function(e) {
        e.preventDefault();
        const email = $(this).find('input[type="email"]').val();
        
        // Here you would typically send this to your server
        // For demo, we'll just show a success message
        $(this).replaceWith(`
          <div class="nl-success">
            <p>Thank you for subscribing!</p>
            <p>We'll keep you updated with the latest news.</p>
          </div>
        `);
      });
    }
  });

  // Footer social media links animation
  $('.social').hover(
    function() {
      $(this).addClass('social-hover');
    },
    function() {
      $(this).removeClass('social-hover');
    }
  );

  // Footer category link hover effects
  $('.footer-list a').hover(
    function() {
      $(this).addClass('link-hover');
    },
    function() {
      $(this).removeClass('link-hover');
    }
  );

  // Smooth scroll for footer links
  $('.footer-list a').on('click', function(e) {
    const href = $(this).attr('href');
    if (href.startsWith('#')) {
      e.preventDefault();
      const target = $(href);
      if (target.length) {
        $('html, body').animate({
          scrollTop: target.offset().top - 100
        }, 800);
      }
    }
  });
});
