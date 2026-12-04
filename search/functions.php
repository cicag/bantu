<?php
//konek ke database
require_once __DIR__ . '/../config/database.php';

//fungsi pencarian dengan beberapa kondisi
function cari($keyword) {
    global $db;
    $keyword = trim($keyword);

//gunakan ini jika input user kosong
    if ($keyword === '') {
        return [];
    }
//gunakan ini jika input user angka
    if (is_numeric($keyword)) {
        $keyword = (int) $keyword;
        $query = "SELECT * FROM diabetes WHERE $keyword BETWEEN nummin AND nummax";
    } else {
 //gunakan ini jika input user teks
        //Pisahkan keyword berdasarkan spasi dan koma
        $keywords = preg_split('/[\s,]+/', $keyword);

        //Buang token kosong dari pemisah di awal atau akhir, mis. "pusing, gemetar,"
        //Tanpa ini token kosong menjadi LIKE '%%' yang cocok dengan semua baris.
        $keywords = array_filter($keywords, static fn($word) => $word !== '');

        //Input hanya pemisah, tidak ada kata yang bisa dicocokkan
        if (!$keywords) {
            return [];
        }

//Susun query per-keyword yang dipisah
        $conditions = [];
        foreach ($keywords as $word) {
            $word = mysqli_real_escape_string($db, $word);
            // '%' dan '_' adalah wildcard LIKE; escape supaya dibaca sebagai huruf biasa.
            $word = addcslashes($word, '%_');
            $conditions[] = "(
                dx LIKE '%$word%' OR
                gejala LIKE '%$word%' OR
                saran LIKE '%$word%' OR
                tag LIKE '%$word%'
            )";
        }
// Gabungkan query menjadi satu
        $query = "SELECT * FROM diabetes WHERE " . implode(" OR ", $conditions);
    }

    $result = mysqli_query($db, $query);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

?>
