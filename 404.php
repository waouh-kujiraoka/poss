<?php
/**
 * The template for displaying 404 pages
 *
 * @package POSS
 * @since 1.0.0
 */

get_header();
?>

<main class="not-found-main">
	<section class="not-found" aria-labelledby="not-found-title">
		<div class="not-found__inner">
			<p class="not-found__code">404</p>
			<p class="not-found__eyebrow">Page Not Found</p>
			<h1 id="not-found-title">お探しのページは<br />見つかりませんでした。</h1>
			<p class="not-found__message">
				ページが移動または削除された可能性があります。<br />
				お手数ですが、トップページからお探しください。
			</p>
			<a class="not-found__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a>
		</div>
	</section>
</main>

<?php get_footer(); ?>
