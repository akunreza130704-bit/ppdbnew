<?php defined('BASEPATH') or die("ip anda sudah tercatat oleh sistem kami"); ?>

<div class="section-header"></div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Data Akun Siswa</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-sm" id="table-1">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Nama Siswa</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Pastikan $koneksi sudah benar
                            if (!$koneksi) {
                                die("Koneksi gagal: " . mysqli_connect_error());
                            }

                            // Query dengan pengecekan error
                            $query = mysqli_query($koneksi, "SELECT * FROM siswa");
                            if (!$query) {
                                die("Query Error: " . mysqli_error($koneksi));
                            }

                            $no = 0;
                            while ($siswa = mysqli_fetch_assoc($query)) {
                                $no++;
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= htmlspecialchars($siswa['nama']); ?></td>
                                    <td><?= htmlspecialchars($siswa['nisn']); ?></td>
                                    <td><?= htmlspecialchars($siswa['password']); ?></td>
                                    <td><?= htmlspecialchars($siswa['kelas']); ?></td>
                                    <td>
                                        <?php if ($siswa['status'] == 1) { ?>
                                            <span class="badge badge-success">Aktif</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger">Non Aktif</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-edit<?= $no ?>">
                                            <i class="fas fa-edit"></i> Aktifkan
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="modal-edit<?= $no ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <form id="form-edit<?= $no ?>">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Data</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>" class="form-control" required>
                                                            <div class="form-group">
                                                                <label>Nama user</label>
                                                                <input type="text" name="nama" value="<?= htmlspecialchars($siswa['nama']); ?>" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Username</label>
                                                                <input type="text" name="no_siswa" value="<?= htmlspecialchars($siswa['nisn']); ?>" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Ganti Password</label>
                                                                <input type="text" name="password" value="<?= htmlspecialchars($siswa['nisn']); ?>" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <script>
                                    $('#form-edit<?= $no ?>').submit(function(e) {
                                        e.preventDefault();
                                        $.ajax({
                                            type: 'POST',
                                            url: 'mod_user/crud_user.php?pg=ubahsiswa',
                                            data: $(this).serialize(),
                                            success: function(data) {
                                                if (data == 'OK') {
                                                    iziToast.success({
                                                        title: 'OKee!',
                                                        message: 'Data Berhasil diubah',
                                                        position: 'topRight'
                                                    });
                                                    setTimeout(function() {
                                                        window.location.reload();
                                                    }, 2000);
                                                    $('#modal-edit<?= $no ?>').modal('hide');
                                                } else {
                                                    iziToast.error({
                                                        title: 'Maaf!',
                                                        message: 'Data Gagal diubah atau username sudah ada',
                                                        position: 'topRight'
                                                    });
                                                }
                                            }
                                        });
                                    });
                                </script>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
