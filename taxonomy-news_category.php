<?php
    get_header();
?>

</header>
<div class="page-header">
<div class="page-header__img-wrapper">
    <img class="page-header__img" src="<?php echo get_template_directory_uri(); ?>/src/img/news_header.png" alt="新着記事一覧" />
    <div class="page-header__text-wrapper">
        <span class="page-header__text page-header__text--eng">news</span>
        <span class="page-header__text">新着記事一覧</span>
    </div>
</div>
<div class="section">
    <div class="page-header__breadcrumbs">
        <a class="page-header__breadcrumbs-text" href="/">TOP</a>
        <span class="page-header__breadcrumbs-text">新着記事一覧</span>
    </div>
</div>
</div>
<section class="section section--padded">
<div class="news">
    <div class="news__list">

        <?php if (have_posts()): ?>
            <?php
                while (have_posts()) : the_post(); 
            ?>
                <?php
                    $cats = get_the_terms(get_the_ID(),'news_category');
                    if(!empty($cats)):
                    foreach($cats as $cat):
                ?>

                    <div class="news__item" data-aos="fade-up">
                        <div class="news__img-wrapper" onclick="window.location.href='<?php the_permalink() ?>'">
                            <img class="news__img" src="<?php the_post_thumbnail_url() ?>" alt="<?php the_title() ?>" />
                        </div>
                        <div class="news__text-wrapper">
                            <div class="news__date-wrapper">
                                <span class="news__date"><?php echo get_the_date('Y.m.d'); ?></span>
                                <a href="<?php echo get_category_link($cat->term_id); ?>" class="news__category"><?php echo $cat->name;?></a>
                            </div>
                            <a href="<?php the_permalink() ?>" class="news__title"><?php the_title() ?></a>
                            <p class="news__text"><?php the_excerpt() ?></p>
                        </div>
                    </div>
                    
                <?php endforeach ?>
                <?php endif ?>
            <?php endwhile ?>
        <?php endif ?>
        
        <div class="news__pagination-wrapper">
            <?php wp_pagenavi(); ?>
        </div>
        
    </div>
    <div class="news__filter-wrapper" data-aos="fade-up">
        <div class="news__filter-category-wrapper">
            <span class="news__filter-category">記事カテゴリ</span>
        </div>

        <?php
            $cat_all = get_terms("news_category", "fields=all&get=all");
            foreach($cat_all as $value):
        ?>
            <div class="news__filter-item" onclick="window.location.href='<?php echo get_category_link($value->term_id); ?>'">
                <span class="news__filter-text"><?php echo $value->name;?></span>
                <img class="news__filter-arrow" src="<?php echo get_template_directory_uri(); ?>/src/img/filter_arrow.png" />
            </div>
        <?php endforeach ?>

        <div class="news__filter-archive-wrapper">
            <span class="news__filter-archive">アーカイブ</span>
        </div>
        <ul class="news__filter-item news__filter-item--date">
            <?php wp_custom_archive(); ?>
        </ul>
    </div>
</div>
</section>
<section class="section">
<button class="top-map__scroll-top" onclick="window.location.href='#top'" data-aos="fade-down">
    <span class="top-map__scroll-top-text">Page Top</span>
</button>
</section>

<?php
    get_footer();
?>