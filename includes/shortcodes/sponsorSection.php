<?php
/**
 * Render Sponsor Section
 */
add_shortcode( 'sponsorSection', 'sponsorSection' );


function sponsorSection( $atts = [], $content = null, $tag = '' )
{var_dump($atts);
    extract(shortcode_atts(array(
        'name'      => '',
        'title'     => '',
        'logowidth' => '100%',
        'textabovelogo' => FALSE
     ), $atts));
    if( empty( $name )) return '';
    $textAboveLogo  = (in_array( $textabovelogo, ['yes', 'Yes'] )) ? TRUE : FALSE;

    $sponsor    = siteFns::getPostByTitle( $name, '', 'sponsor' );
    $url    = get_the_post_thumbnail_url($sponsor->ID);
    ob_start(); ?>
    <section class="sponsor-section">
        <?php
        if( !empty($title) ): ?>
            <h2><?php echo $title; ?></h2>
        <?php endif;
        if( $textAboveLogo ): ?>
            <div class="sponsor-section--text"><?php echo $content; ?></div>
        <?php endif; ?>
        <div class="sponsor-section--image">
            <img src="<?php echo $url; ?>" style="width:<?php echo $logowidth; ?>;"/>
        </div>
        <?php
        if( !$textAboveLogo ): ?>
            <div class="sponsor-section--text"><?php echo $content; ?></div>
        <?php endif;
        
        return ob_get_clean();
} 