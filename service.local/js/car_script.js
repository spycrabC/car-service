function filtercar() {
    const selectMark = document.getElementById('mark').value;
    const selectModel = document.getElementById('model');
    const options = selectModel.querySelectorAll('option');
    selectModel.value = "";

    options.forEach(option => {
        if(option.value === "") return;

        

        if(option.getAttribute('data-mark') === selectMark ) {
            option.hidden = false;
            option.disabled = false;
        }
        else {
            option.hidden = true;
            option.disabled = true;
        }
    });
    
}

filtercar();
