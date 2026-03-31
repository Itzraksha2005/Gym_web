
/* 
=================================================================
01 - Active Class
=================================================================	
*/
$(document).ready(function () {
  $(".tabActive a").click(function () {
      $(".tabActive a").removeClass("active");
      $(this).addClass("active");
  });
  $(function () {
  var path = window.location.href;
      var pop = [];
      $('.tabActive a').each(function () {
          var anchor = $(this).prop('href').split("/").pop();
          pop.push(anchor);
          var href = this.href.replace(".html","").replace(".php","");
          var navPath = path.replace(".html","").replace(".php","");
          if (href === navPath) {
              $(this).addClass('active');
          }
      });
      var anchor = $('.tabActive a[href*="' + pop[0] + '"]');
      if (path.split('/').pop() == "") {
          $(anchor).addClass("active")
      }
  });
});
//menu fixed on scroll
$(window).scroll(function () {
  var height = $(window).scrollTop();
  if (height >= 40) {
    $('header').addClass('fixed-menu');
  } else {
    $('header').removeClass('fixed-menu');
  }
});
$(window).bind("resize", function () {
  if ($(this).width() > 992) {
    $(".footer-links .footer-title").removeAttr("data-bs-toggle");
  } else {
    $('.footer-links .footer-title').attr('data-bs-toggle', 'collapse');
  }
}).trigger('resize');

/* 
=================================================================
02 - CLOSE MENU
=================================================================	
*/
var button = document.getElementById('mobile-button');
$('#mobile-button').on('click', toggleOnClass);
function toggleOnClass(event) {
  var toggleElementId = '#' + $(this).data('toggle'),
    element = $(toggleElementId);
  element.toggleClass('on');
}

$('.navbar-nav li a').on("click", function () {
  if (window.innerWidth <= 991) {
    $('.mob').click();
  }
});

$(window).bind("resize", function () {
  if ($(this).width() >= 1199) {
    $(".navbar-toggler").removeAttr("id");
  } else {
    $('.navbar-toggler').attr('id', 'mobile-button');
  }
}).trigger('resize');


/* 
=================================================================
03 - Blur-body JS
=================================================================	
*/
$("body").on("click", ".navbar-nav a", function () {
  $('body').removeClass('blur-body');
});
$("body").on("click", ".navbar-toggler", function () {
  if (window.innerWidth <= 991) {
      $('body').toggleClass('blur-body');
  }
});


/* 
=================================================================
04 - SIDEBAR JS
=================================================================	
*/
$(".toggle-btn").click(function () {
	$(".side-nav").addClass("active");
});

$(".side-nav .close-menu").click(function () {
	$(".side-nav").removeClass("active");
});

$(".mob").click(function () {
	$(".side-nav").removeClass("active");
});

/* 
=================================================================
05 - Header Get height
=================================================================	
*/

function headerheight() {
  var headerHeight = $('header').height() + 'px';
  $('.main-wrapper').css('margin-top', headerHeight);
}

$(document).ready(function () {
  headerheight();
});

$(window).resize(function () {
  headerheight();
});

/* 
=================================================================
06 - Tabs Schedule
=================================================================	
*/

$('.nav-tabs-dropdown')
  .on("click", "li:not('.active') a", function(event) {  
      $(this).closest('ul').removeClass("open");
  })
  .on("click", "li.active a", function(event) {
      $(this).closest('ul').toggleClass("open");
});


/* 
=================================================================
07 - Page Loader Js
=================================================================	
*/
$(window).on('load', function () {
  $("body").removeClass("hidden");
  $(".page_loader").fadeOut("slow")
});