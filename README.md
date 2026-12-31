# GanuTrip PHP/MySQL Prototype

Prototype Interim 2 merangkumi 3 use case:

- UC-001 Manage Package
- UC-002 Search Package
- UC-003 Manage Booking

## Stack

- PHP 8.2+
- MySQL 8 / MariaDB
- HTML, CSS, JavaScript
- XAMPP / Apache
- PDO

## Setup XAMPP

1. Copy folder `ganutrip-prototype` ke `C:\xampp\htdocs\`.
2. Start Apache dan MySQL dalam XAMPP.
3. Import `schema.sql` melalui phpMyAdmin.
4. Buka `http://localhost/ganutrip-prototype/public`.
5. Jika folder berada dalam `htdocs`, Apache document root boleh menghala terus ke folder `public`.

Credential demo:

- Staff: `staff@ganutrip.test` / `password`
- Customer: `customer@ganutrip.test` / `password`

Password hash dalam `schema.sql` ialah hash demo standard; jika tidak sah, set semula melalui `password_hash('password', PASSWORD_DEFAULT)` atau daftar pengguna baharu.

## Catatan

- Payment gateway sebenar tidak dilaksanakan; ini ialah prototaip.
- Availability prototype mengira seat yang direkodkan sebagai Pending Review atau Approved berdasarkan kapasiti package.
- Payment QR dalam prototaip ialah placeholder; receipt boleh dimuat naik sebagai JPG/PNG.
- Untuk submission Interim 2, dokumentasi dan evidence testing perlu dikemas kini berdasarkan implementation sebenar.

## Source structure

```text
ganutrip-prototype/
├── public/
│   ├── assets/
│   └── index.php
├── src/
│   ├── views/
│   ├── bootstrap.php
│   ├── config.php
│   └── helpers.php
└── schema.sql
```

## Demo accounts

- Staff: `staff@ganutrip.test` / `password`
- Customer: `customer@ganutrip.test` / `password`

For a public demo, reset demo credentials before sharing and do not use real customer/receipt data.
