<?php
include 'header.php';

// Cek jika user tidak login atau bukan admin, redirect ke halaman login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin'){
    header("location: login.php");
    exit;
}

require_once 'config.php';

// Cek jika ada status update
if(isset($_GET['update'])){
    if($_GET['update'] == 'sukses'){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Status pendaftar berhasil diubah.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">Gagal mengubah status pendaftar.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    }
}

// Ambil semua data pendaftar
$sql = "SELECT * FROM calon_siswa ORDER BY id DESC";
$result = $mysqli->query($sql);

?>

<h2 class="mt-4 mb-4">Dashboard Admin - Data Calon Siswa</h2>
<p>Berikut adalah daftar calon siswa yang telah mendaftar. Klik tombol "Lihat Detail" untuk informasi lengkap.</p>

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama Lengkap / NISN</th>
                <th>Kontak</th>
                <th>Sekolah Asal</th>
                <th>Status</th>
                <th style="min-width: 300px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td>
                            <img src="uploads/<?php echo htmlspecialchars($row['path_foto']); ?>" alt="Foto" width="60" class="img-thumbnail">
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['nama_lengkap']); ?><br>
                            <small class="text-muted">NISN: <?php echo htmlspecialchars($row['nisn']); ?></small>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($row['email']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['nomor_telepon']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($row['sekolah_asal']); ?></td>
                        <td>
                            <?php 
                                $status = htmlspecialchars($row['status_penerimaan']);
                                $badge_class = 'bg-warning text-dark';
                                if ($status == 'Diterima') $badge_class = 'bg-success';
                                if ($status == 'Ditolak') $badge_class = 'bg-danger';
                                echo "<span class='badge {$badge_class}'>{$status}</span>";
                            ?>
                        </td>
                        <td class="d-flex flex-wrap align-items-center">
                            <button type="button" class="btn btn-info btn-sm me-2 mb-1" data-bs-toggle="modal" data-bs-target="#detailModal"
                                data-nisn="<?php echo htmlspecialchars($row['nisn']); ?>"
                                data-nama="<?php echo htmlspecialchars($row['nama_lengkap']); ?>"
                                data-ttl="<?php echo htmlspecialchars($row['tempat_lahir']) . ', ' . date('d F Y', strtotime($row['tanggal_lahir'])); ?>"
                                data-kelamin="<?php echo htmlspecialchars($row['jenis_kelamin']); ?>"
                                data-agama="<?php echo htmlspecialchars($row['agama']); ?>"
                                data-alamat="<?php echo htmlspecialchars($row['alamat']); ?>"
                                data-kontak="<?php echo htmlspecialchars($row['email']) . ' / ' . htmlspecialchars($row['nomor_telepon']); ?>"
                                data-sekolah="<?php echo htmlspecialchars($row['sekolah_asal']); ?>"
                                data-jurusan="<?php echo htmlspecialchars($row['pilihan_jurusan']); ?>"
                                data-ayah="<?php echo htmlspecialchars($row['nama_ayah']) . ' (' . htmlspecialchars($row['pekerjaan_ayah']) . ')'; ?>"
                                data-ibu="<?php echo htmlspecialchars($row['nama_ibu']) . ' (' . htmlspecialchars($row['pekerjaan_ibu']) . ')'; ?>"
                                data-foto="uploads/<?php echo htmlspecialchars($row['path_foto']); ?>"
                                data-ijazah="uploads/<?php echo htmlspecialchars($row['path_ijazah']); ?>"
                                data-nilai="uploads/<?php echo htmlspecialchars($row['path_nilai']); ?>">
                                Lihat Detail
                            </button>
                            <form action="proses/update_status.php" method="POST" class="d-flex mb-1">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <select name="status" class="form-select form-select-sm me-2">
                                    <option value="Menunggu Keputusan" <?php echo ($row['status_penerimaan'] == 'Menunggu Keputusan') ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="Diterima" <?php echo ($row['status_penerimaan'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                                    <option value="Ditolak" <?php echo ($row['status_penerimaan'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pendaftar.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Calon Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-4 text-center">
                <img id="modal-foto" src="" class="img-fluid rounded" alt="Foto Siswa">
            </div>
            <div class="col-md-8">
                <table class="table table-sm table-striped">
                    <tr><th>NISN</th><td id="modal-nisn"></td></tr>
                    <tr><th>Nama Lengkap</th><td id="modal-nama"></td></tr>
                    <tr><th>TTL</th><td id="modal-ttl"></td></tr>
                    <tr><th>Jenis Kelamin</th><td id="modal-kelamin"></td></tr>
                    <tr><th>Agama</th><td id="modal-agama"></td></tr>
                    <tr><th>Alamat</th><td id="modal-alamat"></td></tr>
                    <tr><th>Kontak Siswa</th><td id="modal-kontak"></td></tr>
                    <tr><th>Sekolah Asal</th><td id="modal-sekolah"></td></tr>
                    <tr><th>Pilihan Jurusan</th><td id="modal-jurusan"></td></tr>
                    <tr><th>Nama Ayah</th><td id="modal-ayah"></td></tr>
                    <tr><th>Nama Ibu</th><td id="modal-ibu"></td></tr>
                </table>
            </div>
        </div>
        <hr>
        <h5>Dokumen Terlampir</h5>
        <a id="modal-ijazah" href="" target="_blank" class="btn btn-outline-primary">Lihat Ijazah/SKL</a>
        <a id="modal-nilai" href="" target="_blank" class="btn btn-outline-info">Lihat Nilai</a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?php
if ($result) $result->free();
$mysqli->close();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var detailModal = document.getElementById('detailModal');
    detailModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        // Ambil data dari atribut data-*
        var nisn = button.getAttribute('data-nisn');
        var nama = button.getAttribute('data-nama');
        var ttl = button.getAttribute('data-ttl');
        var kelamin = button.getAttribute('data-kelamin');
        var agama = button.getAttribute('data-agama');
        var alamat = button.getAttribute('data-alamat');
        var kontak = button.getAttribute('data-kontak');
        var sekolah = button.getAttribute('data-sekolah');
        var jurusan = button.getAttribute('data-jurusan');
        var ayah = button.getAttribute('data-ayah');
        var ibu = button.getAttribute('data-ibu');
        var foto = button.getAttribute('data-foto');
        var ijazah = button.getAttribute('data-ijazah');
        var nilai = button.getAttribute('data-nilai');

        // Update konten modal
        var modal = this;
        modal.querySelector('#modal-nisn').textContent = nisn;
        modal.querySelector('#modal-nama').textContent = nama;
        modal.querySelector('#modal-ttl').textContent = ttl;
        modal.querySelector('#modal-kelamin').textContent = kelamin;
        modal.querySelector('#modal-agama').textContent = agama;
        modal.querySelector('#modal-alamat').textContent = alamat;
        modal.querySelector('#modal-kontak').textContent = kontak;
        modal.querySelector('#modal-sekolah').textContent = sekolah;
        modal.querySelector('#modal-jurusan').textContent = jurusan;
        modal.querySelector('#modal-ayah').textContent = ayah;
        modal.querySelector('#modal-ibu').textContent = ibu;
        modal.querySelector('#modal-foto').src = foto;
        modal.querySelector('#modal-ijazah').href = ijazah;
        modal.querySelector('#modal-nilai').href = nilai;
    });
});
</script>

<?php include 'footer.php'; ?>
