<a href="<?= esc(url('?page=package&id=' . (int) $package['id'])) ?>" class="muted">← Change search</a>
<section class="panel" style="max-width:720px;margin:18px auto">
    <h1>Submit Booking</h1>
    <p class="muted"><?= esc($package['name']) ?> · <?= esc($tour_date) ?> · <?= (int) $passengers ?> passenger(s)</p>
    <p><strong>Total:</strong> <?= money((float) $package['price_per_person'] * (int) $passengers) ?></p>
    <form method="post" action="<?= esc(url('?page=submit-booking')) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
        <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
        <input type="hidden" name="tour_date" value="<?= esc($tour_date) ?>">
        <input type="hidden" name="passengers" value="<?= (int) $passengers ?>">
        <div class="field"><label for="customer_phone">Contact phone</label><input id="customer_phone" name="customer_phone" required value="<?= esc($user['phone'] ?? '') ?>"></div>
        <div class="field"><label for="notes">Notes (optional)</label><textarea id="notes" name="notes" rows="4"></textarea></div>
        <div class="field">
            <label>Business QR payment</label>
            <img src="<?= esc(asset_url('assets/images/qr-payment.svg')) ?>" alt="Business QR payment placeholder" style="width:220px;max-width:100%">
        </div>
        <div class="field"><label for="receipt">Upload payment receipt (JPG/PNG, maximum 20 MB)</label><input id="receipt" name="receipt" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></div>
        <button class="btn btn-primary" type="submit">Confirm Booking Request</button>
    </form>
</section>
