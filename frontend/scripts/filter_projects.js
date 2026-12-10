document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('[data-module="filter_projects"]');
    if (!section) return;

    const container = section.querySelector('.filter-container');
    const items = section.querySelectorAll('.filter-item');
    const tracker = section.querySelector('.filter-image-tracker');
    const slider = section.querySelector('.filter-image-slider');
    
    if (!tracker || !slider) return;

    // Tracker folgt der Maus (ohne Ruckeln)
    section.addEventListener('mousemove', (e) => {
        tracker.style.left = (e.clientX + 30) + 'px'; // Leicht rechts neben der Maus
        tracker.style.top = (e.clientY - tracker.offsetHeight / 2) + 'px'; // Mittig zur Maus-Höhe
    });

    // Ein- und Ausblenden beim Betreten/Verlassen der Text-Liste
    container.addEventListener('mouseenter', () => tracker.classList.add('is-active'));
    container.addEventListener('mouseleave', () => tracker.classList.remove('is-active'));

    // Der vertikale Slider-Effekt
    items.forEach(item => {
        item.addEventListener('mouseenter', () => {
            const index = item.getAttribute('data-index');
            // Verschiebt den Filmstreifen um X mal 100% nach oben
            slider.style.transform = `translateY(-${index * 100}%)`;
        });
    });
});