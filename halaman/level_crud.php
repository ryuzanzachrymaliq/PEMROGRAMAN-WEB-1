<?php
include 'koneksi.php';

$isAdmin = ($_SESSION['user']['role'] == 'admin');

if ($isAdmin && isset($_POST['save'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = $_POST['id'];
        mysqli_query($conn, "UPDATE level SET nama='$nama' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO level (nama) VALUES ('$nama')");
    }
    echo "<script>window.location.href='index.php?hal=level_crud';</script>";
}

if ($isAdmin && isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM level WHERE id=$id");
    echo "<script>window.location.href='index.php?hal=level_crud';</script>";
}

$edit_data = ['id' => '', 'nama' => ''];
if ($isAdmin && isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM level WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

$levels = mysqli_query($conn, "SELECT * FROM level");
?>

<div class="p-2">
    <h2 class="text-glow mb-4">Level Pendidikan</h2>

    <?php if ($isAdmin): ?>
    <div class="card card-custom p-4 mb-5" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(50, 251, 226, 0.2); border-radius: 15px;">
        <form method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <div class="col-md-9">
                <label class="form-label small text-info">Nama Jenjang (TK, SD, SMP, dsb)</label>
                <input type="text" name="nama" class="form-control bg-dark text-white border-info" 
                       value="<?= $edit_data['nama'] ?>" required placeholder="Masukkan jenjang...">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" name="save" class="btn btn-info w-100 fw-bold text-dark">
                    <?= $edit_data['id'] ? 'Update Data' : 'Tambah Level' ?>
                </button>
            </div>
        </form>
    </div>
    <?php else: ?>
        <div class="alert alert-info bg-dark border-info text-info small mb-4" style="opacity: 0.7;">
            <i class="bi bi-info-circle me-2"></i> Mode View-Only (Hanya Admin yang dapat mengelola data level).
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="10%">ID</th>
                    <th>Nama Level</th>
                    <?php if ($isAdmin): ?>
                        <th width="20%" class="text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="text-white-50">
                <?php while($row = mysqli_fetch_assoc($levels)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td class="text-white"><?= $row['nama'] ?></td>
                    
                    <?php if ($isAdmin): ?>
                    <td class="text-center">
                        <a href="index.php?hal=level_crud&edit=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning me-2">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <a href="index.php?hal=level_crud&delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('Yakin mau hapus?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>