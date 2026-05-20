<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Borang Tempahan <?= $type ?></h5>
                
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('esport/submit_booking') ?>" method="POST">
                    <input type="hidden" name="booking_type" value="<?= $type ?>">
                    <input type="hidden" name="item_id" value="<?= $item->id ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama <?= $type == 'Venue' ? 'Tempat' : 'Alatan' ?></label>
                        <input type="text" class="form-control" value="<?= $item->name ?>" readonly>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Tarikh/Masa Mula</label>
                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Tarikh/Masa Tamat</label>
                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="purpose" class="form-label">Tujuan</label>
                        <textarea class="form-control" id="purpose" name="purpose" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Hantar Tempahan</button>
                    <a href="<?= site_url('esport') ?>" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
