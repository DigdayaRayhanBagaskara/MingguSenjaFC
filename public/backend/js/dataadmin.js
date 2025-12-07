var select_aktivasi = document.getElementById('select_aktivasi');
var dataadmin = document.getElementById('dataadmin');

select_aktivasi.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            dataadmin.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/dataadminajax?aktivasi=' + select_aktivasi.value, true);
    xhr.send();
});
