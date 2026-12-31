<?php $hero = '/assets/images/hero_kt_jetty_1798686106125.jpg'; ?>
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow">Kuala Terengganu, Malaysia</div>
        <h1>Book local island and river boat tours easily.</h1>
        <p>Browse GanuTrip boat tour packages, check availability, and submit a booking through one simple web platform.</p>
        <div class="actions">
            <a class="btn btn-primary" href="#tour-packages">Browse Packages</a>
            <?php if (!$user): ?><a class="btn" href="<?= esc(url('?page=login')) ?>">Customer / Staff Login</a><?php endif; ?>
        </div>
    </div>
    <div class="hero-image" style="background-image:url('<?= esc(asset_url($hero)) ?>')"></div>
</section>

<section id="tour-packages">
    <div class="section-head">
        <div>
            <h2>Available Boat Tour Packages</h2>
            <p class="muted">Search and select a package for your preferred date.</p>
        </div>
        <span class="muted"><?= count($packages) ?> packages available</span>
    </div>
    <div class="grid">
        <?php foreach ($packages as $package): ?>
            <article class="card">
                <img class="card-image" src="<?= esc(asset_url($package['image_url'])) ?>" alt="<?= esc($package['name']) ?>">
                <div class="card-body">
                    <h3><?= esc($package['name']) ?></h3>
                    <p class="muted"><?= esc($package['location']) ?></p>
                    <p><span class="price"><?= money((float) $package['price_per_person']) ?></span> / person</p>
                    <a class="btn btn-primary" href="<?= esc(url('?page=package&id=' . (int) $package['id'])) ?>">View Package</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
