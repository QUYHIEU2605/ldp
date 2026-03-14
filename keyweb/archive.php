<?php // File này cho các trang, category, achive, tag ?>

<?php get_header(); ?>

<div class="full-row full-banner-archive" style="background-image: url('<?php echo esc_url(_opt('archive_banner_image')); ?>'); 
    background-size: cover; 
    background-position: center; 
    height: <?php echo esc_attr(_opt('archive_banner_height', '400')) . 'px'; ?>;">
    
    <div class="inner-container inner-banner-archive">
        <!-- Lớp phủ tối (dùng opacity từ option) -->
        <div class="banner-overlay" style="background: rgba(0,0,0,<?php echo esc_attr(_opt('archive_banner_overlay_opacity', '0.4')); ?>);"></div>

        <!-- Nếu bạn muốn thêm tiêu đề lên banner (tùy chọn) -->
        <div class="banner-text" style="color: <?php echo esc_attr(_opt('archive_banner_title_color', '#ffffff')); ?>;">
            <?php woocommerce_page_title(); // Tiêu đề trang hiện tại (Shop, danh mục...) ?>
        </div>
    </div>
</div>

<div class="full-row full-content-archive">

	<div id="primary" class="inner-content inner-container">

		<?php get_sidebar(); ?>

		<main id="main" class="content-wrap two-sidebar" role="main">

			<?php if(have_posts()){ ?>

				<header class="entry-header">

				<h4 class="archive-heading"><?php single_term_title(); ?></h4>

				</header>

				<div class="entry-content">

				<?php while ( have_posts() ) : the_post(); ?>



			        <div class="item_post">

						<a href="<?php echo get_permalink(); ?>">

							<div class="item_post_img">

								<?php if(has_post_thumbnail()): ?>								

										<?php echo get_the_post_thumbnail(get_the_ID(),'medium');?>

								<?php else: 

									$args = array('post_type' => 'attachment','numberposts' => 5,'post_parent' => get_the_ID());

									$attachments = get_posts( $args );

									if( $attachments ){

										foreach( $attachments as $attachment ) {

											echo wp_get_attachment_image( $attachment->ID, 'full' );

											break;

										}

									}else{

										echo '<img src="'.get_bloginfo('template_url').'/css/images/no-preview-400x400.jpg" alt="no-images" >';

									}

									endif;

								?>

							</div>

							<div class="item_post_content">

								<h4>Menu -  <?php the_title(); ?></h4> 

								<div class="post_excerpt"><?php the_title(); ?></div>

							</div>

						</a>

					</div>

				<?php endwhile; ?>

				</div>

			<?php

			the_posts_pagination( array(

			'mid_size'  => 1,

			) );

			}else{

				echo 'No post';

			} 

			?>

		</main>



	</div>

</div>	

<?php get_footer(); ?>