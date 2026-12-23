<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=11" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title></title>
    <link rel="stylesheet" href="<?php echo get_bloginfo( 'template_directory' );?>/style.css" />
    <link rel="stylesheet" href="https://use.typekit.net/blv7jwn.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/simplebar@latest/dist/simplebar.css" />
    <script src="https://unpkg.com/simplebar@latest/dist/simplebar.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.css" />
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
    <script src="https://ajaxzip3.github.io/ajaxzip3.js" charset="UTF-8"></script>
    <script src="<?php echo get_bloginfo( 'template_directory' );?>/main.js"></script>

    <?php wp_head(); ?>
	<!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-148594431-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-148594431-1');
    </script>
    gtag('config', 'AW-711431824');
	
</head>

<body>
    <header class="header" id="top">
    <nav class="nav">
        <div class="nav__content">
            <div class="nav__logo-wrapper">
                <img class="nav__logo" src="<?php echo get_template_directory_uri(); ?>/src/img/company_logo.png" alt="株式会社グランドワーク" onclick="window.location.href='/'" />
            </div>
            <div class="nav__menu-wrapper">
                <div class="nav__menu-list">
                    <a class="nav__menu-item" href="/company">
                        <span class="nav__menu nav__menu--english">company</span>
                        <span class="nav__menu">会社について</span>
                    </a>
                    <div class="nav__dropdown-wrapper">
                        <a class="nav__menu-item">
                            <span class="nav__menu nav__menu--english">service</span>
                            <span class="nav__menu">保険のご紹介</span>
                        </a>
                        <div class="nav__dropdown-content">
                            <a class="nav__dropdown-item" href="/for-personal">
                                <span class="nav__menu">個人のお客様</span>
                            </a>
                            <a class="nav__dropdown-item" href="/for-company">
                                <span class="nav__menu">法人のお客様</span>
                            </a>
                        </div>
                    </div>
                    <a class="nav__menu-item" href="/job">
                        <span class="nav__menu nav__menu--english">job</span>
                        <span class="nav__menu">保険のお仕事</span>
                    </a>
                    <a class="nav__menu-item" href="/career-up">
                        <span class="nav__menu nav__menu--english">career up</span>
                        <span class="nav__menu">キャリアアップ</span>
                    </a>
                    <a class="nav__menu-item" href="/mitaka">
                        <span class="nav__menu nav__menu--english">mitaka</span>
                        <span class="nav__menu">三鷹の魅力</span>
                    </a>
                    <a class="nav__menu-item" href="/recruit">
                        <span class="nav__menu nav__menu--english">recruit</span>
                        <span class="nav__menu">採用情報</span>
                    </a>
                    <!-- <a class="nav__menu-item" href="https://doda.jp/DodaFront/View/JobSearchDetail/j_jid__3008053430/-fm__list/-tp__1/-mtmd__0/?from=list_item&usrclk_searchListCassette=PC-logoutJobSearchList_kyujinSearchResultCassetteArea_pos-1_size-E_jobDetailButton" target="_blank">
                        <img class="nav__menu-img" src="<?php echo get_template_directory_uri(); ?>/src/img/doda.png" alt=""/>
                    </a> -->
                    <a href="/entry" class="nav__contact-item nav__contact-item--yellow">
                        <span class="nav__contact nav__contact--english">Entry</span>
                        <span class="nav__contact">エントリー</span>
                    </a>
                    <a href="/contact" class="nav__contact-item nav__contact-item--red">
                        <span class="nav__contact nav__contact--english">Contact</span>
                        <span class="nav__contact">お問い合わせ</span>
                    </a>
                </div>
                <button class="hamburger hamburger--squeeze nav-hamburger">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </button>
            </div>
        </div>
        <div class="nav-sp">
            <a class="nav-sp__link" href="/#top">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">TOP</span>トップ
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/company">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">company</span>会社について
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <div class="nav-sp__link">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">service</span>保険のご紹介
                </span>
                <div class="nav-sp__more">
                    <div class="nav-sp__more-lines"></div>
                    <div class="nav-sp__more-lines"></div>
                </div>
            </div>
            <a class="nav-sp__link nav-sp__link--more" href="/for-personal">
                <span class="nav-sp__text nav-sp__text--sub">
                    <img class="nav-sp__more-icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_icon01.png" />個人のお客様
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link nav-sp__link--more" href="/for-company">
                <span class="nav-sp__text nav-sp__text--sub">
                    <img class="nav-sp__more-icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_icon02.png" />法人のお客様
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/job">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">job</span>保険のお仕事
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/career-up">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">
                        career
                        up
                    </span>キャリアアップ
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/mitaka">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">mitaka</span>三鷹の魅力
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/recruit">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">recruit</span>採用情報
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <!-- <a class="nav-sp__link" href="https://doda.jp/DodaFront/View/JobSearchDetail/j_jid__3008053430/-fm__list/-tp__1/-mtmd__0/?from=list_item&usrclk_searchListCassette=PC-logoutJobSearchList_kyujinSearchResultCassetteArea_pos-1_size-E_jobDetailButton" target="_blank">
                <img class="nav__menu-img-sp" src="<?php echo get_template_directory_uri(); ?>/src/img/doda.png" alt="">
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a> -->
            <a class="nav-sp__link" href="/entry">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">entry</span>エントリー
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
            <a class="nav-sp__link" href="/contact">
                <span class="nav-sp__text">
                    <span class="nav-sp__text nav-sp__text--eng">contact</span>お問い合わせ
                </span>
                <img class="nav-sp__icon" src="<?php echo get_template_directory_uri(); ?>/src/img/nav_arrow.png" />
            </a>
        </div>
    </nav>