<?php //▼▼ 既存ページヘ埋め込み時はまるっとコピペ下さい （この行も含みページ最上部に）※.phpでかつUTF-8のページのみ可▼▼
//※このページに対して既存のページのhtmlを記述する形でももちろんOKです。
//----------------------------------------------------------------------
// トップページ表示用ページ
// 設定ファイルの読み込みとページ独自設定
//----------------------------------------------------------------------
include_once("./php/php_news/admin/include/config.php");//（必要に応じてパスは適宜変更下さい）
$img_updir = './php/php_news/upload';//画像保存パス（必要に応じてパスは適宜変更下さい）

/* ▽オプション設定▽ */

//表示件数
$config['dspNum'] = 3;

//本文の抜粋を表示するかどうか（0=しない、1=する）
$commentDsp = 0;

//本文を抜粋表示する場合の表示文字数 （単位はバイト。全角文字は「2バイト」で1文字となります。また末尾の文字「...」も含みます）
//※htmlタグは削除されます「0」にすれば全文をhtmlもそのままで表示します。（レイアウトに問題が出る可能性があるのでオススメしません）
$commentNum = 200;

//サムネイルを表示するか（0=しない、1=する）※アップファイルの1枚目が画像の場合のみ有効
$dspThumbNail = 0;

//表示するカテゴリを指定（指定なし（空）の場合は全件表示 ※デフォルト）
//このページで特定カテゴリのみ表示したい場合、0からの番号を指定下さい。 （1番目が0，2番目が1になるので注意）
//要するに複数のカテゴリがある場合でそれぞれ別々のファイルで表示したい場合用です
//このファイルを複製すればOKです（カテゴリごとにデザインを変えたい場合など）
//例　$category = '1'; ※この場合カテゴリ番号「1」（設定ファイルでの2番目）の記事のみが表示されます
$category = '';
//またはURLのパラメータでも指定可能です。番号ルールは↑と同じです。例　URLに ?cat=0 や ?cat=1 を追加するだけです
//1ファイルでパラメータを変えるだけでそれぞれのカテゴリを表示できるので便利です。（全カテゴリでデザインは共通で良い場合）

//----------------------------------------------------------------------
// 設定ファイルの読み込みとページ独自設定
//----------------------------------------------------------------------
//▲▲ コピペここまで ▲▲（この行も含む）?>
<!DOCTYPE html>
<html lang="ja">
<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-75PJ4FJ1S2"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-75PJ4FJ1S2');
</script>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width">
<title>【公式】ゆったりの宿 松楓楼松屋 - 塩原温泉郷 福渡温泉</title>
<meta name="description" content="140年の歴史をつなぐ宿。四季折々の渓谷の絶景を全てのお部屋と浴場からお愉しみいただけます。季節替わりの会席料理と心づくしのおもてなしで皆様のお越しをお待ちしております。" />
<meta name="keywords" content="松楓楼松屋,栃木,塩原,露天風呂,福渡温泉,那須塩原,温泉,旅館" />

<!-- og -->
<meta property="og:title" content="【公式】ゆったりの宿 松楓楼松屋 - 塩原温泉郷 福渡温泉" />
<meta property="og:type" content="website" />
<meta property="og:url" content="https://www.matsuya.org" />
<meta property="og:image" content="_assets/images/common/ogp.jpg" />
<meta property="og:description" content="140年の歴史をつなぐ宿。四季折々の渓谷の絶景を全てのお部屋と浴場からお愉しみいただけます。季節替わりの会席料理と心づくしのおもてなしで皆様のお越しをお待ちしております。" />
<meta property="og:site_name" content="【公式】松楓楼松屋 塩原温泉郷 福渡温泉 - ゆったりの宿">

<!-- css -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/yakuhanjp@3.4.1/dist/css/yakuhanmp.min.css">
<link rel="stylesheet" type="text/css" href="_assets/css/reset.css">
<link rel="stylesheet" type="text/css" href="_assets/css/common.css">
<link rel="stylesheet" type="text/css" href="_assets/css/top.css">

<!-- lib -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- slick -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

