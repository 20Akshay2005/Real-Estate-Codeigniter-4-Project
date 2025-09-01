<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- link css -->
 <link rel="stylesheet" href="<?php echo base_url()?>public/web/css/style.css">
 <link rel="stylesheet" href="<?php echo base_url()?>public/web/css/responsive.css">
 <!-- bootatrap -->
 <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" integrity="sha512-Ez0cGzNzHR1tYAv56860NLspgUGuQw16GiOOp/I2LuTmpSK9xDXlgJz3XN4cnpXWDmkNBKXR/VDMTCnAaEooxA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<!-- font sweaome  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- owl carousel -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<!-- fancy box -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>

<body>
    
<section class="nav-sec">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light d-flex align-items-center">
            <!-- Logo Section -->
            <a class="navbar-brand" href="<?php echo base_url()?>">
                <img src="<?php echo base_url()?>public/web/imgs/logo-new.png" alt="Logo" height="80" style="width: auto;">
            </a>

            <!-- Navbar Toggle Button for Mobile View -->
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links Section -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url()?>index">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url()?>about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <span class="nav-link" >Projects</span>
                            <div class="dropdown-content">
                                <ul class="links_lisst">
                                    <?php
                                        foreach($prop_type_data as $type_list){
                                    ?>
                                    <li>
                                        <a href="<?php echo base_url()?>projects/<?=$type_list['prop_type_slug']?>"><?=$type_list['prop_type_name']?></a>
                                    </li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <!-- <a class="nav-link" href="#">Projects</a> -->
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url()?>blogs">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url()?>contact">Contact Us</a>
                    </li>
                </ul>

                <!-- Contact Button Section -->
                <a href="tel:+919999999999" class=" call-btn d-none d-lg-block">
                    <i class="fa-solid fa-phone"></i> +91 99999-99999
                </a>
            </div>
        </nav>
    </div>
</section>






</body>
</html>