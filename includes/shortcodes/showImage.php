<?php
/**
 * Render Image in a Show Page
 */
add_shortcode( 'showImage', 'showImage' );


function showImage( $atts = [], $content = null, $tag = '' )
{
    extract(shortcode_atts(array(
        'url'      => ''
     ), $atts));
    if( empty( $url )) return '';

    ob_start(); ?>

    <div class="show-image">
        <img src="<?php echo $url; ?>" />
        <?php echo $content; ?>

    </div>
    <?php
    return ob_get_clean(); 
}