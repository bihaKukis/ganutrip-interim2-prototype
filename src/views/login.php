<section class="panel auth-card">
    <h1>Log In</h1>
    <p class="muted">Prototype credentials are documented in <strong>README.md</strong>.</p>
    <form method="post" action="<?= esc(url('?page=authenticate')) ?>">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required></div>
        <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
        <button class="btn btn-primary" type="submit">Log In</button>
    </form>
</section>
