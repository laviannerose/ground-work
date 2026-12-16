<?php
    /*Template Name: Accident Page*/

    wp_enqueue_style('gw-add-pages', get_template_directory_uri() . '/src/css/add-pages.css', array(), '20261216');
    get_header();
?>

</header>
<div class="page-header">
<div class="page-header__img-wrapper">
    <img class="page-header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/header_01.png" style="object-position:50% 22%" alt="" />
    <div class="add-header__overlay"></div>
    <div class="page-header__text-wrapper">
        <span class="page-header__text page-header__text--eng">accident</span>
        <span class="page-header__text">事故時の受付</span>
    </div>
</div>
<div class="section">
    <div class="page-header__breadcrumbs">
        <a class="page-header__breadcrumbs-text" href="/">TOP</a>
        <span class="page-header__breadcrumbs-text">事故時の受付</span>
    </div>
</div>
</div>
<section class="section section--padded">
<div class="page__title-flex">
    <div class="page__title-wrapper">
        <span class="page__title" data-aos="fade-up">accident support</span>
    </div>
    <h1 class="page__title--jap" style="margin:0;text-align:center" data-aos="fade-down">事故時の受付</h1>
</div><div class="add-wrapper">
  <div class="add-accident">
    <p class="add-accident__lead">事故時連絡先</p>
    <a class="add-accident__tel" href="tel:0422-24-6802"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>0422-24-6802</a>
  </div>
  <dl class="add-table" style="margin-top:40px">
    <div class="add-table__row"><dt>営業時間</dt><dd>9:00 – 17:00</dd></div>
    <div class="add-table__row"><dt>休業日</dt><dd>土・日・祝日</dd></div>
    <div class="add-table__row"><dt>メールアドレス</dt><dd><a href="mailto:info@ground-work.org">info@ground-work.org</a></dd></div>
  </dl>
  <p class="add-note">※営業時間外は、保険証券に記載の保険会社の事故受付窓口へご連絡ください。</p>
  <div class="add-button-wrapper"><a class="add-button" href="https://docs.google.com/forms/d/e/1FAIpQLSe6woBXS_fsBdU5mTlK5UA01DXznkH9Jn--r8YhQGfqX-wp9g/viewform" target="_blank" rel="noopener">事故のご連絡フォーム</a></div>
</div>
</section>
<section class="section">
<button class="top-map__scroll-top" onclick="window.location.href='#top'" data-aos="fade-down">
    <span class="top-map__scroll-top-text">Page Top</span>
</button>
</section>

<?php get_footer(); ?>
