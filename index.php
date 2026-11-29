
<?php

require "koneksi.php";

// Fungsi untuk mengamankan tampilan
function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

// Proses tambah, ubah, dan hapus
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $aksi = $_POST["aksi"] ?? "";

    // TAMBAH DATA
    if ($aksi == "tambah") {

        $nis = trim($_POST["nis"] ?? "");
        $nama = trim($_POST["nama"] ?? "");
        $kelas = trim($_POST["kelas"] ?? "");
        $nilai = $_POST["nilai"] ?? "";

        if ($nis == "" || $nama == "" || $kelas == "" ||
            !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {

            die("Data tidak valid.");

        }

        $sql = "INSERT INTO siswa (nis, nama, kelas, nilai)
                VALUES (:nis, :nama, :kelas, :nilai)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nis" => $nis,
            ":nama" => $nama,
            ":kelas" => $kelas,
            ":nilai" => $nilai
        ]);

    }

    // UBAH DATA
    elseif ($aksi == "ubah") {

        $id = $_POST["id"] ?? "";
        $nis = trim($_POST["nis"] ?? "");
        $nama = trim($_POST["nama"] ?? "");
        $kelas = trim($_POST["kelas"] ?? "");
        $nilai = $_POST["nilai"] ?? "";

        if (!ctype_digit((string)$id) || $nis == "" ||
            $nama == "" || $kelas == "" ||
            !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {

            die("Data tidak valid.");

        }

        $sql = "UPDATE siswa
                SET nis = :nis,
                    nama = :nama,
                    kelas = :kelas,
                    nilai = :nilai
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nis" => $nis,
            ":nama" => $nama,
            ":kelas" => $kelas,
            ":nilai" => $nilai,
            ":id" => $id
        ]);

    }

    // HAPUS DATA
    elseif ($aksi == "hapus") {

        $id = $_POST["id"] ?? "";

        if (!ctype_digit((string)$id)) {
            die("ID tidak valid.");
        }

        $sql = "DELETE FROM siswa WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":id" => $id
        ]);

    }

    // Kembali ke halaman utama
    header("Location: index.php");
    exit;

}

// MENAMPILKAN DATA
$sql = "SELECT * FROM siswa ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$dataSiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Tambah Data Siswa</h2>

    <form method="POST">

        <input type="hidden" name="aksi" value="tambah">

        NIS:<br>
        <input type="text" name="nis" required>
        <br><br>

        Nama:<br>
        <input type="text" name="nama" required>
        <br><br>

        Kelas:<br>
        <input type="text" name="kelas" required>
        <br><br>

        Nilai:<br>
        <input type="number" name="nilai"
               min="0" max="100" step="0.01" required>
        <br><br>

        <button type="submit">Tambah Data</button>

    </form>

    <hr>

    <h2>Daftar Data Siswa</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($dataSiswa as $siswa): ?>

        <tr>

            <td><?= aman($siswa["id"]); ?></td>
            <td><?= aman($siswa["nis"]); ?></td>
            <td><?= aman($siswa["nama"]); ?></td>
            <td><?= aman($siswa["kelas"]); ?></td>
            <td><?= aman($siswa["nilai"]); ?></td>

            <td>

                <!-- Form ubah data -->
                <form method="POST">

                    <input type="hidden" name="aksi" value="ubah">

                    <input type="hidden" name="id"
                           value="<?= aman($siswa["id"]); ?>">

                    <input type="text" name="nis"
                           value="<?= aman($siswa["nis"]); ?>" required>

                    <input type="text" name="nama"
                           value="<?= aman($siswa["nama"]); ?>" required>

                    <input type="text" name="kelas"
                           value="<?= aman($siswa["kelas"]); ?>" required>

                    <input type="number" name="nilai"
                           min="0" max="100" step="0.01"
                           value="<?= aman($siswa["nilai"]); ?>" required>

                    <button type="submit">Ubah</button>

                </form>

                <!-- Form hapus data -->
                <form method="POST">

                    <input type="hidden" name="aksi" value="hapus">

                    <input type="hidden" name="id"
                           value="<?= aman($siswa["id"]); ?>">

                    <button type="submit">Hapus</button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>