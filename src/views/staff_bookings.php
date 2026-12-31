<div class="layout">
    <aside class="sidebar">
        <h3>Staff Portal</h3>
        <a href="<?= esc(url('?page=staff-packages')) ?>">Manage Packages</a>
        <a href="<?= esc(url('?page=staff-bookings')) ?>">Manage Bookings</a>
    </aside>
    <section>
        <h1>Manage Bookings</h1>
        <p class="muted">UC-003 · Review customer booking requests.</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Reference</th><th>Customer</th><th>Package</th><th>Date / Pax</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= esc($booking['reference_code']) ?></td>
                        <td><?= esc($booking['customer_name']) ?><br><span class="muted"><?= esc($booking['customer_phone']) ?></span></td>
                        <td><?= esc($booking['package_name']) ?></td>
                        <td><?= esc($booking['tour_date']) ?><br><?= (int) $booking['passengers'] ?> pax</td>
                        <td><?= money((float) $booking['total_amount']) ?></td>
                        <td><span class="badge <?= strtolower(str_replace(' ', '-', $booking['status'])) ?>"><?= esc($booking['status']) ?></span></td>
                        <td>
                            <?php if ($booking['status'] === 'Pending Review'): ?>
                                <?php if (!empty($booking['receipt_path'])): ?>
                                    <a class="btn" href="<?= esc(asset_url($booking['receipt_path'])) ?>" target="_blank" rel="noopener">View Receipt</a>
                                <?php else: ?><span class="muted">No receipt</span><?php endif; ?>
                                <form method="post" action="<?= esc(url('?page=review-booking')) ?>" style="display:inline">
                                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                    <input type="hidden" name="status" value="Approved">
                                    <input type="text" name="review_note" placeholder="Review note" style="max-width:180px">
                                    <button class="btn" type="submit">Approve</button>
                                </form>
                                <form method="post" action="<?= esc(url('?page=review-booking')) ?>" style="display:inline">
                                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                    <input type="hidden" name="status" value="Rejected">
                                    <input type="text" name="review_note" placeholder="Review note" style="max-width:180px">
                                    <button class="btn btn-danger" type="submit">Reject</button>
                                </form>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$bookings): ?><tr><td colspan="7" class="muted">No bookings received.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
