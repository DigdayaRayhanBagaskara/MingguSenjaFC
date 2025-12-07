var keyword_date = document.getElementById('date_admin');
var table = document.getElementById('datadashboardadmin');

date_admin.addEventListener('change', function () {
    // alert('berhasil');

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            table.innerHTML = xhr.responseText;
        }
    }
    xhr.open('GET', '/admin/dashboardadminajax?id=' + date_admin.value, true);
    xhr.send();
});
