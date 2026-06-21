<form action="/hitung" method="POST">
    @csrf

    <input type="text" name="nama" placeholder="Nama"><br>

    <input type="number" name="penghasilan" placeholder="Penghasilan"><br>
    <input type="number" name="umur" placeholder="Umur"><br>

    <select name="pekerjaan">
        <option value="3">Tetap</option>
        <option value="2">Kontrak</option>
        <option value="1">Tidak Tetap</option>
    </select><br>

    <select name="riwayat">
        <option value="5">Lancar</option>
        <option value="3">Cukup</option>
        <option value="1">Buruk</option>
    </select><br>

    <button type="submit">Hitung</button>
</form>