// ギャラリー
$('.slider-course').slick({
  autoplay: true,
  autoplaySpeed: 5000,
  speed: 1000,
  arrows: true,
  infinite: true,
  centerMode: true,
  centerPadding: '20%',
  slidesToShow: 1,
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

$('.slider-dining').slick({
  autoplay: true,
  autoplaySpeed: 5000,
  speed: 1000,
  arrows: true,
  infinite: true,
  centerMode: true,
  centerPadding: '20%',
  slidesToShow: 1,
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