<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Form Pemesanan Tiket</title>
</head>
<body>
  <h1>Pemesanan Tiket</h1>

  @if ($errors->any())
    <div style="color:red;">
      <ul>
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('tiket.proses') }}">
    @csrf
    <label>Nama:</label><br>
    <input type="text" name="nama"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Tujuan:</label><br>
    <select name="tujuan">
      @foreach ($tujuan as $t)
        <option value="{{ $t }}">{{ $t }}</option>
      @endforeach
    </select><br><br>

    <label>Tanggal Berangkat:</label><br>
    <input type="date" name="tanggal"><br><br>

    <label>Jumlah Tiket:</label><br>
    <input type="number" name="jumlah" min="1" value="1"><br><br>

    <label>Kelas:</label><br>
    <select name="kelas">
      @foreach ($kelas as $k)
        <option value="{{ $k }}">{{ $k }}</option>
      @endforeach
    </select><br><br>

    <button type="submit">Pesan</button>
  </form>
</body>
</html>
