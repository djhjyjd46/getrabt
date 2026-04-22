const fs = require('fs');
const readline = require('readline');
const path = require('path');

const MD_FILE = 'g:\\OSPanel\\domains\\remzi\\wp-content\\themes\\stashevsky\\Тексты - Remzone.md';
const OUTPUT_DIR = 'g:\\OSPanel\\domains\\remzi\\wp-content\\themes\\stashevsky\\translations\\';

async function parseMD() {
    const fileStream = fs.createReadStream(MD_FILE);
    const rl = readline.createInterface({ input: fileStream, crlfDelay: Infinity });

    const translations = {
        ru: { common: {}, pages: { front_page: {}, services_page: {} }, services: {} },
        pl: { common: {}, pages: { front_page: {}, services_page: {} }, services: {} },
        uk: { common: {}, pages: { front_page: {}, services_page: {} }, services: {} }
    };

    // Pre-fill labels
    const dict = {
        ru: {
            header: { menu_aria: "Главное меню", phone_alt: "Телефон", policy: "Политика конфиденциальности" },
            footer: { services_label: "Услуги", all_services_label: "Все Услуги", menu_label: "Меню", rights: "Все права защищены", policy: "Политика конфиденциальности" },
            modals: { callback_title: "Оставить заявку", callback_subtitle: "Мы свяжемся с вами в ближайшее время", name: "Имя", phone: "Телефон", submit: "Отправить заявку", agree: "Я соглашаюсь с Политикой конфиденциальности" },
            ui: { home: "Главная", callback: "Перезвоните мне", read_more: "Подробнее", send: "Отправить" },
            page_404: { title: "Ой, здесь мы не можем записать вас на диагностику", subtitle: "Пожалуйста, вернитесь на главную страницу и попробуйте снова", button: "На главную страницу", footer: "Все права защищены" }
        },
        pl: {
            header: { menu_aria: "Menu główne", phone_alt: "Telefon", policy: "Polityka prywatności" },
            footer: { services_label: "Usługi", all_services_label: "Wszystkie Usługi", menu_label: "Menu", rights: "Wszelkie prawa zastrzeżone", policy: "Polityka prywatności" },
            modals: { callback_title: "Zostaw prośbę", callback_subtitle: "Skontaktujemy się z Tobą w najbliższym czasie", name: "Imię", phone: "Telefon", submit: "Wyślij zgłoszenie", agree: "Zgadzam się z Polityką prywatności" },
            ui: { home: "Strona Główna", callback: "Oddzwoń do mnie", read_more: "Więcej", send: "Wyślij" },
            page_404: { title: "Ups, nie możemy zapisać Cię na diagnostykę", subtitle: "Wróć do strony głównej i spróbuj ponownie", button: "Do strony głównej", footer: "Wszelkie prawa zastrzeżone" }
        },
        uk: {
            header: { menu_aria: "Головне меню", phone_alt: "Телефон", policy: "Політика конфіденційності" },
            footer: { services_label: "Послуги", all_services_label: "Всі Послуги", menu_label: "Меню", rights: "Всі права захищені", policy: "Політика конфіденційності" },
            modals: { callback_title: "Залишити заявку", callback_subtitle: "Ми зв'яжемося з вами найближчим часом", name: "Ім'я", phone: "Телефон", submit: "Надіслати заявку", agree: "Я погоджуюся з Політикою конфіденційності" },
            ui: { home: "Головна", callback: "Передзвоніть мені", read_more: "Детальніше", send: "Надіслати" },
            page_404: { title: "Ой, тут ми не можемо записати вас на діагностику", subtitle: "Будь ласка, поверніться на головну сторінку та спробуйте знову", button: "На головну сторінку", footer: "Всі права захищені" }
        }
    };
    ['ru','pl','uk'].forEach(l => translations[l].common = dict[l]);

    let currentLang = 'ru';
    let currentPage = 'front_page';
    let currentService = '';
    let pendingField = null;

    const cleanValue = (v) => v.replace(/^[\d\.\s#\-*]+/, '').replace(/[:]$/, '').trim();
    const serviceBlacklist = ['О компании', 'Блог', 'Статья', 'Обратная связь', 'Контакты', 'Tone of Voice'];

    for await (const line of rl) {
        const trimmed = line.trim();
        if (!trimmed || trimmed === '---') continue;

        // Language detection by characteristic words in headers
        const ltrimmed = trimmed.toLowerCase();
        if (ltrimmed.includes('marki') || ltrimmed.includes('sekcja') || ltrimmed.includes('dzialamy') || ltrimmed.includes('ostatni')) currentLang = 'pl';
        if (/[іїєґ]/.test(trimmed)) currentLang = 'uk';
        if (ltrimmed.includes('главная') || ltrimmed.includes('услуги')) currentLang = 'ru';

        // Explicit markers take precedence
        if (ltrimmed === 'ru' || ltrimmed === '# ru') currentLang = 'ru';
        if (ltrimmed === 'pl' || ltrimmed === '# pl') currentLang = 'pl';
        if (ltrimmed === 'uk' || ltrimmed === '# uk' || ltrimmed === 'ua' || ltrimmed === '# ua') currentLang = 'uk';

        if (line.startsWith('# ')) {
            const h = cleanValue(line);
            if (serviceBlacklist.some(b => h.toLowerCase().includes(b.toLowerCase()))) {
                currentPage = 'ignored';
                continue;
            }
            
            const hl = h.toLowerCase();
            // front_page triggers
            if (hl.includes('hero') || hl.includes('главная') || hl.includes('strona') || hl.includes('головна') || hl.includes('секция 1') || hl.includes('sekcja 1')) {
                currentPage = 'front_page';
            } else if (hl.includes('услуги') && !hl.includes('все')) {
                currentPage = 'services_page';
            } else {
                currentPage = 'service';
                currentService = h;
            }
            continue;
        }

        if (ltrimmed.includes('заголовок:')) { pendingField = 'hero_heading'; continue; }
        if (ltrimmed.includes('дескриптор:')) { pendingField = 'hero_description'; continue; }
        if (ltrimmed.includes('cta:') || ltrimmed.includes('ста:')) { pendingField = 'hero_cta_label'; continue; }

        if (pendingField && currentPage !== 'ignored') {
            const target = translations[currentLang];
            const scope = (currentPage === 'service') ? (target.services[currentService] || (target.services[currentService] = {})) : target.pages[currentPage];
            
            // Heuristic for skipping noise lines between key and value
            if (trimmed.length > 3 && !trimmed.includes(':')) {
                scope[pendingField] = cleanValue(trimmed);
                pendingField = null;
            }
        }
    }

    if (!fs.existsSync(OUTPUT_DIR)) fs.mkdirSync(OUTPUT_DIR, { recursive: true });
    for (const lang in translations) {
        fs.writeFileSync(path.join(OUTPUT_DIR, `${lang}.json`), JSON.stringify(translations[lang], null, 2));
    }
    console.log('Final refined parsing complete.');
}

parseMD().catch(console.error);
