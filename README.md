# bantu
bantu (akronim untuk Bantu Analisis Non-obat dan Tindakan untuk Umum). Repo ini dibuat untuk demonstrasi konsep **bantu** sebagai aplikasi yang membantu mengetahui tindakan-tindakan yang aman dilakukan di rumah (saat ini untuk konteks diabetes).

## Konsep Bantu
Konsep:  

  
![Gambar 1](images/1.png)  

Konsep antarmuka (branch tampilan):  

  
![Gambar 2](images/2.png)

---

## Jika Ingin Memakai Sendiri
1. Clone repo ini:
    
   ```bash
   git clone https://github.com/cicag/bantu
   ```
2. Siapkan konfigurasi database:
    
   ```bash
   cp .env.example .env
   ```
   Sesuaikan variabel di dalam .env.
3. Import database (bisa pakai phpmyadmin) atau:
    
   ```bash
   ./mysql -u root -p bantu < db.sql
   ```
4. Arahkan document root webserver ke folder `public/`, lalu jalankan webserver.

## Cara Pakai
Kata kunci dipisah dengan spasi atau koma, dan setiap kata dicocokkan dengan `LIKE`
ke kolom `dx`, `gejala`, `saran`, dan `tag`:

```
pusing, gemetar
```

Kalau kata kuncinya berupa angka, hasilnya dicari lewat rentang `nummin`–`nummax`,
misalnya `150` berarti kadar gula darah 150 mg/dl.

---

## Note
Branch `main` berisi konsep dasar tampilan tabel. Pakai branch
[tampilan](https://github.com/cicag/bantu/tree/tampilan) untuk antarmuka kartu.
