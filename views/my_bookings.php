<div class="row">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Senarai Tempahan Saya</h5>
                        <p class="card-subtitle mb-0">Status terkini tempahan tempat dan alatan</p>
                    </div>
                    <div>
                        <a href="<?= site_url('esport') ?>" class="btn btn-primary">Tempahan Baru</a>
                    </div>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <?= $this->session->flashdata('success') ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead>
                            <tr class="text-muted fw-semibold">
                                <th scope="col" class="ps-0">Jenis</th>
                                <th scope="col">Butiran Tempahan</th>
                                <th scope="col">Tarikh</th>
                                <th scope="col">Tujuan</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <?php if(empty($bookings)): ?>
                                <tr><td colspan="5" class="text-center">Tiada rekod tempahan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td class="ps-0">
                                        <span class="badge bg-<?= $b->booking_type == 'Venue' ? 'primary' : 'info' ?> rounded-3 py-1 px-2 fw-semibold">
                                            <?= $b->booking_type ?>
                                        </span>
                                    </td>
                                    <td>
                                        <h6 class="fw-semibold mb-1">
                                            <?= $b->booking_type == 'Venue' ? $b->venue_name : $b->equipment_name ?>
                                        </h6>
                                    </td>
                                    <td>
                                        <p class="mb-0 fs-3">Mula: <?= date('d/m/Y h:i A', strtotime($b->start_date)) ?></p>
                                        <p class="mb-0 fs-3">Tamat: <?= date('d/m/Y h:i A', strtotime($b->end_date)) ?></p>
                                    </td>
                                    <td><?= $b->purpose ?></td>
                                    <td>
                                        <?php 
                                            $badge_class = 'warning';
                                            if ($b->status == 'Approved') $badge_class = 'success';
                                            if ($b->status == 'Rejected') $badge_class = 'danger';
                                        ?>
                                        <span class="badge bg-<?= $badge_class ?> rounded-3 py-1 px-2 fw-semibold">
                                            <?= $b->status ?>
                                        </span>
                                        <?php if($b->remarks): ?>
                                            <p class="text-muted mt-1 mb-0 fs-2"><small><?= $b->remarks ?></small></p>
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
