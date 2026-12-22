# Sprint Retrospective — Sprint 01

- **Tim** · isma haurani
- **Tanggal** · 1 Desember 2026 - 14 Deseember 2026
- **Peserta** · isma haurani (Product Owner), adellia ramadani (Scrum Master), alif nurman efendi (Developer)

## Aksi dari sprint sebelumnya

| Aksi | Hasil yang diamati | Keputusan |
| --- | --- | --- |
| Belum ada (ini sprint pertama) | – | – |

## Refleksi cara kerja tim

| Temuan | Kejadian yang diamati | Dampak |
| --- | --- | --- |
| Pertahankan | Daily Scrum beberapa dilakukan lewat Zoom pada jam tetap dan yang lain dilakukan secara lansung, dan setiap hari direkam | Tim saling tahu progres dan kendala, bukti laporan tersedia setiap hari |
| Pertahankan | Product Owner menguji setiap fitur sehari setelah Developer selesai (login hari ke-5, fasilitas hari ke-7 dan ke-8, informasi hari ke-10, beranda hari ke-11) | Bug ditemukan cepat dan tidak menumpuk di akhir sprint; seluruh 10 story Done |
| Pertahankan | Scrum Master mencarikan referensi saat Developer terhambat (session per peran) dan mengecek burndown secara berkala | Redirect login yang salah selesai dalam satu hari |
| Perbaiki | Struktur akun owner dan admin baru diputuskan hari ke-2, dan US10004 belum punya ukuran di Product Backlog | Developer menunggu keputusan sebelum membuat database, sehingga awal sprint melambat |
| Perbaiki | Aturan upload foto (maksimal 2 MB, JPG/PNG) baru ditetapkan hari ke-5, setelah Developer mulai form fasilitas; upload sempat tidak stabil dan error file besar belum tertangani | Pengerjaan US20007 dan US20004 memakan waktu lebih dari perkiraan dan ada pengerjaan ulang |
| Perbaiki | Bug email ganda lolos validasi pendaftaran, ditemukan hari ke-11 dan baru selesai hari ke-13, karena aturan email unik tidak tertulis di acceptance criteria | Perbaikan menumpuk di akhir sprint dan menyisakan sedikit waktu untuk uji penerimaan |
| Perbaiki | Pengujian "fasilitas dan informasi yang dihapus tidak tampil di halaman pengunjung" tertunda sampai hari ke-11 karena beranda belum ada | Uji hapus tidak bisa dituntaskan saat fitur selesai, dan bagian halaman member masih menunggu Sprint 2 |

## Aksi perbaikan sprint berikutnya

| Aksi yang disepakati | Penanggung jawab | Target | Cara memeriksa hasil | PBI Terkait |
| --- | --- | --- | --- | --- |
| Lengkapi ukuran dan keputusan teknis penting (struktur data, aturan upload file, validasi unik) di Product Backlog dan acceptance criteria sebelum sprint planning | Product Owner | Sprint 2 | Pada sprint planning Sprint 2, tidak ada story terpilih yang kolom ukurannya kosong, dan aturan teknis tertulis di acceptance criteria | US10003, US30301, US2009 |
| Tetapkan aturan upload bukti pembayaran (ukuran, format) sebelum coding dan beri estimasi lebih hati-hati untuk fitur yang melibatkan upload file | Product Owner dan Developer | Sprint 2 | Aturan tercatat di acceptance criteria pada hari ke-1 sprint dan tidak ada pengerjaan ulang karena aturan file | US30301, US2009 |
| Tambahkan checklist uji PO untuk validasi data unik dan kasus gagal (data ganda, kolom kosong) pada setiap form | Product Owner | Sprint 2 | Checklist dipakai pada setiap uji form dan bug validasi ditemukan paling lambat sehari setelah fitur selesai | US30301, US20008 |
| Susun urutan pengerjaan agar halaman penampil (beranda member) dikerjakan lebih awal, sehingga uji "tidak tampil setelah dihapus" bisa langsung dilakukan | Scrum Master dan Developer | Sprint 2 | Beranda member selesai sebelum hari ke-10 dan uji lintas halaman dilakukan di sprint yang sama | US40001, US40002, US40003 |
