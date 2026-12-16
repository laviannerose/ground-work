<?php
    /*Template Name: News Single Page*/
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
        <a class="page-header__breadcrumbs-text" href="/news">新着記事一覧</a>
        <span class="page-header__breadcrumbs-text" href="/news"><?php the_title() ?></span>
    </div>
</div>
</div>
<section class="section section--padded">
<div class="news">
    
    <?php
        $cats = get_the_terms(get_the_ID(),'news_category');
        if(!empty($cats)):
        foreach($cats as $cat):
    ?>
        <div class="news-single">
            <div class="news-single__title-wrapper" data-aos="fade-up">
                <h2 class="news-single__title"><?php the_title() ?></h2>
                <span class="news-single__date"><?php echo get_the_date('Y.m.d'); ?></span>
                <a href="<?php echo get_category_link($cat->term_id); ?>" class="news-single__category"><?php echo $cat->name;?></a>
            </div>

            <div class="news-single__article-wrapper news-single__article-text" data-aos="fade-up">

                <?php
                    if(has_post_thumbnail()):
                ?>
                    <div class="news-single__article-img-wrapper">
                        <img class="news-single__article-img" src="<?php the_post_thumbnail_url() ?>" alt="<?php the_title() ?>" />
                    </div>
                <?php endif ?>

                <?php echo get_post_field('post_content', $post_id); ?>
                
            </div>

            <div class="news-single__pagination-wrapper">
                <?php
                    $next_post = get_next_post();
                    if (!empty( $next_post )): 
                ?>
                    <a class="news-single__pagination" href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>"><前の記事へ</a>
                <?php else: ?>
                    <span class="news-single__pagination news-single__pagination--disabled"> <前の記事へ </span>
                <?php endif ?>

                <a class="news-single__pagination" href="/news">記事一覧</a>

                <?php
                    $prev_post = get_previous_post();
                    if (!empty( $prev_post )): 
                ?>
                    <a class="news-single__pagination" href="<?php echo $prev_post->guid ?>">次の記事へ></a>
                <?php else: ?>
                    <span class="news-single__pagination news-single__pagination--disabled">次の記事へ></span>
                 <?php endif ?>
            </div>
        </div>
    <?php endforeach ?>
    <?php endif ?>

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