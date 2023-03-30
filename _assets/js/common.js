// Loading
$(function() {
    var h = $(window).height(); // ブラウザウィンドウの高さを取得する
    $('#loader').height(h).css('display','block');//ローディング画像を表示
});
$(window).on('load', function () { // 読み込み完了したら実行する
    $('#loader').delay(900).fadeOut(800);// ローディングを隠す
});

// SPナビ
$(function(){
  $('.sp_menu').on('click', function () {
    $(this).toggleClass('open');
    $('nav').toggleClass('open');
  })
});

// ページトップ
/* pagetop */
$(function() {
  var pagetop = $('.pagetop');
  $(window).scroll(function () {
    if ($(this).scrollTop() > 800) {
      pagetop.fadeIn();
     }else {
      pagetop.fadeOut();
    }
  });
  pagetop.click(function () {
    $('body, html').animate({ scrollTop: 0 }, 500);
    return false;
  });
});