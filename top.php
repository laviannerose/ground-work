<?php
    /*Template Name: GroundWork Top Page*/

    // Fixed banner 「事故時の連絡先」 (TOP page only)
    wp_enqueue_style('gw-accident-banner', get_template_directory_uri() . '/src/css/accident-banner.css', array(), '20261216');
    wp_enqueue_script('gw-accident-banner', get_template_directory_uri() . '/src/js/accident-banner.js', array(), '20261216', true);
    // Print the banner HTML just before </body>, before the banner JS (footer scripts run at priority 20)
    add_action('wp_footer', function () {
?>
<div class="gw-accident" id="gw-accident">
  <a class="gw-accident__link" href="/accident/">
    <span class="gw-accident__icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    </span>
    <span class="gw-accident__text">
      <span class="gw-accident__en">ACCIDENT</span>
      <span class="gw-accident__sub">事故にあわれたら</span>
      <span class="gw-accident__main">事故時の連絡先</span>
    </span>
    <svg class="gw-accident__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
  </a>
  <button type="button" class="gw-accident__close" aria-label="バナーを閉じる">
    <span><svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="3.4" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></span>
  </button>
</div>
<?php
    }, 5);

    get_header();
?>

<div class="header__wrapper">
    <div class="header__img-wrapper show">
        <img class="header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/header_01.png" alt="株式会社グランドワーク" />
    </div>
    <div class="header__img-wrapper">
        <img class="header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/header_02.png" alt="株式会社グランドワーク" />
    </div>
    <div class="header__img-wrapper">
        <img class="header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/header_03.png" alt="株式会社グランドワーク" />
    </div>
    <div class="header__text-wrapper">
        <p class="header__text">
            グランドワークでは
            <br />保険の持つ安心をお客様に提供し、
            <br />お客様の明るい未来を共に進みます。
        </p>
    </div>
    <img class="header__scroll" src="<?php echo get_template_directory_uri(); ?>/src/img/icon_scroll.png" />
</div>
</header>
<section class="section section--full">
<div class="highlight">
    <div class="section">
        <div class="highlight__wrapper">
            <img class="highlight__img" src="<?php echo get_template_directory_uri(); ?>/src/img/highlight_01.png" alt="株式会社グランドワーク" data-aos="fade-right" />
            <img class="highlight__img" src="<?php echo get_template_directory_uri(); ?>/src/img/highlight_02.png" alt="株式会社グランドワーク" data-aos="fade-left" />
            <div class="highlight__text-wrapper" data-aos="fade-up">
                <p class="highlight__text">
                    お客様の未来の笑顔のために全力でサポートする。
                    <br />私たちGround
                    Workは変化し続ける世の中で
                    <br />成長を求め、進化し続けてまいります。
                </p>
            </div>
        </div>
    </div>
</div>
</section>
<section class="section">
<div class="top-news__wrapper">
    <div class="top-news__title-wrapper">
        <div class="section__title-wrapper">
            <h2 class="section__title" data-aos="fade-up">News</h2>
        </div>
    </div>
    <div class="top-news__list">
        <?php 
            $args = array(
                'post_type'=> 'news',
                'order'    => 'DESC',
                'numberposts' => 3,
                'showposts' => 3,
                'post_status' => 'publish'
                );              

            $the_query = new WP_Query( $args );
            if($the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); 
        ?>

            <?php
                $cats = get_the_terms(get_the_ID(),'news_category');
                if(!empty($cats)):
                foreach($cats as $cat):
            ?>

                <div class="top-news__item" data-aos="fade-up">
                    <span class="top-news__date"><?php echo get_the_date('Y.m.d'); ?></span>
                    <a href="<?php echo get_category_link($cat->term_id); ?>" class="top-news__category"><?php echo $cat->name;?></a>
                    <a href="<?php the_permalink() ?>" class="top-news__title"><?php the_title() ?></a>
                </div>

            <?php endforeach ?>
            <?php endif ?>

        <?php endwhile ?>
        <?php endif ?>
    </div>
