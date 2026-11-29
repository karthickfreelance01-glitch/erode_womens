(function () {
    'use strict';

    // Hero slider
    var slider = document.getElementById('heroSlider');
    if (slider) {
        var slides = slider.querySelectorAll('.hero-slide');
        var dots = slider.querySelectorAll('.hero-dots button');
        var current = 0, timer;
        var go = function (n) {
            slides[current].classList.remove('active');
            dots[current] && dots[current].classList.remove('active');
            current = (n + slides.length) % slides.length;
            slides[current].classList.add('active');
            dots[current] && dots[current].classList.add('active');
        };
        var start = function () { clearInterval(timer); timer = setInterval(function () { go(current + 1); }, 6000); };
        slider.querySelector('.next').addEventListener('click', function () { go(current + 1); start(); });
        slider.querySelector('.prev').addEventListener('click', function () { go(current - 1); start(); });
        dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.slide); start(); }); });
        if (slides.length > 1) start();
    }

    // Lightbox
    var links = Array.prototype.slice.call(document.querySelectorAll('a.lightbox'));
    if (links.length) {
        var lb = document.createElement('div');
        lb.className = 'lb';
        lb.innerHTML = '<button class="lb-close" aria-label="Close">&times;</button><button class="lb-prev" aria-label="Previous">&#8249;</button><img alt=""><p></p><button class="lb-next" aria-label="Next">&#8250;</button>';
        document.body.appendChild(lb);
        var img = lb.querySelector('img'), cap = lb.querySelector('p'), idx = 0;
        var show = function (i) {
            idx = (i + links.length) % links.length;
            img.src = links[idx].href;
            cap.textContent = links[idx].dataset.caption || '';
            lb.classList.add('open');
        };
        links.forEach(function (a, i) { a.addEventListener('click', function (e) { e.preventDefault(); show(i); }); });
        lb.querySelector('.lb-close').onclick = function () { lb.classList.remove('open'); };
        lb.querySelector('.lb-prev').onclick = function () { show(idx - 1); };
        lb.querySelector('.lb-next').onclick = function () { show(idx + 1); };
        lb.addEventListener('click', function (e) { if (e.target === lb) lb.classList.remove('open'); });
        document.addEventListener('keydown', function (e) {
            if (!lb.classList.contains('open')) return;
            if (e.key === 'Escape') lb.classList.remove('open');
            if (e.key === 'ArrowRight') show(idx + 1);
            if (e.key === 'ArrowLeft') show(idx - 1);
        });
    }

    // Back to top
    var top = document.getElementById('backTop');
    window.addEventListener('scroll', function () {
        if (top) top.classList.toggle('show', window.scrollY > 500);
    });
    if (top) top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
})();
