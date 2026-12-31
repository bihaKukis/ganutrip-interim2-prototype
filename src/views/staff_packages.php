<div class="layout">
    <aside class="sidebar">
        <h3>Staff Portal</h3>
        <a href="<?= esc(url('?page=staff-packages')) ?>">Manage Packages</a>
        <a href="<?= esc(url('?page=staff-bookings')) ?>">Manage Bookings</a>
    </aside>
    <section>
        <div class="toolbar">
            <div><h1>Manage Packages</h1><p class="muted">UC-001 · Add, update and delete tour packages.</p></div>
            <button class="btn btn-primary" type="button" onclick="document.getElementById('package-form').scrollIntoView()">Add Package</button>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Price</th><th>Duration</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($packages as $package): ?>
                    <tr>
                        <td><?= esc($package['name']) ?><br><span class="muted"><?= esc($package['location']) ?></span></td>
                        <td><?= money((float) $package['price_per_person']) ?></td>
                        <td><?= (int) $package['duration_hours'] ?> hours</td>
                        <td><?= $package['active'] ? 'Active' : 'Inactive' ?></td>
                        <td>
                            <a class="btn" href="<?= esc(url('?page=staff-packages&edit=' . (int) $package['id'])) ?>">Edit</a>
                            <form method="post" action="<?= esc(url('?page=delete-package')) ?>" style="display:inline" onsubmit="return confirm('Delete this package?')">
                                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $package['id'] ?>">
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <section class="panel" id="package-form" style="margin-top:24px">
            <h2><?= $editing ? 'Edit Package' : 'Add Package' ?></h2>
            <form method="post" action="<?= esc(url('?page=save-package')) ?>">
                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : '' ?>">
                <div class="grid" style="grid-template-columns:1fr 1fr">
                    <div class="field"><label>Name</label><input name="name" required value="<?= esc($editing['name'] ?? '') ?>"></div>
                    <div class="field"><label>Location</label><input name="location" required value="<?= esc($editing['location'] ?? '') ?>"></div>
                    <div class="field"><label>Price per person (RM)</label><input name="price" type="number" min="0" step="0.01" required value="<?= esc($editing['price_per_person'] ?? '') ?>"></div>
                    <div class="field"><label>Duration (hours)</label><input name="duration" type="number" min="1" required value="<?= esc($editing['duration_hours'] ?? 4) ?>"></div>
                    <div class="field"><label>Capacity (passengers)</label><input name="capacity" type="number" min="1" max="100" required value="<?= esc($editing['capacity'] ?? 12) ?>"></div>
                    <div class="field"><label>Departure time</label><input name="departure_time" type="time" required value="<?= esc($editing['departure_time'] ?? '09:00') ?>"></div>
                    <div class="field"><label>Departure jetty</label><input name="departure_jetty" required value="<?= esc($editing['departure_jetty'] ?? 'Jeti Syahbandar, Kuala Terengganu') ?>"></div>
                </div>
                <div class="field"><label>Description</label><textarea name="description" rows="3" required><?= esc($editing['description'] ?? '') ?></textarea></div>
                <div class="field"><label>Highlights (one per line)</label><textarea name="highlights" rows="4" required><?= esc($editing['highlights'] ?? '') ?></textarea></div>
                <div class="field"><label>Image URL</label><input name="image_url" required value="<?= esc($editing['image_url'] ?? '/assets/images/tour_redang_snorkeling_1798686107302.jpg') ?>"></div>
                <label><input name="active" type="checkbox" value="1" <?= ($editing['active'] ?? 1) ? 'checked' : '' ?>> Active</label>
                <div class="actions">
                    <button class="btn btn-primary" type="submit">Save Package</button>
                    <a class="btn" href="<?= esc(url('?page=staff-packages')) ?>">Cancel</a>
                </div>
            </form>
        </section>
    </section>
</div>