<!-- js -->
<script src="/_assets/js/common.js"></script>
<script type="text/javascript">
<!--
function openwin(url) {//詳細ページ用ポップアップ。ウインドウの幅、高さなど自由に編集できます（ポップアップで開く場合のみコピペ下さい）
 wn = window.open(url, 'win','width=800,height=600,status=no,location=no,scrollbars=yes,directories=no,menubar=no,resizable=no,toolbar=no');wn.focus();
}
-->
</script>

</head>
<body id="top">
<div id="loader"></div>

<!-- header -->
<header class="top_header">
	<div class="inner">
		<a href="/" class="logo"><img src="/_assets/images/common/header_logo.png" alt="松楓楼松屋"></a>
		<span class="sp_menu disp_sp">MENU</span>
		<nav>
			<ul class="gnavi">
				<li><a href="/rooms/">客 室</a></li>
				<li><a href="/spa/">温 泉</a></li>
				<li><a href="/cuisine/">料 理</a></li>
				<li><a href="/facilities/">館内施設</a></li>
				<!-- <li><a href="/about/">当館について</a></li> -->
				<li><a href="/access/">アクセス</a></li>
				<li><a href="/contact/">お問い合せ</a></li>
			</ul>
		</nav>
		<a href="https://www.jhpds.net/shoufuurou/uw/uwp3100/uww3101.do?yadNo=342575" class="reservation" target="_blank">ご予約</a>
	</div>
</header>
<!-- /header -->

<div class="container">
	
	<div id="mainvisual">
		<div class="inner">
			<h1 class="logo">
				<img src="_assets/images/top/mv_logo.png" alt="塩原温泉郷　福渡温泉「松楓楼松屋」">
			</h1>

			<div class="photo_wrap slider">
				<div>
					<img src="/_assets/images/top/mv_photo_001.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_007.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_002.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_003.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_008.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_009.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_005.jpg" alt="">
				</div>
				<div>
					<img src="/_assets/images/top/mv_photo_006.jpg" alt="">
				</div>
			</div>
		</div>
	</div>

	<section class="intro">
		<div class="inner">
			<table>
				<tr>
					<td class="link disp_pc">
						<!-- <a href="/about/" class="btn border tate">松楓楼松屋の歴史について</a> -->
					</td>
					<td>
						<p class="tate">
							百四十年の歴史をつなぐ宿の務めを守りつつ、<br>
							時代時代のお客様の声に応えるべく変化を心掛けて参りました。<br>
							四季折々の渓谷の絶景が望める閑静な地に、<br class="disp_pc">趣の異なる十三の露天風呂付客室、旅の物語を紡ぐ諸施設をご用意し<br class="disp_pc">季節替わりの会席料理と心づくしのおもてなしで<br class="disp_pc">皆様のお越しをお待ちしております。
						</p>
					</td>
				</tr>
				<!-- <tr class="disp_sp">
					<td class="sp_link disp_sp">
						<a href="/about/" class="">松楓楼松屋の歴史について</a>
					</td>
				</tr> -->
			</table>
		</div>
	</section>

	<section class="news">
		<div class="inner">
			<h2>お知らせ</h2>

			<!--▼▼トップページ埋め込み時はここから以下をコピーして任意の場所に貼り付けてください（html部は編集可）▼▼-->
				<ul id="newsList">

					<?php if(!$copyright){echo $warningMesse;exit;}else{$getFormatDataArr = getLines2DspData($file_path,$img_updir,$config,'',$category);foreach($getFormatDataArr as $key => $data){?>

						<li id="postID_<?php echo $data['id'];?>" class="cat-<?php echo $data['categoryNum'];?> arrow">
							<span class="up_ymd date"><?php echo $data['up_ymd'];//日付表示?></span>
							<span class="title"><?php echo $data['title'];//タイトル表示?></span>
							<?php if($data['newmark'] == 1) echo ' <span class="newMark">New!</span>';//New表示。タグ変更可（表示期間は設定ファイルで）?>

						</li>

					<?php } ?>
				</ul>
			<!-- <?php echo $copyright;}//著作権表記削除不可?> -->

			<!--▲▲トップページ埋め込み時　コピーここまで▲▲-->

			<div class="banner_area">
				<a href="https://www.totonou-nasushiobara.com/" target="_blank">
					<picture>
						<source media="(max-width: 767px)" srcset="_assets/images/top/banner/bnr_totonou-nasushiobara_sp.png 767w"/>
						<source media="(min-width: 768px)" srcset="_assets/images/top/banner/bnr_totonou-nasushiobara_pc.png 768w"/>
						<img src="_assets/images/top/banner/bnr_totonou-nasushiobara_pc.png" height="243" width="350" alt="ととのう巡り旅 vol.3" class="totonou">
					</picture>
				</a>
			</div>

			
		</div>
	</section>

	<section class="contents_index">
		<div class="contents_index_inner clearfix">
			<div class="text_wrap left">
				<h2 class="tate">客 室<span>Rooms</span></h2>
				<img src="_assets/images/top/room_photo.jpg" class="disp_sp right">
				<p>塩原随一の景観、全てのお部屋から、
