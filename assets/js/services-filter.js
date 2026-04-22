/**
 * services-filter.js
 * Ванильный JS для фильтрации услуг.
 */
document.addEventListener('DOMContentLoaded', () => {
    console.log('Services filter initialized');

    const filterBtns = document.querySelectorAll('[data-filter-btn]');
    const serviceRows = document.querySelectorAll('[data-service-row]');

    if (!filterBtns.length || !serviceRows.length) {
        console.warn('Filter buttons or service rows not found.');
        return;
    }

    // Функция обновления стилей на кнопках
    const updateActiveButton = (activeFilter) => {
        filterBtns.forEach(btn => {
            if (btn.dataset.filterBtn === activeFilter) {
                btn.classList.add('text-red');
                btn.classList.remove('text-[#8A8A8A]');
            } else {
                btn.classList.remove('text-red');
                btn.classList.add('text-[#8A8A8A]');
            }
        });
    };

    // По умолчанию всё активно
    updateActiveButton('all');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const filter = btn.dataset.filterBtn;
            console.log('Filter clicked:', filter);

            updateActiveButton(filter);

            serviceRows.forEach(row => {
               try {
                   const catsStr = row.dataset.serviceCats || '[]';
                   const cats = JSON.parse(catsStr);
                   
                   if (filter === 'all' || cats.includes(filter)) {
                       row.style.display = 'flex';
                       row.style.opacity = '1';
                   } else {
                       row.style.display = 'none';
                       row.style.opacity = '0';
                   }
               } catch (err) {
                   console.error('Error parsing categories for row:', err);
               }
            });
        });
    });
});
