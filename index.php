<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_poliklinik");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksi = $_POST["aksi"] ?? "";

    if ($aksi == "simpan") {
        $nama_poli = trim($_POST["nama_poli"] ?? "");
        $lokasi_gedung = trim($_POST["lokasi_gedung"] ?? "");
        $nomor_ruangan = trim($_POST["nomor_ruangan"] ?? "");
        $inventaris = trim($_POST["inventaris"] ?? "");

        if ($nama_poli != "" && $lokasi_gedung != "" && $nomor_ruangan != "") {
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO ruangan (nama_poli, lokasi_gedung, nomor_ruangan, inventaris)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "ssss",
                $nama_poli, $lokasi_gedung, $nomor_ruangan, $inventaris
            );

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Data ruangan berhasil ditambahkan.";
            } else {
                $pesan = "Gagal menambahkan data ruangan.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $pesan = "Nama poli, lokasi gedung, dan nomor ruangan wajib diisi.";
        }
    }

    elseif ($aksi == "edit") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
        $nama_poli = trim($_POST["nama_poli"] ?? "");
        $lokasi_gedung = trim($_POST["lokasi_gedung"] ?? "");
        $nomor_ruangan = trim($_POST["nomor_ruangan"] ?? "");
        $inventaris = trim($_POST["inventaris"] ?? "");

        if ($id !== false && $id !== null && $id > 0 &&
            $nama_poli != "" && $lokasi_gedung != "" &&
            $nomor_ruangan != "") {

            $stmt = mysqli_prepare($koneksi,
                "UPDATE ruangan
                 SET nama_poli = ?, lokasi_gedung = ?,
                     nomor_ruangan = ?, inventaris = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "ssssi",
                $nama_poli, $lokasi_gedung, $nomor_ruangan, $inventaris, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                $pesan = mysqli_stmt_affected_rows($stmt) >= 0
                    ? "Data ruangan berhasil diperbarui."
                    : "Gagal memperbarui data ruangan.";
            } else {
                $pesan = "Gagal memperbarui data ruangan.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $pesan = "Data tidak valid atau ada kolom wajib yang kosong.";
        }
    }

    elseif ($aksi == "hapus") {
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

        if ($id !== false && $id !== null && $id > 0) {
            $stmt = mysqli_prepare($koneksi,
                "DELETE FROM ruangan WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {
                $pesan = mysqli_stmt_affected_rows($stmt) > 0
                    ? "Data ruangan berhasil dihapus."
                    : "Data ruangan tidak ditemukan.";
            } else {
                $pesan = "Gagal menghapus data ruangan.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $pesan = "ID ruangan tidak valid.";
        }
    }
}

$edit_id = filter_var($_GET["edit"] ?? "", FILTER_VALIDATE_INT);
$mode_edit = false;

$ruangan_edit = [
    "nama_poli" => "",
    "lokasi_gedung" => "",
    "nomor_ruangan" => "",
    "inventaris" => ""
];

if ($edit_id !== false && $edit_id !== null && $edit_id > 0) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM ruangan WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $hasil_edit = mysqli_stmt_get_result($stmt);

    if ($data_edit = mysqli_fetch_assoc($hasil_edit)) {
        $ruangan_edit = $data_edit;
        $mode_edit = true;
    }

    mysqli_stmt_close($stmt);
}

$hasil = mysqli_query($koneksi, "SELECT * FROM ruangan ORDER BY id ASC");

if (!$hasil) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}

$data_ruangan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Poliklinik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Data Ruang Poliklinik</h1>

    <?php if ($pesan != ""): ?>
        <p class="success"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <h2><?= $mode_edit ? "Edit Ruangan" : "Tambah Ruangan" ?></h2>

    <form method="POST">
        <input type="hidden" name="aksi"
            value="<?= $mode_edit ? "edit" : "simpan" ?>">

        <?php if ($mode_edit): ?>
            <input type="hidden" name="id"
                value="<?= (int) $ruangan_edit["id"] ?>">
        <?php endif; ?>

        <label>Nama Poli</label>
        <select name="nama_poli" required>
            <option value="">-- Pilih --</option>
            <option value="Poli Umum"
                <?= $ruangan_edit["nama_poli"] == "Poli Umum" ? "selected" : "" ?>>
                Poli Umum
            </option>
            <option value="Poli Gigi"
                <?= $ruangan_edit["nama_poli"] == "Poli Gigi" ? "selected" : "" ?>>
                Poli Gigi
            </option>
        </select>

        <label>Lokasi Gedung</label>
        <input type="text" name="lokasi_gedung"
            placeholder="Contoh: Gedung A"
            value="<?= htmlspecialchars($ruangan_edit["lokasi_gedung"]) ?>"
            required>

        <label>Nomor Ruangan</label>
        <input type="text" name="nomor_ruangan"
            placeholder="Contoh: A-101"
            value="<?= htmlspecialchars($ruangan_edit["nomor_ruangan"]) ?>"
            required>

        <label>Inventaris Alat Medis</label>
        <textarea name="inventaris"
            placeholder="Contoh: Stetoskop, Tensimeter"><?= htmlspecialchars($ruangan_edit["inventaris"]) ?></textarea>

        <button type="submit">
            <?= $mode_edit ? "Simpan Perubahan" : "Simpan Data" ?>
        </button>

        <?php if ($mode_edit): ?>
            <a href="index.php">Batal Edit</a>
        <?php endif; ?>
    </form>

    <h2>Daftar Ruang Poliklinik</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Poli</th>
                <th>Lokasi Gedung</th>
                <th>Nomor Ruangan</th>
                <th>Inventaris Alat Medis</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($data_ruangan) > 0): ?>
                <?php foreach ($data_ruangan as $index => $ruangan): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($ruangan["nama_poli"]) ?></td>
                        <td><?= htmlspecialchars($ruangan["lokasi_gedung"]) ?></td>
                        <td><?= htmlspecialchars($ruangan["nomor_ruangan"]) ?></td>
                        <td><?= htmlspecialchars($ruangan["inventaris"] ?? "") ?></td>
                        <td>
                            <a class="edit"
                                href="index.php?edit=<?= (int) $ruangan["id"] ?>">
                                Edit
                            </a>

                            <form method="POST" style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id"
                                    value="<?= (int) $ruangan["id"] ?>">
                                <button class="hapus" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data ruangan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>