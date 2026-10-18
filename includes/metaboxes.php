<?php
/**
 * Set up Metaboxes
 */
namespace Metaboxes;

use WP_Query;

\Metaboxes\initialize();

function initialize()
{
    add_action('admin_init', '\Metaboxes\admin_init');
    add_action('save_post_show', '\Metaboxes\save_vbo_url');
}

function admin_init()
{
    add_meta_box('vbo_url_meta', 'VBO URL', '\Metaboxes\vbo_url', 'show');
}

function vbo_url()
{
    global $post;
    $custom     = get_post_custom($post->ID);
    $vbo_url    = (isset($custom['vbo_url'][0])) ? $custom['vbo_url'][0] : '';
?>
    <label for="vbo_url">VBO URL:</label>
    <input type="text" name="vbo_url" value="<?php echo $vbo_url; ?>" />
<?php
}

function save_vbo_url()
{
    global $post;
    if (empty($post->ID)) return;
    update_post_meta($post->ID, 'vbo_url', $_POST['vbo_url']);
}

