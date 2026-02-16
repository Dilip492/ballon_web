<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->
<!DOCTYPE html>
<html lang="en">
<?php
include('head.php')
?>

<body>
  <?php
   include('header2.php')
  ?>
  <div class="checkout-wrapper">
    <!-- brand / flow indicator -->
    <!-- <div class="brand-bar">
      <i class="fas fa-heart"></i>
      <span>cherish</span>
      <small>· secure checkout</small>
    </div> -->

    <!-- main form with POST method, kept exactly as action="place-order.php" -->
    <form method="POST" action="place-order.php">
      <div class="checkout-container">

        <!-- LEFT: refined form with icons and clarity -->
        <div class="checkout-form">
          <div class="section-title">
            <i class="fas fa-user-circle"></i> Customer details
          </div>

          <div class="form-row">
            <div class="form-group">
              <label><i class="far fa-user"></i> Full name</label>
              <input type="text" name="name" placeholder="e.g. Maya Singh" required>
            </div>
            <div class="form-group">
              <label><i class="fas fa-mobile-alt"></i> Phone</label>
              <input type="text" name="phone" placeholder="+91 98765 4321" required>
            </div>
          </div>

          <div class="form-group">
            <label><i class="far fa-envelope"></i> Email (optional)</label>
            <input type="email" name="email" placeholder="maya@example.com">
          </div>

          <div class="section-title" style="margin-top: 10px;">
            <i class="fas fa-calendar-check"></i> Booking schedule
          </div>

          <div class="form-row">
            <div class="form-group">
              <label><i class="far fa-calendar-alt"></i> Select date</label>
              <input type="date" name="date" required>
            </div>
            <div class="form-group">
              <label><i class="far fa-clock"></i> Select time</label>
              <input type="time" name="time" required>
            </div>
          </div>

          <div class="form-group">
            <label><i class="fas fa-map-pin"></i> Service location / address</label>
            <textarea name="address" placeholder="House / street / landmark..." rows="3" required></textarea>
          </div>

          <div class="section-title">
            <i class="fas fa-credit-card"></i> Payment method
          </div>

          <!-- RADIO GROUP – choice, not select. name="payment" same as before -->
          <div class="radio-group">
            <label class="radio-option" id="opt-cod">
              <input type="radio" name="payment" value="cod" checked>
              <span class="radio-content">
                <i class="fas fa-money-bill-wave"></i>
                <span class="radio-text">Cash on delivery</span>
                <span class="radio-hint">pay when we arrive</span>
              </span>
            </label>

            <label class="radio-option" id="opt-online">
              <input type="radio" name="payment" value="online">
              <span class="radio-content">
                <i class="fab fa-cc-visa"></i>
                <span class="radio-text">Online payment</span>
                <span class="radio-hint">UPI, card, netbanking</span>
              </span>
            </label>
          </div>

          <!-- subtle note -->
          <div style="font-size:12px; color:#94a3b8; margin-top:20px; display:flex; gap:12px;">
            <span><i class="fas fa-lock" style="opacity:0.6;"></i> encrypted</span>
            <span><i class="fas fa-shield-alt"></i> 100% safe</span>
          </div>
        </div>

        <!-- RIGHT SIDE – summary with upgraded design & consistent data -->
        <div class="booking-summary">
          <div class="section-title">
            <i class="fas fa-receipt"></i> Your booking
          </div>

          <!-- product card - using same image but better presentation -->
          <div class="summary-card">
            <img src="https://cheetah.cherishx.com/uploads/1706792557_original.jpg" alt="romantic decor">
            <div class="summary-info">
              <div class="summary-title">Romantic Heart Balloon Decor</div>
              <div class="summary-location"><i class="fas fa-location-dot"></i> At your doorstep</div>
              <div class="rating">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                <span>4.9</span>
              </div>
            </div>
          </div>

          <!-- price breakdown with subtle icons -->
          <div class="price-row">
            <span><i class="fas fa-tag"></i> Service price</span>
            <span><strong>₹3,999</strong></span>
          </div>
          <div class="price-row">
            <span><i class="fas fa-brush"></i> Decoration fee</span>
            <span><strong>₹200</strong></span>
          </div>
          <div class="price-row">
            <span><i class="fas fa-truck"></i> Travel & setup</span>
            <span><span style="color:#22c55e;">FREE</span></span>
          </div>

          <hr>

          <div class="price-row total">
            <span><i class="fas fa-calculator"></i> Total</span>
            <span>₹4,199</span>
          </div>

          <!-- extra micro copy -->
          <!-- <div style="background:#f1f5f9; border-radius:20px; padding:12px; margin:20px 0 6px; font-size:13px; color:#334155; display:flex; gap:10px;">
            <i class="fas fa-clock" style="color:#e91e63;"></i>
            <span>Free cancellation <strong>24h</strong> before</span>
          </div> -->

          <!-- button with icon & improved feedback -->
          <button class="place-btn" type="submit">
            <span>Place booking · ₹4,199</span>
            <i class="fas fa-arrow-right"></i>
          </button>

          <!-- trust badges -->
          <div class="secure-badge">
            <span><i class="fas fa-shield-heart"></i> Secure payment</span>
            <span><i class="fas fa-lock"></i> SSL encrypted</span>
          </div>
        </div>
      </div>
    </form>
  
    
  </div>

  <?php
 include('footer.php')
  ?>

  <!-- optional micro js to add/remove selected class (pure UX, not required for form function) -->
  <script>
    (function() {
      // just for visual feedback (the radio works natively, but we highlight the container)
      const radios = document.querySelectorAll('input[name="payment"]');

      function updateSelected() {
        document.querySelectorAll('.radio-option').forEach(opt => {
          opt.classList.remove('selected');
        });
        document.querySelectorAll('input[name="payment"]:checked').forEach(checked => {
          checked.closest('.radio-option')?.classList.add('selected');
        });
      }
      radios.forEach(r => {
        r.addEventListener('change', updateSelected);
      });
      // set initial on page load
      updateSelected();
    })();
  </script>
</body>

</html>