<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <!--========== FAVICON ==========-->
        <link rel="shortcut icon" href="<?= BASEURL; ?>/img/LOGO UNIMASOFT-new.png" type="image/x-icon">
        
        <!--========== BOX ICONS ==========-->
        <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css">

        <!--========== CSS ==========-->
        <link rel="stylesheet" href="<?= BASEURL; ?>/css/styles.css">
        <style>
            .send__content{
               margin-left: 50px;
            }
            .send__img{
                width: 280px;
                transform: scale(1.2);
                justify-self: center ;
              }
        </style>

        <title><?= $data['judul']; ?></title>
    </head>
    <body>
        <!--========== SCROLL TOP ==========-->
        
        
        <!--========== HEADER ==========-->
        <header class=" l-header" id="header">
            <nav class="nav bd-container">
                <a href="<?= BASEURL; ?>" class="nav__logo">UNIMASOFT</a>
                
                <div class="nav__menu" id="nav-menu">
                    <ul class="nav__list">
                        <li class="nav__item"><a href="#home" class="nav__link active-link">Home</a></li>
                        <li class="nav__item"><a href="#about" class="nav__link">About Us</a></li>
                        <li class="nav__item"><a href="#service" class="nav__link">Services</a></li>
                        <li class="nav__item"><a href="#portfolio" class="nav__link">Portfolio</a></li>
                        <li><i class='bx bx-toggle-left change-theme' id="theme-button"></i></li>
                    </ul>
                </div>

                <div class="nav__toggle" id="nav-toggle">
                    <i class='bx bx-grid-alt'></i>
                </div>
            </nav>
        </header>

        <main class="l-main">
            