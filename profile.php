<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins, sans-serif;
        }

        body {
            background: #f7f7f7;
        }

        /* ===== Layout ===== */
        .container-profile {
            display: flex;
            min-height: 100vh;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 280px;
            background: #fff;
            border-right: 1px solid #eee;
        }

        /* Profile */
        .profile-card {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .profile-card img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .profile-card h3 {
            font-weight: 500;
        }

        /* Menu */
        .menu {
            list-style: none;
        }

        .menu li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            cursor: pointer;
            color: #333;
        }

        .menu li i:first-child {
            width: 25px;
            color: #6c3fd4;
        }

        .menu li:hover {
            background: #f3f0ff;
        }

        .menu li.active {
            background: #f3f0ff;
            color: #6c3fd4;
            font-weight: 500;
        }

        /* ===== Content ===== */
        .content {
            flex: 1;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Tab system */
        .tab-content {
            display: none;
            text-align: center;
        }

        .tab-content.active {
            display: block;
        }

        .content h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .empty-text {
            color: #777;
            font-size: 18px;
        }

        /* Floating hearts */
        .heart {
            position: absolute;
            color: #f5a6a6;
            font-size: 22px;
            opacity: 0.6;
        }

        .heart.h1 {
            top: 150px;
            left: 35%;
        }

        .heart.h2 {
            top: 200px;
            right: 25%;
        }

        .heart.h3 {
            bottom: 200px;
            left: 45%;
        }

        .heart.h4 {
            bottom: 150px;
            right: 30%;
        }

        /* WhatsApp button */
        .whatsapp {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* ===== Mobile ===== */
        @media(max-width:768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
            }
        }
    </style>
</head>

<body>

    <div class="container-profile">

        <!-- Sidebar -->
        <div class="sidebar">

            <div class="profile-card">
                <img src="https://i.pravatar.cc/150?img=12">
                <h3>Dilip</h3>
            </div>

            <!-- <ul class="menu">
                <li class="active" data-tab="upcoming"><i class="fa-solid fa-tag"></i> Upcoming Bookings <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="past"><i class="fa-solid fa-clock-rotate-left"></i> Past Bookings <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="wishlist"><i class="fa-solid fa-heart"></i> Wishlist <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="profile"><i class="fa-solid fa-user"></i> Profile <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="wallet"><i class="fa-solid fa-wallet"></i> Wallet <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="voucher"><i class="fa-solid fa-ticket"></i> Vouchers <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="occasion"><i class="fa-solid fa-calendar-heart"></i> Save Occasions <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="referral"><i class="fa-solid fa-gift"></i> Referral <i class="fa-solid fa-chevron-right"></i></li>
                <li data-tab="logout"><i class="fa-solid fa-power-off"></i> Logout <i class="fa-solid fa-chevron-right"></i></li>
            </ul> -->

            <ul class="menu">
                <li class="active" data-page="upcoming.html"><i class="fa-solid fa-tag"></i> Upcoming Bookings <i class="fa-solid fa-chevron-right"></i></li>
                <li data-page="past.html">Past Bookings</li>
                <li data-page="wishlist.php">Wishlist</li>
                <li data-page="profile.html">Profile</li>
                <li data-page="wallet.html">Wallet</li>
            </ul>

        </div>

        <!-- Content -->
        <div class="content">
            <div id="page-content">
                <h1>UPCOMING BOOKINGS</h1>
                <div class="empty-text">Data not available in Upcoming Bookings</div>
            </div>
        </div>


    </div>

    <div class="whatsapp">
        <i class="fa-brands fa-whatsapp"></i>
    </div>

    <script>
        const menuItems = document.querySelectorAll(".menu li");
        const content = document.getElementById("page-content");

        menuItems.forEach(item => {
            item.addEventListener("click", async () => {

                // active highlight
                menuItems.forEach(li => li.classList.remove("active"));
                item.classList.add("active");

                const page = item.getAttribute("data-page");

                if (page) {
                    const res = await fetch(page);
                    const html = await res.text();
                    content.innerHTML = html;
                }

            });
        });
    </script>

</body>

</html>