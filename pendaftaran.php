<?php include 'header.php'; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3>Formulir Pendaftaran Siswa Baru</h3>
            </div>
            <div class="card-body">
                <p class="card-text">Silakan isi semua data dengan lengkap dan benar.</p>
                <?php 
                if(isset($_GET['status'])){
                    if($_GET['status'] == 'sukses'){
                        echo '<div class="alert alert-success">Pendaftaran berhasil! Data Anda telah kami terima.</div>';
                    } else if ($_GET['status'] == 'gagal') {
                        $error_msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'Terjadi kesalahan, silakan coba lagi.';
                        echo '<div class="alert alert-danger">Pendaftaran gagal. ' . $error_msg . '</div>';
                    }
                }
                ?>
                <form action="proses/proses_pendaftaran.php" method="post" enctype="multipart/form-data">
                    
                    <h5 class="mt-3">Data Diri Calon Siswa</h5>
                    <hr>
                    <div class="mb-3"><label for="nama_lengkap" class="form-label">Nama Lengkap</label><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="tempat_lahir" class="form-label">Tempat Lahir</label><input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required></div>
                        <div class="col-md-6 mb-3"><label for="tanggal_lahir" class="form-label">Tanggal Lahir</label><input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="laki-laki" value="Laki-laki" checked><label class="form-check-label" for="laki-laki">Laki-laki</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan"><label class="form-check-label" for="perempuan">Perempuan</label></div>
                    </div>
                    <div class="mb-3"><label for="agama" class="form-label">Agama</label><input type="text" class="form-control" id="agama" name="agama" required></div>
                    <div class="mb-3"><label for="alamat" class="form-label">Alamat Lengkap</label><textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="nomor_telepon" class="form-label">Nomor Telepon/HP Siswa</label><input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" required></div>
                        <div class="col-md-6 mb-3"><label for="email" class="form-label">Email Siswa</label><input type="email" class="form-control" id="email" name="email" required></div>
                    </div>

                    <h5 class="mt-4">Data Akademik</h5>
                    <hr>
                    <div class="mb-3">
                        <label for="nisn" class="form-label">NISN (Nomor Induk Siswa Nasional)</label>
                        <input type="text" class="form-control" id="nisn" name="nisn" required pattern="[0-9]{10}" title="NISN harus terdiri dari 10 digit angka">
                    </div>
                    <div class="mb-3"><label for="sekolah_asal" class="form-label">Sekolah Asal</label><input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" required></div>
                    <div class="mb-3">
                        <label for="pilihan_jurusan" class="form-label">Pilihan Jurusan</label>
                        <select class="form-select" name="pilihan_jurusan" id="pilihan_jurusan" required>
                            <option value="" selected disabled>-- Pilih Jurusan --</option>
                            <option value="IPA">IPA (Ilmu Pengetahuan Alam)</option>
                            <option value="IPS">IPS (Ilmu Pengetahuan Sosial)</option>
                            <option value="Bahasa">Bahasa</option>
                        </select>
                    </div>

                    <h5 class="mt-4">Data Orang Tua / Wali</h5>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="nama_ayah" class="form-label">Nama Ayah</label><input type="text" class="form-control" id="nama_ayah" name="nama_ayah" required></div>
                        <div class="col-md-6 mb-3"><label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label><input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" required></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="nama_ibu" class="form-label">Nama Ibu</label><input type="text" class="form-control" id="nama_ibu" name="nama_ibu" required></div>
                        <div class="col-md-6 mb-3"><label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label><input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" required></div>
                    </div>

                    <h5 class="mt-4">Upload Dokumen</h5>
                    <hr>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Pas Foto (3x4)</label>
                        <input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg, image/png" required>
                        <div class="form-text">Format: JPG, PNG. Maksimal 1MB.</div>
                    </div>
                    <div class="mb-3">
                        <label for="ijazah" class="form-label">Scan Ijazah / Surat Keterangan Lulus (SKL)</label>
                        <input class="form-control" type="file" id="ijazah" name="ijazah" accept="application/pdf, image/jpeg, image/png" required>
                        <div class="form-text">Format: PDF, JPG, PNG. Maksimal 2MB.</div>
                    </div>
                    <div class="mb-3">
                        <label for="nilai" class="form-label">Scan Rapor / Daftar Nilai</label>
                        <input class="form-control" type="file" id="nilai" name="nilai" accept="application/pdf, image/jpeg, image/png" required>
                        <div class="form-text">Format: PDF, JPG, PNG. Maksimal 2MB.</div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>