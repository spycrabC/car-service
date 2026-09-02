function masterform(id_cont) {
    const form = document.querySelector('.adminmenu');
    if (form) {
        form.style.display = 'block';
    }

    // ИСПРАВЛЕНО: просто 'id_cont' вместо '#id_cont'
    const input = document.getElementById('id_cont');
    if (input) {
        input.value = id_cont;
    }
    
}