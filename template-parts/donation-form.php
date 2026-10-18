<?php
/**
 * Donation form
 */
?>
    <div class="donation-form">
        <p>United Players appreciates support from donors.</p>
        <a href="https://unitedplayers.vbotickets.com/donations/9256" target="_blank" class="button button--action">Donate</a>
            <?php if(!is_page('Donate')): ?>
                <span><a href="<?php echo site_url(); ?>/donate">Learn more about donating to United Players</a></span>
            <?php endif; ?>
    </div>