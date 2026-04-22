# Инструкция для заполнения ACF-полей из текстовых файлов

## Контекст
Ты помогаешь заполнить JSON-файлы для WordPress-сайта автосервиса Remzone (Варшава).
Сайт использует ACF (Advanced Custom Fields) + Polylang для мультиязычности.

## Файлы
- `acf-schema.json` — схема всех ACF-полей с пояснениями (← подсказки)
- `chunks-en/XX-page.txt` — нарезанные тексты EN по страницам
- `Remzone_ru_pl_ua.txt` — тексты RU, PL, UA (чередуются по секциям: RU→PL→UA для каждой страницы)

## Задача
Заполни JSON по схеме из `acf-schema.json`, подставив реальный текст из txt-файлов.

## Правила

### 1. Ключи services — НЕ МЕНЯТЬ!
Все ключи услуг пишутся **на русском** во всех JSON (даже в en.json и pl.json):
```
"Бесплатная диагностика", "Ремонт ходовой части", "Ремонт и сервис дивигателя" и т.д.
```
Полный список — в `acf-schema.json` → `_TEMPLATE_FOR_ALL_SERVICES._service_keys`.

### 2. Поля `_SKIP_IMAGE` — пропускать
Не включай в JSON поля с изображениями (image, icon). Они загружаются вручную в админке.

### 3. Маппинг секций текста → ACF-полей для УСЛУГ

| Секция в тексте | ACF-поле |
|---|---|
| Headline (первый) | `hero_h1` |
| USP subheadline | `hero_desc` |
| CTA (первый) | `hero_btn_text` |
| "Почему" / "Why" секция (заголовок) | `reason_title` |
| Каждая причина в "Почему" | `reason_slider[]` → `{slide_number, slide_title, slide_text}` |
| Форма → Headline | НЕ ВКЛЮЧАТЬ (из options) |
| Прайс → Headline | `price_list_title` |
| Прайс → строки | `price_list[]` → `{item_title, item_price}` |
| FAQ → заголовок | `faq_title` |
| FAQ → вопросы/ответы | `faq_list[]` → `{question, answer}` |
| "Why choose us" / "Почему мы" | НЕ ВКЛЮЧАТЬ (из options, общий блок) |
| "Reviews" headline | НЕ ВКЛЮЧАТЬ |
| "Cases" headline | НЕ ВКЛЮЧАТЬ |

### 4. Маппинг секций текста → ACF-полей для ГЛАВНОЙ

| Секция в тексте | ACF-поле |
|---|---|
| Hero → Headline | `hero_heading` |
| Hero → Descriptor | `hero_description` |
| Hero → CTA 1 | `hero_primary_label` |
| Hero → CTA 2 | `hero_secondary_label` |
| "Our Advantages" → цифры | В `common.trust_steps[]` |
| "What you get" → заголовок | `advantage_heading` |
| "What you get" → карточки | `cards[]` |
| Quiz → всё | `quiz_*` поля |
| "WHO is this for" → возражения | `year_practic_cards[]` |
| "Why choose us" → цифры | `counters_list[]` |
| "How it works" → шаги | `process_steps[]` |
| Promo/photo form | `diagnostic_*` поля |
| Reviews headline | `reviews_title` |
| FAQ | `faq_title` + `faq_list[]` |
| Contact form внизу | `problem_form_*` поля |

### 5. Формат вывода
Верни **только валидный JSON**. Без комментариев, без markdown. Один файл за раз.

### 6. Порядок работы
Обрабатывай **по одной странице за раз**:
1. Я даю тебе чанк текста + схему
2. Ты возвращаешь JSON-фрагмент

Потом я их объединю.

### 7. Пример (услуга)

Вход (текст):
```
Suspension Repair
Headline:
Suspension Repair
USP subheadline:
We fix what you feel...
CTA: Book a service visit
Why section:
Headline: Ignoring suspension issues costs more than fixing them
Worn bushings → from 200 zł. Ignored...
...
Price:
Shock replacement — front: from 300 zł, rear: from 150 zł
Spring replacement — from 300 zł
...
FAQ:
How long does suspension repair take? → Usually 2-4 hours...
```

Выход:
```json
{
  "Ремонт ходовой части": {
    "hero_h1": "Suspension Repair",
    "hero_desc": "We fix what you feel...",
    "hero_btn_text": "Book a service visit",
    "reason_title": "Ignoring suspension issues costs more than fixing them",
    "reason_slider": [
      {"slide_number": "Reason 1", "slide_title": "Worn bushings", "slide_text": "from 200 zł. Ignored..."}
    ],
    "price_list_title": "Suspension Repair Pricing",
    "price_list": [
      {"item_title": "Shock replacement — front", "item_price": "from 300 zł, rear: from 150 zł"},
      {"item_title": "Spring replacement", "item_price": "from 300 zł"}
    ],
    "faq_title": "FAQ",
    "faq_list": [
      {"question": "How long does suspension repair take?", "answer": "Usually 2-4 hours..."}
    ]
  }
}
```

---

## Начинаем!
Скажи "Готов" и я дам первый чанк.
