document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('bookingForm');

    if (!form) return;

    // Website configuration supplied by PHP.
    const config = window.MDC_CONFIG || {};

    // Pricing.
    const MOVIE_PRICE = 10;
    const SNACK_PRICE = 4;
    const ADDON_PRICE = 10;
    const COUPON_PRICE = 10;

    // Main elements.
    const movieCards = document.querySelectorAll('.movie-card');
    const customMovie = document.getElementById('custom_movie');
    const selectedMovie = document.getElementById('selected_movie');
    const movieHint = document.getElementById('movieHint');

    const snackInputs = document.querySelectorAll(
        'input[name="snacks[]"]'
    );

    const addonInputs = document.querySelectorAll(
        'input[name="addons[]"]'
    );

    const snackCount = document.getElementById('snackCount');
    const addonCount = document.getElementById('addonCount');

    const snackPrice = document.getElementById('snackPrice');
    const addonPrice = document.getElementById('addonPrice');
    const totalKisses = document.getElementById('totalKisses');

    const couponCode = document.getElementById('couponCode');
    const claimCoupon = document.getElementById('claimCoupon');
    const couponFeedback = document.getElementById('couponFeedback');
    const couponSummary = document.getElementById('couponSummary');

    const bookButton = document.getElementById('bookButton');

    // Coupon state.
    let couponClaimed = config.couponClaimed === true;
    let couponRequestInProgress = false;

    // ------------------------------------------------
    // MOVIE SELECTION
    // ------------------------------------------------

    const couponMessage = document.querySelector('.coupon-message');
    if (couponMessage) {
        couponMessage.textContent = '';
    }

    function selectMovie(title) {
        selectedMovie.value = title;
        customMovie.value = '';

        movieCards.forEach(card => {
            const isSelected = card.dataset.movie === title;

            card.classList.toggle('selected', isSelected);
            card.setAttribute(
                'aria-pressed',
                isSelected ? 'true' : 'false'
            );
        });

        movieHint.textContent = `Selected movie: ${title}`;
    }

    movieCards.forEach(card => {
        card.setAttribute('aria-pressed', 'false');

        card.addEventListener('click', () => {
            selectMovie(card.dataset.movie);
        });
    });

    customMovie.addEventListener('input', () => {
        const title = customMovie.value.trim();

        selectedMovie.value = title;

        movieCards.forEach(card => {
            card.classList.remove('selected');
            card.setAttribute('aria-pressed', 'false');
        });

        movieHint.textContent = title
            ? `Your movie selection: ${title}`
            : 'Tap a poster to select it, or type your own title above.';
    });

    // ------------------------------------------------
    // PRICE CALCULATION
    // ------------------------------------------------

    function getSelectedCount(inputs) {
        return Array.from(inputs).filter(input => input.checked).length;
    }

    function updateTotal() {
        const snacksSelected = getSelectedCount(snackInputs);
        const addonsSelected = getSelectedCount(addonInputs);

        const snacksTotal = snacksSelected * SNACK_PRICE;
        const addonsTotal = addonsSelected * ADDON_PRICE;

        const couponTotal = couponClaimed ? COUPON_PRICE : 0;

        const finalTotal =
            MOVIE_PRICE +
            snacksTotal +
            addonsTotal +
            couponTotal;

        snackCount.textContent =
            `(${snacksSelected} selected)`;

        addonCount.textContent =
            `(${addonsSelected} selected)`;

        snackPrice.textContent =
            `${snacksTotal} kisses`;

        addonPrice.textContent =
            `${addonsTotal} kisses`;

        totalKisses.textContent =
            `${finalTotal} kisses`;

        couponSummary.hidden = !couponClaimed;
    }

    snackInputs.forEach(input => {
        input.addEventListener('change', updateTotal);
    });

    addonInputs.forEach(input => {
        input.addEventListener('change', updateTotal);
    });

    // ------------------------------------------------
    // COUPON
    // ------------------------------------------------

    function lockCoupon() {
        couponCode.disabled = true;
        claimCoupon.disabled = true;

        claimCoupon.textContent = 'Special offer claimed';

        couponFeedback.textContent =
            'Your special offer has been claimed. No take-backs!';

        couponFeedback.classList.add('success');
    }

    if (couponClaimed) {
        lockCoupon();
    }

    claimCoupon.addEventListener('click', async () => {
        if (couponClaimed || couponRequestInProgress) {
            return;
        }

        const code = couponCode.value.trim();

        if (!code) {
            couponFeedback.textContent =
                'You need to enter a code first!';

            couponFeedback.classList.remove('success');
            return;
        }

        couponRequestInProgress = true;

        claimCoupon.disabled = true;
        claimCoupon.textContent = 'Claiming...';

        couponFeedback.textContent =
            'Making this decision permanent...';

        try {
            const response = await fetch('claim-coupon.php', {
                method: 'POST',
                headers: {
                    'Content-Type':
                        'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    csrf: config.csrf || '',
                    draft_token: config.draftToken || '',
                    coupon_code: code
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Unable to claim the offer.'
                );
            }

            couponClaimed = true;

            lockCoupon();
            updateTotal();

        } catch (error) {
            couponFeedback.textContent =
                error.message ||
                'Something went wrong. Please try again.';

            claimCoupon.disabled = false;
            claimCoupon.textContent =
                'Claim your special offer';

        } finally {
            couponRequestInProgress = false;
        }
    });

    // ------------------------------------------------
    // BOOKING FORM VALIDATION
    // ------------------------------------------------

    form.addEventListener('submit', event => {
        const movie = selectedMovie.value.trim();

        if (!movie) {
            event.preventDefault();

            movieHint.textContent =
                'Please choose a movie before booking.';

            document.getElementById('movie-section')
                .scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            return;
        }

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        bookButton.disabled = true;
        bookButton.innerHTML =
            'Preparing your movie date... <span>♥</span>';
    });

    // ------------------------------------------------
    // INITIAL PAGE SETUP
    // ------------------------------------------------

    updateTotal();
});
