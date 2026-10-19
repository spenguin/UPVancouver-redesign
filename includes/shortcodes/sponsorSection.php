<?php
/**
 * Render Sponsor Section
 */
add_shortcode( 'sponsorSection', 'sponsorSection' );


function sponsorSection( $atts = [], $content = null, $tag = '' )
{
    extract(shortcode_atts(array(
        'name'  => '',
        'title' => ''
     ), $atts));
    if( empty( $name ) || empty( $title  )) return '';

    $sponsor    = siteFns::getPostByTitle( $name, '', 'sponsor' );
    $url    = get_the_post_thumbnail_url($sponsor->ID);
    $o      = <<<EOD
        <section class="sponsor-section">
            <h2>$title</h2>
            <div class="sponsor-section__wrapper">
                <div class="sponsor-section--image">
                    <img src="$url" />
                </div>
                <div class="sponsor-section--text">
                    $content
                </div>
            </div>
        </section>
    EOD;

    return $o;
} 