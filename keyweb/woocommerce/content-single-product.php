<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * @see     https://woo.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined('ABSPATH') || exit;

global $product;

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form();
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('single-product-page', $product); ?>>

    <div class="product-layout">

        <!-- 1. Thumbnails dọc bên trái -->
        <div class="product-thumbnails">
            <?php
            $attachment_ids = $product->get_gallery_image_ids();
            $main_image_id  = $product->get_image_id();

            // Ảnh chính (featured) làm thumbnail đầu tiên
            if ($main_image_id) {
                echo '<div class="thumbnail active" data-full="' . esc_url(wp_get_attachment_url($main_image_id)) . '">';
                echo wp_get_attachment_image($main_image_id, 'woocommerce_thumbnail', false, ['class' => 'thumb-img']);
                echo '</div>';
            }

            // Các ảnh trong gallery
            if ($attachment_ids && !empty($attachment_ids)) {
                foreach ($attachment_ids as $attachment_id) {
                    echo '<div class="thumbnail" data-full="' . esc_url(wp_get_attachment_url($attachment_id)) . '">';
                    echo wp_get_attachment_image($attachment_id, 'woocommerce_thumbnail', false, ['class' => 'thumb-img']);
                    echo '</div>';
                }
            }
            ?>
        </div>

        <!-- 2. Ảnh chính lớn ở giữa -->
        <div class="product-main-image">
            <?php
            if (has_post_thumbnail()) {
                $main_src = wp_get_attachment_image_src($main_image_id, 'full')[0];
                echo '<img src="' . esc_url($main_src) . '" alt="' . esc_attr($product->get_name()) . '" class="main-product-img">';
            } else {
                echo wc_placeholder_img('full');
            }
            ?>
        </div>

        <!-- 3. Thông tin sản phẩm bên phải -->
       <!-- 3. Thông tin sản phẩm bên phải -->
<div class="product-info-right">

    <h1 class="product_title entry-title"><?php the_title(); ?></h1>

    <div class="product-price">
        <?php echo $product->get_price_html(); ?>
    </div>

    <!-- Phần Add to Cart CHUẨN của WooCommerce -->
   <div class="cart-wrapper">
    <?php
    do_action('woocommerce_before_add_to_cart_form');

    woocommerce_template_single_add_to_cart();  // Đây là phần quan trọng nhất

    do_action('woocommerce_after_add_to_cart_form');
    ?>
</div>

    <!-- Mô tả ngắn (nếu có) -->
    <?php if ($short_desc = $product->get_short_description()) : ?>
        <div class="short-description">
            <?php echo wp_kses_post($short_desc); ?>
        </div>
    <?php endif; ?>

</div>

    </div> <!-- .product-layout -->

    <!-- Phần mô tả chi tiết / tabs / related products -->
    <div class="product-description-section">
        <?php do_action('woocommerce_after_single_product_summary'); ?>
    </div>

</div>

<?php do_action('woocommerce_after_single_product'); ?>