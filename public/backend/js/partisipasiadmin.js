var date_partisipasi = document.getElementById('date_partisipasi');
var select_partisipasi = document.getElementById('select_partisipasi');
var datapartisipasi = document.getElementById('datapartisipasi');


date_partisipasi.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            datapartisipasi.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/partisipasiajax?tanggal=' + date_partisipasi.value + '&status=' + select_partisipasi.value, true);
    xhr.send();
});
select_partisipasi.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            datapartisipasi.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/partisipasiajax?tanggal=' + date_partisipasi.value + '&status=' + select_partisipasi.value, true);
    xhr.send();
});
