const header = document.querySelector('.site-header');
document.querySelectorAll('[data-brand-carousel]').forEach(carousel => {
    const track = carousel.querySelector('.brand-carousel-track');
    const previous = carousel.querySelector('[data-brand-previous]');
    const next = carousel.querySelector('[data-brand-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const originals = [...track.children];
    if (!originals.length) return;
    const maxScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);
    const updateControls = () => {
        previous.disabled = maxScroll() <= 1;
        next.disabled = maxScroll() <= 1;
    };
    updateControls();
    if ('ResizeObserver' in window) {
        new ResizeObserver(updateControls).observe(track);
    } else {
        window.addEventListener('resize', updateControls);
    }
    let position = track.scrollLeft;
    let lastTime = 0;
    let interacting = false;
    let resumeAt = 0;

    const move = direction => {
        const width = maxScroll();
        if (width <= 1) return;
        const step = originals[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(track).gap) || 0);
        position = direction > 0 && track.scrollLeft >= width - 1 ? 0
            : direction < 0 && track.scrollLeft <= 1 ? width
            : Math.max(0, Math.min(width, track.scrollLeft + direction * step));
        track.scrollLeft = position;
        resumeAt = performance.now() + 2500;
    };
    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    track.addEventListener('pointerdown', () => { interacting = true; });
    window.addEventListener('pointerup', () => { interacting = false; });
    window.addEventListener('pointercancel', () => { interacting = false; });
    track.addEventListener('scroll', () => {
        if (interacting || carousel.matches(':hover') || carousel.contains(document.activeElement)) {
            position = track.scrollLeft;
        }
    }, { passive: true });

    const animate = time => {
        const elapsed = lastTime ? Math.min(time - lastTime, 50) : 0;
        lastTime = time;
        if (!reducedMotion.matches && !document.hidden && !interacting &&
            !carousel.matches(':hover') && !carousel.contains(document.activeElement) && time >= resumeAt) {
            const width = maxScroll();
            if (width > 1) {
                position = position >= width ? 0 : Math.min(width, position + elapsed * 0.03);
                track.scrollLeft = position;
            }
        }
        requestAnimationFrame(animate);
    };
    requestAnimationFrame(animate);
});

if (header) {
    let scheduled = false;
    const update = () => {
        if (window.scrollY > 64) header.classList.add('is-scrolled');
        else if (window.scrollY < 16) header.classList.remove('is-scrolled');
        scheduled = false;
    };
    window.addEventListener('scroll', () => {
        if (!scheduled) {
            scheduled = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });
    window.addEventListener('pageshow', update);
    update();
}

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        }
    });
    document.querySelectorAll('.ZoomOutAnimation').forEach(element => observer.observe(element));
}

document.querySelectorAll('.projects-map-layout').forEach(layout => {
    const map = layout.querySelector('.project-map');
    const art = map?.querySelector('.project-map-art');
    const tooltip = map?.querySelector('.project-tooltip');
    if (!art || !tooltip) return;
    const select = input => {
        const pin = art.querySelector('.project-pin[for="' + input.id + '"]');
        if (!pin) return;
        art.querySelectorAll('.project-pin').forEach(item => item.classList.toggle('is-selected', item === pin));
        map.classList.add('has-selection');
        const x = pin.offsetLeft;
        const y = pin.offsetTop;
        tooltip.style.left = Math.max(12, Math.min(x + 24, art.clientWidth - tooltip.offsetWidth - 12)) + 'px';
        tooltip.style.top = Math.max(12, Math.min(y + 24, art.clientHeight - tooltip.offsetHeight - 12)) + 'px';
        art.style.setProperty('--map-focus-x', pin.style.left);
        art.style.setProperty('--map-focus-y', pin.style.top);
        art.classList.remove('is-zooming');
        void art.offsetWidth;
        art.classList.add('is-zooming');
        map.scrollTo({ top: Math.max(0, y - map.clientHeight / 3),
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    };
    layout.querySelectorAll('.project-location').forEach(input => {
        input.addEventListener('change', () => { if (input.checked) select(input); });
    });
    art.addEventListener('animationend', () => art.classList.remove('is-zooming'));
});

document.querySelectorAll('[data-copy-article]').forEach(button => {
    button.addEventListener('click', async () => {
        const status = button.parentElement.querySelector('[data-copy-status]');
        try {
            await navigator.clipboard.writeText(button.dataset.copyArticle);
            status.textContent = 'Link copied';
        } catch {
            status.textContent = 'Article link: ' + button.dataset.copyArticle;
        }
    });
});

(() => {
 const header = document.querySelector('.site-header');
 const toggle = header?.querySelector('.mobile-menu-toggle');
 const nav = header?.querySelector('#main-navigation');
 if (!toggle || !nav) return;
 header.classList.add('navigation-ready');
 const close = () => { header.classList.remove('navigation-open'); toggle.setAttribute('aria-expanded','false'); toggle.setAttribute('aria-label','Open navigation'); toggle.querySelector('span').textContent='Menu'; };
 toggle.addEventListener('click', () => { const open=header.classList.toggle('navigation-open'); toggle.setAttribute('aria-expanded',String(open)); toggle.setAttribute('aria-label',open?'Close navigation':'Open navigation'); toggle.querySelector('span').textContent=open?'Close':'Menu'; });
 nav.querySelectorAll('.nav-dropdown').forEach((dropdown,index) => {
  const panel=dropdown.querySelector('.dropdown-panel'), link=dropdown.querySelector('a'), button=document.createElement('button');
  panel.id=`navigation-submenu-${index}`; button.type='button'; button.className='mobile-submenu-toggle'; button.textContent='+';
  button.setAttribute('aria-label',`Toggle ${link.textContent.trim()}`); button.setAttribute('aria-controls',panel.id); button.setAttribute('aria-expanded','false'); link.after(button);
  button.addEventListener('click',()=>{ const open=dropdown.classList.toggle('submenu-open'); button.setAttribute('aria-expanded',String(open)); button.textContent=open?'-':'+'; });
 });
 document.addEventListener('keydown',event=>{if(event.key==='Escape'&&header.classList.contains('navigation-open')){close();toggle.focus();}});
 document.addEventListener('click',event=>{if(!header.contains(event.target))close();});
 nav.addEventListener('click',event=>{if(event.target.closest('a'))close();});
 window.matchMedia('(max-width: 1199px)').addEventListener('change',close);
})();
