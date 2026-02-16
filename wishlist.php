<!DOCTYPE html>
<html lang="en">
<?php
include('head.php')
?>

<style>
    .wishlist-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 20px;
    }

    @media (max-width:768px) {

        .wishlist-container {
          grid-template-columns: repeat(2 , 1fr);
        }

    }
</style>

<body>

    <?php
    include('header2.php')
    ?>

    <div class="wishlist-container">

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




</body>

</html>