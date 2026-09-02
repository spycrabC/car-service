function adminform (id, name, count, price) {
    const form = document.querySelector('.adminmenu');

    form.style.display = 'block';

     document.getElementById('material_id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('count').value = count;
    document.getElementById('price').value = price;
}