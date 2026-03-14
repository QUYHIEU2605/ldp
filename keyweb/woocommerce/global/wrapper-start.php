<?php
/**
 * Content wrappers
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$has_sidebar = ! is_product();  // true = có sidebar, false = ẩn sidebar (trên single product)

?>
<div class="full-row full-content">
    <div id="primary" class="inner-content inner-container">

        <?php if ( $has_sidebar ) : ?>
            <?php do_action( 'woocommerce_sidebar' ); ?>
        <?php endif; ?>

        <main id="main" class="content-wrap <?php echo $has_sidebar ? 'one-sidebar' : 'no-sidebar'; ?>" role="main">