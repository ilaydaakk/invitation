<?php
include('path.php');
include(ROOT_PATH . "/backend/app_master/head_link.php");

?>

<body data-topbar="dark">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet" />

    <style>
        <?php include('css/style.css'); ?>
    </style>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <div class="main-content">
            <div class="page-content">

                <div class="page-wrapper">
                    <div class="zarf-box">
                        <a href="home.php">
                            <img src="images/zarf2.png" alt="Zarf">
                        </a>
                        <div class="click-text">Açmak için tıklayınız</div>
                    </div>

                </div>

            </div>
        </div>

    </div>

    <?php include(ROOT_PATH . "/backend/app_master/foot_link.php"); ?>

</body>

</html>