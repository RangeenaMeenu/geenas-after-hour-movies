
<?php
declare(strict_types=1);

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['draft_token'])) {
    $_SESSION['draft_token'] = bin2hex(random_bytes(24));
    $_SESSION['coupon_claimed'] = false;
}

$csrf = $_SESSION['csrf'];
$draftToken = $_SESSION['draft_token'];

$movies = [
    ['title' => 'EBENEZER', 'tag' => 'A little mystery'],
    ['title' => 'LOVE ACTUALLY', 'tag' => 'A Christmas classic'],
    ['title' => 'A Walk to Remember', 'tag' => 'A heartfelt romance'],
    ['title' => 'Crazy, Stupid, Love.', 'tag' => 'Rom-com energy'],
    ['title' => 'Hit Man (2023)', 'tag' => 'A little chaos'],
    ['title' => 'Suburban Sasquatch', 'tag' => 'Questionable cinema'],
];

$snacks = [
    'Pretzels',
    'Pepsi Max',
    'Thick Shake',
    'Chocolate',
    'Skittles',
    'Lightly Sparkling Water',
    'Raspberry liquorice',
    "Apple Pie McDonald's"
];

$addons = [
    'Back scratches',
    'Head/neck scratches',
    'Blue lingerie',
    'Black lingerie'
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101014">

    <title>Geena's After Hour Movies</title>

    <meta name="description"
          content="One night. One movie. Us. Your private movie date experience.">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="topbar">

    <a class="brand" href="index.php">
        <span class="brand-mark">G</span>
        GEENA'S AFTER HOUR MOVIES
    </a>

    <span class="top-note">
        ONE NIGHT. ONE MOVIE. US.
    </span>

</header>


<main class="shell">

    <!-- HERO SECTION -->

    <section class="hero">

        <p class="eyebrow">
            YOUR PRIVATE CINEMA EXPERIENCE
        </p>

        <h1>
            Pick the movie.<br>
            <em>I'll handle the rest.</em>
        </h1>

        <p class="hero-copy">
            Your very own movie date, made to order.
            Choose your film, load up on snacks and add a few extras.
        </p>

        <div class="hero-rule">
            <span>✦</span>
            THE DATE NIGHT COLLECTION
            <span>✦</span>
        </div>

    </section>


    <!-- BOOKING FORM -->

    <form id="bookingForm" action="booking.php" method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= htmlspecialchars($csrf, ENT_QUOTES) ?>"
        >

        <input
            type="hidden"
            name="draft_token"
            value="<?= htmlspecialchars($draftToken, ENT_QUOTES) ?>"
        >


        <!-- 01: MOVIE SELECTION -->

        <section class="section-block" id="movie-section">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">01 / THE FEATURE</p>
                    <h2>Choose your movie</h2>
                </div>

                <span class="price-pill">10 kisses</span>

            </div>


            <label class="field-label" for="custom_movie">
                Pick one from the collection or enter your own
            </label>

            <input
                class="text-input"
                id="custom_movie"
                name="custom_movie"
                type="text"
                maxlength="150"
                placeholder="Enter a movie title…"
            >

            <input
                type="hidden"
                id="selected_movie"
                name="movie_title"
                required
            >


            <div class="movie-grid" id="movieGrid">

                <?php foreach ($movies as $i => $movie): ?>

                    <button
                        class="movie-card"
                        type="button"
                        data-movie="<?= htmlspecialchars($movie['title'], ENT_QUOTES) ?>"
                    >

                        <span class="poster poster-<?= $i + 1 ?>">

                            <span class="poster-kicker">
                                GEENA'S AFTER HOUR MOVIES PRESENTS
                            </span>

                            <strong>
                                <?= htmlspecialchars($movie['title']) ?>
                            </strong>

                            <small>
                                <?= htmlspecialchars($movie['tag']) ?>
                            </small>

                        </span>

                        <span class="movie-choice">
                            <?= htmlspecialchars($movie['title']) ?>
                        </span>

                    </button>

                <?php endforeach; ?>

            </div>

            <p class="hint" id="movieHint">
                Tap a poster to select it, or type your own title above.
            </p>

        </section>


        <!-- 02: SNACKS -->

        <section class="section-block">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">02 / THE SNACK BAR</p>
                    <h2>Something to snack on?</h2>
                    <p class="subcopy">Choose as many as you like.</p>
                </div>

                <span class="price-pill">4 kisses each</span>

            </div>


            <div class="option-grid">

                <?php foreach ($snacks as $snack): ?>

                    <label class="option-card">

                        <input
                            type="checkbox"
                            name="snacks[]"
                            value="<?= htmlspecialchars($snack, ENT_QUOTES) ?>"
                        >

                        <span class="checkmark">✓</span>

                        <span>
                            <?= htmlspecialchars($snack) ?>
                        </span>

                    </label>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- 03: ADD-ONS -->

        <section class="section-block">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">03 / THE EXTRAS</p>
                    <h2>Make it extra cosy</h2>
                    <p class="subcopy">Optional, but highly recommended.</p>
                </div>

                <span class="price-pill">10 kisses each</span>

            </div>


            <div class="option-grid addon-grid">

                <?php foreach ($addons as $addon): ?>

                    <label class="option-card">

                        <input
                            type="checkbox"
                            name="addons[]"
                            value="<?= htmlspecialchars($addon, ENT_QUOTES) ?>"
                        >

                        <span class="checkmark">✓</span>

                        <span>
                            <?= htmlspecialchars($addon) ?>
                        </span>

                    </label>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- 04: REVIEW AND PAYMENT -->

        <section class="section-block review-section">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">04 / THE FINAL COUNT</p>
                    <h2>Review & book</h2>
                </div>

                <span class="price-pill">
                    Payable in kisses
                </span>

            </div>


            <!-- PRICE SUMMARY -->

            <div class="summary-card">

                <div class="summary-line">
                    <span>Movie selection</span>
                    <strong>10 kisses</strong>
                </div>

                <div class="summary-line">

                    <span>
                        Snacks
                        <small id="snackCount">(0 selected)</small>
                    </span>

                    <strong id="snackPrice">0 kisses</strong>

                </div>

                <div class="summary-line">

                    <span>
                        Add-ons
                        <small id="addonCount">(0 selected)</small>
                    </span>

                    <strong id="addonPrice">0 kisses</strong>

                </div>

                <div
                    class="summary-line coupon-line"
                    id="couponSummary"
                    hidden
                >

                    <span>Special offer claimed</span>
                    <strong>+10 kisses</strong>

                </div>

                <div class="summary-total">

                    <span>Total</span>

                    <strong id="totalKisses">
                        10 kisses
                    </strong>

                </div>

            </div>


            <!-- COUPON -->

            <div class="coupon-card">

                <p class="eyebrow">
                    A LITTLE SOMETHING FOR YOU
                </p>

                <h3>Got a special offer?</h3>

                <p>
                    Claim it if you dare.
                    Choose wisely. Some decisions are permanent.
                </p>

                <div class="coupon-row">

                    <input
                        class="text-input"
                        id="couponCode"
                        type="text"
                        maxlength="80"
                        placeholder="Enter your special code"
                        autocomplete="off"
                    >

                    <button
                        class="button button-outline"
                        id="claimCoupon"
                        type="button"
                    >
                        Claim your special offer
                    </button>

                </div>

                <p
                    class="coupon-feedback"
                    id="couponFeedback"
                    aria-live="polite"
                ></p>

            </div>


            <!-- SUBMIT -->

            <button
                class="button button-primary submit-button"
                type="submit"
                id="bookButton"
            >

                Book our movie date
                <span>→</span>

            </button>

            <p class="fine-print">
                By booking, you agree that all kisses are payable in person.
                No refunds. No exchanges. No complaints.
            </p>

        </section>

    </form>

</main>


<footer class="footer">

    MADE WITH A LITTLE EXTRA LOVE
    <span>♥</span>

</footer>


<!-- JAVASCRIPT CONFIGURATION -->

<script>
window.MDC_CONFIG = {
    csrf: <?= json_encode($csrf) ?>,
    draftToken: <?= json_encode($draftToken) ?>,
    couponClaimed: <?= !empty($_SESSION['coupon_claimed']) ? 'true' : 'false' ?>
};
</script>

<script src="assets/js/booking.js"></script>

</body>
</html>
