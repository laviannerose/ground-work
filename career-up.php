<?php
    /*Template Name: Career up Page*/
    get_header();
?>

</header>
<div class="page-header">
<div class="page-header__img-wrapper">
    <img class="page-header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/career_header.png" alt="キャリアアップ" />
    <div class="page-header__text-wrapper">
        <span class="page-header__text page-header__text--eng">
            career
            up
        </span>
        <span class="page-header__text">キャリアアップ</span>
    </div>
</div>
<div class="section">
    <div class="page-header__breadcrumbs">
        <a class="page-header__breadcrumbs-text" href="/">TOP</a>
        <span class="page-header__breadcrumbs-text">キャリアアップ</span>
    </div>
</div>
</div>
<section class="section">
<div class="career-up__title-wrapper">
    <div class="career-up__title-text">
        <h2 class="career-up__title" data-aos="fade-left">CAREER STEP UP</h2>
        <span class="career-up__title--small" data-aos="fade-right">キャリアステップアップ</span>
    </div>
</div>
<div class="career-up__img-wrapper" data-aos="fade-up">
    <img class="career-up__img" src="<?php echo get_template_directory_uri(); ?>/src/img/career_01.png" alt="キャリアアップ" />
</div>
</section>
<section class="section section--padded">
<div class="career-up__list">
    <div class="career-up__item" data-aos="fade-up">
        <div class="career-up__triangle"></div>
        <img class="career-up__arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/flow_arrow.png" alt="キャリアアップ" data-aos="fade-up" />
        <span class="career-up__text">新入社員</span>
        <p class="career-up__text career-up__text--small">新入社員は保険商品の知識や保険業のルールなどを学ぶとともに先輩社員と同行して営業活動を行います。</p>
    </div>
    <div class="career-up__item" data-aos="fade-up">
        <div class="career-up__triangle"></div>
        <img class="career-up__arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/flow_arrow.png" alt="キャリアアップ" data-aos="fade-up" />
        <span class="career-up__text">社員3年目</span>
        <p class="career-up__text career-up__text--small">商品の知識・営業のスキルを磨き1人で営業活動・お客様対応を行います。</p>
    </div>
    <div class="career-up__item" data-aos="fade-up">
        <div class="career-up__triangle"></div>
        <img class="career-up__arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/flow_arrow.png" alt="キャリアアップ" data-aos="fade-up" />
        <span class="career-up__text">リーダー</span>
        <p class="career-up__text career-up__text--small">後輩社員に知識を教えながら自分自身のスキルの向上を図り、さらに営業活動・顧客対応を行います。</p>
    </div>
    <div class="career-up__item" data-aos="fade-up">
        <div class="career-up__triangle"></div>
        <img class="career-up__arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/flow_arrow.png" alt="キャリアアップ" data-aos="fade-up" />
        <span class="career-up__text">マネージャー</span>
        <p class="career-up__text career-up__text--small">後輩社員の育成とお客様の対応・案件の管理を総合に行います。</p>
    </div>
    <div class="career-up__item" data-aos="fade-up">
        <div class="career-up__triangle"></div>
        <span class="career-up__text">役員・経営陣</span>
        <p class="career-up__text career-up__text--small">会社全体の動きの把握をしてもらいます。経営の管理のほかに今後の会社の活動方針などを決めてもらい会社の成長の為に励んでもらいます。</p>
    </div>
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
<button class="top-map__scroll-top" onclick="window.location.href='#top'">
    <span class="top-map__scroll-top-text">Page Top</span>
</button>
</section>

<?php 
    get_footer();
?>