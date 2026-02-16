<!DOCTYPE html>
<html lang="en">
<?php
include('head.php')
?>

<body>

    <?php
    include("header2.php")
    ?>


    <div class="container">

        <!-- ===== Gallery ===== -->
        <div class="card-detail gallery">
            <div class="main-image">
                <img id="mainImg" src="https://images.unsplash.com/photo-1511988617509-a57c8a288659">
            </div>

            <div class="thumbnails">
                <img class="active" src="https://images.unsplash.com/photo-1511988617509-a57c8a288659">
                <img src="https://images.unsplash.com/photo-1517263904808-5dc91e3e7044">
                <img src="https://images.unsplash.com/photo-1523438885200-e635ba2c371e">
            </div>
        </div>

        <!-- ===== Info ===== -->
        <div class="card-detail info">

            <div class="badge">🔥 Flash Deal</div>

            <div class="title">Romantic Heart Balloons Valentine Pathway</div>

            <div class="rating">
                <div class="stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                </div>
                <div class="reviews">15 Reviews</div>
            </div>

            <div class="price">
                <span class="old-price">₹4199</span>
                <span class="new-price">₹3999</span>
                <span class="unit">/ decoration</span>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-location-dot"></i>
                <input type="text" placeholder="Enter Pincode">
            </div>

            <div class="input-group">
                <i class="fa-solid fa-calendar"></i>
                <input type="date">
            </div>

            <div class="input-group">
                <i class="fa-solid fa-clock"></i>
                <select>
                    <option>Select Time Slot</option>
                    <option>10 AM - 1 PM</option>
                    <option>1 PM - 4 PM</option>
                    <option>4 PM - 7 PM</option>
                </select>
            </div>

            <button class="book-btn">BOOK NOW </button>
        </div>

    </div>

    <!-- ===== Tabs ===== -->
    <div class="tabs">

        <div class="tab-buttons">
            <button class="active" onclick="showTab(0)">Overview</button>
            <button onclick="showTab(1)">Inclusions</button>
            <button onclick="showTab(2)">Reviews</button>
        </div>

        <div class="tab-content" id="tabContent">
            Romantic heart balloon decoration with candle pathway and love setup.
        </div>

    </div>

    <script>
        const mainImg = document.getElementById("mainImg");
        const thumbs = document.querySelectorAll(".thumbnails img");

        thumbs.forEach(img => {
            img.addEventListener("click", () => {
                mainImg.src = img.src;
                thumbs.forEach(i => i.classList.remove("active"));
                img.classList.add("active");
            });
        });

        const contents = [
            "Romantic heart balloon decoration with candle pathway and love setup.",
            "✔ Heart Balloons ✔ Rose Petals ✔ Candles ✔ Setup Team",
            "⭐ 5/5 Excellent service. Highly recommended!"
        ];

        function showTab(index) {
            document.getElementById("tabContent").innerText = contents[index];
            document.querySelectorAll(".tab-buttons button")
                .forEach(btn => btn.classList.remove("active"));
            document.querySelectorAll(".tab-buttons button")[index]
                .classList.add("active");
        }
    </script>


    <!-- related service  -->
    <section class="exp-section">

        <div class="exp-header">
            <h2>Similar Products</h2>
        </div>

        <div class="exp-grid">
            <div class="service-card">

                <div class="wishlist-btn">❤</div>

                <div class="service-image">
                    <img src="https://cheetah.cherishx.com/uploads/1706792557_original.jpg">
                </div>

                <div class="service-body">

                    <div class="service-title">
                        Romantic Heart Balloons Valentine Pathway
                    </div>

                    <div class="service-location">
                        At your location
                    </div>

                    <div class="service-footer">
                        <div class="price-box">
                            <span class="old-price">₹4199</span>
                            <span class="new-price">₹3999</span>
                        </div>

                        <div class="rating">★ 4.2</div>
                    </div>

                    <button class="book-btn">BOOK NOW</button>

                </div>



            </div>


        </div>


    </section>


    <?php
    include('footer.php')
    ?>
</body>

<!-- <script>
    /* ===== Image Switch ===== */
    const mainImg = document.getElementById("mainImg");
    const thumbs = document.querySelectorAll(".thumbnails img");

    thumbs.forEach(img => {
        img.addEventListener("click", () => {
            mainImg.src = img.src;
            thumbs.forEach(i => i.classList.remove("active"));
            img.classList.add("active");
        });
    });

    /* ===== Tabs ===== */
    const contents = [
        "Romantic heart balloon decoration with candle pathway and love setup.",
        "✔ Heart Balloons ✔ Rose Petals ✔ Candles ✔ Setup Team",
        "⭐ 5/5 Excellent service. Highly recommended!"
    ];

    function showTab(index) {
        document.getElementById("tabContent").innerText = contents[index];
        document.querySelectorAll(".tab-buttons button")
            .forEach(btn => btn.classList.remove("active"));
        document.querySelectorAll(".tab-buttons button")[index]
            .classList.add("active");
    }
</script> -->

</html>