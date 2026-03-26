<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>

   </div>
        </article>
    </section>
          <footer>
            <div class="container">
                <img src="../../images/footer_logo.png">
                <div class="area">
                    <div class="left">
                        <p><b>회사명</b> 주식회사 제이케이지&nbsp;&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;&nbsp;<b>대표자</b> 이재규&nbsp;&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;&nbsp;<b>사업자등록번호</b> 215-87-53717 <a href="">[사업자번호조회]</a></p>
                        <p><b>ADDRESS</b> 충청북도 음성군 감곡면 대학길 242-40</p>
                        <p><b>대표전화</b> 043-877-9626&nbsp;&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;&nbsp;<b>이메일</b> jkglobalindustry@gmail.com&nbsp;&nbsp;&nbsp;&nbsp;│&nbsp;&nbsp;&nbsp;&nbsp;<b>정보보호책임자</b> 이재기</p>
                        <p class="copyright">COPYRIGHT ⓒ 2024 JK GLOBAL INDUSTRY. ALL RIGHTS RESERVED.</p>
                        <div class="links">
                            <a href="https://www.instagram.com/okee.official" target="_blank"><img src="../../images/instagram.png"></a>
                            <a href=""><img src="../../images/facebook.png"></a>
                            <a href=""><img src="../../images/youtube.png"></a>
                        </div>
                    </div>
                    <div class="right">
                        <ul>
                            <li><a href="../../inc_html/aboutus.html">About</a>
                                <ul>
                                    <li><a href="../../inc_html/aboutus.html">About us</a></li>
<!--                                     <li><a href="">Brand</a></li> -->
                                    <li><a href="../../inc_html/history.html">History</a></li>
                                    <li><a href="../../inc_html/countries.html">Export Countries</a></li>
                                </ul>
                            </li>
                            <li><a href="../../inc_html/belago.html">product</a>
                                <ul>
                                    <li><a href="../../inc_html/belago.html">Kitchen Sinks</a>
                                        <ul>
                                            <li><a href="../../inc_html/satin.html">Belago Satin Silver</a></li>
                                            <li><a href="../../inc_html/noir.html">Noir</a></li>
                                            <li><a href="../../inc_html/embo.html">Embossed pattern</a></li>
                                            <!-- <li><a href="inset.html">Inset</a></li> -->
                                            <!-- <li><a href="">Lay-on</a></li> -->
                                        </ul>
                                    </li>
                                    <li><a href="../../inc_html/inset.html">Inset Sinks</a></li>
                                    <li><a href="../../inc_html/stainless.html">Kitchen Drains</a>
                                        <ul>
                                            <li><a href="../../inc_html/stainless.html">Stainless Still Drains</a></li>
                                            <li><a href="../../inc_html/drains.html">Standard Drains</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="../../inc_html/outlets.html">Built-in Outlets</a></li>
                                </ul>
                            </li>
                            <li><a href="../../inc_html/credential.html">Resources</a>
                                <ul>
                                    <li><a href="../../inc_html/credential.html">Credential</a></li>
                                    <li><a href="../../inc_html/catalog.html">Catalog</a></li>
                                </ul>
                            </li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=gallery">Inspiration</a>
                                <ul>
                                    <li><a href="../../jkg/bbs/board.php?bo_table=gallery">Gallery</a></li>
                                    <li><a href="../../jkg/bbs/board.php?bo_table=video">Video</a></li>
                                </ul>
                            </li>
                            <li><a href="../../jkg/bbs/board.php?bo_table=notice">Contact</a>
                                <ul>
                                    <li><a href="../../jkg/bbs/board.php?bo_table=notice">Notice</a></li>
                                    <li><a href="../../jkg/bbs/board.php?bo_table=faq">FAQ</a></li>
                                    <li><a href="../../jkg/bbs/board.php?bo_table=contact">Contact us</a></li>
                                </ul>
                            </li>
                            <li><a href="https://smartstore.naver.com/leeandwon" target="_blank">Online shop</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

<script>
var swiper1 = new Swiper('.slider1', {
    autoplay: false,
    
    pagination: {
            el: '.swiper-pagination',
            clickable: true
        },

    navigation: {
        nextEl: '.slider1 .swiper-button-next',
        prevEl: '.slider1 .swiper-button-prev',
        },
    loop: true,
});

if (window.location.pathname === '/inc_html/credential.html') {
    document.addEventListener("DOMContentLoaded", function() {
    const items = document.querySelectorAll(".item img");
    const modalOverlay = document.querySelector(".modal-overlay");
    const modalContent = document.querySelector(".modal-content");

    // 대체 이미지 파일명 매칭
    const alternateImages = {
        "certi_item01.png": "/images/modal01.png",
        "certi_item02.png": "/images/modal02.png",
        "certi_item03.png": "/images/modal03.png",
        "certi_item04.png": "/images/modal04.png",
        "certi_item05.png": "/images/modal05.png",
        "certi_item06.png": "/images/modal06.png",
        "certi_item07.png": "/images/modal07.png",
        "certi_item08.png": "/images/modal08.png",
        "certi_item09.png": "/images/modal09.png",

        "patent_item01.png": "/images/modal10.png",
        "patent_item02.png": "/images/modal11.png",
        "patent_item03.png": "/images/modal12.png",
        "patent_item04.png": "/images/modal13.png",
        "patent_item05.png": "/images/modal14.png",
        "patent_item06.png": "/images/modal15.png",
        "patent_item07.png": "/images/modal16.png",
        "patent_item08.png": "/images/modal17.png",
    };

    items.forEach(item => {
        item.addEventListener("click", function() {
            const imgSrc = this.src.split('/').pop(); // 파일명만 추출
            console.log(`Clicked image source: ${imgSrc}`); // 디버그: 클릭한 이미지의 파일명
            const alternateImgSrc = alternateImages[imgSrc];

            if (alternateImgSrc) {
                console.log(`Found alternate image for ${imgSrc}: ${alternateImgSrc}`); // 디버그: 대체 이미지 경로 확인
                modalContent.innerHTML = `<img src="${alternateImgSrc}">`;
            } else {
                console.log(`No alternate image found for ${imgSrc}, using original image.`); // 디버그: 대체 이미지가 없을 때
                modalContent.innerHTML = `<img src="${this.src}">`;
            }

            modalOverlay.classList.add("active");
            modalContent.classList.add("active");
            document.body.style.overflow = "hidden"; // 스크롤 방지
        });
    });

    // 모달 배경을 클릭했을 때 모달 닫기
    modalOverlay.addEventListener("click", function() {
        modalOverlay.classList.remove("active");
        modalContent.classList.remove("active");
        document.body.style.overflow = "auto"; // 스크롤 활성화
    });
});
}


document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.querySelector('.menu'); // .menu의 자식 a 요소 선택
    const sidePanel = document.getElementById('side-panel');
    const closeButton = document.getElementById('close-btn');

    // Menu button 클릭 시 side-panel 보이기
    menuButton.addEventListener('click', function(event) {
        event.preventDefault(); // 기본 링크 클릭 동작 방지
        sidePanel.style.left = "0";
    });

    // Close button 클릭 시 side-panel 숨기기
    closeButton.addEventListener('click', function() {
        sidePanel.style.left = "-100%";
    });
});   


</script>
























<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");