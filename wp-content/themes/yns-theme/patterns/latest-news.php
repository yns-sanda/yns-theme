<?php
/**
 * Title: お知らせ
 * Slug: yns-theme/yns-latest-news
 * Description: お店からの最新情報やお知らせを発信するセクション。
 * Categories: columns
 * Post Types: post
 * Keywords: notify, announcement, update
 */
?>

<!-- wp:group {"tagName":"section","metadata":{"name":"お知らせ"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}},"border":{"top":{"color":"var:preset|color|off-white","width":"1px"},"bottom":{"color":"var:preset|color|off-white","width":"1px"}}},"backgroundColor":"white-green","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-white-green-background-color has-background" style="border-top-color:var(--wp--preset--color--off-white);border-top-width:1px;border-bottom-color:var(--wp--preset--color--off-white);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:var(--wp--preset--spacing--30);padding-bottom:0;padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading -->
<h2 class="wp-block-heading">お知らせ</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":8,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":null,"parents":[],"format":[]}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"0"},"border":{"top":{"color":"var:preset|color|light-gray","width":"1px"},"right":[],"bottom":[],"left":[]}}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|black"}}},"border":{"right":[],"bottom":{"color":"var:preset|color|light-gray","width":"1px"},"left":[]}},"textColor":"black","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-black-color has-text-color has-link-color" style="border-bottom-color:var(--wp--preset--color--light-gray);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--20)"><!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center">すべてのお知らせを見る</p>
<!-- /wp:paragraph -->

<!-- wp:query-no-results -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">お知らせがありません</h3>
<!-- /wp:heading -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->