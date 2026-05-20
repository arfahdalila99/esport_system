<div class="row">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Senarai Tempat Sukan</h5>
                        <p class="card-subtitle mb-0">Pilih tempat untuk tempahan</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead>
                            <tr class="text-muted fw-semibold">
                                <th scope="col" class="ps-0">Nama Tempat</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Kapasiti</th>
                                <th scope="col">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <?php foreach ($venues as $v): ?>
                            <tr>
                                <td class="ps-0">
                                    <div class="d-flex align-items-center">
                                        <div class="ms-3">
                                            <h6 class="fw-semibold mb-1"><?= $v->name ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 fs-3"><?= $v->location ?></p>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-3 py-2 px-3 fw-semibold fs-2"><?= $v->capacity ?> Orang</span>
                                </td>
                                <td>
                                    <a href="<?= site_url('esport/book/Venue/'.$v->id) ?>" class="btn btn-success btn-sm">Tempah</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Senarai Alatan Sukan</h5>
                        <p class="card-subtitle mb-0">Pilih alatan untuk pinjaman</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle text-nowrap mb-0">
                        <thead>
                            <tr class="text-muted fw-semibold">
                                <th scope="col" class="ps-0">Nama Alatan</th>
                                <th scope="col">Kuantiti Tersedia</th>
                                <th scope="col">Keadaan</th>
                                <th scope="col">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top">
                            <?php foreach ($equipments as $e): ?>
                            <tr>
                                <td class="ps-0">
                                    <h6 class="fw-semibold mb-1"><?= $e->name ?></h6>
                                </td>
                                <td>
                                    <span class="badge bg-info rounded-3 py-2 px-3 fw-semibold fs-2"><?= $e->quantity ?> Unit</span>
                                </td>
                                <td><?= $e->condition ?></td>
                                <td>
                                    <?php if ($e->quantity > 0): ?>
                                    <a href="<?= site_url('esport/book/Equipment/'.$e->id) ?>" class="btn btn-success btn-sm">Pinjam</a>
                                    <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Kehabisan</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
