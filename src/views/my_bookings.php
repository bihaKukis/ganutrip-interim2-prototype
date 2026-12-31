<div class="toolbar"><h1>My Bookings</h1></div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Reference</th><th>Package</th><th>Date</th><th>Passengers</th><th>Total</th><th>Status</th><th>Review note</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?= esc($booking['reference_code']) ?></td>
                <td><?= esc($booking['package_name']) ?></td>
                <td><?= esc($booking['tour_date']) ?></td>
                <td><?= (int) $booking['passengers'] ?></td>
                <td><?= money((float) $booking['total_amount']) ?></td>
                <td><span class="badge <?= strtolower(str_replace(' ', '-', $booking['status'])) ?>"><?= esc($booking['status']) ?></span></td>
                <td><?= esc($booking['review_note'] ?? '-') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$bookings): ?><tr><td colspan="7" class="muted">No booking requests yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
