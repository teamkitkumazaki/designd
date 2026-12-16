<?php
/**
 * カスタム投稿名「D:Log」（post_type: 'dlog'）の詳細ページを表示するテンプレートです。
 *
 * @package DESIGN:D
 */
get_header();

/* AIO対策: D:Log記事を Article として構造化データ化 */
$dlog_post_id = get_the_ID();
$dlog_image   = get_the_post_thumbnail_url( $dlog_post_id, 'large' );
$dlog_title   = get_the_title( $dlog_post_id );

$schema_article = array(
	'@context'      => 'https://schema.org',
	'@type'         => 'Article',
	'headline'      => $dlog_title,
	'url'           => get_permalink( $dlog_post_id ),
	'author'        => designd_schema_organization_ref(),
	'publisher'     => designd_schema_organization_ref(),
	'datePublished' => get_the_date( 'c', $dlog_post_id ),
	'dateModified'  => get_the_modified_date( 'c', $dlog_post_id ),
	'description'   => wp_strip_all_tags( get_the_excerpt( $dlog_post_id ) ),
);
if ( $dlog_image ) {
	$schema_article['image'] = $dlog_image;
}
designd_print_schema( $schema_article );

designd_print_breadcrumb_schema(
	array(
		array( 'name' => 'Home', 'url' => home_url( '/' ) ),
		array( 'name' => 'D:Log', 'url' => home_url( '/dlog/' ) ),
		array( 'name' => $dlog_title ),
	)
);
?>

<article id="dlogDetail" class="page-dialogue-detail single-page">
	<section class="section-dlog-header dflt maincontents">
		<div class="section_inner">
			<h1 class="dlog_ttl font-sub anim-trigger-fade"><?php the_title(); ?></h1>
			<div class="dlog_description">
				<p class="sholder font-en">Date</p>
				<p class="date font-en"><?php the_time('Y.m.d'); ?></p>
			</div>
			
			<div id="articleContent" class="article_contents two-column">
				<div class="first_block">
					
				</div>
				<div class="contents_block text_block">
					<div class="contents_inner">
						<?php the_content(); ?>
					</div>

					<div class="more_btn all-interview anim-trigger-fade">
					<a href="<?php echo esc_url( home_url() ); ?>/dlog/" class="font-en animsition-link cursor-trigger hover_dflt">Back to D:Log
						<sup class="total_post_count">(<?php echo wp_count_posts('dlog')->publish; ?>)</sup>
					</a>
				</div>
				</div>
			</div><!-- article_contents -->
		</div>
	</section>

</article>

<?php get_footer(); ?>