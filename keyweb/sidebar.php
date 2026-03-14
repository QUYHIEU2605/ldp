<div class="sidebar-one" <?php if ( is_product() ) echo 'style="display: none;"'; ?>>

    <div class="control-sidebar"><i class="sidebar-fa fa fa-bars"></i></div>

    <script>
        setTimeout(function(){
            jQuery('.sidebar-one .control-sidebar').on('click', function(){
                if(jQuery(this).is('.active')) {
                    jQuery(this).removeClass('active');
                    jQuery(this).parent().animate({left:'-240px'},350);
                } else {
                    jQuery(this).addClass('active');
                    jQuery(this).parent().animate({left:'0'},350);
                }
            });
        },1000);
    </script>

    <div class="sidebar-content">

        <?php if ( ! is_product() ) : // Chỉ hiển thị nội dung sidebar nếu KHÔNG phải trang sản phẩm đơn ?>

            <?php if ( is_product_category() || is_shop() ) { ?>
                <div class="block-sidebar">
                    <div class="heading_box">
                        <?php echo _opt('sb_sp_title_loc', 'Danh mục sản phẩm'); ?>
                    </div>
                    <div class="block-content">
                        <?php
                        $product_categories = get_terms(array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true,
                            'orderby'    => 'name',
                            'order'      => 'ASC',
                            'parent'     => 0,
                        ));

                        if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) : ?>
                            <ul class="product-categories-sidebar">
                                <?php foreach ( $product_categories as $cat ) : 
                                    $cat_link = get_term_link( $cat );
                                    ?>
                                    <li class="cat-item cat-item-<?php echo esc_attr( $cat->term_id ); ?>">
                                        <a href="<?php echo esc_url( $cat_link ); ?>">
                                            <?php echo esc_html( $cat->name ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p>Chưa có danh mục sản phẩm nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php } ?>

            <div class="block-sidebar category-wapper">
                <div class="heading_box"><?php echo _opt('sb_title_new_post') ?></div>
                <div class="block-content">
                    <?php
                    global $post;
                    $current_cat = get_queried_object();
                    $parent_cat_id = 0;

                    if ( is_category() && isset( $current_cat->term_id ) ) {
                        $parent_cat_id = ( $current_cat->parent != 0 ) ? $current_cat->parent : $current_cat->term_id;
                    }

                    $args = array(
                        'posts_per_page' => _opt('sb_num_new_post'),
                        'order'          => 'DESC',
                        'orderby'        => 'date',
                        'cat'            => $parent_cat_id
                    );

                    $post_sliebar = get_posts( $args );

                    if ( $post_sliebar ) :
                        foreach ( $post_sliebar as $post ) : setup_postdata( $post ); ?>
                            <div class="item-post">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="item-images">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <img src="<?php echo get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ); ?>"
                                                 title="<?php the_title(); ?>" alt="<?php the_title(); ?>" />
                                        <?php else : ?>
                                            <img src="<?php echo get_template_directory_uri(); ?>/css/images/no-preview-100x100.jpg"
                                                 alt="no-images">
                                        <?php endif; ?>
                                    </div>
                                    <div class="item-detail">
                                        <h4><?php the_title(); ?></h4>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; 
                        wp_reset_postdata(); 
                    endif; ?>
                </div>
            </div>

        <?php endif; // kết thúc điều kiện ! is_product() ?>

    </div>
</div>