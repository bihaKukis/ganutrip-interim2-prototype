<section class="panel auth-card">
    <h1>Create Customer Account</h1>
    <p class="muted">Registration is required before submitting a booking.</p>
    <form method="post" action="<?= esc(url('?page=create-account')) ?>">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
        <div class="field"><label for="name">Full name</label><input id="name" name="name" required></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required></div>
        <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" required></div>
        <div class="field"><label for="password">Password (minimum 6 characters)</label><input id="password" name="password" type="password" minlength="6" required></div>
        <button class="btn btn-primary" type="submit">Create Account</button>
    </form>
</section>
