<?php
/**
 * Title: Header
 * Slug: gutenify-copilot/header-default
 * Categories: gutenify-copilot
 */
?>
<!-- wp:group {"metadata":{"name":"Main Header"},"align":"full","style":{"spacing":{"blockGap":"0","padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-background-color has-background"
  style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
  <!-- wp:group {"metadata":{"name":"Header Top"},"align":"full","className":"gutenify-section-60b196f0-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"padding":{"top":"10px","right":"var:preset|spacing|30","bottom":"10px","left":"var:preset|spacing|30"},"blockGap":"0px"},"elements":{"link":{":hover":{"color":{"text":"var:preset|color|primary"}},"color":{"text":"var:preset|color|white"}}},"border":{"bottom":{"color":"#fafafc21","width":"1px"},"top":[],"right":[],"left":[]}},"backgroundColor":"foreground","textColor":"white","layout":{"type":"constrained","contentSize":"1400px"}} -->
  <div
    class="wp-block-group alignfull gutenify-section-60b196f0-aaf7-11ef-9c4f-4d0d750f5ed1 has-white-color has-foreground-background-color has-text-color has-background has-link-color"
    style="border-bottom-color:#fafafc21;border-bottom-width:1px;padding-top:10px;padding-right:var(--wp--preset--spacing--30);padding-bottom:10px;padding-left:var(--wp--preset--spacing--30)">
    <!-- wp:group {"align":"wide","className":"mobile-aligncenter gutenify-section-60b16fe1-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","allowOrientation":false,"justifyContent":"space-between"}} -->
    <div class="wp-block-group alignwide mobile-aligncenter gutenify-section-60b16fe1-aaf7-11ef-9c4f-4d0d750f5ed1">
      <!-- wp:group {"className":"mobile-aligncenter gutenify-section-60b0ac90-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"blockGap":"0px"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
      <div
        class="wp-block-group mobile-aligncenter gutenify-section-60b0ac90-aaf7-11ef-9c4f-4d0d750f5ed1 has-foreground-color has-text-color has-link-color">
        <!-- wp:group {"className":"gutenify-section-60afc230-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"blockGap":"var:preset|spacing|10","padding":{"right":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group gutenify-section-60afc230-aaf7-11ef-9c4f-4d0d750f5ed1"
          style="padding-right:var(--wp--preset--spacing--20)">
          <!-- wp:image {"id":524,"sizeSlug":"full","linkDestination":"none","className":"vertical-aligmiddle gutenify-section-60afe940-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"color":{"duotone":["#fff","#ffffff"]}}} -->
          <figure
            class="wp-block-image size-full is-resized vertical-aligmiddle gutenify-section-60afe940-aaf7-11ef-9c4f-4d0d750f5ed1">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon-mail.png" alt=""
              class="wp-image-524" />
          </figure>
          <!-- /wp:image -->

          <!-- wp:paragraph {"className":"gutenify-section-60af9b20-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontFamily":"outfit"} -->
          <p class="gutenify-section-60af9b20-aaf7-11ef-9c4f-4d0d750f5ed1 has-white-color has-text-color has-link-color has-outfit-font-family"
            style="font-size:14px;font-style:normal;font-weight:500"> <a
              href="#"><?php echo esc_html__('New South Wales, Australia', 'gutenify-copilot'); ?></a></p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"gutenify-section-60b08580-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"blockGap":"10px","padding":{"right":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
        <div class="wp-block-group gutenify-section-60b08580-aaf7-11ef-9c4f-4d0d750f5ed1"
          style="padding-right:var(--wp--preset--spacing--20)">
          <!-- wp:image {"id":524,"sizeSlug":"full","linkDestination":"none","className":"vertical-aligmiddle gutenify-section-60afe940-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"color":{"duotone":["#fff","#ffffff"]}}} -->
          <figure
            class="wp-block-image size-full is-resized vertical-aligmiddle gutenify-section-60afe940-aaf7-11ef-9c4f-4d0d750f5ed1">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/icon-location.png" alt=""
              class="wp-image-524" />
          </figure>
          <!-- /wp:image -->

          <!-- wp:paragraph {"className":"gutenify-section-60b05e70-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontFamily":"outfit"} -->
          <p class="gutenify-section-60b05e70-aaf7-11ef-9c4f-4d0d750f5ed1 has-white-color has-text-color has-link-color has-outfit-font-family"
            style="font-size:14px;font-style:normal;font-weight:500">
            <?php echo esc_html__('Have You Any Quires ?', 'gutenify-copilot'); ?>
          </p>
          <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"mobile-aligncenter gutenify-section-60b16fe0-aaf7-11ef-9c4f-4d0d750f5ed1","layout":{"type":"flex","flexWrap":"nowrap"}} -->
      <div class="wp-block-group mobile-aligncenter gutenify-section-60b16fe0-aaf7-11ef-9c4f-4d0d750f5ed1">
        <!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","size":"has-small-icon-size","className":"is-style-logos-only gutenify-section-60b148d0-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"margin":{"top":"0px","bottom":"0px","left":"var:preset|spacing|10","right":"var:preset|spacing|10"},"blockGap":{"top":"var:preset|spacing|10","left":"var:preset|spacing|10"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
        <ul
          class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only gutenify-section-60b148d0-aaf7-11ef-9c4f-4d0d750f5ed1"
          style="margin-top:0px;margin-right:var(--wp--preset--spacing--10);margin-bottom:0px;margin-left:var(--wp--preset--spacing--10)">
          <!-- wp:social-link {"url":"#","service":"facebook"} /-->

          <!-- wp:social-link {"url":"#","service":"instagram"} /-->

          <!-- wp:social-link {"url":"#","service":"x"} /-->
        </ul>
        <!-- /wp:social-links -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"bottom":{"color":"#fafafc21","width":"1px"},"top":[],"right":[],"left":[]}},"layout":{"type":"constrained","contentSize":"1400px"}} -->
  <div class="wp-block-group alignfull"
    style="border-bottom-color:#fafafc21;border-bottom-width:1px;padding-top:0;padding-right:var(--wp--preset--spacing--30);padding-bottom:0;padding-left:var(--wp--preset--spacing--30)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"bottom":"20px","top":"20px","right":"0px","left":"0px"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group alignwide"
      style="margin-top:0;margin-bottom:0;padding-top:20px;padding-right:0px;padding-bottom:20px;padding-left:0px">
      <!-- wp:group {"style":{"spacing":{"blockGap":"0","padding":{"right":"0","left":"0"}},"layout":{"columnSpan":1,"rowSpan":1}},"layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"}} -->
      <div class="wp-block-group" style="padding-right:0;padding-left:0">
        <!-- wp:group {"className":"gutenify-section-60b1e510-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}},"border":{"radius":"0px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group gutenify-section-60b1e510-aaf7-11ef-9c4f-4d0d750f5ed1"
          style="border-radius:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px">
          <!-- wp:site-logo {"width":44,"shouldSyncIcon":true,"className":"is-style-default","style":{"color":{"duotone":["#000","#ffffff"]}}} /-->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"gutenify-section-60b23330-aaf7-11ef-9c4f-4d0d750f5ed1","style":{"spacing":{"blockGap":"0"}},"fontSize":"tiny","layout":{"type":"constrained"}} -->
        <div class="wp-block-group gutenify-section-60b23330-aaf7-11ef-9c4f-4d0d750f5ed1 has-tiny-font-size">
          <!-- wp:site-title {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"1.59rem","letterSpacing":"0px","textTransform":"uppercase"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground","fontFamily":"cormorant-garamond"} /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"right":"0","left":"0"}}},"layout":{"type":"default"}} -->
      <div class="wp-block-group alignwide" style="padding-right:0;padding-left:0">
        <!-- wp:navigation {"textColor":"foreground","style":{"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"700"}},"fontSize":"normal"} /-->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"className":"mobile-hide","layout":{"type":"constrained"}} -->
      <div class="wp-block-group mobile-hide"><!-- wp:buttons -->
        <div class="wp-block-buttons"><!-- wp:button -->
          <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"
              href="#"><?php echo esc_html__('Get Started', 'gutenify-copilot'); ?>
            </a></div>
          <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->