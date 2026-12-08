(() => {
  const form = document.getElementById('bookingForm');
  if (!form) return;
  const movieInput = document.getElementById('selected_movie');
  const customMovie = document.getElementById('custom_movie');
  const cards = [...document.querySelectorAll('.movie-card')];
  const snackChecks = [...document.querySelectorAll('input[name="snacks[]"]')];
  const addonChecks = [...document.querySelectorAll('input[name="addons[]"]')];
  const claimed = Boolean(window.MDC_CONFIG?.couponClaimed);
  let couponClaimed = claimed;

  function selectMovie(title, card = null) {
    movieInput.value = title;
    cards.forEach(c => c.classList.toggle('selected', c === card));
    if (card) customMovie.value = '';
    document.getElementById('movieHint').textContent = `Selected: ${title}`;
  }
  cards.forEach(card => card.addEventListener('click', () => selectMovie(card.dataset.movie, card)));
  customMovie.addEventListener('input', () => {
    const value = customMovie.value.trim();
    cards.forEach(c => c.classList.remove('selected'));
    movieInput.value = value;
    document.getElementById('movieHint').textContent = value ? `Your selection: ${value}` : 'Tap a poster to select it, or type your own title above.';
  });
  function updateTotal() {
    const s = snackChecks.filter(x => x.checked).length;
    const a = addonChecks.filter(x => x.checked).length;
    const total = 10 + s * 4 + a * 10 + (couponClaimed ? 10 : 0);
    document.getElementById('snackCount').textContent = `(${s} selected)`;
    document.getElementById('addonCount').textContent = `(${a} selected)`;
    document.getElementById('snackPrice').textContent = `${s * 4} kisses`;
    document.getElementById('addonPrice').textContent = `${a * 10} kisses`;
    document.getElementById('totalKisses').textContent = `${total} kisses`;
    document.getElementById('couponSummary').hidden = !couponClaimed;
  }
  [...snackChecks, ...addonChecks].forEach(x => x.addEventListener('change', updateTotal));
  const couponInput = document.getElementById('couponCode');
  const claimButton = document.getElementById('claimCoupon');
  const feedback = document.getElementById('couponFeedback');
  function lockCoupon(message) {
    couponClaimed = true;
    couponInput.disabled = true;
    claimButton.disabled = true;
    claimButton.textContent = 'Offer claimed ✓';
    feedback.textContent = message;
    updateTotal();
  }
  if (couponClaimed) lockCoupon('Already claimed for this booking. No take-backs!');
  claimButton.addEventListener('click', async () => {
    if (!couponInput.value.trim()) { feedback.textContent = 'Enter something first.'; couponInput.focus(); return; }
    claimButton.disabled = true;
    feedback.textContent = 'Claiming your offer…';
    try {
      const response = await fetch('claim-coupon.php', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({csrf: window.MDC_CONFIG.csrf, draft_token: window.MDC_CONFIG.draftToken, code: couponInput.value.trim()})
      });
      const result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.message || 'Could not claim the offer.');
      lockCoupon(result.message);
    } catch (err) {
      claimButton.disabled = false;
      feedback.textContent = err.message;
    }
  });
  form.addEventListener('submit', e => {
    if (!movieInput.value.trim()) {
      e.preventDefault();
      document.getElementById('movie-section').scrollIntoView({behavior:'smooth'});
      document.getElementById('movieHint').textContent = 'Choose a movie or enter a title before booking.';
    }
  });
  updateTotal();
})();