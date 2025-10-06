// Simple JS for mobile nav and year injection
const toggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('.main-nav');
const headerActions = document.querySelector('.header-actions');

if (toggle){
  toggle.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!open));
    nav.style.display = open ? 'none' : 'block';
    if (headerActions) headerActions.style.display = open ? 'none' : 'flex';
  });
}

const yearEl = document.getElementById('year');
if (yearEl){
  yearEl.textContent = new Date().getFullYear();
}

// Smooth scroll for internal anchors and CTAs
function smoothScrollTo(id){
  const el = document.querySelector(id);
  if (el){
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

document.addEventListener('click', (e) => {
  const a = e.target.closest('a');
  if (!a) return;
  const href = a.getAttribute('href') || '';
  if (href.startsWith('#') && href.length > 1){
    e.preventDefault();
    smoothScrollTo(href);
  }
});

// Wire primary banner buttons
document.querySelectorAll('.btn.btn-primary').forEach(btn => {
  if (btn.textContent.toLowerCase().includes('schedule')){
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      smoothScrollTo('#doctors');
    });
  }
});
document.querySelectorAll('.btn.btn-ghost').forEach(btn => {
  if (btn.textContent.toLowerCase().includes('learn')){
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      smoothScrollTo('#about');
    });
  }
});

// jQuery carousels
$(function(){
  // Doctors carousel with dots
  (function(){
    const $track = $('.doctors-grid');
    const $cards = () => $track.find('.doctor-card');
    const $dotsWrap = $('#doctor-dots');
    if ($track.length === 0) return;

    function perView(){
      const $first = $cards().first();
      if ($first.length === 0) return 1;
      const gap = parseInt($track.css('gap')) || 0;
      const cw = $track.parent()[0].clientWidth;
      const w = $first.outerWidth();
      return Math.max(1, Math.floor((cw + gap) / (w + gap)));
    }
    function pageCount(){
      const total = $cards().length;
      return Math.max(1, Math.ceil(total / perView()));
    }
    function step(){
      const $first = $cards().first();
      const gap = parseInt($track.css('gap')) || 0;
      const w = $first.length ? $first.outerWidth() : 0;
      return (w + gap) * perView();
    }
    function goTo(page){
      $track.stop().animate({ scrollLeft: page * step() }, 400);
    }
    function activeIndex(){
      const s = step();
      return s === 0 ? 0 : Math.round($track.scrollLeft() / s);
    }
    function buildDots(){
      if ($dotsWrap.length === 0) return;
      $dotsWrap.empty();
      const pages = pageCount();
      for (let i=0;i<pages;i++){
        const $d = $('<span/>').addClass('dot').toggleClass('active', i===0).on('click', ()=> goTo(i));
        $dotsWrap.append($d);
      }
    }
    function updateDots(){
      if ($dotsWrap.length === 0) return;
      const i = activeIndex();
      $dotsWrap.children('.dot').each(function(idx){
        $(this).toggleClass('active', idx===i);
      });
    }

    $track.on('scroll', updateDots);
    $(window).on('resize', function(){ buildDots(); updateDots(); });
    buildDots();
    updateDots();
  })();

  // Testimonials carousel with arrows
  (function(){
    const $track = $('.t-grid');
    const $prev = $('.testimonials .prev');
    const $next = $('.testimonials .next');
    if ($track.length === 0) return;

    function cardStep(){
      const $first = $track.find('.t-card').first();
      const gap = parseInt($track.css('gap')) || 0;
      const w = $first.length ? $first.outerWidth() : 0;
      return w + gap;
    }
    function go(delta){
      const s = cardStep();
      const target = Math.max(0, $track.scrollLeft() + delta * s);
      $track.stop().animate({ scrollLeft: target }, 400);
    }
    $prev.on('click', ()=> go(-1));
    $next.on('click', ()=> go(1));
    $(window).on('resize', ()=>{});
  })();
});

// Removed vanilla stepper in favor of jQuery implementation above

// Wire doctor card buttons
document.querySelectorAll('#doctors .doctor-actions .btn-primary').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    smoothScrollTo('#how');
  });
});
document.querySelectorAll('#doctors .doctor-actions .btn-ghost').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.preventDefault();
    alert('Doctor details coming soon.');
  });
});
