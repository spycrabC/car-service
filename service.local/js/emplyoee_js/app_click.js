function adminform(id, date, desc, employeeId, carId, statusId) {
    const form = document.querySelector('.adminmenu');
    form.style.display = 'block';
    
    // Заполняем текстовые инпуты
    document.getElementById('app_id').value = id;
    document.getElementById('date').value = date;
    
    // Если employeeId пустой, null или "null", записываем пустую строку ''
    if (employeeId === null || employeeId === undefined || employeeId === 'null' || employeeId === '') {
        document.getElementById('name').value = ''; // Сбросит на "Выберите сотрудника"
    } else {
        document.getElementById('name').value = employeeId; // Выберет реального сотрудника
    }

    // Остальные пока оставляем как есть
    document.getElementById('car').value = carId;
    document.getElementById('status').value = statusId;
}

function adminformuser(id, surname, name, patronymic, login, post) {
    const form = document.querySelector('.adminmenu');
    form.style.display = 'block';

    const idInput = document.getElementById('user_id');
    if (idInput) idInput.value = id;

    // Заполняем текстовые поля
    document.getElementById('surname').value = surname;
    document.getElementById('name').value = name;
    document.getElementById('patronymic').value = patronymic;
    document.getElementById('login').value = login;

    // ИСПРАВЛЕНО: Проверяем именно переменную 'post', убрали ошибки с 'employeeId'
    if (post === null || post === undefined || post === 'null' || post === '') {
        document.getElementById('post').value = ''; // Сбросит на "Выберите Должность"
    } else {
        document.getElementById('post').value = post; // Выберет реальную должность по ID
    }

}

function AdminService(id, name, desc, id_cat, price, image) {

    const form = document.querySelector('.adminmenu');
    form.style.display = 'block';

    const idInput = document.getElementById('service_id');
    if(idInput) idInput.value = id;

     document.getElementById('name').value = name;
    document.getElementById('description').value = desc;
    document.getElementById('price').value = price;
    document.getElementById('image_path').value = image;

    // ИСПРАВЛЕНО: Проверяем именно переменную 'post', убрали ошибки с 'employeeId'
    if (id_cat === null || id_cat === undefined || id_cat === 'null' || id_cat === '') {
        document.getElementById('id_cat').value = ''; // Сбросит на "Выберите Должность"
    } else {
        document.getElementById('id_cat').value = id_cat; // Выберет реальную должность по ID
    }

}

function AdminContacts(id, boxId, employeeId, applicationId, dateStart, dateEnd) {
    
    // Делаем форму видимой при клике
    const form = document.querySelector('.adminmenu');
    if (form) form.style.display = 'block';

    // Заполняем скрытое поле ID договора
    const idInput = document.getElementById('contract_id');
    if (idInput) idInput.value = id;

    // Заполняем выпадающий список Боксов
    const boxSelect = document.getElementById('box_id');
    if (boxSelect) boxSelect.value = boxId;

    // Заполняем выпадающий список Сотрудников
    const empSelect = document.getElementById('employee_id');
    if (empSelect) empSelect.value = employeeId;

    // Заполняем выпадающий список Заявок
    const appSelect = document.getElementById('application_id');
    if (appSelect) appSelect.value = applicationId;

    // Заполняем поле "Дата начала" (с проверкой на прочерк)
    const dateStartInput = document.getElementById('date_start');
    if (dateStartInput) {
        dateStartInput.value = (dateStart === '—' || !dateStart) ? '' : dateStart;
    }

    // Заполняем поле "Дата конца" (с проверкой на прочерк)
    const dateEndInput = document.getElementById('date_end');
    if (dateEndInput) {
        dateEndInput.value = (dateEnd === '—' || !dateEnd) ? '' : dateEnd;
    }
}