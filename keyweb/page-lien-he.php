<?php // File này cho trang liên hệ ?>



<?php get_header(); ?>



<div class="full-row full-content">



	<div id="primary" class="inner-content inner-container">



		<main id="main" class="content-wrap" role="main">



			<div class="lien-he-left">





				<div class="wrap-divider"><div class="divider"></div></div>



				<?php echo _opt('lienhe_code_ban_do'); ?>



			</div>



			<div class="lien-he-right">



				<h3 class="contact-form-lh"><?php echo _opt('lienhe_form_title') ?></h3>



				<div class="wrap-divider"><div class="divider"></div></div>



				<div class="address-contact">
    <?php
    $num_branches = min((int)_opt('footer_contact_number_branches', 4), 8);

    for ($i = 1; $i <= $num_branches; $i++) :
        $name     = _opt("footer_branch_{$i}_name");
        $address  = _opt("footer_branch_{$i}_address");
        $hotline  = _opt("footer_branch_{$i}_hotline");
        $phone    = _opt("footer_branch_{$i}_phone");
        $hours    = _opt("footer_branch_{$i}_hours");

        // Bỏ qua nếu không có tên chi nhánh
        if (empty($name)) continue;
    ?>

        <p><?php echo esc_html($name); ?></p>
        <?php if (!empty($address)) : ?>
            <span><?php echo esc_html($address); ?></span>
        <?php endif; ?>

        <?php if (!empty($hotline)) : ?>
            <h3 class="hotline"><?php echo esc_html($hotline); ?></h3>
        <?php endif; ?>

        <?php if (!empty($phone)) : ?>
            <h3 class="phone"><?php echo esc_html($phone); ?></h3>
        <?php endif; ?>

        <?php if (!empty($hours)) : ?>
            <h3 class="open"><?php echo esc_html($hours); ?></h3>
        <?php endif; ?>

    <?php endfor; ?>
</div>



				<h3 class="clear-row"><?php echo _opt('lienhe_tt_title') ?></h3>



				<div class="wrap-divider"><div class="divider"></div></div>



				<?php echo do_shortcode('[contact-form-7 id="289" title="Form liên hệ 1"]'); ?>



			</div>



		</main>



	</div>



</div>	



<?php get_footer(); ?>