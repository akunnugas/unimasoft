</main>


<!--========== FOOTER ==========-->
<footer class="footer section">
    <div class="footer__container bd-container bd-grid">
        <?php foreach( $data['footer'] as $footer ) : ?>
            <div class="footer__content" style="margin-right: 30px;">
                <h3 class="footer__title">
                    <a href="<?= BASEURL; ?>" class="footer__logo">
                        <img src="<?= BASEURL; ?>/img/datafoto/<?= $footer['img']; ?>" alt="" style="max-width: 35px; vertical-align: middle; margin-right: 5px;">
                        <?= $footer['title']; ?>
                    </a>
                </h3>
                <p class="footer__description"><?= $footer['p']; ?></p>
            </div>
        <?php endforeach; ?>  


        <div class="footer__content our_service_margin">
            <h3 class="footer__title">Our Services</h3>
            <ul>
                <?php foreach( $data['Service'] as $Service ) : ?>
                    <li><a href="<?= $Service['link']; ?>" class="footer__link"><?= $Service['li']; ?></a></li>
                <?php endforeach ?>
            </ul>
        </div>

        <div class="footer__content">
            <h3 class="footer__title">Opening Hours</h3>
            <ul>
                <?php foreach( $data['Open'] as $Open ) : ?>
                    <li class="footer__link"><?= $Open['li']; ?></a></li><br>
                <?php endforeach ?>
            </ul>
        </div>

        <div class="footer__content">
            <h3 class="footer__title">Contact Us</h3>
            <ul>
                <?php foreach( $data['contact'] as $contact ) : ?>
                <li>
                    <a href="<?= $contact['maps']; ?>" class="footer__link"><?= $contact['p']; ?></a>
                </li>
                <li>
                    <i class='bx bxs-phone'></i>
                    <a href="<?= $contact['linkNomor']; ?>" class="footer__link"><?= $contact['nomor']; ?></a>
                </li>
                    <a href="<?= $contact['linkIG']; ?>" class="footer__social" style="margin-right: 10px;"><i class='<?= $contact['iconIG']; ?>'></i></a>
                    <a href="<?= $contact['linkFB']; ?>" class="footer__social" style="margin-right: 10px;"><i class='<?= $contact['iconFB']; ?>'></i></a>
                <?php endforeach ?>
            </ul>
        </div>

        <!-- <div class="footer__content">
            <h3 class="footer__title">Social</h3>
            <a href="https://www.instagram.com/unimasoft_id/" class="footer__social"><i class='bx bxl-instagram-alt'></i></a>
            <a href="https://web.facebook.com/unimasoft.team/" class="footer__social"><i class='bx bxl-facebook-circle '></i></a>
        </div> -->

    </div>
    
    <p class="footer__copy"> Copyright 2023 &#169;Unimasoft. All rights reserved.</p>
</footer>

        <!--========== SCROLL REVEAL ==========-->
        <script src="https://unpkg.com/scrollreveal"></script>

        <!--========== MAIN JS ==========-->
        <script src="<?= BASEURL; ?>/js/main.js"></script>
        <!-- <script src="<?= BASEURL; ?>/js/pembungkus.js"></script> -->
    </body>
</html>