<?php
include('path.php');
include(ROOT_PATH . "/backend/app_master/head_link.php");

?>

<body data-topbar="dark">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" />

    <style>
        <?php include('css/home.css'); ?>
    </style>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="main-content">
            <div class="page-content">
                <div class="page-wrapper">
                    <div class="ana-box">
                        <img src="images/paragraf.png" alt="Paragraf">
                        <img src="images/davetiye.png" alt="Davetiye">
                    </div>
                </div>
            </div>
        </div>


        <div class="countdown-box">
            <div class="countdown-title-main">🎉 31 Mayıs 2026 Pazar</div>
            <div class="countdown-title-sub"> Saat 20:00</div>

            <div class="countdown">
                <div><span id="days">0</span><small>Gün</small></div>
                <div><span id="hours">0</span><small>Saat</small></div>
                <div><span id="minutes">0</span><small>Dakika</small></div>
                <div><span id="seconds">0</span><small>Saniye</small></div>
            </div>
        </div>


        <div class="map-box">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3109.6798780975037!2d35.61334907536525!3d38.79397245280102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x152b13ae5e32e521%3A0xb88ab51142623ca3!2sEvva%20Lounge%20K%C4%B1na%20%26%20Ni%C5%9Fan%20Salonu!5e0!3m2!1str!2str!4v1777365440723!5m2!1str!2str" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </div>

    <?php include(ROOT_PATH . "/backend/app_master/foot_link.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <script>
        $(document).ready(function() {

            // ilk patlama
            confetti({
                particleCount: 150,
                spread: 80,
                origin: {
                    y: 0.6
                }
            });

            // ikinci dalga
            setTimeout(function() {
                confetti({
                    particleCount: 120,
                    spread: 120,
                    origin: {
                        y: 0.4
                    }
                });
            }, 400);

            // üçüncü küçük patlama (isteğe bağlı)
            setTimeout(function() {
                confetti({
                    particleCount: 80,
                    spread: 160
                });
            }, 900);


            function updateCountdown() {

                let targetDate = new Date("May 31, 2026 20:00:00").getTime();
                let now = new Date().getTime();
                let distance = targetDate - now;

                if (distance <= 0) {
                    $(".countdown").html("<h3>🎉 Nişanımız Başladı!</h3>");
                    return;
                }

                let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                $("#days").text(days);
                $("#hours").text(hours);
                $("#minutes").text(minutes);
                $("#seconds").text(seconds);
            }

            updateCountdown(); // ilk yükleme
            setInterval(updateCountdown, 1000);


        });
    </script>
</body>

</html>