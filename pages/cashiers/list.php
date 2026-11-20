<?php
$pageTitle = 'Data Kasir';
$activePage = 'cashiers';
$pageStyles = ['cashiers-list.css'];
include '../../includes/header.php';
?>

<section class="table-panel">
    <div class="table-toolbar">
        <div>
            <h2 class="panel-title">Daftar kasir</h2>
            <p class="panel-copy">Tampilan pengelolaan petugas kasir.</p>
        </div>
        <div class="action-row">
            <input class="form-control search-box" type="search" placeholder="Cari kasir">
            <a class="btn btn-primary" href="<?= app_url('pages/cashiers/add.php'); ?>">Tambah kasir</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0 data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include_once '../../config/config.php';
                $counter = 1;
                $sql = "SELECT * FROM tabel_kasir";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <th scope="row"><?= $counter++ ?></th>
                    <td><?= $row["nama_kasir"] ?></td>
                    <td><?= $row["no_telp"] ?></td>
                    <td><?= $row["alamat"] ?></td>
                    <td><span class="badge badge-green">Aktif</span></td>
                    <td class="action-row">
                        <a class="btn btn-muted" href="<?= app_url('pages/cashiers/edit.php'); ?>">Edit</a>
                        <a class="btn btn-danger" href="#">Hapus</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>
