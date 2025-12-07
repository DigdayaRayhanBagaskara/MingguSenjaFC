var select_aktivasi = document.getElementById('select_aktivasi');
var datamember = document.getElementById('datamember');

select_aktivasi.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            datamember.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/datamemberajax?aktivasi=' + select_aktivasi.value, true);
    xhr.send();
});
