<a href="<?= esc(url('?page=home')) ?>" class="muted">← Back to packages</a>
<div class="layout" style="margin-top:18px">
    <article class="card">
        <img class="card-image" src="<?= esc(asset_url($package['image_url'])) ?>" alt="<?= esc($package['name']) ?>">
        <div class="card-body">
            <h1><?= esc($package['name']) ?></h1>
            <p class="muted"><?= esc($package['location']) ?></p>
            <p><?= esc($package['description']) ?></p>
            <ul><?php foreach (explode("\n", $package['highlights']) as $highlight): ?><li><?= esc(trim($highlight)) ?></li><?php endforeach; ?></ul>
        </div>
    </article>
    <section class="panel">
        <h2>Check Availability</h2>
        <p class="muted"><?= esc($package['duration_hours']) ?> hours · departure <?= esc($package['departure_time']) ?> · <?= esc($package['departure_jetty']) ?></p>
        <form method="post" action="<?= esc(url('?page=availability')) ?>">
            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
            <div class="field"><label for="tour_date">Preferred tour date</label><input id="tour_date" name="tour_date" type="date" required value="<?= esc($_POST['tour_date'] ?? date('Y-m-d', strtotime('+7 days'))) ?>"></div>
            <div class="field"><label for="passengers">Number of passengers</label><input id="passengers" name="passengers" type="number" min="1" max="<?= (int) $package['capacity'] ?>" required value="<?= esc($_POST['passengers'] ?? 2) ?>"></div>
            <button class="btn btn-primary" type="submit">Check Availability</button>
        </form>
        <?php if (isset($availability)): ?>
            <div class="alert <?= $availability['ok'] ? 'success' : 'error' ?>">
                <?= esc($availability['message']) ?>
            </div>
            <?php if ($availability['ok']): ?>
                <form method="post" action="<?= esc(url('?page=booking')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                    <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                    <input type="hidden" name="tour_date" value="<?= esc($availability['tour_date']) ?>">
                    <input type="hidden" name="passengers" value="<?= (int) $availability['passengers'] ?>">
                    <button class="btn btn-primary" type="submit">Proceed to Booking</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
