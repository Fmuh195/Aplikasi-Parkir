# TODO - Fitur Role Kasir (Parkir Barcode)

## Tahap Persiapan
- [ ] Konfirmasi migration DB `database/add_kasir_role.sql` sudah diterapkan (kolom: `user.role` include `kasir`, dan `parkir.kasir_id`, `parkir.kasir_nama`, `parkir.waktu_transaksi` sudah ada)
- [ ] Verifikasi skema kolom `parkir` yang sebenarnya dipakai code saat ini (mis. `selesai_parkir`, `status`, `total_biaya`, `status_bayar`, dll) melalui `DESCRIBE parkir;`

## Tahap 1: Transaksi Scan (Kasir mengisi kasir_id/nama)
- [ ] Edit `user/datahandler.php`: saat INSERT (scan masuk) dan UPDATE (scan keluar) set `kasir_id` dan `kasir_nama` dari session kasir (sementara `user_id/kendaraan_id/nopol` tetap seperti logika sekarang)
- [ ] Pastikan redirect/response tetap kompatibel dengan flow yang sudah ada

## Tahap 2: Halaman Kasir
- [ ] Buat `kasir/index.php` (landing + guard role kasir)
- [ ] Buat `kasir/transaksi.php` sesuai kebutuhan sistem (daftar transaksi yang sedang/akan diproses)
- [ ] Buat `kasir/riwayat.php`:
  - [ ] Query `WHERE parkir.kasir_id = session user_id`
  - [ ] Tampilkan `kasir_nama` pada UI/label
  - [ ] Tampilkan status bayarnya dan biaya

## Tahap 3: Laporan Admin (Filter Kasir + Tanggal)
- [ ] Edit `admin/laporan.php`:
  - [ ] Tambah filter dropdown `kasir`
  - [ ] Tambah filter tanggal (rekomendasi: `selesai_parkir` untuk laporan pendapatan)
  - [ ] Join/tampilkan `kasir_nama` pada tabel
  - [ ] Pastikan export (PDF/Excel) ikut kolom kasir jika diperlukan

## Tahap 4: Testing Manual
- [ ] Login sebagai kasir, lakukan scan masuk/keluar, verifikasi kolom `kasir_id/kasir_nama` terisi
- [ ] Login admin, verifikasi laporan filter kasir & rentang tanggal
- [ ] Login user (role user), verifikasi tidak rusak flow lama

