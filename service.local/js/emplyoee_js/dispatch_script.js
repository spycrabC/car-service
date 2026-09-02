function fetchApplications() {
    fetch('../../api/get_applications.php')
        .then(response => {
            if (!response.ok) throw new Error('Сбой сети');
            return response.json();
        })
        .then(applications => {
            const tableBody = document.getElementById('orders-list');
            if (!tableBody) return;

            tableBody.innerHTML = ''; // Очищаем «Загрузка заявок...»

            if (applications.error) {
                tableBody.innerHTML = `<tr><td colspan="7" style="color: red; text-align: center; font-weight: bold;">${applications.error}</td></tr>`;
                return;
            }

            if (applications.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; color: #888;">Новых заявок пока нет</td></tr>';
                return;
            }

            // Перебираем пришедшие из PHP заявки
            applications.forEach(app => {
                const carFullInfo = `${app.MARK_NAME || ''} ${app.MODEL_NAME || ''} ${app.BODYTYPE_NAME || ''}`.trim();
                
                // Кодируем данные всей строки в специальный атрибут data-app
                const appData = btoa(encodeURIComponent(JSON.stringify(app)));

                // ИМЕННО ЗДЕСЬ мы добавляем событие onclick="populateAdminForm(this)"
                const row = `
                    <tr class="clickable-row" data-app="${appData}" onclick="populateAdminForm(this)">
                        <td>${app.PK_APPLICATION}</td>
                        <td>${app.DATE || '—'}</td>
                        <td>${app.DESCRIPTION || '—'}</td>
                        <td>${app.EMPLYOEE_NAME || 'Не назначен'}</td>
                        <td>${carFullInfo || '—'}</td>
                        <td>${app.STATUS_NAME || 'В ожидании'}</td>
                        <td>${app.DATE_CHECK || '—'}</td>
                    </tr>
                `;
                tableBody.innerHTML += row; 
            });
        })
        .catch(error => {
            console.error("Ошибка:", error);
            const tableBody = document.getElementById('orders-list');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="7" style="color: red; text-align: center; font-weight: bold;">Ошибка соединения: сервер недоступен</td></tr>';
            }
        });
}

// ФУНКЦИЯ ДЛЯ ЗАПОЛНЕНИЯ ФОРМЫ ПРИ КЛИКЕ НА СТРОКУ
function populateAdminForm(rowElement) {
    try {
        const base64Data = rowElement.getAttribute('data-app');
        const app = JSON.parse(decodeURIComponent(atob(base64Data)));

        // Заполняем поля формы данными
        document.getElementById('app_id').value = app.PK_APPLICATION || '';
        document.getElementById('date').value = app.DATE || '';

        if (document.getElementById('name')) document.getElementById('name').value = app.FK_EMPLYOEE || ''; 
        if (document.getElementById('car')) document.getElementById('car').value = app.FK_CAR || '';
        if (document.getElementById('status')) document.getElementById('status').value = app.FK_STATUS_APPLICATION || '';

        // Подсвечиваем активную строку
        document.querySelectorAll('.clickable-row').forEach(tr => tr.classList.remove('active-row'));
        rowElement.classList.add('active-row');

        // ИСПРАВЛЕНИЕ: Находим форму и заставляем её появиться
        const form = document.querySelector('.adminmenu');
        if (form) {
            form.style.display = 'block';
        }

    } catch (e) {
        console.error("Ошибка заполнения формы:", e);
    }
}

// Запускаем автообновление
fetchApplications();
setInterval(fetchApplications, 5000);