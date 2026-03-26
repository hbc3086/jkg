$(document).ready(function(){
	$("header nav, .gnb_menu_layer").addClass("pc_ver");
	

	$("header").mouseleave(function(){
		$("header nav.pc_ver ul li ul, .gnb_menu_layer.pc_ver").stop().slideUp();
	});
	const body = document.querySelector('body');
	let scrollPosition = 0;

	$("header a.hamburger-lines").click(function(e){
		e.preventDefault();
		$(".sitemap").show();
		 scrollPosition = window.pageYOffset;
		  body.style.overflow = 'hidden';
//		  body.style.position = 'fixed';
//		  body.style.top = `-${scrollPosition}px`;
		  body.style.width = '100%';
		$('body').on('scroll touchmove mousewheel', function(event) {
		event.preventDefault();
		event.stopPropagation();
		return false;
		});
	});
	$(".sitemap a.hamburger-lines").click(function(e){
		e.preventDefault();
		$(".sitemap").hide();	
		$('html, body').off('scroll touchmove mousewheel');
		/* body.style.overflow = 'scroll';*/
		  body.style.position = 'static';
	});

	var img_origin = $("#product .flexbox .ibox .big img").attr("src");

	$("#product .flexbox .ibox .flexbox2 a").click(function(e){
		e.preventDefault();
		var img_temp = $(this).attr("href");
		$("#product .flexbox .ibox .big img").attr("src", img_temp);
	});
	$("#product .flexbox .tbox").click(function(){
		$("#product .flexbox .ibox .big img").attr("src", img_origin);
	});

	/*var sht130 = {
		'name' : '올톡(SHT-130)',
		'thumb' : ['../images/sht130/sht130_i1.png', '../images/sht130/sht130_i2.png', '../images/sht130/sht130_i3.png', '../images/sht130/sht130_i4.png', '../images/sht130/sht130_i5.png'],		
	}
	function pd_input(pd_name){
		$("#product .flexbox .tbox h4").text(pd_name.name);
	}*/
	if($(window).width()<960){
		$("header nav, .gnb_menu_layer").removeClass("pc_ver");
		$("header nav > ul > li > a").click(function(e){
			e.preventDefault();
			$("header nav > ul > li > a").not(this).siblings("ul").slideUp();
			$(this).siblings("ul").slideToggle();
		});	
	}else{
		$("header nav ul li").hover(function(){
			if($(this).hasClass("btn_site")){
				$("header nav.pc_ver ul li ul, .gnb_menu_layer.pc_ver").stop().slideUp();
			}else{
				$("header nav.pc_ver ul li ul, .gnb_menu_layer.pc_ver").stop().slideDown();
			}
		})
		$("header nav, .gnb_menu_layer").addClass("pc_ver");
	}
	$(".btn_nav").click(function(){
		$("header nav").slideToggle();
	});
	
	$(window).resize(function(){
		if($("body").width()<960){
			$(".sitemap").hide();
			$(".gnb_menu_layer, nav").removeClass("pc_ver");
			$("header nav > ul > li > a").click(function(e){
				e.preventDefault();
				$("header nav > ul > li > a").not(this).siblings("ul").slideUp();
				$(this).siblings("ul").slideToggle();
			});	
		}
	})
});


