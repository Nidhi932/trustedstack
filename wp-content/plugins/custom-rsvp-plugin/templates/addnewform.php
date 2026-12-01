<div class="wrap signup-plugin">
   <h1 class="wp-heading-inline">Add New Signup Form</h1>
   
   <a href="<?php echo admin_url("admin.php?page=rsvp_plugin_new") ?>" class="page-title-action">Add New</a>
<!--    <div class="nav-tabs">
      <input class="tab-inputs" id="tab1" type="radio" name="nav-tabs" checked>
      <label class="labels" for="tab1"> Form </label>
      <input class="tab-inputs" id="tab2" type="radio" name="nav-tabs">
      <label class="labels" for="tab2"> Additional Settings </label>
      <div class="content">
         <div id="content1" class="active">    -->
             <form method="post" action="options.php">
               <?php 
                  settings_fields( 'rsvp_plugin_post_settings' );
                  do_settings_sections( 'rsvp_post' );
                  if(isset($_POST["edit_post"])){
                     $ID = $_POST["edit_post"];
                     wp_nonce_field('post_nonce', 'post_nonce_field');
                     echo "<input type='hidden' value='".$ID."' name='update_post'>";
                     submit_button(__( 'Update Form', 'textdomain' ), 'primary', false);
                  }else{
                     submit_button(__( 'Add Form', 'textdomain' ), 'primary', 'add_post', false);
                  }
               ?>
            </form>
<!--          </div>
         <div id="content2">
            <form method="post" action="options.php">
               <?php 
                  settings_fields( 'rsvp_plugin_post_settings' );
                  do_settings_sections( 'rsvp_error_msges' );
                  if(isset($_POST["edit_post"])){
                     $ID = $_POST["edit_post"];
                     wp_nonce_field('post_nonce', 'post_nonce_field');
                     echo "<input type='hidden' value='".$ID."' name='update_post'>";
                     submit_button(__( 'Update Messages', 'textdomain' ), 'primary', false);
                  }else{
                     echo "<input type='hidden' value='".$ID."' name='update_post'>";
                     submit_button(__( 'Update Messages', 'textdomain' ), 'primary', 'add_error_msg', false);
                  }
               ?>
            </form>
         </div>
      </div>
   </div> -->
</div>