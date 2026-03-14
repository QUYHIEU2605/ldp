<?php // File này cho trang post ?>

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

			<header class="entry-header">

				<?php the_title( '<h2 class="archive-heading-title">', '</h2>' ); ?>

			</header>

			<div class="entry-content">

				<?php

					if ( have_posts() ) : while ( have_posts() ) : the_post();

						the_content();

					endwhile; endif;

				?>

			</div>

			<?php _kw_get_lib('fancybox'); // Thêm code này nếu sử dụng fancybox ?>

			<script>

				jQuery(function(){

					jQuery(".entry-content figure").each(function() {

						if(typeof jQuery(this).children('img').attr('src')!=='undefined'){

							jQuery(this).attr('href', jQuery(this).children('img').attr('src'));

							jQuery(this).attr('data-fancybox', 'imgHd');

							jQuery(this).addClass('fancybox_wrap');

						}

					});

					jQuery('figure[data-fancybox="imgHd"]').fancybox({});

				});

			</script>

		</main>

		

	</div>

</div>	

<?php get_footer(); ?> 