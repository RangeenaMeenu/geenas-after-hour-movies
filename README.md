# Movie Date Club

A mobile-first PHP/MySQL movie-date booking website with a simple private booking list.

## Requirements
- PHP 8.1+
- MySQL 5.7+ / MariaDB with JSON column support
- PHP PDO MySQL extension
- HTTPS recommended (required for a secure public deployment)

## Install
1. Create a MySQL database and database user in your hosting control panel.
2. Open phpMyAdmin, select the new database, and import `database.sql`.
3. Edit `config/database.php` and enter your database name, username and password.
4. Upload the contents of this folder into your website's document root (for example `public_html/`).
5. Visit your domain. The booking page should load.
6. Open `https://yourdomain.com/cinema-control-7x9p/` for the booking table.

## QR tickets
The QR code is generated in the browser using QRCode.js loaded from cdnjs. It contains a unique, unguessable ticket URL. The public ticket page shows only that booking. For best reliability, retain internet access to the CDN or vendor QRCode.js locally in `assets/js/` and update the script tags in `confirmation.php` and `cinema-control-7x9p/booking-details.php`.

## Coupon behaviour
A non-empty coupon entry locks the offer for the current booking and adds 10 kisses. The claim is stored in the PHP session, not trusted from a browser-submitted checkbox. It cannot be removed from that booking after claiming.

## Important security notes
- The admin URL is secret but is **not password protected**. Anyone who obtains the URL can see all bookings. Use hosting-level password protection or add authentication before storing anything sensitive.
- The path `cinema-control-7x9p` is only an obscurity measure. `noindex` is not access control.
- Keep `config/database.php` private and do not share database credentials.
- Use HTTPS. Configure your hosting to redirect HTTP to HTTPS.
- Set PHP errors to log rather than display on a public site.
- Back up your database.
- The booking form stores the selected coupon text for admin reference. Do not enter passwords or other sensitive information as a coupon code.

## Notes
- The six movie cards are typographic poster-style placeholders rather than official movie poster artwork. Replace them with locally stored poster images if you have the rights to use the artwork.
- All prices are calculated again on the server at submission.
- Refreshing the confirmation page will not create a duplicate booking.
- Every successful booking receives a random booking reference and a separate random QR ticket token.
