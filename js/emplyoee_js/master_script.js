function masterform(id_cont) {
    const form = document.querySelector('.adminmenu');
    if (form) {
        form.style.display = 'block';
    }

    const input = document.getElementById('id_cont');
    if (input) {
        input.value = id_cont;
    }
}

// Пересчет общей стоимости
function calculateTotal() {
    let total = 0;

    document.querySelectorAll('#services-table tbody tr').forEach(row => {
        const select = row.querySelector('select');
        const countInput = row.querySelector('input[type="number"]');
        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption?.dataset.price || 0);
        const count = parseInt(countInput?.value || 0, 10);
        total += price * count;
    });

    document.querySelectorAll('#materials-table tbody tr').forEach(row => {
        const select = row.querySelector('select');
        const countInput = row.querySelector('input[type="number"]');
        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption?.dataset.price || 0);
        const count = parseInt(countInput?.value || 0, 10);
        total += price * count;
    });

    const priceField = document.getElementById('price');
    if (priceField) {
        priceField.value = total > 0 ? total : '';
    }
}

// Удаление строки с пересчетом суммы
function removeRow(btn) {
    btn.closest('tr').remove();
    calculateTotal();
}

function addServiceRow() {
    const tbody = document.querySelector('#services-table tbody');
    const tr = document.createElement('tr');
    
    let options = '<option value="" data-price="0">-- Выберите услугу --</option>';
    availableServices.forEach(s => {
        const id = s.PK_SERVICE || s.id || '';
        const name = s.NAME || '';
        const price = s.PRICE || 0;
        options += `<option value="${id}" data-price="${price}" data-name="${name}">${name} (${price} руб.)</option>`;
    });

    tr.innerHTML = `
        <td><select name="services[]" required style="width:70%;" onchange="calculateTotal()">${options}</select></td>
        <td><input type="number" name="service_counts[]" value="1" min="1" style="width:50px;" required oninput="calculateTotal()"></td>
        <td><button type="button" onclick="removeRow(this)">❌</button></td>
    `;
    tbody.appendChild(tr);
}

function addMaterialRow() {
    const tbody = document.querySelector('#materials-table tbody');
    const tr = document.createElement('tr');
    
    let options = '<option value="" data-price="0">-- Выберите материал --</option>';
    availableMaterials.forEach(m => {
        const id = m.PK_MATERIAL || m.id || '';
        const name = m.NAME || '';
        const price = m.PRICE || 0;
        options += `<option value="${id}" data-price="${price}" data-name="${name}">${name} (${price} руб.)</option>`;
    });

    tr.innerHTML = `
        <td><select name="materials[]" required style="width:70%;" onchange="calculateTotal()">${options}</select></td>
        <td><input type="number" name="material_counts[]" value="1" min="1" style="width:50px;" required oninput="calculateTotal()"></td>
        <td><button type="button" onclick="removeRow(this)">❌</button></td>
    `;
    tbody.appendChild(tr);
}

// Формирование и печать / сохранение договора в PDF
function printContract() {
    const boxSelect = document.getElementById('box');
    const appSelect = document.getElementById('application');
    const empSelect = document.getElementById('emplyoee');
    const dateVal = document.getElementById('date').value;
    const priceVal = document.getElementById('price').value;

    if (!boxSelect.value || !appSelect.value || !empSelect.value || !dateVal) {
        alert('Заполните бокс, заявку, исполнителя и дату перед печатью договора!');
        return;
    }

    const boxText = boxSelect.options[boxSelect.selectedIndex].text;
    const appText = appSelect.options[appSelect.selectedIndex].text;
    const empText = empSelect.options[empSelect.selectedIndex].text;

    let servicesRows = '';
    document.querySelectorAll('#services-table tbody tr').forEach((row, index) => {
        const sel = row.querySelector('select');
        const cnt = row.querySelector('input[type="number"]').value;
        if (sel.value) {
            const opt = sel.options[sel.selectedIndex];
            const name = opt.dataset.name;
            const price = parseFloat(opt.dataset.price);
            servicesRows += `<tr>
                <td>${index + 1}</td>
                <td>${name}</td>
                <td>${cnt}</td>
                <td>${price} руб.</td>
                <td>${price * cnt} руб.</td>
            </tr>`;
        }
    });

    let materialsRows = '';
    document.querySelectorAll('#materials-table tbody tr').forEach((row, index) => {
        const sel = row.querySelector('select');
        const cnt = row.querySelector('input[type="number"]').value;
        if (sel.value) {
            const opt = sel.options[sel.selectedIndex];
            const name = opt.dataset.name;
            const price = parseFloat(opt.dataset.price);
            materialsRows += `<tr>
                <td>${index + 1}</td>
                <td>${name}</td>
                <td>${cnt}</td>
                <td>${price} руб.</td>
                <td>${price * cnt} руб.</td>
            </tr>`;
        }
    });

    const printWin = window.open('', '_blank', 'width=850,height=700');
    printWin.document.write(`
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <title>Договор на ремонт — Автосервис «Гаечный ключ»</title>
            <style>
                body { font-family: "Times New Roman", serif; padding: 30px; color: #000; line-height: 1.5; }
                h2 { text-align: center; margin-bottom: 5px; }
                .subtitle { text-align: center; margin-bottom: 25px; font-size: 14px; }
                .info p { margin: 5px 0; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                th, td { border: 1px solid #000; padding: 6px 10px; text-align: left; }
                th { background: #f2f2f2; }
                .total { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; }
                .signatures { display: flex; justify-content: space-between; margin-top: 50px; }
                .sig-block { width: 45%; border-top: 1px solid #000; padding-top: 5px; text-align: center; font-size: 14px; }
            </style>
        </head>
        <body>
            <h2>ДОГОВОР НА ОКАЗАНИЕ УСЛУГ ПО РЕМОНТУ</h2>
            <div class="subtitle">Автосервис «Гаечный ключ»</div>

            <div class="info">
                <p><strong>Дата начала работ:</strong> ${dateVal}</p>
                <p><strong>Основание:</strong> ${appText}</p>
                <p><strong>Ремонтный бокс:</strong> ${boxText}</p>
                <p><strong>Ответственный мастер:</strong> ${empText}</p>
            </div>

            ${servicesRows ? `
                <h4>Перечень выполняемых услуг:</h4>
                <table>
                    <thead><tr><th>№</th><th>Наименование услуги</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead>
                    <tbody>${servicesRows}</tbody>
                </table>
            ` : ''}

            ${materialsRows ? `
                <h4>Используемые расходные материалы:</h4>
                <table>
                    <thead><tr><th>№</th><th>Наименование материала</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead>
                    <tbody>${materialsRows}</tbody>
                </table>
            ` : ''}

            <div class="total">Итоговая стоимость работ и материалов: ${priceVal || 0} руб.</div>

            <div class="signatures">
                <div class="sig-block">Исполнитель (${empText}) / Подпись</div>
                <div class="sig-block">Заказчик (Клиент) / Подпись</div>
            </div>
        </body>
        </html>
    `);
    printWin.document.close();
    printWin.focus();
    setTimeout(() => {
        printWin.print();
    }, 300);
}