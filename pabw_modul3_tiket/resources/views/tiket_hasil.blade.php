<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ringkasan Pemesanan</title>
</head>
<body>
  <h1>Ringkasan Pemesanan</h1>

  <p><b>Nama:</b> {{ $data['nama'] }}</p>
  <p><b>Email:</b> {{ $data['email'] }}</p>
  <p><b>Tujuan:</b> {{ $data['tujuan'] }}</p>
  <p><b>Tanggal:</b> {{ \Carbon\Carbon::parse($data['tanggal'])->format('d M Y') }}</p>
  <p><b>Kelas:</b> {{ $data['kelas'] }}</p>
  <p><b>Jumlah:</b> {{ $data['jumlah'] }}</p>

  <hr>
  <p>Harga Dasar per Tiket: Rp {{ number_format($hargaDasar,0,',','.') }}</p>
  <p>Biaya Tambahan: Rp {{ number_format($biaya,0,',','.') }}</p>
  <p>Subtotal: Rp {{ number_format($subtotal,0,',','.') }}</p>
  <p>Diskon: Rp {{ number_format($diskon,0,',','.') }}</p>
  <h3>Total: Rp {{ number_format($total,0,',','.') }}</h3>

  <a href="{{ route('tiket.form') }}">Buat Pesanan Baru</a>
</body>
</html>
