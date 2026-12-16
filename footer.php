        <footer class="footer">
        <div class="footer__wrapper">
            <img
                class="footer__logo"
                src="<?php echo get_template_directory_uri(); ?>/src/img/company_logo_footer.png"
                alt="株式会社グランドワーク"
            />
            <span class="footer__address">〒181-0013 東京都 三鷹市 下連雀 3-33-7-701</span>
            <div class="footer__contact-wrapper">
                <img
                    class="footer__contact-icon"
                    src="<?php echo get_template_directory_uri(); ?>/src/img/icon_phone.png"
                    alt="contact"
                />
                <a href="tel:0422-24-6802" class="footer__contact-text">0422-24-6802</a>
                <img
                    class="footer__contact-icon"
                    src="<?php echo get_template_directory_uri(); ?>/src/img/icon_fax.png"
                    alt="contact"
                />
                <span class="footer__contact-text">0422-24-6803</span>
            </div>
            <div class="footer__link-wrapper">
                <a class="footer__link" href="#top">TOP</a>
                <a class="footer__link" href="/company">会社について</a>
                <div class="footer__link-multiple">
                    <span class="footer__link">保険のご紹介</span>
                    <a class="footer__link footer__link--sub" href="/for-personal">・個人のお客様</a>
                    <a class="footer__link footer__link--sub" href="/for-company">・法人のお客様</a>
                </div>
                <a class="footer__link" href="/job">保険のお仕事</a>
                <a class="footer__link" href="/career-up">キャリアアップ</a>
                <a class="footer__link" href="/mitaka">三鷹の魅力</a>
                <a class="footer__link" href="/recruit">採用情報</a>
                <a class="footer__link" href="/entry">エントリー</a>
                <a class="footer__link" href="/contact">お問い合わせ</a>
            </div>
            <?php /* 
            <div class="footer__link-wrapper add-footer-links" style="margin-top:14px">
                <a class="footer__link" href="/authority/">代理店の権限</a>
                <a class="footer__link" href="/solicitation/">勧誘方針</a>
                <a class="footer__link" href="/privacy-policy/">プライバシーポリシー</a>
                <a class="footer__link" href="/accident/">事故時の受付</a>
            </div>
            */ ?>
        </div>
        </footer>
        <div class="footer__copyright-wrapper">
            <div class="section">
                <div class="footer__copyright">
                    <span class="footer__copyright-text">
                        Copyright © Ground Work All right reserved.
                        <br />
                        <a class="footer__privacy-sp" href="#"></a>
                    </span>
                    <a class="footer__privacy" href="#"></a>
                </div>
            </div>
        </div>

        <?php wp_footer(); ?>

        <script>
            AOS.init();
        </script>

    </body>
</html>