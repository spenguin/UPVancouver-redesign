<?php
/**
 * Header template part
 */
$options            = get_option('performance_options');
$shoppingCartString = ''; //renderShoppingCartLogo();
$override           = get_option('override'); 
$display_next_season= get_option( 'display_next_season' );
$title              = get_the_title();

    if( $title != "Maintenance" ):
        if( !$display_next_season ): ?>
            <div class="header-bar">
                <a href="<?php echo site_url(); ?>/seasons-tickets"><?php echo $options['performance_field_season_ticket_string']; ?></a>
            </div>
        <?php endif; ?>
        <div class="primary-navigation">
            <div class="primary-navigation-wrapper max-wrapper">
                <div class="primary-navigation__left">
                    <a href="<?php echo site_url(); ?>/donate" class="button button-primary-nav button--little">Donate</a>
                    <a href="<?php echo site_url(); ?>/about" class="button button-primary-nav button--little">About</a>
                </div>
                <div class="primary-navigation__right">
                    <a href="<?php echo site_url(); ?>/" class="nav nav--icon nav__home"><i class="fa-solid fa-house"></i></a>
                    <?php echo $shoppingCartString; ?>
                    <div class="sidebar-btn-wrapper">
                        <input type="checkbox" id="btn" hidden />
                        <label for="btn" class="menu-btn">
                            <i class="fas fa-bars"></i>
                            <i class="fas fa-times"></i>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="hero upvimage">
        <?php if( is_home() || is_front_page() ) { ?>
            <div class="anniversary-flash">
                <img src="<?php echo CORE_TEMPLATE_URL; ?>/assets/UPV_White_Horz.svg" alt="United Players of Vancouver" />
            </div>
        <?php } ?>
        <div class="feature-image" <?php echo ($title == "Maintenance") ? 'style="height: 200px;"' : ''; ?>>
            <?php echo get_the_post_thumbnail(); ?>
            <?php 
                if( !is_home() && !is_front_page() && $post->post_type != "show" ): ?>
                    <img class="upv-icon" src="<?php echo CORE_TEMPLATE_URL; ?>/assets/UPV_White_Icon_dim_background_60.png" alt="United Players of Vancouver" />
                <?php endif; ?>
        </div>
    </div>