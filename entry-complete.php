<?php
    /*Template Name: Entry Complete Page*/
    get_header();
?>
<!-- Event snippet for お問い合わせ conversion page -->
<script>
  gtag('event', 'conversion', {
      'send_to': 'AW-711431824/TfF4CLnryqoBEJCtntMC',
      'transaction_id': ''
  });
</script>
</header>
<div class="page-header">
<div class="page-header__img-wrapper">
    <img class="page-header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/entry_header.png" alt="エントリー" />
    <div class="page-header__text-wrapper">
        <span class="page-header__text page-header__text--eng">entry</span>
        <span class="page-header__text">エントリー</span>
    </div>
</div>
<div class="section">
    <div class="page-header__breadcrumbs">
        <a class="page-header__breadcrumbs-text" href="/">TOP</a>
        <span class="page-header__breadcrumbs-text">エントリー</span>
    </div>
</div>
</div>
<section class="section section--padded">
<div class="contact__wrapper">
    <div class="process-bar__wrapper">
        <img class="process-bar__img" src="<?php echo get_template_directory_uri(); ?>/src/img/process_bar03.png" alt="お問い合わせ" />
        <div class="process-bar__text-wrapper">
            <div class="process-bar__text-item">
                <span class="process-bar__text process-bar__text--step">Step1</span>
                <span class="process-bar__text">情報の入力</span>
            </div>
            <div class="process-bar__text-item">
                <span class="process-bar__text process-bar__text--step">Step2</span>
                <span class="process-bar__text">入力内容の確認</span>
            </div>
            <div class="process-bar__text-item">
                <span class="process-bar__text process-bar__text--step">Step3</span>
                <span class="process-bar__text">受付完了</span>
            </div>
        </div>
    </div>
    <?php echo do_shortcode('[mwform_formkey key="41"]'); ?>
</div>
</section>

<?php get_footer(); ?>