</div>
</section>
<section class="section section--padded">
<div class="top-service__wrapper">
    <div class="section__title-wrapper section__title-wrapper--rotate section__title-wrapper--rotate-first">
        <h2 class="section__title" data-aos="fade-up">Service</h2>
    </div>
    <div class="top-service__list">
        <div class="top-service__item" data-aos="fade-up">
            <div class="top-service__img-wrapper">
                <img class="top-service__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-service_01.png" alt="service" />
            </div>
            <div class="top-service__text-wrapper">
                <h2 class="top-service__title">法人コンサルティング事業</h2>
                <p class="top-service__text">
                    Ground Workでは多くの専門家との連携により、
                    <br />お客様に安心を提供します。
                </p>
                <button class="button" onclick="window.location.href='/for-company'">
                    <span class="button__text">read more</span>
                </button>
            </div>
        </div>
        <div class="top-service__item" data-aos="fade-up">
            <div class="top-service__text-wrapper">
                <h2 class="top-service__title">個人コンサルティング事業</h2>
                <p class="top-service__text">
                    あなたのライフステージやライフサイクルに
                    <br />合わせたソリューションを提供します。
                </p>
                <button class="button" onclick="window.location.href='/for-personal'">
                    <span class="button__text">read more</span>
                </button>
            </div>
            <div class="top-service__img-wrapper">
                <img class="top-service__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-service_02.png" alt="service" />
            </div>
        </div>
    </div>
</div>
<button class="top-service__button" onclick="window.location.href='/contact'">
    <span class="top-service__button-text">お気軽にご相談ください。</span>
</button>
</section>
<section class="section">
<div class="top-partner__wrapper">
    <div class="section__title-wrapper">
        <h2 class="section__title" data-aos="fade-up">Our Partner</h2>
    </div>
    <span class="top-partner__text" data-aos="fade-down">お客様の安心と安全をパートナー保険会社と共にお守りします。</span>
    <img class="top-partner__arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/arrow.png" alt="arrow" data-aos="fade-down" />
    <div class="top-partner__list">
        <div class="top-partner__logos" data-aos="zoom-in">
            <ul class="top-partner__logo-row">
                <li class="top-partner__logo top-partner__logo--aig"><img src="<?php echo get_template_directory_uri(); ?>/src/img/partner-logos/logo_aig.png" alt="AIG損保" /></li>
                <li class="top-partner__logo top-partner__logo--sompo"><img src="<?php echo get_template_directory_uri(); ?>/src/img/partner-logos/logo_sompo-japan.jpg" alt="損害保険ジャパン" /></li>
                <li class="top-partner__logo top-partner__logo--ms"><img src="<?php echo get_template_directory_uri(); ?>/src/img/partner-logos/logo_ms_ib02.jpg" alt="三井住友海上" /></li>
            </ul>
            <ul class="top-partner__logo-row">
                <li class="top-partner__logo top-partner__logo--daido"><img src="<?php echo get_template_directory_uri(); ?>/src/img/partner-logos/logo_daido.png" alt="大同生命" /></li>
                <li class="top-partner__logo top-partner__logo--msa"><img src="<?php echo get_template_directory_uri(); ?>/src/img/partner-logos/logo_msa_lb02.jpg" alt="三井住友海上あいおい生命" /></li>
            </ul>
            <p class="top-partner__note">※当社は、上記保険会社の代理店です。</p>
        </div>
    </div>
</div>
</section>
<section class="section section--full">
<div class="top-recruit">
    <div class="section">
        <div class="top-recruit__title-wrapper" data-aos="fade-up">
            <h2 class="top-recruit__title">
                Ground Work
                <span class="top-recruit__title top-recruit__title--small">で働く</span>
            </h2>
        </div>
        <div class="top-recruit__wrapper">
            <div class="top-recruit__img-wrapper" data-aos="fade-up">
                <div class="top-recruit__img-overlay">
                    <p class="top-recruit__text">
                        お客様の安心と安全を守ることで
                        <br />自らの守るべきものを守れるチカラをつける。
                    </p>
                    <button class="button button--white" onclick="window.location.href='/recruit'">
                        <span class="button__text button__text--white">
                            read
                            more
                        </span>
                    </button>
                </div>
                <img class="top-recruit__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-recruit_01.png" alt="recruit" />
            </div>
            <div class="section__title-wrapper section__title-wrapper--rotate">
                <h2 class="section__title" data-aos="fade-up">Recruite</h2>
            </div>
        </div>
    </div>
