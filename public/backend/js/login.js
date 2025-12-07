var id_pertandingan = document.getElementById('id_pertandingan');
var login = document.getElementById('login');

id_pertandingan.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            login.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/loginajax?id_pertandingan=' + id_pertandingan.value, true);
    xhr.send();
});
