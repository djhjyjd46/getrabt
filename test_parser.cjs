const fs = require('fs');
const readline = require('readline');

async function testParse() {
    const fileStream = fs.createReadStream('g:\\OSPanel\\domains\\remzi\\wp-content\\themes\\stashevsky\\Тексты - Remzone.md');

    const rl = readline.createInterface({
        input: fileStream,
        crlfDelay: Infinity
    });

    let currentPage = '';
    let currentLanguage = 'ru'; // Default
    let lineCount = 0;

    for await (const line of rl) {
        lineCount++;
        const trimmed = line.trim();
        if (!trimmed) continue;

        if (trimmed.startsWith('# ')) {
            currentPage = trimmed.substring(2);
            console.log(`\n--- PAGE: ${currentPage} ---`);
            currentLanguage = 'ru'; // Reset on new page usually
        } else if (trimmed.startsWith('## ')) {
            const h2 = trimmed.substring(3).toLowerCase();
            if (h2.includes('nagłówek') || h2.includes('opis') || h2.includes('marki')) {
                currentLanguage = 'pl';
            } else if (h2.includes('заголовок') || h2.includes('дескриптор')) {
                // Could be RU or UA. Check content if needed, but usually UA follows PL
                if (currentLanguage === 'pl') currentLanguage = 'ua';
            }
            console.log(`L${lineCount}: H2 - ${trimmed} (Lang detected: ${currentLanguage})`);
        }

        if (lineCount > 1000) break;
    }
}

testParse();
