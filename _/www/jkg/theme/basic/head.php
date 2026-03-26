<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


if($bo_table=="gallery") {
    $dtitle = "Inspiration";
	$stitle ="Gallery";
	$link="gallery";
}else if($bo_table=="video") {
    $dtitle = "Inspiration";
	$stitle ="Video";
	$link="video";
}else if($bo_table=="notice") {
    $dtitle = "Contact";	
	$stitle ="Notice";
	$link="notice";
}else if($bo_table=="faq") {
    $dtitle = "Contact";	
	$stitle ="FAQ";
	$link="faq";
}else if($bo_table=="contact") {
    $dtitle = "Contact";	
	$stitle ="Contact us";	
	$link="contact";
}


?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:image" content="../../images/thumbnail.png">
    <link rel="stylesheet" href="../../inc_html/css/style.css">
    <link rel="stylesheet" href="../../inc_html/css/common.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script type="text/javascript" src="../../inc_html/js/jquery-1.7.2.min.js"></script>
    <link rel="stylesheet" href="../../inc_html/css/jquery.fullPage.css" />
    <script type="text/javascript" src="../../inc_html/js/jquery.min.js"></script>
    <script type="text/javascript" src="../../inc_html/js/jquery.fullPage.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Serif+KR:wght@200..900&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector("header").classList.add("aboutus");
    });
</script>
</head>
<body>
    <?php include_once("../../inc_html/inc_Top_proc.php"); ?>
    <div class="top_banner resources">
        <h2>일상에 특별함을 더하는 주방 프리미엄 브랜드 OKEE</h2>
        <p>Outstanding Kitchen Essentials and Equipment</p>
    </div>
    <section id="embossed" class="catalog credential">
        <div class="tab_menu">
            <div class="area">
                <a href="../../inc_html/index.html"><img src="../../images/tab_menu1.png"></a>
                <ul>
                    <li><a href="../../jkg/bbs/board.php?bo_table=gallery"><?=$dtitle;?></a>
                        <ul class="category">
                            <li><a href="../../inc_html/aboutus.html">About</a></li>
                            <li><a href="../../inc_html/belago.html">Product</a></li>
                            <li><a href="../../inc_html/catalog.html">Resources</a></li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=gallery">Inspiration</a></li>							
                            <li><a href="../../jkg/bbs/board.php?bo_table=contact">Contact</a></li>
                            <li><a href="https://smartstore.naver.com/leeandwon" target="_blank">Online shop</a></li>
                        </ul>
                    </li>
					 <li><a href="../../jkg/bbs/board.php?bo_table=<?=$link;?>"><?=$stitle;?></a>
                        <ul class="category">
						<?if($bo_table=="gallery"||$bo_table=="video"){?>
                            <li><a href="../../jkg/bbs/board.php?bo_table=gallery">Gallery</a></li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=video">Video</a></li>
						<?}else{?>
						    <li><a href="../../jkg/bbs/board.php?bo_table=notice">Notice</a></li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=faq">FAQ</a></li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=contact">Contact us</a></li>
                       	<?}?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <article class="area1">
            <div class="wrap">
                <h1><?=$stitle;?></h1>