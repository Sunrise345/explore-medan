'use strict';
document.querySelectorAll('[data-remove]').forEach(form=>{
    form.onsubmit=()=>confirm(form.dataset.remove);
});
function swipe(area, move) {
    let start;
    area.addEventListener('touchstart', event => {
        start = event.touches.length === 1 ? event.touches[0] : null;
    }, {passive:true});
    area.addEventListener('touchend', event => {
        if (!start) return;
        const end = event.changedTouches[0];
        const dx = end.clientX - start.clientX;
        const dy = end.clientY - start.clientY;
        start = null;
        if (Math.abs(dx) > Math.max(45, Math.abs(dy)*1.5)) move(dx < 0 ? 1 : -1);
    });
}

const viewer = document.querySelector('.viewer');
if (viewer) {
    const photos = [...document.querySelectorAll('.zoom')];
    const find = selector => viewer.querySelector(selector);
    const picture = find('img');
    picture.onload = () => {
        picture.style.setProperty('--ratio', picture.naturalWidth / picture.naturalHeight);
    };
    const prev = find('.prev'), next = find('.next');
    let current, trigger;
    function show(index) {
        if (!photos[index]) return;
        current = index;
        const figure = photos[index].closest('figure');
        const title = figure.querySelector('a').textContent;
        const caption = figure.querySelector('span')?.textContent || '';
        picture.src = figure.querySelector('img').src;
        picture.alt = caption || title;
        find('#photo-title').textContent = title;
        find('#photo-caption').textContent = caption;
        find('#position').textContent = (index+1) + ' / ' + photos.length;
        const active = document.activeElement;
        prev.disabled = index === 0;
        next.disabled = index === photos.length-1;
        if (active.disabled && viewer.contains(active)) find('.close').focus();
    }
    photos.forEach((button,index) => button.onclick = () => {
        trigger = button;
        show(index);
        viewer.showModal();
    });
    function closeViewer() {
        if (viewer.classList.contains('closing')) return;
        viewer.classList.add('closing');
        setTimeout(() => {
            viewer.close();
            viewer.classList.remove('closing');
            trigger.focus({preventScroll:true});
        }, matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 160);
    }
    viewer.oncancel = event => { event.preventDefault(); closeViewer(); };
    viewer.onclick = event => { if (event.target === viewer) closeViewer(); };
    find('.close').onclick = closeViewer;
    prev.onclick = () => show(current-1);
    next.onclick = () => show(current+1);
    viewer.onkeydown = event => {
        if (event.key === 'ArrowLeft') show(current-1);
        if (event.key === 'ArrowRight') show(current+1);
    };
    swipe(picture, step => show(current+step));
}
const slides=document.querySelectorAll('.stories section');
if(slides.length){
    const track=document.querySelector('.track');
    let index=0;
    function move(step){
        slides[index].hidden=true;
        index=(index+step+slides.length)%slides.length;
        slides[index].hidden=false;
        if(step>0) track.append(track.firstElementChild);
        else track.prepend(track.lastElementChild);
        track.style.setProperty('--offset', step > 0 ? '14px' : '-14px');
        track.classList.add('moving');
        document.querySelector('progress').value=index+1;
        document.querySelector('.controls b').textContent=String(index+1).padStart(2,'0');
    }
    track.onanimationend = () => track.classList.remove('moving');
    swipe(document.querySelector('.stage'), move);
    document.querySelectorAll('.controls button').forEach((btn,i)=>{
        btn.disabled=slides.length===1;
        btn.onclick=()=>move(i?1:-1);
    });
    document.addEventListener('keydown',event=>{
        if(event.key==='ArrowRight') move(1);
        if(event.key==='ArrowLeft') move(-1);
    });
}

const passwordField = document.querySelector('.welcome input[autocomplete="current-password"]');
if (passwordField) {
    const label = passwordField.closest('label');
    const group = document.createElement('div');
    group.className = 'password-field';
    label.before(group);
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'password-toggle';
    toggle.innerHTML = `<svg viewBox="0 0 24 24" width="21" height="21" fill="none"
        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
        <path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
        <path class="slash" d="M3 3L21 21"/>
    </svg>`;
    group.append(label, toggle);
    function showPassword(visible) {
        passwordField.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        toggle.classList.toggle('revealed', visible);
    }
    showPassword(false);
    toggle.addEventListener('click', () => showPassword(passwordField.type === 'password'));
    passwordField.form.addEventListener('submit', () => showPassword(false));
    window.addEventListener('pagehide', () => showPassword(false));
}
