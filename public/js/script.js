$(document).ready(function(){
	$("#navigation1").navigation();
});
var SIGNI = {};
 
 (function($){
  "use strict";

    var $window = $(window),
        $document = $(document),
        $body = $('body');

    $.fn.exists = function () {
        return this.length > 0;
    };

  SIGNI.scrolltotop = function () {  
      var $scrolltop = $('.back-to-top');

      $scrolltop.on('click', function () {
          $('html,body').animate({
                    scrollTop: 0
             }, 800);
          $(this).addClass("back-run");
          setTimeout(function(){ $scrolltop.removeClass('back-run');},1000);
          return false;
      });
      $window.on('scroll', function () {   
          if($window.scrollTop() >= 1000) {
              $scrolltop.addClass("show");
              $scrolltop.addClass("back-down");
             } else {
               $scrolltop.removeClass("show");
               setTimeout(function(){ $scrolltop.removeClass('back-down');},300);
            }
       });
	   
	   $(".back-to-top img").mouseover(function () {
			$(this).attr('src', $(this).data("hover"));
		}).mouseout(function () {
			$(this).attr('src', $(this).data("src"));
		});
  }
    $document.ready(function () {
        SIGNI.scrolltotop();
    });
})(jQuery);