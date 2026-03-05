<?php
/**
 * Title: Hero Content
 * Slug: gutenify-copilot/hero-content
 * Categories: gutenify-copilot
 */
?>
<!-- wp:group {"metadata":{"name":"About Company"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"
  style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--30)">
  <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"10px","padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
  <div class="wp-block-group alignwide" style="padding-bottom:var(--wp--preset--spacing--30)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group">
      <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
      <div class="wp-block-group">
        <!-- wp:separator {"className":"is-style-default","style":{"layout":{"selfStretch":"fixed","flexSize":"40px"}},"backgroundColor":"background-secondary"} -->
        <hr
          class="wp-block-separator has-text-color has-background-secondary-color has-alpha-channel-opacity has-background-secondary-background-color has-background is-style-default" />
        <!-- /wp:separator -->

        <!-- wp:paragraph {"align":"left","style":{"typography":{"textTransform":"capitalize"}},"fontSize":"regular"} -->
        <p class="has-text-align-left has-regular-font-size" style="text-transform:capitalize">
          <?php echo esc_html__('quality service since 1990', 'gutenify-copilot'); ?></p>
        <!-- /wp:paragraph -->
      </div>
      <!-- /wp:group -->

      <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
      <div class="wp-block-group">
        <!-- wp:heading {"textAlign":"center","style":{"typography":{"textTransform":"capitalize"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground","fontSize":"large"} -->
        <h2
          class="wp-block-heading has-text-align-center has-foreground-color has-text-color has-link-color has-large-font-size"
          style="text-transform:capitalize"><?php echo esc_html__('About our company', 'gutenify-copilot'); ?></h2>
        <!-- /wp:heading -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
  <div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%"} -->
    <div class="wp-block-column" style="flex-basis:50%">
      <!-- wp:cover {"url":"<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero-2.jpg","id":654,"dimRatio":20,"overlayColor":"foreground","isUserOverlayColor":true,"contentPosition":"bottom left","sizeSlug":"full","className":"image-zoom-hover","style":{"dimensions":{"aspectRatio":"3/4"},"border":{"radius":{"topLeft":"10px","topRight":"10px","bottomLeft":"10px","bottomRight":"10px"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-cover has-custom-content-position is-position-bottom-left image-zoom-hover"
        style="border-top-left-radius:10px;border-top-right-radius:10px;border-bottom-left-radius:10px;border-bottom-right-radius:10px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
        <img class="wp-block-cover__image-background wp-image-654 size-full" alt=""
          src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero-2.jpg"
          data-object-fit="cover" /><span aria-hidden="true"
          class="wp-block-cover__background has-foreground-background-color has-background-dim-20 has-background-dim"></span>
        <div class="wp-block-cover__inner-container">
          <!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"large"} -->
          <p class="has-text-align-center has-large-font-size"></p>
          <!-- /wp:paragraph -->

          <!-- wp:buttons {"style":{"spacing":{"blockGap":"10px","margin":{"top":"20px","bottom":"20px"}}},"layout":{"type":"flex","justifyContent":"left"}} -->
          <div class="wp-block-buttons" style="margin-top:20px;margin-bottom:20px">
            <!-- wp:button {"backgroundColor":"background","textColor":"foreground","className":"is-style-fill","style":{"border":{"width":"0px","style":"none"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}}} -->
            <div class="wp-block-button is-style-fill"><a
                class="wp-block-button__link has-foreground-color has-background-background-color has-text-color has-background has-link-color wp-element-button"
                href="#"
                style="border-style:none;border-width:0px"><?php echo esc_html__('About Us', 'gutenify-copilot'); ?></a>
            </div>
            <!-- /wp:button -->
          </div>
          <!-- /wp:buttons -->
        </div>
      </div>
      <!-- /wp:cover -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"center","width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
      <!-- wp:heading {"level":3,"style":{"spacing":{"padding":{"right":"0","bottom":"var:preset|spacing|30"},"margin":{"bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|border-box","width":"1px"},"top":[],"right":[],"left":[]}}} -->
      <h3 class="wp-block-heading"
        style="border-bottom-color:var(--wp--preset--color--border-box);border-bottom-width:1px;margin-bottom:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--30)">
        <?php echo esc_html__('Unlock the potential of your business with data-driven strategies. We help you streamline operations, improve profitability, & position your company.', 'gutenify-copilot'); ?>
      </h3>
      <!-- /wp:heading -->

      <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0","padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group alignwide" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
        <!-- wp:group {"className":"","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"top":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"},"right":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"},"bottom":{"color":"var:preset|color|border-box","width":"1px"},"left":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"}},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","right":"0","left":"0"},"blockGap":"0px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group"
          style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;border-top-style:none;border-top-width:0px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--border-box);border-bottom-width:1px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--20);padding-right:0;padding-bottom:var(--wp--preset--spacing--20);padding-left:0">
          <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"0"}}}} -->
          <div class="wp-block-columns"><!-- wp:column {"width":"50px"} -->
            <div class="wp-block-column" style="flex-basis:50px">
              <!-- wp:group {"className":"","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"},"border":{"width":"0px","style":"none","radius":"10px"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
              <div class="wp-block-group"
                style="border-style:none;border-width:0px;border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                <!-- wp:heading {"textAlign":"left","style":{"elements":{"link":{"color":{"text":"var:preset|color|body-text"}}},"typography":{"lineHeight":"2","fontSize":"20px"}},"textColor":"body-text"} -->
                <h2 class="wp-block-heading has-text-align-left has-body-text-color has-text-color has-link-color"
                  style="font-size:20px;line-height:2"><?php echo esc_html__('01.', 'gutenify-copilot'); ?></h2>
                <!-- /wp:heading -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"66.66%"} -->
            <div class="wp-block-column" style="flex-basis:66.66%">
              <!-- wp:group {"className":"","style":{"spacing":{"blockGap":"10px"}}} -->
              <div class="wp-block-group">
                <!-- wp:heading {"textAlign":"left","level":3,"className":"","style":{"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground"} -->
                <h3 class="wp-block-heading has-text-align-left has-foreground-color has-text-color has-link-color"
                  style="font-style:normal;font-weight:600;text-transform:capitalize"><a
                    href="#"><?php echo esc_html__('Proven Expertise', 'gutenify-copilot'); ?></a></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"left","className":"","textColor":"body-text"} -->
                <p class="has-text-align-left has-body-text-color has-text-color">
                  <?php echo esc_html__('Decades of experience in financial planning, investments, and roi dope business strategy.', 'gutenify-copilot'); ?>
                </p>
                <!-- /wp:paragraph -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
          </div>
          <!-- /wp:columns -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"top":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"},"right":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"},"bottom":{"color":"var:preset|color|border-box","width":"1px"},"left":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"}},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","right":"0","left":"0"},"blockGap":"0px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group"
          style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;border-top-style:none;border-top-width:0px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--border-box);border-bottom-width:1px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--20);padding-right:0;padding-bottom:var(--wp--preset--spacing--20);padding-left:0">
          <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"0"}}}} -->
          <div class="wp-block-columns"><!-- wp:column {"width":"50px"} -->
            <div class="wp-block-column" style="flex-basis:50px">
              <!-- wp:group {"className":"","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"},"border":{"width":"0px","style":"none","radius":"10px"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
              <div class="wp-block-group"
                style="border-style:none;border-width:0px;border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                <!-- wp:heading {"textAlign":"left","style":{"elements":{"link":{"color":{"text":"var:preset|color|body-text"}}},"typography":{"lineHeight":"2","fontSize":"20px"}},"textColor":"body-text"} -->
                <h2 class="wp-block-heading has-text-align-left has-body-text-color has-text-color has-link-color"
                  style="font-size:20px;line-height:2"><?php echo esc_html__('02.', 'gutenify-copilot'); ?></h2>
                <!-- /wp:heading -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"66.66%"} -->
            <div class="wp-block-column" style="flex-basis:66.66%">
              <!-- wp:group {"className":"","style":{"spacing":{"blockGap":"10px"}}} -->
              <div class="wp-block-group">
                <!-- wp:heading {"textAlign":"left","level":3,"className":"","style":{"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground"} -->
                <h3 class="wp-block-heading has-text-align-left has-foreground-color has-text-color has-link-color"
                  style="font-style:normal;font-weight:600;text-transform:capitalize"><a
                    href="#"><?php echo esc_html__('Technology-Driven', 'gutenify-copilot'); ?></a></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"left","className":"","textColor":"body-text"} -->
                <p class="has-text-align-left has-body-text-color has-text-color">
                  <?php echo esc_html__('Decades of experience in financial planning, investments, and roi dope business strategy.', 'gutenify-copilot'); ?>
                </p>
                <!-- /wp:paragraph -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
          </div>
          <!-- /wp:columns -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"style":"none","width":"0px"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","right":"0","left":"0"},"blockGap":"0px"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group"
          style="border-style:none;border-width:0px;border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;padding-top:var(--wp--preset--spacing--20);padding-right:0;padding-bottom:var(--wp--preset--spacing--20);padding-left:0">
          <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"0"}}}} -->
          <div class="wp-block-columns"><!-- wp:column {"width":"50px"} -->
            <div class="wp-block-column" style="flex-basis:50px">
              <!-- wp:group {"className":"","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"},"border":{"width":"0px","style":"none","radius":"10px"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
              <div class="wp-block-group"
                style="border-style:none;border-width:0px;border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                <!-- wp:heading {"textAlign":"left","style":{"elements":{"link":{"color":{"text":"var:preset|color|body-text"}}},"typography":{"lineHeight":"2","fontSize":"20px"}},"textColor":"body-text"} -->
                <h2 class="wp-block-heading has-text-align-left has-body-text-color has-text-color has-link-color"
                  style="font-size:20px;line-height:2"><?php echo esc_html__('03.', 'gutenify-copilot'); ?></h2>
                <!-- /wp:heading -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"66.66%"} -->
            <div class="wp-block-column" style="flex-basis:66.66%">
              <!-- wp:group {"className":"","style":{"spacing":{"blockGap":"10px"}}} -->
              <div class="wp-block-group">
                <!-- wp:heading {"textAlign":"left","level":3,"className":"","style":{"typography":{"textTransform":"capitalize","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"},":hover":{"color":{"text":"var:preset|color|primary"}}}}},"textColor":"foreground"} -->
                <h3 class="wp-block-heading has-text-align-left has-foreground-color has-text-color has-link-color"
                  style="font-style:normal;font-weight:600;text-transform:capitalize"><a
                    href="#"><?php echo esc_html__('Financelored Solutions', 'gutenify-copilot'); ?></a></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"left","className":"","textColor":"body-text"} -->
                <p class="has-text-align-left has-body-text-color has-text-color">
                  <?php echo esc_html__('Decades of experience in financial planning, investments, and roi dope business strategy.', 'gutenify-copilot'); ?>
                </p>
                <!-- /wp:paragraph -->
              </div>
              <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
          </div>
          <!-- /wp:columns -->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->