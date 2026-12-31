<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$page = (string) ($_GET['page'] ?? 'home');
$post = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($page === 'logout') {
    session_destroy();
    redirect('/?page=home');
}

if ($post && in_array($page, ['authenticate', 'create-account', 'save-package', 'delete-package', 'review-booking', 'submit-booking', 'availability', 'booking'], true)) {
    verify_csrf();
}

switch ($page) {
    case 'home':
        $packages = $pdo->query("SELECT * FROM tour_packages WHERE active = 1 ORDER BY id")->fetchAll();
        render('home', ['title' => 'Home', 'packages' => $packages]);
        break;

    case 'package':
        $statement = $pdo->prepare('SELECT * FROM tour_packages WHERE id = ? AND active = 1');
        $statement->execute([(int) ($_GET['id'] ?? 0)]);
        $package = $statement->fetch();
        if (!$package) {
            http_response_code(404);
            exit('Package not found.');
        }
        render('package', ['title' => $package['name'], 'package' => $package]);
        break;

    case 'availability':
        $packageId = (int) ($_POST['package_id'] ?? 0);
        $tourDate = (string) ($_POST['tour_date'] ?? '');
        $passengers = (int) ($_POST['passengers'] ?? 0);
        $statement = $pdo->prepare('SELECT * FROM tour_packages WHERE id = ? AND active = 1');
        $statement->execute([$packageId]);
        $package = $statement->fetch();
        $availability = ['ok' => false, 'message' => 'Invalid package or search details.', 'tour_date' => $tourDate, 'passengers' => $passengers];
        if ($package && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tourDate) && $tourDate >= date('Y-m-d') && $passengers > 0 && $passengers <= (int) $package['capacity']) {
            $statement = $pdo->prepare(
                'SELECT COALESCE(SUM(passengers), 0) FROM bookings
                 WHERE package_id = ? AND tour_date = ? AND status <> "Rejected"'
            );
            $statement->execute([$packageId, $tourDate]);
            $reserved = (int) $statement->fetchColumn();
            $remaining = (int) $package['capacity'] - $reserved;
            $availability = [
                'ok' => $remaining >= $passengers,
                'message' => $remaining >= $passengers
                    ? 'Package available. ' . $remaining . ' seat(s) remaining.'
                    : 'Not enough seats. Only ' . max(0, $remaining) . ' seat(s) remaining.',
                'tour_date' => $tourDate,
                'passengers' => $passengers,
            ];
        }
        render('package', ['title' => $package['name'] ?? 'Availability', 'package' => $package, 'availability' => $availability]);
        break;

    case 'booking':
        $user = require_role('customer');
        $packageId = (int) ($_POST['package_id'] ?? 0);
        $tourDate = (string) ($_POST['tour_date'] ?? '');
        $passengers = (int) ($_POST['passengers'] ?? 0);
        $statement = $pdo->prepare('SELECT * FROM tour_packages WHERE id = ? AND active = 1');
        $statement->execute([$packageId]);
        $package = $statement->fetch();
        if (!$package || !$tourDate || $passengers < 1 || $passengers > 12) {
            flash('Please check the package, date and passenger count.', 'error');
            redirect('/?page=home');
        }
        render('booking', ['title' => 'Submit Booking', 'package' => $package, 'tour_date' => $tourDate, 'passengers' => $passengers]);
        break;

    case 'submit-booking':
        $user = require_role('customer');
        $packageId = (int) ($_POST['package_id'] ?? 0);
        $tourDate = (string) ($_POST['tour_date'] ?? '');
        $passengers = (int) ($_POST['passengers'] ?? 0);
        $phone = trim((string) ($_POST['customer_phone'] ?? ''));
        $statement = $pdo->prepare('SELECT price_per_person FROM tour_packages WHERE id = ? AND active = 1');
        $statement->execute([$packageId]);
        $package = $statement->fetch();
        if (!$package || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tourDate) || $tourDate < date('Y-m-d') || $passengers < 1 || $passengers > (int) $package['capacity'] || $phone === '') {
            flash('Booking details are invalid.', 'error');
            redirect('/?page=home');
        }
        $statement = $pdo->prepare(
            'SELECT COALESCE(SUM(passengers), 0) FROM bookings
             WHERE package_id = ? AND tour_date = ? AND status <> "Rejected"'
        );
        $statement->execute([$packageId, $tourDate]);
        $reserved = (int) $statement->fetchColumn();
        if ($reserved + $passengers > (int) $package['capacity']) {
            flash('Not enough seats for this booking.', 'error');
            redirect('/?page=package&id=' . $packageId);
        }
        $receiptPath = null;
        if (!empty($_FILES['receipt']['name'])) {
            $file = $_FILES['receipt'];
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 20 * 1024 * 1024 || !isset($allowed[$file['type']])) {
                flash('Receipt must be JPG or PNG and smaller than 20 MB.', 'error');
                redirect('/?page=package&id=' . $packageId);
            }
            $uploadDir = dirname(__DIR__) . '/public/uploads/receipts';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $receiptPath = '/uploads/receipts/' . bin2hex(random_bytes(8)) . '.' . $allowed[$file['type']];
            move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/public' . $receiptPath);
        }
        $reference = 'GT-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        $statement = $pdo->prepare(
            'INSERT INTO bookings (reference_code, customer_id, package_id, tour_date, passengers, customer_phone, notes, total_amount, receipt_path)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([
            $reference,
            (int) $user['id'],
            $packageId,
            $tourDate,
            $passengers,
            $phone,
            trim((string) ($_POST['notes'] ?? '')),
            (float) $package['price_per_person'] * $passengers,
            $receiptPath,
        ]);
        flash('Booking request ' . $reference . ' has been submitted.');
        redirect('/?page=my-bookings');
        break;

    case 'my-bookings':
        $user = require_role('customer');
        $statement = $pdo->prepare(
            'SELECT b.*, p.name AS package_name FROM bookings b JOIN tour_packages p ON p.id = b.package_id WHERE b.customer_id = ? ORDER BY b.created_at DESC'
        );
        $statement->execute([(int) $user['id']]);
        render('my_bookings', ['title' => 'My Bookings', 'bookings' => $statement->fetchAll()]);
        break;

    case 'staff-packages':
        require_role('staff');
        $packages = $pdo->query('SELECT * FROM tour_packages ORDER BY id DESC')->fetchAll();
        $editing = null;
        if (!empty($_GET['edit'])) {
            $statement = $pdo->prepare('SELECT * FROM tour_packages WHERE id = ?');
            $statement->execute([(int) $_GET['edit']]);
            $editing = $statement->fetch() ?: null;
        }
        render('staff_packages', ['title' => 'Manage Packages', 'packages' => $packages, 'editing' => $editing]);
        break;

    case 'save-package':
        require_role('staff');
        $id = (int) ($_POST['id'] ?? 0);
        $values = [
            trim((string) ($_POST['name'] ?? '')),
            trim((string) ($_POST['location'] ?? '')),
            (float) ($_POST['price'] ?? 0),
            (int) ($_POST['duration'] ?? 0),
            (int) ($_POST['capacity'] ?? 12),
            (string) ($_POST['departure_time'] ?? ''),
            trim((string) ($_POST['departure_jetty'] ?? '')),
            trim((string) ($_POST['description'] ?? '')),
            trim((string) ($_POST['highlights'] ?? '')),
            trim((string) ($_POST['image_url'] ?? '')),
            isset($_POST['active']) ? 1 : 0,
        ];
        if (in_array('', [$values[0], $values[1], $values[6], $values[7], $values[8], $values[9]], true) || $values[2] < 0 || $values[3] < 1 || $values[4] < 1) {
            flash('Please complete all package fields.', 'error');
            redirect('/?page=staff-packages');
        }
        if ($id) {
            $statement = $pdo->prepare('UPDATE tour_packages SET name=?, location=?, price_per_person=?, duration_hours=?, capacity=?, departure_time=?, departure_jetty=?, description=?, highlights=?, image_url=?, active=? WHERE id=?');
            $statement->execute([...$values, $id]);
            flash('Package updated.');
        } else {
            $statement = $pdo->prepare('INSERT INTO tour_packages (name, location, price_per_person, duration_hours, capacity, departure_time, departure_jetty, description, highlights, image_url, active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $statement->execute($values);
            flash('Package added.');
        }
        redirect('/?page=staff-packages');
        break;

    case 'delete-package':
        require_role('staff');
        $statement = $pdo->prepare('DELETE FROM tour_packages WHERE id = ?');
        $statement->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Package deleted.');
        redirect('/?page=staff-packages');
        break;

    case 'staff-bookings':
        require_role('staff');
        $bookings = $pdo->query(
            'SELECT b.*, u.name AS customer_name, p.name AS package_name FROM bookings b JOIN users u ON u.id=b.customer_id JOIN tour_packages p ON p.id=b.package_id ORDER BY b.created_at DESC'
        )->fetchAll();
        render('staff_bookings', ['title' => 'Manage Bookings', 'bookings' => $bookings]);
        break;

    case 'review-booking':
        require_role('staff');
        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, ['Approved', 'Rejected'], true)) {
            http_response_code(400);
            exit('Invalid booking status.');
        }
        $statement = $pdo->prepare(
            'UPDATE bookings SET status=?, reviewed_at=NOW(), review_note=? WHERE id=?'
        );
        $statement->execute([
            $status,
            trim((string) ($_POST['review_note'] ?? '')),
            (int) ($_POST['id'] ?? 0),
        ]);
        flash('Booking ' . strtolower($status) . '.');
        redirect('/?page=staff-bookings');
        break;

    case 'login':
        render('login', ['title' => 'Log In']);
        break;

    case 'register':
        render('register', ['title' => 'Register']);
        break;

    case 'create-account':
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || strlen($password) < 6) {
            flash('Please complete valid registration details.', 'error');
            redirect('/?page=register');
        }
        $statement = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $statement->execute([$email]);
        if ($statement->fetch()) {
            flash('This email is already registered.', 'error');
            redirect('/?page=register');
        }
        $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash, phone, role) VALUES (?, ?, ?, ?, "customer")');
        $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]);
        flash('Registration successful. Please log in.');
        redirect('/?page=login');
        break;

    case 'authenticate':
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $statement = $pdo->prepare('SELECT id, name, email, password_hash, phone, role FROM users WHERE email = ?');
        $statement->execute([$email]);
        $account = $statement->fetch();
        if (!$account || !password_verify($password, $account['password_hash'])) {
            flash('Email atau password tidak sah.', 'error');
            redirect('/?page=login');
        }
        $_SESSION['user'] = [
            'id' => (int) $account['id'],
            'name' => $account['name'],
            'email' => $account['email'],
            'phone' => $account['phone'],
            'role' => $account['role'],
        ];
        redirect($account['role'] === 'staff' ? '/?page=staff-packages' : '/?page=home');
        break;

    default:
        http_response_code(404);
        exit('Page not found.');
}
