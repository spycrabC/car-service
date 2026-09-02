function filterServices() {
    const selectCat = document.getElementById('category-list');

    const selectValue = selectCat.value;

    const cards = document.querySelectorAll('.service-card');

    cards.forEach(card => {
        const cardCategory = card.getAttribute('data-cat');

        if (cardCategory === selectValue) {
            // 1. Возвращаем в поток документа
            card.style.display = 'flex';
            
            // 2. Делаем микропаузу, чтобы запустить красивую анимацию
            requestAnimationFrame(() => {
                card.style.opacity = '1';
                // Карточка плавно встает на свое место по центру и возвращает масштаб
                card.style.transform = 'translateY(0) scale(1)';
            });
            
        } else {
            // 1. Карточка плавно уходит вниз (на 20 пикселей) и слегка сжимается
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px) scale(0.95)';

            // 2. Убираем из верстки строго после окончания анимации
            card.ontransitionend = (e) => {
                if (e.propertyName === 'opacity' && card.style.opacity === '0') {
                    card.style.display = 'none';
                }
            };
        }
    });
    
}