// 部屋名の表示非表示
jQuery(function($){
  $(window).on('scroll', function(){
    if ($(window).scrollTop() > 500) {
      $('.room_name_box').fadeIn(1000);
    } else {
      $('.room_name_box').fadeOut(1000);
    }
  });
});

// 料金の切り替え
$(function(){
  $('#selectPlan').change(function () {
      //選択したoptionのvalueを取得
      var val = $(this).val();
      //先頭に#を付けてvalueの値をidに変換
      var selectPlanId = '#' + val;
      //一度すべてのブロックを非表示にする
      $('table.price_box').hide();
      //選択したブロックのみを表示
      $(selectPlanId).show();
    });
});

// ギャラリー
$('.slider').slick({
  autoplay: true,
  autoplaySpeed: 5000,
  speed: 1000,
  arrows: true,
  infinite: true,
  centerMode: true,
  centerPadding: '100px',
  slidesToShow: 3,
  responsive: [
    {
          breakpoint: 768, // 399px以下のサイズに適用
          settings: {
            slidesToShow: 1,
            centerMode: true,
            centerPadding: '60px',
          },
    },
  ],
});

$(function(){
$('.room-gallery').magnificPopup({
  delegate: 'a', 
  type: 'image',
  removalDelay: 300,
    gallery: { //ギャラリー表示にする
      enabled:true
    }
  });
});

