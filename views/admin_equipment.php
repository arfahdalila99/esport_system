<div class="row">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Pengurusan Alatan Sukan</h5>
                        <p class="card-subtitle mb-0">Tambah, kemaskini dan hapus jenis alatan sukan</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEquipmentModal">
                            <i class="ti ti-plus"></i> Tambah Alatan Baru
                        </button>
                        <a href="<?= site_url('esport/admin') ?>" class="btn btn-outline-secondary ms-2">
                            Kembali ke Tempahan
                        </a>
                    </div>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <?= $this->session->flashdata('success') ?>
                    </div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead>
                            <tr class="text-muted fw-semibold">
                                <th scope="col" class="ps-0">Nama Alatan</th>
                                <th scope="col">Kuantiti</th>
                                <th scope="col">Kondisi</th>
                                <th scope="col">Status</th>
                                <th scope="col">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <?php if(empty($equipment)): ?>
                                <tr><td colspan="5" class="text-center">Tiada rekod alatan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($equipment as $e): ?>
                                <tr>
                                    <td class="ps-0">
                                        <h6 class="fw-semibold mb-1"><?= $e->name ?></h6>
                                    </td>
                                    <td>
                                        <span class="fw-bold"><?= $e->quantity ?> unit</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary rounded-3 py-1 px-2 fw-semibold">
                                            <?= $e->condition ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                            $badge_class = 'success';
                                            if ($e->status == 'Unavailable') $badge_class = 'danger';
                                            if ($e->status == 'Maintenance') $badge_class = 'warning';
                                        ?>
                                        <span class="badge bg-<?= $badge_class ?> rounded-3 py-1 px-2 fw-semibold">
                                            <?= $e->status ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('esport/admin/delete_equipment/'.$e->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Pasti untuk HAPUS alatan ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Alatan -->
<div class="modal fade" id="addEquipmentModal" tabindex="-1" aria-labelledby="addEquipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEquipmentModalLabel">Tambah Alatan Sukan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('esport/admin/add_equipment') ?>" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Alatan</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Raket Tenis" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Kuantiti</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="condition" class="form-label">Kondisi</label>
                        <select class="form-select" id="condition" name="condition" required>
                            <option value="Good">Baik (Good)</option>
                            <option value="Fair">Sederhana (Fair)</option>
                            <option value="Poor">Rosak (Poor)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Available">Boleh Digunakan (Available)</option>
                            <option value="Unavailable">Tidak Boleh Digunakan (Unavailable)</option>
                            <option value="Maintenance">Dalam Penyelenggaraan (Maintenance)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Alatan</button>
                </div>
            </form>
        </div>
    </div>
</div>
