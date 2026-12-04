//Tangkap ID dari index2.php
var keywordlive = document.getElementById('keywordlive');
var wadah = document.getElementById('wadah');

var xhr = null;
var jedaKetik = null;

//event
keywordlive.addEventListener('keyup', function() {

    // Tunda request dan batalkan request sebelumnya agar hasil lama tidak menimpa hasil baru.
    clearTimeout(jedaKetik);
    if (xhr) {
        xhr.abort();
    }

    jedaKetik = setTimeout(function() {
        xhr = new XMLHttpRequest();
        var request = xhr;

        //ajax siap?
        xhr.onreadystatechange = function() {
            if (request === xhr && request.readyState == 4 && request.status == 200) {
                wadah.innerHTML = request.responseText;
            }
        };

        //eksekusi ajax, kirim GET ke search/dx.php
        xhr.open('GET', 'search/dx.php?keywordlive=' + encodeURIComponent(keywordlive.value), true);
        xhr.send();
    }, 150);
});