四季折々の絶景がお愉しみいただけます。<br>季節と共に移り変わる景観を楽しみながら、ほっこりとひと時をお過ごし下さい。</p>
				<a href="/rooms/" class="btn border arrow">詳しくはこちら</a>
			</div>
			<figure class="right disp_pc">
				<img src="_assets/images/top/room_photo.jpg" width="760" height="450" alt="" class="photo ">
			</figure>
		</div>

		<div class="contents_index_inner clearfix">
			<div class="text_wrap right">
				<h2 class="tate">温 泉<span>Spa</span></h2>
				<img src="_assets/images/top/spa_photo.jpg" class="disp_sp left">
				<p>
					「福渡温泉｣の名の通りに入れば幸せな気分になれる、松楓楼の湯。<br>
					露天風呂付き客室では、部屋ごとに趣の異なる13の露天風呂でリラックスいただけます。
				</p>
				<a href="/spa/" class="btn border arrow">詳しくはこちら</a>
			</div>
			<figure class="left disp_pc">
				<img src="_assets/images/top/spa_photo.jpg" width="760" height="450" alt="" class="photo ">
			</figure>
		</div>

		<div class="contents_index_inner clearfix">
			<div class="text_wrap left">
				<h2 class="tate">料 理<span>Cuisine</span></h2>
				<img src="_assets/images/top/cuisine_photo.jpg" class="disp_sp right">
				<p>
					栃木の旬の食材に、全国各地の逸品を加えた、季節ごとに吟味した山川会席。<br>
					お料理とよく合う地酒やワインなど、こだわりのお酒もご用意致しております。
				</p>
				<a href="/cuisine/" class="btn border arrow">詳しくはこちら</a>
			</div>
			<figure class="right disp_pc">
				<img src="_assets/images/top/cuisine_photo.jpg" width="760" height="450" alt="" class="photo ">
			</figure>
		</div>
	</section>

	<section class="plan">
		<div class="inner">
			<a href="https://www.jhpds.net/shoufuurou/uw/uwp3100/uww3101.do?yadNo=342575" class="btn border arrow" target="_blank">予約サイトを見る</a>

			<a href="https://www.jhpds.net/shoufuurou/hi/hip9000/hiw9001Init.do?yadNo=342575" class="btn btn_cancel" target="_blank">予約照会・キャンセルはこちら</a>

			<div class="notice_wrap">
				<h3>【お断わり】</h3>
				<p>・当館は喫煙所以外、館内禁煙です。<br>・当館はコンパニオン等の手配は行っておりません。</p>
			</div>
		</div>
	</section>

	<section class="blog">
		<div class="inner">
			<a href="http://www.shofuroumatsuya.com/" target="_blank" class="bnr">
				<img src="_assets/images/top/blog_bnr.jpg" width="660" height="180">
			</a>
			<p>
				塩原温泉の四季折々の風物を、当館の個性豊かなスタッフたちがそれぞれの視点からお送りしています。<br>
				那須塩原周辺の観光スポットやグルメ情報も紹介しています。
			</p>
		</div>
	</section>

	<!-- footer -->
	<script src="/_assets/inc/footer.js"></script>
	<!-- /footer -->

</div>

<script>
jQuery(function($){
  $(window).on('scroll', function(){
    if ($(window).scrollTop() > 500) {
      $('.top_header').fadeIn(1000);
    } else {
      $('.top_header').fadeOut(1000);
    }
  });
});


$(function () {
	$(".slider").slick({
		arrows: false,
		autoplay: true,
		fade: true,
		pauseOnHover: false,
		speed: 1000,
	});
});
</script>
</body>
</html>