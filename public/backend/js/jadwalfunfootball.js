var keyword_date = document.getElementById('keyword_date');
var keyword_status = document.getElementById('keyword');
var table = document.getElementById('datajadwal');


keyword_date.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            table.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/ajaxget?tanggal=' + keyword_date.value + '&status=' + keyword_status.value, true);
    xhr.send();
});
keyword_status.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            table.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/ajaxget?tanggal=' + keyword_date.value + '&status=' + keyword_status.value, true);
    xhr.send();
});
