<?php

/**
 * @package RSVP
*/

namespace IncRsvp\Base;

use IncRsvp\Api\SettingsApi;
use IncRsvp\Base\BaseController;
use IncRsvp\Api\Callbacks\PostCallbacks;
use IncRsvp\Api\Callbacks\AdminCallbacks;

class ShortcodeController extends BaseController
{
	function register()
	{
		$this->shortCode();
	}

	public function shortCode()
	{
        add_shortcode('signupform', array($this, 'initialiseSignUpForm'));
        add_shortcode( 'text' , array($this, 'input_text_shortcode' ));
        add_shortcode( 'email' , array($this, 'input_email_shortcode' ));
        add_shortcode( 'number' , array($this, 'input_number_shortcode' ));
        add_shortcode( 'url' , array($this, 'input_url_shortcode' ));
        add_shortcode( 'phone' , array($this, 'input_phone_shortcode' ));
        add_shortcode( 'file' , array($this, 'input_file_shortcode' ));
        add_shortcode( 'textarea' , array($this, 'input_textarea_shortcode' ));
        add_shortcode( 'checkbox' , array($this, 'input_checkbox_shortcode' ));
        add_shortcode( 'dropdown' , array($this, 'input_dropdown_shortcode' ));
        add_shortcode( 'radio' , array($this, 'input_radio_shortcode' ));
        add_shortcode( 'hidden' , array($this, 'input_hidden_shortcode' ));
        add_shortcode( 'submit' , array($this, 'input_submit_shortcode', ));
	}
	public function input_textarea_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'textarea',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'value'			=> '',
	        ), $attr );

	    $minlength 	 = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength 	 = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $value = ($args['value'] == "") ? '' : $args['value'];

	    $output = '<div class="form-input-wrap">
	    				<textarea 
					 		name="rsvp['.str_replace(' ','',$args['name']).']" 
					 		class="'.$args['class'].'" 
					 		data-rule-required="'.$args['required'].'"
	    					'.$id.' 
	    					'.$placeholder.'    
					 		'.$minlength.'
					 		'.$maxlength.'
					 	>'.$value.'</textarea>
		 		   </div>';

	    return $output;
	}

	public function input_text_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'text',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'value'			=> '',
	        ), $attr );
	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $minlength = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';

	    $output = '<div class="form-input-wrap"><input 
				 		type="text" 
    					'.$id.' 
    					'.$placeholder.' 
				 		'.$minlength.'
				 		'.$maxlength.'
				 		'.$value.'
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="__csrvp_textfield '.$args['class'].'" 
				 		data-rule-required="'.$args['required'].'"
		 		   /></div>';

	    return $output;
	}

	public function input_dropdown_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'text',
	            'required'		=> '',
	            'options'		=> '',
	            'placeholder' 	=> '',
	            'value'			=> '',
	        ), $attr );

	    $id 		 			= ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $options	 			= explode(",",$args['options']);
	    $options_menu  			= '';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';
		foreach ($options as $key => $value) {
 			$options_menu = $options_menu.'<div class="dropdown-item">'.$value.'</div>';
 		}
	    $output = '<div class="dropdown select-dropdown">
	    			<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false" data-display="static">
						<div class="form-input-wrap">
							<input 
							    readonly="readonly"
						 		type="dropdown" 
		    					'.$id.' 
		    					'.$placeholder.' 
		    					'.$value.' 
						 		name="rsvp['.str_replace(' ','',$args['name']).']" 
						 		class="__csrvp_dropdown '.$args['class'].'" 
						 		data-rule-required="'.$args['required'].'"
				 		   />
				 		</div>
				 		<div class="dropdown-menu dropdown-content">
				 		'.$options_menu.'							
						</div>
					</a>
				</div>';

	    return $output;
	}

	public function input_radio_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'text',
	            'required'		=> '',
	            'options'		=> '',
	        ), $attr );

	    $id 		 			= ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $options	 			= explode(",",$args['options']);
	    $options_menu  			= '';

		foreach ($options as $key => $value) {
 			$options_menu = $options_menu.'<input type="radio" class="__csrvp_radio '.$args['class'].'" data-rule-required="'.$args['required'].'" name="rsvp['.str_replace(' ','',$args['name']).']" value="'.$value.'"><label>'.$value.'</label><br>';
 		}
	    $output = '<div class="form-input-wrap radio-warp">
				 		   '.$options_menu.'
				   </div>';

	    return $output;
	}

	public function input_checkbox_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'name',
	            'required'		=> '',
	            'value'			=> '',
	            'label'			=> ''
	        ), $attr );

	    $id 	   = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';

	    $output = '<div class="form-input-wrap"><input 
				 		type="checkbox"  
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="__csrvp_checkboxfield '.$args['class'].'" 
				 		'.$id.'
				 		data-rule-required="'.$args['required'].'"
				 		value="checked"
		 		   /><label for='.$args['id'].'>'.$args['label'].'</label></div>';

	    return $output;
	}

	public function input_email_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'email',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'value'			=> '',

	        ), $attr );

	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $minlength = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';
	    $output = '<div class="form-input-wrap"><input 
				 		type="email" 
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="__csrvp_emailfield '.$args['class'].'" 
    					'.$id.' 
    					'.$placeholder.' 
				 		'.$minlength.'
				 		'.$maxlength.'
				 		'.$value.'
				 		data-rule-required="'.$args['required'].'"
		 		   /></div>';

	    return $output;
	}

	public function input_url_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'website',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'value'			=> '',

	        ), $attr );

	    $minlength = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $value = ($args['value'] == "") ? '' :'value="'.$args['value'].'"';

	    $output = '<div class="form-input-wrap"><input 
						pattern="[^\s]+"
				 		type="url" 
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="__csrvp_urlfield '.$args['class'].'" 
    					'.$id.' 
    					'.$placeholder.' 
    					'.$value.' 
				 		'.$minlength.'
				 		'.$maxlength.'
				 		data-rule-required="'.$args['required'].'"
		 		  	/></div>';

	    return $output;
	}

	public function input_phone_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'phone',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'placeholder' 	=> '',
	            'value'			=> '',
	        ), $attr );

	    $minlength = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
	    $value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';
	    $output = '<div class="form-input-wrap"><input 
				 		type 				="tel" 
				 		name 				="rsvp['.$args['name'].']" 
				 		class 				="__csrvp_phonefield '.$args['class'].'" 
    					'.$id.' 
    					'.$placeholder.' 
				 		'.$minlength.'
				 		'.$maxlength.'
				 		'.$value.'
				 		data-rule-required	="'.$args['required'].'"
				 		data-rule-phone		="true"
		 		   /></div>';

	    return $output;
	}

	public function input_number_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'number',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'maxlength'		=> '',
	            'minlength'		=> '',
	            'value'			=> '',
	        ), $attr );

	    $minlength = ($args['minlength'] == "") ? '' :'data-rule-minlength="'.$args['minlength'].'"';
	    $maxlength = ($args['maxlength'] == "") ? '' :'data-rule-maxlength="'.$args['maxlength'].'"';
	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';
		$value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';

	    $output = '<div class="form-input-wrap"><input 
				 		type 				="number" 
				 		name 				="rsvp['.$args['name'].']" 
				 		class 				="'.$args['class'].'" 
    					'.$id.' 
    					'.$placeholder.' 
				 		'.$minlength.'
				 		'.$maxlength.'
				 		'.$value.'
				 		data-rule-required	="'.$args['required'].'"
		 		   /></div>';

	    return $output;
	}

	public function input_file_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'file',
	            'placeholder' 	=> '',
	            'required'		=> '',
	            'filesize'		=> '',
	            'filetype'		=> '',

	        ), $attr );

	    $id 		 = ($args['id'] == "") ? '' : 'id="'.str_replace(' ','',$args['id']).'"';
	    $placeholder = ($args['placeholder'] == "") ? '' :'placeholder="'.$args['placeholder'].'"';

	    $output = '<div class="form-input-wrap"><input 
				 		type="file" 
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="__csrvp_filefield '.$args['class'].'" 
				 		data-rule-filesize="'.$args['filesize'].'"
				 		data-rule-extension="'.$args['filetype'].'"
				 		data-rule-required="'.$args['required'].'"
    					'.$id.' 
    					'.$placeholder.' 
		 		   /></div>';

	    return $output;
	}

	public function input_hidden_shortcode( $attr )
	{
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'hidden-field',
	            'value' 		=> '',

	        ), $attr );

	    $id 	= ($args['id'] == "") ? '' :'id="'.$args['id'].'"';
	    $value = ($args['value'] == "") ? '' : 'value="'.$args['value'].'"';
	    $output = '<div class="form-input-wrap"><input 
				 		type="hidden" 
				 		name="rsvp['.str_replace(' ','',$args['name']).']" 
				 		class="'.$args['class'].'" 
				 		required="false"
				 		'.$id.'
				 		'.$value.'  
		 		   /></div>';

	    return $output;
	}

	public function input_submit_shortcode( $attr )
	{
		$options 	= get_option('rsvp_plugin_post') ?: [];
		$site_key 	= $options['Site-Details']['site_key'];
	    $args = shortcode_atts( array(
	            'class' 		=> '',
	            'id' 			=> '',
	            'name' 			=> 'rsvp_submit',
	            'value' 		=> 'submit',
				'disabled'		=> 'false',
                'img'           => '',
	        ), $attr );
	    $id 		= ($args['id'] == "") ? '' :'id="'.$args['id'].'"';
		$disabled = ($args['disabled'] === 'false') ? '' : 'disabled';

	    if($this->captchaValue == "checked"){
			$output = '<div class="form-input-wrap">
                        <button type="submit" name="'.$args['name'].'" class="'.$args['class'].'" '.$id.' '.$disabled.'> '.$args['value'] . $args['img'].'</button>                        
                      </div>';
	    }else{
            $output = '<div class="form-input-wrap"><input 
					 		type="submit" 
					 		name="'.$args['name'].'" 
					 		class="'.$args['class'].'" 
					 		value="'.$args['value'].'" 
					 		'.$id.' 
							'.$disabled.'
			 		   /></div>';
	    }
	    return $output;
	}

	private function enqueue_assets(){
		wp_enqueue_style('rsvp-css');
	    if ( ! wp_script_is( 'jquery', 'enqueued' )) {
	        wp_enqueue_script( 'jquery' );
	    }
		wp_enqueue_script('jquery-validator');
		wp_enqueue_script('validator-additional');
		wp_enqueue_script('form-scripts');

	}

	public function initialiseSignUpForm($atts, $content = null)
    {
    	$this->enqueue_assets();
		$options = get_option('rsvp_plugin_post') ?: [];
    	$this->captchaValue = $options[$atts['id']]['enable_captcha'];
    	extract(shortcode_atts(array(), $atts));
		if (!empty($options)) {

			$content_post	= $options[$atts['id']]['content'];
			$posts = apply_filters('the_content', $content_post);

			if(isset($_GET['force_secondary_captcha'])) {
				$posts .= '<input type="hidden" name="force_secondary_captcha" value="1"/>';
			}

	        $return='
	        <form id="rsvp-form" class="rsvp-form" name="rsvp-form" action="" method="post" data-url="'.admin_url("admin-ajax.php").'" enctype="multipart/form-data">'
	        			.$posts.
	    			'<input type="hidden" name="post_id" id="1" value="'.$atts["id"].'"/>
	    			<input type="hidden" name="action" id="'.$atts["id"].'" value="rsvp_submit"/>
	    			<p class="server_resp"></p>
			</form>';

       	return $return;

		}
    }
}
