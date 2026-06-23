// Language switcher
function toggleLang() {
    const dropdown = document.getElementById('langDropdown');
    const trigger  = document.getElementById('langTrigger');
    if (!dropdown) return;
    const isOpen = dropdown.classList.toggle('open');
    trigger.classList.toggle('open', isOpen);
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.lang-wrap')) {
        const dropdown = document.getElementById('langDropdown');
        const trigger  = document.getElementById('langTrigger');
        if (dropdown) dropdown.classList.remove('open');
        if (trigger)  trigger.classList.remove('open');
    }
});
