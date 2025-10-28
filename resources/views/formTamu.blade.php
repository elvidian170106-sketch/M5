<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form Input Tamu</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="/simpanTamu" method="POST">
        @csrf
        <label>Nama Tamu</label><br>
        <input type="text" name="NamaTamu"><br><br>

        <label>Nomor Kamar</label><br>
        <input type="text" name="NomorKamar"><br><br>

        <label>Tanggal Checkin</label><br>
        <input type="date" name="TanggalCheckin"><br><br>

        <label>Tanggal CheckOut</label><br>
        <input type="date" name="TanggalCheckout"><br><br>

        <label>Status Pembayaran</label><br>
        <input type="text" name="StatusPembayaran"><br><br>

        <button type="submit">simpanTamu</button>
    </form>
</body>
</html>