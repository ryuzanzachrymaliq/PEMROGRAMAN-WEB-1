<?php
include 'koneksi.php';

$isAdmin = ($_SESSION['user']['role'] == 'admin');

if ($isAdmin && isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $res = mysqli_query($conn, "SELECT foto_sekolah FROM studies WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if ($row['foto_sekolah'] && file_exists("uploads/" . $row['foto_sekolah'])) {
        unlink("uploads/" . $row['foto_sekolah']);
    }
    
    mysqli_query($conn, "DELETE FROM studies WHERE id=$id");
    echo "<script>location='index.php?hal=studies_crud';</script>";
}

if ($isAdmin && isset($_POST['save'])) {
    $id         = $_POST['id'];
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $idlevel    = $_POST['idlevel'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tahun      = $_POST['tahun_lulus'];
    
    $foto       = $_FILES['foto']['name'];
    $tmp        = $_FILES['foto']['tmp_name'];

    if (!empty($id)) { // Logic Update
        if (!empty($foto)) {
            move_uploaded_file($tmp, "uploads/" . $foto);
            $q = "UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$keterangan', tahun_lulus='$tahun', foto_sekolah='$foto' WHERE id=$id";
        } else {
            $q = "UPDATE studies SET nama='$nama', idlevel='$idlevel', keterangan='$keterangan', tahun_lulus='$tahun' WHERE id=$id";
        }
    } else { // Logic Insert
        if (!empty($foto)) move_uploaded_file($tmp, "uploads/" . $foto);
        $q = "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES ('$nama', '$idlevel', '$keterangan', '$tahun', '$foto')";
    }
    
    mysqli_query($conn, $q);
    echo "<script>location='index.php?hal=studies_crud';</script>";
}

// Data buat Edit
$edit = ['id'=>'', 'nama'=>'', 'idlevel'=>'', 'keterangan'=>'', 'tahun_lulus'=>'', 'foto_sekolah'=>''];
if (isset($_GET['edit'])) {
    $res_edit = mysqli_query($conn, "SELECT * FROM studies WHERE id=".$_GET['edit']);
    $edit = mysqli_fetch_assoc($res_edit);
}

// Ambil data untuk List & Dropdown
$data_studies = mysqli_query($conn, "SELECT studies.*, level.nama as jenjang FROM studies JOIN level ON studies.idlevel = level.id ORDER BY tahun_lulus DESC");
$data_level   = mysqli_query($conn, "SELECT * FROM level");
?>

<style>
    .text-truncate-custom {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="main-content-area shadow-lg">
    <h2 class="text-glow mb-4">My Studies History</h2>

    <?php if ($isAdmin): ?>
    <div class="card bg-dark border-info mb-5">
        <div class="card-body">
            <h5 class="text-info mb-3"><?= $edit['id'] ? 'Edit' : 'Tambah' ?> Riwayat</h5>
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="id" value="<?= $edit['id'] ?>">
                <div class="col-md-6">
                    <label class="small text-info">Nama Sekolah</label>
                    <input type="text" name="nama" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: SMKN 1 Depok" value="<?= $edit['nama'] ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="small text-info">Jenjang</label>
                    <select name="idlevel" class="form-select bg-dark text-white border-secondary" required>
                        <option value="">-- Pilih --</option>
                        <?php while($lv = mysqli_fetch_assoc($data_level)): ?>
                            <option value="<?= $lv['id'] ?>" <?= ($lv['id'] == $edit['idlevel']) ? 'selected' : '' ?>><?= $lv['nama'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small text-info">Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" class="form-control bg-dark text-white border-secondary" placeholder="Tahun" value="<?= $edit['tahun_lulus'] ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="small text-info">Keterangan (Jurusan / Prestasi)</label>
                    <textarea name="keterangan" class="form-control bg-dark text-white border-secondary" placeholder="Jelaskan pengalaman lu di sini..." rows="2"><?= $edit['keterangan'] ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="small text-info">Update Foto Sekolah</label>
                    <input type="file" name="foto" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" name="save" class="btn btn-info w-100 fw-bold text-dark">Simpan Riwayat</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover border-info align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Visual</th>
                    <th>Sekolah</th>
                    <th>Jenjang</th>
                    <th>Keterangan</th>
                    <th>Tahun</th>
                    <?php if ($isAdmin): ?><th>Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody class="text-white-50">
                <?php while($s = mysqli_fetch_assoc($data_studies)): ?>
                <tr>
                    <td>
                        <?php if(!empty($s['foto_sekolah'])): ?>
                            <img src="uploads/<?= $s['foto_sekolah'] ?>" width="60" class="rounded border border-info shadow-sm">
                        <?php else: ?>
                            <div class="rounded border border-secondary bg-dark text-center" style="width:60px; height:45px; line-height:45px; font-size:10px;">No Pic</div>
                        <?php endif; ?>
                    </td>
                    <td class="text-white fw-bold"><?= $s['nama'] ?></td>
                    <td><span class="badge bg-info text-dark"><?= $s['jenjang'] ?></span></td>
                    <td class="small">
                        <div class="text-truncate-custom" title="<?= $s['keterangan'] ?>">
                            <?= $s['keterangan'] ? $s['keterangan'] : '-' ?>
                        </div>
                    </td>
                    <td><?= $s['tahun_lulus'] ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="index.php?hal=studies_crud&edit=<?= $s['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?hal=studies_crud&delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus riwayat ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>