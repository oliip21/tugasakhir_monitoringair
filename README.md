# Sistem Monitoring Kekeruhan Air — Proyek Tugas Akhir

Proyek IoT edukasional yang menghubungkan NodeMCU ESP8266, sensor analog kekeruhan, LCD I2C, dan backend PHP/MySQL. Repository ini disiapkan untuk portofolio; kredensial dan alamat pada contoh adalah placeholder. Jangan gunakan konfigurasi demo untuk deployment publik.

## Komponen

- NodeMCU ESP8266 dan sensor kekeruhan analog pada `A0`.
- LCD I2C 16×2 pada alamat `0x27`.
- Sketch di `arduino/monitoring_kekeruhan.ino`.
- Backend PHP dan skema MySQL di `website/`.

## Perilaku demo

Sketch mengukur ADC, membatasi hasil ke rentang kalibrasi, mengirim pengukuran sebagai JSON melalui HTTP POST ke endpoint lokal, dan menampilkan pembacaan/status pada LCD. Backend menerima permintaan hanya dengan shared token contoh dari konfigurasi lokal. Status air mengikuti ambang demonstrasi di `arduino/monitoring_kekeruhan.ino` dan perlu dikalibrasi serta diverifikasi terhadap standar yang relevan sebelum dipakai untuk keputusan kualitas air.

## Persiapan hardware

Contoh koneksi (ikuti dokumentasi modul dan board yang benar-benar digunakan):

| Modul | NodeMCU |
| --- | --- |
| Keluaran analog sensor | A0, melalui level/range yang sesuai dengan board |
| LCD SDA | D2 / GPIO4 (contoh umum) |
| LCD SCL | D1 / GPIO5 (contoh umum) |
| VCC/GND | Sesuai spesifikasi modul; satukan ground |

1. Pastikan board ESP8266 Anda memiliki rangkaian pembagi tegangan/masukan analog yang sesuai. Jangan menghubungkan tegangan melebihi batas pin A0 board.
2. Instal library `ESP8266 board package` dan `LiquidCrystal_I2C` di Arduino IDE.
3. Buat salinan `arduino/config.example.h` menjadi `arduino/config.local.h`; isi SSID, password Wi-Fi, URL endpoint lokal, dan token khusus perangkat. File `config.local.h` diabaikan Git.
4. Atur alamat IP endpoint sesuai komputer/server pada jaringan lab. Jangan gunakan host produksi.
5. Unggah sketch dan pantau Serial Monitor pada 115200 baud.

## Menjalankan backend lokal

1. Siapkan PHP 8+ dengan ekstensi mysqli dan MySQL/MariaDB.
2. Buat database khusus lab lalu jalankan `website/schema.sql`.
3. Salin `website/config.example.php` menjadi `config.local.php` pada root repository, buat akun database terbatas, lalu atur token penerima yang sama dengan konfigurasi lokal Arduino.
4. Dari root repository jalankan `php -S 0.0.0.0:8000 -t website` pada jaringan lab tepercaya. Dengan demikian `config.local.php` tetap di luar document root.
5. Konfigurasikan endpoint device ke `/api/measurement.php` pada alamat server lokal tersebut.


## Batasan

- Angka ADC bukan otomatis satuan NTU. Kalibrasi sensor dengan larutan standar dan dokumentasikan hubungan ADC terhadap kekeruhan.
- Ambang status di firmware adalah contoh tampilan, bukan pernyataan bahwa air aman diminum.
- Simpan kredensial hanya di file lokal yang tidak di-commit; ganti setiap nilai rahasia yang pernah dibagikan.
- Repository tidak memuat data pengukuran riil, kredensial jaringan, backup database, atau dump arsip asli.

## Lisensi

All rights reserved. Lihat `LICENSE`.