</div>
</section>
<section class="section section--full">
<div class="top-career">
    <div class="top-career__img-wrapper">
        <div class="top-career__img-overlay">
            <div class="section">
                <div class="section__title-wrapper section__title-wrapper--rotate section__title-wrapper--white">
                    <h2 class="section__title section__title--white" data-aos="fade-up">Career Up</h2>
                </div>
            </div>
        </div>
        <div class="top-career__text-wrapper" data-aos="fade-up">
            <h2 class="top-career__title">この業界に転職した方の大半が未経験者。</h2>
            <p class="top-career__text">
                グランドワークでは2年間を目安に大手保険会社と連携して学べる環境が整っております。
                <br />保険という商品が持つ性質や特性などをじっくりと身に付けることが出来ます。
            </p>
            <button class="button button--white" onclick="window.location.href='/career-up'">
                <span class="button__text button__text--white">
                    read
                    more
                </span>
            </button>
        </div>
        <img class="top-career__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-career_01.png" alt="career" />
    </div>
</div>
</section>
<section class="section section--padded">
<div class="top-company">
    <div class="top-company__yellow-wrapper--sp"></div>
    <div class="top-company__wrapper">
        <div class="top-company__item" data-aos="fade-up">
            <div class="top-company__text-wrapper">
                <p class="top-company__text">
                    株式会社グランドワークは『永続的にお客様の安心を守る』ことを使命としています。
                    <br />
                    <br />総合保険代理店であるグランドワークは保険を通じて、
                    <span class="top-company__br">お客様の明るい未来をサポートします。</span>
                </p>
            </div>
            <div class="top-company__img-wrapper">
                <img class="top-company__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-company_01.png" alt="company" />
            </div>
        </div>
        <div class="section__title-wrapper section__title-wrapper--rotate section__title-wrapper--rotate-first">
            <h2 class="section__title" data-aos="fade-up">Company</h2>
        </div>
    </div>
    <div class="top-company__yellow-wrapper"></div>
    <button class="button" onclick="window.location.href='/company'">
        <span class="button__text">会社概要へ</span>
    </button>
</div>
</section>
<section class="section">
<div class="top-company">
    <div class="top-company__yellow-wrapper--sp top-company__yellow-wrapper--sp-mitaka"></div>
    <div class="top-company__yellow-wrapper top-company__yellow-wrapper--mitaka"></div>
    <div class="top-company__wrapper">
        <div class="section__title-wrapper section__title-wrapper--rotate section__title-wrapper--rotate-first">
            <h2 class="section__title" data-aos="fade-up">Mitaka</h2>
        </div>
        <div class="top-company__item" data-aos="fade-up">
            <div class="top-company__img-wrapper">
                <img class="top-company__img" src="<?php echo get_template_directory_uri(); ?>/src/img/top-company_02.png" alt="mitaka" />
            </div>
            <div class="top-company__text-wrapper">
                <p class="top-company__text">
                    グランドワークは東京都三鷹市に事務所を構えています。
                    <br />新宿から約15分の三鷹市は緑あふれる街として、
                    <span class="top-company__br">『井の頭公園』や『三鷹の森ジブリ美術館』などがあります。</span>
                    <br />
                    <br />活気あるこの街の魅力を紹介いたします。
                </p>
            </div>
        </div>
    </div>
    <button class="button button--mitaka" onclick="window.location.href='/mitaka'">
        <span class="button__text">三鷹の魅力へ</span>
    </button>
</div>
</section>
<section class="section section--full">
<div class="top-map__wrapper">
    <iframe
        class="top-map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d810.0237365249153!2d139.5604133292017!3d35.69928108786092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6018efb728f5e9cf%3A0xea766aaa9943bf3a!2z5pel5pys44CB44CSMTgxLTAwMTMg5p2x5Lqs6YO95LiJ6be55biC5LiL6YCj6ZuA77yT5LiB55uu77yT77yT4oiS77yX!5e0!3m2!1sja!2sph!4v1564625887698!5m2!1sja!2sph"
        frameborder="0"
        style="border: 0"
        allowfullscreen="true"
    ></iframe>
</div>
</section>
<section class="section">
<button class="top-map__scroll-top" onclick="window.location.href='#top'" data-aos="fade-down">
    <span class="top-map__scroll-top-text">Page Top</span>
</button>
</section>

<?php get_footer(); ?>