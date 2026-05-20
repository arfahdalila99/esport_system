<div class="row">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Pengurusan Tempahan E-SPORT</h5>
                        <p class="card-subtitle mb-0">Kelulusan tempahan tempat dan pinjaman alatan</p>
                    </div>
                    <div>
                        <a href="<?= site_url('esport/admin/equipment') ?>" class="btn btn-primary">
                            <i class="ti ti-settings"></i> Urus Alatan Sukan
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
                                <th scope="col" class="ps-0">Pengguna</th>
                                <th scope="col">Jenis & Butiran</th>
                                <th scope="col">Tarikh</th>
                                <th scope="col">Status</th>
                                <th scope="col">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <?php if(empty($bookings)): ?>
                                <tr><td colspan="5" class="text-center">Tiada rekod tempahan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td class="ps-0">
                                        <h6 class="fw-semibold mb-1"><?= $b->user_id ?></h6>
                                        <p class="mb-0 fs-3 text-muted">Tujuan: <?= $b->purpose ?></p>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $b->booking_type == 'Venue' ? 'primary' : 'info' ?> rounded-3 py-1 px-2 fw-semibold mb-1">
                                            <?= $b->booking_type ?>
                                        </span><br>
                                        <span class="fw-bold"><?= $b->booking_type == 'Venue' ? $b->venue_name : $b->equipment_name ?></span>
                                    </td>
                                    <td>
                                        <p class="mb-0 fs-3">Mula: <?= date('d/m/Y h:i A', strtotime($b->start_date)) ?></p>
                                        <p class="mb-0 fs-3">Tamat: <?= date('d/m/Y h:i A', strtotime($b->end_date)) ?></p>
                                    </td>
                                    <td>
                                        <?php 
                                            $badge_class = 'warning';
                                            if ($b->status == 'Approved') $badge_class = 'success';
                                            if ($b->status == 'Rejected') $badge_class = 'danger';
                                        ?>
                                        <span class="badge bg-<?= $badge_class ?> rounded-3 py-1 px-2 fw-semibold">
                                            <?= $b->status ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($b->status == 'Pending'): ?>
                                            <form action="<?= site_url('esport/admin/approve/'.$b->id) ?>" method="POST" class="d-inline">
                                                <input type="hidden" name="remarks" value="Approved by Admin">
                                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Pasti untuk LULUSKAN tempahan ini?')">Lulus</button>
                                            </form>
                                            <form action="<?= site_url('esport/admin/reject/'.$b->id) ?>" method="POST" class="d-inline">
                                                <input type="hidden" name="remarks" value="Rejected by Admin">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Pasti untuk TOLAK tempahan ini?')">Tolak</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted fs-3">Telah diuruskan</span>
                                        <?php endif; ?>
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
