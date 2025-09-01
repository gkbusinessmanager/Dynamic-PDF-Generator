<?php
/**
* Plugin Name: Dynamic PDF Catalog
* Description: To create PDF Catalog Dynamically. With dynamic header and footer sizes.
* Version: 1.0
* Author: TotalWebPartners
**/

function dpc_enqueue_script()
{
	wp_enqueue_media();
    wp_enqueue_script( 'dpc_script', plugin_dir_url( __FILE__ ) . 'js/custom_script.js', array('jquery'), time(), false );
	wp_enqueue_style( 'dpc_styles', plugin_dir_url( __FILE__ ) . 'css/styles.css?v='.time());
}
add_action('admin_enqueue_scripts', 'dpc_enqueue_script');


/** Step 1. */
function DPC_menu() {
	// add_options_page( 'My Plugin Options', 'My Plugin', 'manage_options', 'my-unique-identifier', 'my_plugin_options' );
	add_menu_page( 'Dynamic PDF Catalog Options', 'Dynamic PDF Catalog', 'manage_options', 'dpc_options', 'dpc_options_function' ); 
 // add_options_page('Example plugin page', 'Example Plugin Menu', 'manage_options', 'dbi-example-plugin', 'dbi_render_plugin_settings_page' );

}

/** Step 2 (from text above). */
add_action( 'admin_menu', 'DPC_menu' );


/** Step 3. */
// dpc_options			 =>	dbi-example-plugin
// dpc_options_function =>	dbi_render_plugin_settings_page
function dpc_options_function() {
	if ( !current_user_can( 'manage_options' ) )  {
		wp_die( __( 'You do not have sufficient permissions to access this page.' ) );
	}
    ?>
    <form action="options.php" method="post">
        <?php 
        settings_fields( 'dpc_options' );
        do_settings_sections( 'dpc' ); ?>
        <input name="submit" class="button button-primary" type="submit" value="<?php esc_attr_e( 'Save' ); ?>" />
    </form>
	<?php
}


function dbi_register_settings() {

	// save options
    register_setting( 'dpc_options', 'dpc_options', 'dpc_options_validate' );
	
    // page heading
	add_settings_section( 'api_settings', 'Dynamic PDF Catalog Settings', 'dpc_section_text', 'dpc' );

    // form fields
	add_settings_field( 'dpc_setting_product_cat_page', 'Show PDF Button on Product Category Pages', 'dpc_setting_product_cat_page', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_single_product', 'Show PDF Button on Product Detail Page', 'dpc_setting_single_product', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_thumbnails_in_index', 'Show category thumbnails in Index', 'dpc_setting_thumbnails_in_index', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_catalog_main_cover_id', 'Select Catalog Main Cover', 'dpc_setting_catalog_main_cover_id', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_catalog_header_size', 'Select Catalog Header Size', 'dpc_setting_catalog_header_size', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_catalog_header_image_id', 'Select Catalog Header Image', 'dpc_setting_catalog_header_image_id', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_catalog_footer_size', 'Select Catalog Footer Size', 'dpc_setting_catalog_footer_size', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_catalog_footer_image_id', 'Select Catalog Footer Image', 'dpc_setting_catalog_footer_image_id', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_enable_images_for_table_of_contents', 'Enable Images for Table of Contents', 'dpc_setting_enable_images_for_table_of_contents', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_table_of_contents_column_amount', 'Full Catalog Table of Contents Column Amount', 'dpc_setting_table_of_contents_column_amount', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_ordring_info_and_terms_position', 'Position of Ordering Info and Terms', 'dpc_setting_ordring_info_and_terms_position', 'dpc', 'api_settings' );
	add_settings_field( 'dpc_setting_terms_text', 'Terms', 'dpc_setting_terms_text', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_last_page_of_table_of_contents', 'Last page of Table of Contents', 'dpc_setting_last_page_of_table_of_contents', 'dpc', 'api_settings' );
	
	add_settings_field( 'dpc_setting_industries_list', 'List of Industies', 'dpc_setting_industries_list', 'dpc', 'api_settings' );
}
add_action( 'admin_init', 'dbi_register_settings' );


function dpc_options_validate( $input ) {

	if(isset($input["show_on_single_product"]) && ($input["show_on_single_product"] != ""))
	{
		$newinput['show_on_single_product'] = trim($input["show_on_single_product"]);
	}
	else{
		$newinput['show_on_single_product'] = 0;
	}

	if(isset($input["show_on_product_category"]) && ($input["show_on_product_category"] != ""))
	{
		$newinput['show_on_product_category'] = trim($input["show_on_product_category"]);
	}
	else{
		$newinput['show_on_product_category'] = 0;
	}

	if(isset($input["dpc_setting_thumbnails_in_index"]) && ($input["dpc_setting_thumbnails_in_index"] != ""))
	{
		$newinput['dpc_setting_thumbnails_in_index'] = trim($input["dpc_setting_thumbnails_in_index"]);
	}
	else{
		$newinput['dpc_setting_thumbnails_in_index'] = 0;
	}

	if(isset($input["terms_text"]) && ($input["terms_text"] != ""))
	{
		$newinput['terms_text'] = ($input["terms_text"]);
	}
	else{
		$newinput['terms_text'] = "";
	}

	if(isset($input["last_page_of_table_of_contents"]) && ($input["last_page_of_table_of_contents"] != ""))
	{
		$newinput['last_page_of_table_of_contents'] = ($input["last_page_of_table_of_contents"]);
	}
	else{
		$newinput['last_page_of_table_of_contents'] = "";
	}

	if(isset($input["dpc_industries_list"]) && ($input["dpc_industries_list"] != ""))
	{
		$newinput['dpc_industries_list'] = ($input["dpc_industries_list"]);
	}
	else{
		$newinput['dpc_industries_list'] = "";
	}

	if(isset($input["dpc_setting_catalog_main_cover_id"]) && ($input["dpc_setting_catalog_main_cover_id"] != ""))
	{
		$newinput['dpc_setting_catalog_main_cover_id'] = trim($input["dpc_setting_catalog_main_cover_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_main_cover_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_header_size"]) && ($input["dpc_setting_catalog_header_size"] != ""))
	{
		$newinput['dpc_setting_catalog_header_size'] = trim($input["dpc_setting_catalog_header_size"]);
	}
	else{
		$newinput['dpc_setting_catalog_header_size'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_tall_header_image_id"]) && ($input["dpc_setting_catalog_tall_header_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_tall_header_image_id'] = trim($input["dpc_setting_catalog_tall_header_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_tall_header_image_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_header_image_id"]) && ($input["dpc_setting_catalog_header_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_header_image_id'] = trim($input["dpc_setting_catalog_header_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_header_image_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_short_header_image_id"]) && ($input["dpc_setting_catalog_short_header_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_short_header_image_id'] = trim($input["dpc_setting_catalog_short_header_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_short_header_image_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_footer_size"]) && ($input["dpc_setting_catalog_footer_size"] != ""))
	{
		$newinput['dpc_setting_catalog_footer_size'] = trim($input["dpc_setting_catalog_footer_size"]);
	}
	else{
		$newinput['dpc_setting_catalog_footer_size'] = "";
	}
	
	if(isset($input["dpc_setting_enable_images_for_table_of_contents"]) && ($input["dpc_setting_enable_images_for_table_of_contents"] != ""))
	{
		$newinput['dpc_setting_enable_images_for_table_of_contents'] = trim($input["dpc_setting_enable_images_for_table_of_contents"]);
	}
	else{
		$newinput['dpc_setting_enable_images_for_table_of_contents'] = "";
	}
	
	if(isset($input["dpc_setting_table_of_contents_column_amount"]) && ($input["dpc_setting_table_of_contents_column_amount"] != ""))
	{
		$newinput['dpc_setting_table_of_contents_column_amount'] = trim($input["dpc_setting_table_of_contents_column_amount"]);
	}
	else{
		$newinput['dpc_setting_table_of_contents_column_amount'] = "";
	}
	
	
	if(isset($input["dpc_setting_ordring_info_and_terms_position"]) && ($input["dpc_setting_ordring_info_and_terms_position"] != ""))
	{
		$newinput['dpc_setting_ordring_info_and_terms_position'] = trim($input["dpc_setting_ordring_info_and_terms_position"]);
	}
	else{
		$newinput['dpc_setting_ordring_info_and_terms_position'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_tall_footer_image_id"]) && ($input["dpc_setting_catalog_tall_footer_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_tall_footer_image_id'] = trim($input["dpc_setting_catalog_tall_footer_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_tall_footer_image_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_footer_image_id"]) && ($input["dpc_setting_catalog_footer_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_footer_image_id'] = trim($input["dpc_setting_catalog_footer_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_footer_image_id'] = "";
	}
	
	if(isset($input["dpc_setting_catalog_short_footer_image_id"]) && ($input["dpc_setting_catalog_short_footer_image_id"] != ""))
	{
		$newinput['dpc_setting_catalog_short_footer_image_id'] = trim($input["dpc_setting_catalog_short_footer_image_id"]);
	}
	else{
		$newinput['dpc_setting_catalog_short_footer_image_id'] = "";
	}
	
    return $newinput;
}
function dpc_section_text() {
    echo '<p>Here you can set all the options for using the plugin</p>';
    echo '<p>Shortcode To show PDF download button on any specific product location: [dpc_button_single_product] </p>';
    echo '<p>Shortcode To show PDF download button on any product category location: [dpc_button_product_category] </p>';
}

function dpc_setting_single_product() {
    $options = get_option( 'dpc_options' );
	$checked_status = "";
	if(isset($options["show_on_single_product"]) and ($options['show_on_single_product'] == 1))
	{
		$checked_status = "checked='checked'";
	}
	echo "<input id='dpc_setting_single_product' name='dpc_options[show_on_single_product]' type='checkbox' ".$checked_status." value='1' />";
}

function dpc_setting_product_cat_page() {
    $options = get_option( 'dpc_options' );
	$checked_status = "";
	if(isset($options["show_on_product_category"]) and ($options['show_on_product_category'] == 1))
	{
		$checked_status = "checked='checked'";
	}
	echo "<input id='dpc_setting_product_cat_page' name='dpc_options[show_on_product_category]' type='checkbox' ".$checked_status." value='1' />";
}

function dpc_setting_thumbnails_in_index() {
    $options = get_option( 'dpc_options' );
	$checked_status = "";
	if(isset($options["dpc_setting_thumbnails_in_index"]) and ($options['dpc_setting_thumbnails_in_index'] == 1))
	{
		$checked_status = "checked='checked'";
	}
	echo "<input id='dpc_setting_thumbnails_in_index' name='dpc_options[dpc_setting_thumbnails_in_index]' type='checkbox' ".$checked_status." value='1' />";
}


function dpc_setting_terms_text() {
	$selected_status = "";
    $options = get_option( 'dpc_options' );
	$dpc_terms_text = $options['terms_text'];
	
	$settings = array(
		'textarea_rows' => 15,
		'tabindex' => 1,
		'textarea_name' => "dpc_options[terms_text]"
	);

	echo '<div class="field_help">To push content to new page you can add: {pagebreak}</div>';
	if( $dpc_terms_text != "" ) :
		wp_editor($dpc_terms_text, "dpc_options_terms_text", $settings);
	else :
		wp_editor("","dpc_options_terms_text", $settings);
	endif;
}

function dpc_setting_last_page_of_table_of_contents() {
	$selected_status = "";
    $options = get_option( 'dpc_options' );
	$dpc_last_page_of_table_of_contents = $options['last_page_of_table_of_contents'];
	
	$settings = array(
		'textarea_rows' => 15,
		'tabindex' => 1,
		'textarea_name' => "dpc_options[last_page_of_table_of_contents]"
	);

	echo '<div class="field_help">To push content to new page you can add: {pagebreak}</div>';
	if( $dpc_last_page_of_table_of_contents != "" ) :
		wp_editor($dpc_last_page_of_table_of_contents, "dpc_options_last_page_of_table_of_contents", $settings);
	else :
		wp_editor("","dpc_options_last_page_of_table_of_contents", $settings);
	endif;
}

function dpc_setting_industries_list() {
    $options = get_option( 'dpc_options' );
    $dpc_industries_list = isset( $options['dpc_industries_list'] ) ? $options['dpc_industries_list'] : '';

    echo '<div class="field_help">Insert list of industries, one per line</div>';
    ?>
    <textarea 
        name="dpc_options[dpc_industries_list]" 
        id="dpc_options_industries_list" 
        rows="15" 
        tabindex="1" 
        style="width:100%;"><?php echo esc_textarea( $dpc_industries_list ); ?></textarea>
    <?php
}

function dpc_setting_catalog_header_size() {
    $options = get_option( 'dpc_options' );
	if(isset($options["dpc_setting_catalog_header_size"]) and ($options['dpc_setting_catalog_header_size'] != "")) {
		$selected_header_size = $options["dpc_setting_catalog_header_size"];
	}
	else
	{
		// default size
		$selected_header_size = "medium_header";
	}

	$header_sizes = array("tall_header"=>"Tall Header", "medium_header"=>"Medium Header", "short_header"=>"Short Header");
	
	echo "<select id='header_size' name='dpc_options[dpc_setting_catalog_header_size]'>";
		foreach($header_sizes as $size_val => $size_name)
		{
			$selected = "";
			if($selected_header_size == $size_val)
			{
				$selected = "selected='selected'";
			}
			echo "<option value='".$size_val."' ".$selected.">".$size_name."</option/>";
		}
	echo "</select>";
}

function dpc_setting_catalog_header_image_id() {
    $options = get_option( 'dpc_options' );
	$selected_status = "";
	
	$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];

	$dpc_setting_catalog_tall_header_image_id = $options['dpc_setting_catalog_tall_header_image_id'];
	$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_header_image_id'];
	$dpc_setting_catalog_short_header_image_id = $options['dpc_setting_catalog_short_header_image_id'];

	?>
	<div class="tall_header_image_container header_image_container">
		<?php
		// tall header
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_tall_header_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_tall_header_image_id]" value="<?php echo absint( $dpc_setting_catalog_tall_header_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_tall_header_image_id]" value="">
		<?php }
		?>
	</div>
	<div class="medium_header_image_container header_image_container">
		<?php
		// medium header
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_header_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_header_image_id]" value="<?php echo absint( $dpc_setting_catalog_header_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_header_image_id]" value="">
		<?php }
		?>
	</div>
	<div class="short_header_image_container header_image_container">
		<?php
		// tall header
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_short_header_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_short_header_image_id]" value="<?php echo absint( $dpc_setting_catalog_short_header_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_short_header_image_id]" value="">
		<?php }
		?>
	</div>
	<?php

}

function dpc_setting_enable_images_for_table_of_contents() {
    $options = get_option( 'dpc_options' );
	if(isset($options["dpc_setting_enable_images_for_table_of_contents"]) and ($options['dpc_setting_enable_images_for_table_of_contents'] != "")) {
		$selected_option = $options["dpc_setting_enable_images_for_table_of_contents"];
	}
	else
	{
		// default option
		$selected_option = "yes";
	}

	$dropdown_options = array("yes"=>"Yes", "no"=>"No");
	
	echo "<select id='enable_images_for_table_of_contents' name='dpc_options[dpc_setting_enable_images_for_table_of_contents]'>";
		foreach($dropdown_options as $option_val => $option_name)
		{
			$selected = "";
			if($selected_option == $option_val)
			{
				$selected = "selected='selected'";
			}
			echo "<option value='".$option_val."' ".$selected.">".$option_name."</option/>";
		}
	echo "</select>";
}

function dpc_setting_table_of_contents_column_amount() {
    $options = get_option( 'dpc_options' );

	if(isset($options["dpc_setting_table_of_contents_column_amount"]) and ($options['dpc_setting_table_of_contents_column_amount'] != "")) {
		$selected_option = $options["dpc_setting_table_of_contents_column_amount"];
	}
	else
	{
		// default option
		$selected_option = "three_cols";
	}

	$dropdown_options = array("one_col"=>"1 Column", "two_cols"=>"2 Columns", "three_cols"=>"3 Columns");
	
	echo "<select id='table_of_contents_column_amount' name='dpc_options[dpc_setting_table_of_contents_column_amount]'>";
		foreach($dropdown_options as $option_val => $option_name)
		{
			$selected = "";
			if($selected_option == $option_val)
			{
				$selected = "selected='selected'";
			}
			echo "<option value='".$option_val."' ".$selected.">".$option_name."</option/>";
		}
	echo "</select>";
}

function dpc_setting_ordring_info_and_terms_position() {
    $options = get_option( 'dpc_options' );
	if(isset($options["dpc_setting_ordring_info_and_terms_position"]) and ($options['dpc_setting_ordring_info_and_terms_position'] != "")) {
		$selected_position = $options["dpc_setting_ordring_info_and_terms_position"];
	}
	else
	{
		// default size
		$selected_position = "at_the_end";
	}

	$positions = array("after_index"=>"After the Index", "at_the_end"=>"At the end");
	
	echo "<select id='ordring_info_and_terms_position' name='dpc_options[dpc_setting_ordring_info_and_terms_position]'>";
		foreach($positions as $position_val => $position_name)
		{
			$selected = "";
			if($selected_position == $position_val)
			{
				$selected = "selected='selected'";
			}
			echo "<option value='".$position_val."' ".$selected.">".$position_name."</option/>";
		}
	echo "</select>";
}

function dpc_setting_catalog_footer_size() {
    $options = get_option( 'dpc_options' );
	if(isset($options["dpc_setting_catalog_footer_size"]) and ($options['dpc_setting_catalog_footer_size'] != "")) {
		$selected_footer_size = $options["dpc_setting_catalog_footer_size"];
	}
	else
	{
		// default size
		$selected_footer_size = "medium_footer";
	}

	// $footer_sizes = array("tall_footer"=>"Tall Footer is 980 x 460", "medium_footer"=>"Medium Footer is 980 x 360", "short_footer"=>"Short Footer is 980 x 270");
	$footer_sizes = array("tall_footer"=>"Tall Footer", "medium_footer"=>"Medium Footer", "short_footer"=>"Short Footer");
	
	echo "<select id='footer_size' name='dpc_options[dpc_setting_catalog_footer_size]'>";
		foreach($footer_sizes as $size_val => $size_name)
		{
			$selected = "";
			if($selected_footer_size == $size_val)
			{
				$selected = "selected='selected'";
			}
			echo "<option value='".$size_val."' ".$selected.">".$size_name."</option/>";
		}
	echo "</select>";
}

function dpc_setting_catalog_main_cover_id() {
    $options = get_option( 'dpc_options' );
	$selected_status = "";

	$dpc_setting_catalog_main_cover_id = $options['dpc_setting_catalog_main_cover_id'];
	
	if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_main_cover_id, 'medium' ) ) { ?>
		<a href="#" class="dpc-upload">
			<img src="<?php echo esc_url( $image ) ?>" />
		</a>
		<a href="#" class="dpc-remove">Remove image</a>
		<input type="hidden" name="dpc_options[dpc_setting_catalog_main_cover_id]" value="<?php echo absint( $dpc_setting_catalog_main_cover_id ) ?>">
	<?php } else { ?>
		<a href="#" class="button dpc-upload">Upload image</a>
		<a href="#" class="dpc-remove" style="display:none">Remove image</a>
		<input type="hidden" name="dpc_options[dpc_setting_catalog_main_cover_id]" value="">
	<?php }

}

function dpc_setting_catalog_footer_image_id() {
    $options = get_option( 'dpc_options' );
	$selected_status = "";
	$dpc_setting_catalog_tall_footer_image_id = $options['dpc_setting_catalog_tall_footer_image_id'];
	$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_footer_image_id'];
	$dpc_setting_catalog_short_footer_image_id = $options['dpc_setting_catalog_short_footer_image_id'];

	?>
	<div class="tall_footer_image_container footer_image_container">
		<?php
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_tall_footer_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_tall_footer_image_id]" value="<?php echo absint( $dpc_setting_catalog_tall_footer_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_tall_footer_image_id]" value="">
		<?php } ?>
	</div>
	<div class="medium_footer_image_container footer_image_container">
		<?php
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_footer_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_footer_image_id]" value="<?php echo absint( $dpc_setting_catalog_footer_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_footer_image_id]" value="">
		<?php } ?>
	</div>
	<div class="short_footer_image_container footer_image_container">
		<?php
		if( $image = wp_get_attachment_image_url( $dpc_setting_catalog_short_footer_image_id, 'medium' ) ) { ?>
			<a href="#" class="dpc-upload">
				<img src="<?php echo esc_url( $image ) ?>" />
			</a>
			<a href="#" class="dpc-remove">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_short_footer_image_id]" value="<?php echo absint( $dpc_setting_catalog_short_footer_image_id ) ?>">
		<?php } else { ?>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_options[dpc_setting_catalog_short_footer_image_id]" value="">
		<?php } ?>
	</div>
	<?php
}

function page_options($selected_id) {
	$args = array(
		'sort_order' => 'asc',
		'sort_column' => 'post_title',
		'hierarchical' => 1,
		'exclude' => '',
		'include' => '',
		'meta_key' => '',
		'meta_value' => '',
		'authors' => '',
		'child_of' => 0,
		'parent' => -1,
		'exclude_tree' => '',
		'number' => '',
		'offset' => 0,
		'post_type' => 'page',
		'post_status' => 'publish'
	); 
	$pages = get_pages($args); // get all pages based on supplied args

	ob_start();
	foreach($pages as $page){ // $pages is array of object
		$selected_status = "";
		if(($selected_id != "") and ($selected_id == $page->ID))
		{
			$selected_status = "selected='selected'";
		}
		?>
		<option value="<?php echo $page->ID; ?>" <?php echo $selected_status; ?>><?php echo $page->post_title; ?></option>
		<?php
	}
	$options_list = ob_get_contents();
	ob_end_clean();
	return $options_list;
}

/// add cover page selector in woo add category pages
add_action( 'product_cat_add_form_fields', 'dpc_add_term_fields', 1000 );

function dpc_add_term_fields( $taxonomy ) {
	?>
	<div class="form-fields-group">
		<h4>Dynamic PDF Catalog Settings</h4>
		<div class="form-field">
			<label for="dpc_text">Cover page for this Category</label>
			<a href="#" class="button dpc-upload">Upload image</a>
			<a href="#" class="dpc-remove" style="display:none">Remove image</a>
			<input type="hidden" name="dpc_cover_image_id" value="">
		</div>
	</div>
	<?php
}

/// add cover page selector in woo edit category pages
add_action( 'product_cat_edit_form_fields', 'dpc_edit_term_fields', 9999, 2 );
function dpc_edit_term_fields( $term, $taxonomy ) {

	// get meta data value
	$dpc_cover_page_id = get_term_meta( $term->term_id, 'dpc_cover_page_id', true );
	$dpc_cover_image_id = get_term_meta( $term->term_id, 'dpc_cover_image_id', true );
	$dpc_cat_desc = get_term_meta( $term->term_id, 'dpc_cat_desc', true );
	$dpc_break_page_before_after_this_category = get_term_meta( $term->term_id, 'dpc_break_page_before_after_this_category', true );
	$dpc_product_line_image_id = get_term_meta( $term->term_id, 'dpc_product_line_image_id', true );
	$dpc_product_line_image_position = get_term_meta( $term->term_id, 'dpc_product_line_image_position', true );
	?>
	<table class="form-table">
		<tbody>
			<tr class="form-field term-display-type-wrap">
				<th scope="row" valign="top"><label>Cover page for this Category</label></th>
				<td>
					<?php if( $image = wp_get_attachment_image_url( $dpc_cover_image_id, 'medium' ) ) : ?>
						<a href="#" class="dpc-upload">
							<img src="<?php echo esc_url( $image ) ?>" />
						</a>
						<a href="#" class="dpc-remove">Remove image</a>
						<input type="hidden" name="dpc_cover_image_id" value="<?php echo absint( $dpc_cover_image_id ) ?>">
					<?php else : ?>
						<a href="#" class="button dpc-upload">Upload image</a>
						<a href="#" class="dpc-remove" style="display:none">Remove image</a>
						<input type="hidden" name="dpc_cover_image_id" value="">
					<?php endif; ?>
				</td>
			</tr>
			<tr class="form-field term-display-type-wrap">
				<th scope="row" valign="top"><label>Category Chart page Description in PDF</label></th>
				<td>
					<?php 
					if( $dpc_cat_desc != "" ) :
						wp_editor($dpc_cat_desc,"dpc_cat_desc", array('textarea_rows'=>12, 'editor_class'=>'dpc_cat_desc_class'));
					else :
						wp_editor("","dpc_cat_desc", array('textarea_rows'=>12, 'editor_class'=>'dpc_cat_desc_class'));
					endif;
					?>
				</td>
			</tr>
			<tr class="form-field term-display-type-wrap">
				<th scope="row" valign="top">
					<label>Break Page ?</label>
				</th>
				<td>
					<?php 
					$checked_text = '';
					if($dpc_break_page_before_after_this_category)
					{
						$checked_text = ' checked="checked"';
					}
					?>
					<input type="checkbox" id="dpc_break_page_before_after_this_category" name="dpc_break_page_before_after_this_category" class="postform" <?php echo $checked_text; ?> value="1">
					<p class="field_help"><strong>Disabled:</strong> This category will begin in the whitespace at the bottom of the previous category page. Also if there is whitespace under the parts chart for this category, then the next category will also continue in this space.</p>
					<p class="field_help"><strong>Enabled:</strong> This category will begin at the top of the next page. If there is whitespace under the parts charge for this category, then the next category will not begin at the bottom of the page.</p>
				</td>
			</tr>
			<tr class="form-field term-display-type-wrap product_line_image_container hidden">
				<th scope="row" valign="top"><label>Add image to this Product Line</label></th>
				<td>
					<?php if( $product_line_image = wp_get_attachment_image_url( $dpc_product_line_image_id, 'medium' ) ) : ?>
						<a href="#" class="dpc-upload">
							<img src="<?php echo esc_url( $product_line_image ) ?>" />
						</a>
						<a href="#" class="dpc-remove">Remove image</a>
						<input type="hidden" name="dpc_product_line_image_id" value="<?php echo absint( $dpc_product_line_image_id ) ?>">
					<?php else : ?>
						<a href="#" class="button dpc-upload">Upload image</a>
						<a href="#" class="dpc-remove" style="display:none">Remove image</a>
						<input type="hidden" name="dpc_product_line_image_id" value="">
					<?php endif; ?>
					<div class="validation_msg"></div>
				</td>
			</tr>
			<tr class="form-field term-display-type-wrap image_position_container hidden">
				<th scope="row" valign="top">
					<label>Image Position</label>
				</th>
				<td>
					<select name="dpc_product_line_image_position">
						<option value="">Select</option>
						<option value="show_above" <?php if($dpc_product_line_image_position == "show_above"){ echo 'selected="selected"'; } ?>>Above Product Line</option>
						<option value="show_below"<?php if($dpc_product_line_image_position == "show_below"){ echo 'selected="selected"'; } ?>>Below Product Line</option>
					</select>
					<?php
					// if($dpc_product_line_image_position != "")
					{
						$records_per_page = 23;
						$remaining_TRS_space_above = $remaining_TRS_space_below = get_remaining_TRS_space($term->term_id, $records_per_page);
						
						if($remaining_TRS_space_above > 15) // to keep space reserved for category head + thead + atleast one prdct tr
						{
							$remaining_TRS_space_above = 15;
						}

						$one_tr_height_in_px = 35;
						$remaining_space_above_in_px = $remaining_TRS_space_above *  $one_tr_height_in_px;
						$remaining_space_below_in_px = $remaining_TRS_space_below *  $one_tr_height_in_px;
						
						$ppi = 96; // pixels per inch
						$remaining_space_above_in_inches = round($remaining_space_above_in_px / $ppi, 2);
						$remaining_space_below_in_inches = round($remaining_space_below_in_px / $ppi, 2);
						
						$padding_on_sides_in_inches = (160 / $ppi);
						$pdf_width_in_inches = 8.5;
						
						$remaining_width_in_inches = round($pdf_width_in_inches - $padding_on_sides_in_inches, 2);
						
						?>
						<p>Remaining space for Image Above the Chart: <?php echo $remaining_width_in_inches; ?>" x <?php echo $remaining_space_above_in_inches; ?>"</p>
						<p>Remaining space for Image Below the Chart: <?php echo $remaining_width_in_inches; ?>" x <?php echo $remaining_space_below_in_inches; ?>"</p>
						<?php
					}
					?>
					<div class="validation_msg"></div>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

// save cover page ids from product category pages
add_action( 'created_product_cat', 'dpc_save_term_fields' );
add_action( 'edited_product_cat', 'dpc_save_term_fields' );
function dpc_save_term_fields( $term_id ) {
	
	update_term_meta(
		$term_id,
		'dpc_cover_page_id',
		sanitize_text_field( $_POST[ 'dpc_cover_page_id' ] )
	);
	update_term_meta(
		$term_id,
		'dpc_cover_image_id',
		sanitize_text_field( $_POST[ 'dpc_cover_image_id' ] )
	);
	update_term_meta(
		$term_id,
		'dpc_cat_desc',
		$_POST[ 'dpc_cat_desc' ]
	);
	update_term_meta(
		$term_id,
		'dpc_break_page_before_after_this_category',
		$_POST[ 'dpc_break_page_before_after_this_category' ]
	);
	update_term_meta(
		$term_id,
		'dpc_product_line_image_id',
		sanitize_text_field( $_POST[ 'dpc_product_line_image_id' ] )
	);
	update_term_meta(
		$term_id,
		'dpc_product_line_image_position',
		sanitize_text_field( $_POST[ 'dpc_product_line_image_position' ] )
	);
}




// frontend
include( plugin_dir_path( __FILE__ ) . '/functions/frontend.php');

$options = get_option( 'dpc_options' );
if(isset($options["show_on_single_product"]) and ($options['show_on_single_product'] == 1))
{
	// add_action('woocommerce_after_add_to_cart_form', 'download_pdf_button_on_single_product');
	add_action('woocommerce_share', 'download_pdf_button_on_single_product', 999);
}
add_shortcode("dpc_button_single_product", "download_pdf_button_on_single_product");

// to show PDF loader page, while waiting for the PDF to be loaded
add_shortcode("create_and_load_PDF_using_ajax", "create_and_load_PDF_using_ajax_func"); 

if(isset($options["show_on_product_category"]) and ($options['show_on_product_category'] == 1))
{
	add_action('woocommerce_before_shop_loop', 'download_pdf_button_on_product_cat_page', 25 );
	// add_action('woocommerce_after_shop_loop', 'download_pdf_button_on_product_cat_page');
}
add_shortcode("dpc_button_product_category", "download_pdf_button_on_product_cat_page");


add_shortcode("download_product_family_pdf_button", "download_product_family_pdf_button_func");
add_shortcode("PDF_export_selection_form", "PDF_export_selection_form_func");


function pdf_page_header($title) {
	?>
	<div class="page_header">
		<div class="header_content">
			<div class="page_title"><?php echo $title; ?></div>
		</div>
	</div>
	<?php
}

function pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat = 0) {
	/* static $page_num = 0;
	$page_num++; */
	?>
	<div class="page_footer">
		<div class="cols_container1 three_cols">
			<div class="cont_info">800.886.5418</div>
			<div class="cont_info">heckind@ameritech.net</div>
		</div>
		<div class="page_num"><?php echo $page_num; ?></div>
		<!--div class="date_stamp_container"><?php echo date("F j, Y")?></div-->
	</div>
	<?php
}

function get_product_details($product_id, $page_num) {
	global $wpdb,$post,$product,$wp_query;
	$product = wc_get_product( $product_id );
	$options = get_option( 'dpc_options' );

	$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
	$post_thumbnail_id = get_post_thumbnail_id( $product_id );

	$full_size_image   = wp_get_attachment_image_src( $post_thumbnail_id, 'full' );
	$image_title       = get_post_field( 'post_excerpt', $post_thumbnail_id );
	$placeholder       = has_post_thumbnail($product_id) ? 'with-images' : 'without-images';
	$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . $placeholder,
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	) );

	ob_start();
	
	
	//////////
	$terms = get_the_terms($product->get_id(), 'product_cat');
	//Get an array of their IDs
	$term_ids = wp_list_pluck($terms, 'term_id');
	$term_id = $term_ids[0];
	
	$strut_clamps_accessories_children =  get_term_children( 2696, "product_cat" );
	
	$img_in_center = false;
	$img_cont_class = "col30";
	$product_summ_class = "col50";
	$p_desc_class = "col70";
	$is_strut_product = false;
	$is_beam_clamp_product = false;
	$secondary_chart_image_class = "";

	$product_summ_class = "col100"/* "col35" */;
	//////////
	
	
	$p_terms = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'orderby' => 'parent', 'order' => 'DESC' ) );
	$main_term = $p_terms[0];

	// $ancestors = get_ancestors( $main_term->term_id, 'product_cat' );
	
	if ( ! empty( $p_terms ) ) {
		// $cat_hierachy = get_ancestors( $curr_cat->term_id, 'product_cat' );  
		$top_cat = end($p_terms); // returns the Level-1 category_ID
		// $top_cat_id = $p_terms->term_id; // returns the Level-1 category_ID
		
		$parent_of_curr_cat = get_term($top_cat_id, 'product_cat');
		// $main_title = '<div class="inner_title"><div class="line_one">'.category_title($top_cat->term_id, $top_cat->name).'</div><div class="line_two">'.category_title($main_term->term_id, $main_term->name)."</div></div>";
		$main_title = '<div class="inner_title"><div class="line_one">'.category_title($top_cat->term_id, $top_cat->name).'</div></div>';
		$compatible_Industry_icons_from_this_cat = $parent_of_curr_cat->term_id;
	}
	else
	{
		$main_title = get_the_title();
		$compatible_Industry_icons_from_this_cat = $main_term->term_id;
	}
	
	$title_class = "";
	if($compatible_Industry_icons_from_this_cat == 41)
	{
		$title_class = "small_page_title";
	}

	$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
	$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];


	?>
		<div class="single_page <?php echo $title_class." ".$dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>">
			<?php pdf_page_header( $main_title ); ?>
			<div class="page_content">
				<div class="container">
					<div class="single_section">
						<div class="two_cols <?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 1; transition: opacity .25s ease-in-out;">
							<div class="<?php echo $img_cont_class; ?>">
								<?php
									$attributes = array(
										'title'                   => $image_title,
										'data-src'                => $full_size_image[0],
										'data-large_image'        => $full_size_image[0],
										'data-large_image_width'  => $full_size_image[1],
										'data-large_image_height' => $full_size_image[2],
									);

									if ( has_post_thumbnail($product_id) ) {
										$html  = '<div data-thumb="' . get_the_post_thumbnail_url( $product_id, 'shop_thumbnail' ) . '" class="woocommerce-product-gallery__image"><a href="' . get_the_permalink($product_id) . '" rel="pretty">';
										$html .= get_the_post_thumbnail( $product_id, 'medium', $attributes );
										$html .= '</a></div>';
									} else {
										$html  = '<div class="woocommerce-product-gallery__image">';
										$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src() ), esc_html__( 'Awaiting product image', 'woocommerce' ) );
										$html .= '</div>';
									}

									echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, get_post_thumbnail_id( $product_id ) );
								?>
							</div>
							<div class="<?php echo $p_desc_class; ?>">
								<h2 class="p_ttl color_red"><?php echo get_the_title(); ?></h2>
								<h2 class="p_price color_blue"><?php echo $product->get_price_html(); ?></h2>
								
								<div class="single_section sku_sec">
									<?php
										echo "<strong>SKU:</strong> ".$product->get_sku();
									?>
								</div>

								<?php /*/ ?>
								<div class="single_section categories_sec">
									<?php
										echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . _n( '<span>Category:</span>', '<span>Categories:</span>', count( $product->get_category_ids() ), 'woocommerce' ) . ' ', '</span>' );
									?>
								</div>
								<?php /*/ ?>

								<div class="single_section root_cat_desc_sec">
									<?php
										$product_desc = get_post_meta( $product->get_id(), '_pdf_description', true );
										echo apply_filters( 'woocommerce_short_description', $product_desc);
									?>
								</div>
							</div>
						</div>
					</div>

					<div class="single_section product_summary_sec">
						<div class="two_cols">
							<div class="<?php echo $product_summ_class; ?>">
								<?php
								$attributes = $product->get_attributes();
								$attributes  = dpc_wp_sorted_attr($attributes);

								
								unset($attributes['Description']);
								unset($attributes['Product Description']);
								$attributes_shown = 0;
	
								if(!empty($attributes))
								{
									$th = $td = "";
									foreach ( $attributes as $attribute ) :

										$values = array();

										if ( $attribute->is_taxonomy() ) {
											$attribute_taxonomy = $attribute->get_taxonomy_object();
											$attribute_values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'all' ) );

											foreach ( $attribute_values as $attribute_value ) {
												$value_name = esc_html( $attribute_value->name );

												if ( $attribute_taxonomy->attribute_public ) {
													$values[] = '<a href="' . esc_url( get_term_link( $attribute_value->term_id, $attribute->get_name() ) ) . '" rel="tag">' . str_replace('″', '"', $value_name) . '</a>';
												} else {
													$values[] = $value_name;
												}
											}
										} else {
											
											$values = $attribute->get_options();

											foreach ( $values as &$value ) {
												$value = esc_html( $value );
											}
										}

										$th .= '<th>'.wc_attribute_label( $attribute->get_name() ).'</th>';
										$td .= '<td>'.apply_filters( 'woocommerce_attribute', wpautop( wptexturize( implode( ', ', $values ) ) ), $attribute, $values ).'</td>';
										
										$attributes_shown++;
									endforeach;
									?>
									<?php echo "<center><h4 class='color_red'>Specifications</h4></center>"; ?>
									<table class="product_summary_table">
										<thead>
											<tr>
												<?php echo $th; ?>
											</tr>
										</thead>
										<tbody>
											<tr>
												<?php echo $td; ?>
											</tr>
										</tbody>
									</table>
									<?php
								}
								?>
							</div>
						</div>

					</div>
					


					<div class="single_section shipping_info_sec">
						<div class="two_cols">
							<div class="<?php echo $product_summ_class; ?>">
								<?php
								$weight_unit     = get_option( 'woocommerce_weight_unit' );
								$dimension_unit  = get_option( 'woocommerce_dimension_unit' );

								$th = $td = "";

								// Weight
								$weight = $product->get_weight();
								if ( ! empty( $weight ) ) {
									$th .= '<th>Shipping Weight</th>';
									$td .= '<td>' . $weight . ' ' . $weight_unit . '</td>';
								}
								
								// Dimensions
								$length = $product->get_length();
								$width  = $product->get_width();
								$height = $product->get_height();

								if ( ! empty( $length ) && ! empty( $width ) && ! empty( $height ) ) {
									$th .= '<th>Dimensions</th>';
									$td .= '<td>' . $length . ' x ' . $width . ' x ' . $height . ' ' . $dimension_unit.'</td>';
								}
								
								?>
								<?php echo "<center><h4 class='color_red'>Shipping Information</h4></center>"; ?>
								<table class="product_summary_table">
									<thead>
										<tr>
											<?php echo $th; ?>
										</tr>
									</thead>
									<tbody>
										<tr>
											<?php echo $td; ?>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

					</div>

				</div><!-- container closed-->
			</div><!-- page_content closed-->
			<?php 
			// $page_num = 1;
			// pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat);
			pdf_page_footer($page_num, $main_term->term_id); ?>
		</div><!-- single_page closed-->
	<?php
	$html_content = ob_get_contents();
	ob_end_clean();
	
	/* 
	echo $html_content;
	die;
	*/
	return $html_content;
}

function trs_to_array($short_description) {
	
	$DOM = new DOMDocument();
	$DOM->loadHTML($short_description);
	
	$Header = $DOM->getElementsByTagName('th');
	$Detail = $DOM->getElementsByTagName('td');

    //#Get header name of the table
	foreach($Header as $NodeHeader) 
	{
		$aDataTableHeaderHTML[] = trim($NodeHeader->textContent);
	}
	
	//#Get row data/detail table without header name as key
	$i = 0;
	$j = 0;
	foreach($Detail as $sNodeDetail) 
	{
		$aDataTableDetailHTML[$j][] = trim($sNodeDetail->textContent);
		$i = $i + 1;
		$j = $i % count($aDataTableHeaderHTML) == 0 ? $j + 1 : $j;
	}
	
	return array("table_head"=>$aDataTableHeaderHTML, "table_body"=>$aDataTableDetailHTML);
	////////////////
}


function compatible_industries_icons_pdf($term_id = "") {
	
	$html = '<div class="compatible_indus">';
		if($term_id != "")
		{
			$industries = get_term_meta( $term_id, 'select_industry', true );
		}

		if(!empty($industries))
		{
			$total = count($industries);
			// if($total > '3') { $html.= '<div class="moret">'; }
			$html.= '<div class="moret">';
				$html.= '<h4 style="width: 100%;clear: both;"> Compatible Industries: </h4>';
				$html.= '<div class="icos_cont">';
					foreach($industries as $industry)
					{
						$industry_image_icon = industry_image_icons($industry);
						   $html.= '<div class="caticon"><img src="'.$industry_image_icon.'"><br><div class="span"> '.$industry.' </div> </div>';
					}
					// if($total > '3') { $html.= '</div>'; }
				$html.= '</div>';
			$html.= '</div>';
		}

	$html.= '</div>';
	return $html;				
}


function ordering_information_pdf() {
    echo '<h4>Ordering Information</h4>';
    echo '<div class="text">To place an order please contact our knowledgeable and professional customer service team:</div>';
    echo '<div class="contact_container"><div class="single_att">
									<strong>PHONE:&nbsp;</strong><a href="#"></a></div><div class="single_att">
									<strong>FAX:&nbsp;</strong><a href="#"></a></div><div class="single_att">
									<strong>EMAIL:&nbsp;</strong><a href=""></a></div></div>';
    echo '<div class="link_text"><a href="' . site_url() . '/quotelist/" target="_blank">Click to Submit an Itemized RFQ</a></div>';
    echo '<div class="text">If you can\'t find what you need or require a custom part simply call and speak to one of our knowledgeable fluid connection specialists. They can walk you through the ordering process quickly and professionally.</div>';
}

function create_index_page($catalog_index_info_arr, $increment, $by_type="", $top_parent_category_id="") {

	if(!empty($catalog_index_info_arr))
	{
		$count = 0;
		$options = get_option( 'dpc_options' );
		
		$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
		$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
		
		// Table of Contents:
		// 2. Set all custom catalogs (Including Tube Fittings) to only use the 1 column layout with images.
		// 3. Set the Full Catalog to use the 3 column layout with images.
		if($by_type == "full_catalog") {
			$dpc_setting_enable_images_for_table_of_contents = $options['dpc_setting_enable_images_for_table_of_contents'];
			$dpc_setting_table_of_contents_column_amount = $options['dpc_setting_table_of_contents_column_amount'];
			/* $dpc_setting_enable_images_for_table_of_contents = "yes";
			$dpc_setting_table_of_contents_column_amount = "three_cols"; */
		}
		else {
			$dpc_setting_enable_images_for_table_of_contents = "yes";
			$dpc_setting_table_of_contents_column_amount = "one_col";
		}

		
		$dpc_setting_thumbnails_in_index = 0;
		if(isset($options['dpc_setting_thumbnails_in_index']))
			$dpc_setting_thumbnails_in_index = $options['dpc_setting_thumbnails_in_index'];
		
		$num_of_term_pages = 0;
		if(
			(isset($options['dpc_setting_ordring_info_and_terms_position']))
			&&
			($options['dpc_setting_ordring_info_and_terms_position'] == "after_index")
		)
		{
			$dpc_setting_ordring_info_and_terms_position = $options['dpc_setting_ordring_info_and_terms_position'];
			$dpc_terms_text = $options['terms_text'];
			$term_pages = explode("{pagebreak}",$dpc_terms_text);
			$num_of_term_pages = count($term_pages);
		}
		

		if(
			($dpc_setting_catalog_header_size == "short_header")
			&&
			($dpc_setting_catalog_footer_size == "short_footer")
		)
		{
			$total_rows_per_page = 20;	// if short header and short footer
			$table_height = "950px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "short_header")
			&&
			($dpc_setting_catalog_footer_size == "medium_footer")
		)
		{
			$total_rows_per_page = 20; // if short header and medium footer
			$table_height = "950px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "short_header")
			&&
			($dpc_setting_catalog_footer_size == "tall_footer")
		)
		{
			$total_rows_per_page = 20; // if short header and tall footer
			$table_height = "950px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
				
				
		elseif(
			($dpc_setting_catalog_header_size == "medium_header")
			&&
			($dpc_setting_catalog_footer_size == "short_footer")
		)
		{
			$table_height = "950px";
			$total_rows_per_page = 24;	// if medium header and short footer <<

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "medium_header")
			&&
			($dpc_setting_catalog_footer_size == "medium_footer")
		)
		{
			$table_height = "950px";
			$total_rows_per_page = 20;	// if medium header and medium footer

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "medium_header")
			&&
			($dpc_setting_catalog_footer_size == "tall_footer")
		)
		{
			$table_height = "910px";
			$total_rows_per_page = 22;	// if medium header and tall footer

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 8;	// if showing category image in index
			}
		}
				
				
		elseif(
			($dpc_setting_catalog_header_size == "tall_header")
			&&
			($dpc_setting_catalog_footer_size == "short_footer")
		)
		{
			$total_rows_per_page = 20;	// if tall header and short footer
			$table_height = "910px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 7;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "tall_header")
			&&
			($dpc_setting_catalog_footer_size == "medium_footer")
		)
		{
			$total_rows_per_page = 20;	// if tall header and medium footer
			$table_height = "910px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 7;	// if showing category image in index
			}
		}
		elseif(
			($dpc_setting_catalog_header_size == "tall_header")
			&&
			($dpc_setting_catalog_footer_size == "tall_footer")
		)
		{
			$total_rows_per_page = 20;	// if tall header and tall footer
			$table_height = "910px";

			if($dpc_setting_enable_images_for_table_of_contents == "yes") {
				$total_rows_per_page = 7;	// if showing category image in index
			}
		}
		$cols_count_arr = array("one_col"=>1, "two_cols"=>2, "three_cols"=>3);
		
		
		$index_arr = array_chunk($catalog_index_info_arr, $total_rows_per_page);
		$increment = count($index_arr);
		


	$title_in_page_header = "Table of Contents";
	$page_title_size = "";
	if($top_parent_category_id != "") {
		$dpc_cover_image_id = get_term_meta( $top_parent_category_id, 'dpc_cover_image_id', true );
		if( $dpc_cover_image_id == "" ) {
			$curr_cat = get_term($top_parent_category_id, 'product_cat');
			if($curr_cat->parent > 0) // most top parent
			{                       // get the parent's hierarchy.
				$cat_hierachy = get_ancestors( $curr_cat->term_id, 'product_cat' );  
				$top_cat_id = end($cat_hierachy); // returns the Level-1 category_ID
				
				$parent_of_curr_cat = get_term($top_cat_id, 'product_cat');
				$title_in_page_header = '<div class="inner_title"><div class="line_one">'.category_title($parent_of_curr_cat->term_id, $parent_of_curr_cat->name).'</div><div class="line_two">'.category_title($curr_cat->term_id, $curr_cat->name)."</div></div>";
				$compatible_Industry_icons_from_this_cat = $parent_of_curr_cat->term_id;
				$page_title_size = "small_page_title";
				
				//// move terms index to previous page if it is only item on the index page in intermediary categories
				if((count(end($index_arr)) == 1) && end($index_arr)[0]["title"] == "Terms") {
					$combined_index_arr = array_merge($index_arr[count($index_arr)-2], end($index_arr));
					$index_arr[count($index_arr)-2] = $combined_index_arr;
					unset($index_arr[count($index_arr)-1]);
				}
			}
		}
	}



		if($cols_count_arr[$dpc_setting_table_of_contents_column_amount] != "") {
			$total_index_pages_to_be_created =(count($index_arr)/$cols_count_arr[$dpc_setting_table_of_contents_column_amount]);
			
			$increment = ceil($total_index_pages_to_be_created);
		}
		
		
		if($dpc_setting_ordring_info_and_terms_position == "after_index") // show terms after index
		{
			$increment = $increment + $num_of_term_pages;
		}
		
		
		
		if(
			($dpc_setting_enable_images_for_table_of_contents == "yes")
		) {
			
			$table_width = ((100 / $cols_count_arr[$dpc_setting_table_of_contents_column_amount]) - 1);
		}
		else {
			$dpc_setting_table_of_contents_column_amount = "one_col"; // set default to 1 col
			$table_width = 100;
		}
		$loop_count = 0;
		
		
		if($by_type == "full_catalog") {
			$category_index_page = 1; // category index page number
			/* 
			to adjunt page category index page number comment above and uncommet following
			$category_index_page = 2; // category index page number
			*/
			$increment = $increment + $category_index_page;
			$count = $count + $category_index_page;
			
			// to show last column devided in multiple cols to show them horizontally on full catalog only
			$complete_pages = floor(count($index_arr) / $cols_count_arr[$dpc_setting_table_of_contents_column_amount]);
			$incomplete_cols = count($index_arr) % $cols_count_arr[$dpc_setting_table_of_contents_column_amount];

			if($incomplete_cols == 1) {
				$index_arr_last_col_key = array_key_last($index_arr);
				$index_arr_last_col = end($index_arr);
				
				// echo "index_arr_last_col count = ".count($index_arr_last_col);
				if(count($index_arr_last_col) == 7) {

					$sub_arr_1 = array_slice($index_arr_last_col, 0, 2); // key 0 and 1
					$index_arr_last_column[] = $sub_arr_1;
					$sub_arr_2 = array_slice($index_arr_last_col, 2, 2); // key 2 and 3
					$index_arr_last_column[] = $sub_arr_2;
					$sub_arr_3 = array_slice($index_arr_last_col, 4, 3); // key 4, 5 and 6
					$index_arr_last_column[] = $sub_arr_3;
					
					/* echo "<pre>";
						print_r("sub_arr_1");
						print_r($sub_arr_1);
						print_r("sub_arr_2");
						print_r($sub_arr_2);
						print_r("sub_arr_3");
						print_r($sub_arr_3);
					echo "</pre>"; */
					
					/* echo "<pre>";
						print_r("index_arr_last_column");
						print_r($index_arr_last_column);
					echo "</pre>"; */
				} else {

					$total_rows_per_page_on_lastpage = ceil(count(end($index_arr))/$cols_count_arr[$dpc_setting_table_of_contents_column_amount]);
					$index_arr_last_column = array_chunk(end($index_arr), $total_rows_per_page_on_lastpage);
				}

				
				
				unset($index_arr[$index_arr_last_col_key]);
				$index_arr = array_merge($index_arr, $index_arr_last_column);
			}
		}

// echo "<pre>";
	// print_r("index_arr");
	// print_r($index_arr);
// echo "</pre>";
		$curr_index_page = 0;
		$show_text_section = false;
		foreach($index_arr as $single_index_arr)
		{
			$loop_count++;
			if($loop_count == 1)
			{
				$count++;
				$curr_index_page++;
				$containers_open = true;
				if(
					($by_type == "full_catalog")
					&&
					($curr_index_page > $complete_pages)
				) {
					// $table_height = "auto";
					$table_height = "380px";
					$show_text_section = true;
				}
				?>
			<div class="single_page small_page_title <?php echo $dpc_setting_catalog_header_size." ".$page_title_size." ".$dpc_setting_catalog_footer_size." ".$dpc_setting_table_of_contents_column_amount; ?>_index">
				<?php pdf_page_header( $title_in_page_header ); ?>
				<div class="page_content">
					<?php /*/ ?>
					<center><h2>Index</h2></center>
					<?php /*/ ?>
					<div class="display_flex">
						<?php
						// echo "<br>curr_index_page = ".$curr_index_page;
						// echo "<br>complete_pages = ".$complete_pages;
					}
					?>
					<div class="index_table_container" style="width:<?php echo $table_width; ?>%; border: 1px solid transparent!important; height: <?php echo $table_height; ?>;!important;">
						<table border="1" class="bordered index_table" cellpadding="2" style="<?php if((count($single_index_arr) == $total_rows_per_page) || ($show_text_section) ) { ?> max-height: 100%; height: 100%; <?php } ?>">
							<tr>
								<?php
									$colspan_increment = 0;
									if(
										/* ($dpc_setting_thumbnails_in_index)
										&& */
										($dpc_setting_enable_images_for_table_of_contents == "yes")
									) {
										?>
										<th align="left" style="line-height: 20px;">Image</th>
										<?php
										$colspan_increment = 1;
									}
								?>
								<th align="left" style="line-height: 20px;">Title</th>
								<th align="right" style="line-height: 20px;">Page</th>
							</tr>
							<?php
							foreach($single_index_arr as $single_record)
							{
								if($single_record["title"] == "sep_line")
								{
									?>
									<tr>
										<td align="left" colspan="<?php echo (2 + $colspan_increment)?>">&nbsp;</td>
									</tr>
									<?php
								}
								else
								{
									?>
									<tr class="index_row">
										<?php
											if(
												/* ($dpc_setting_thumbnails_in_index)
												&& */
												($dpc_setting_enable_images_for_table_of_contents == "yes")
											) {
												?><td align="center" class="thumb_col <?php if($single_record["title"] == "Terms") { echo "terms_row"; } ?>" <?php if($single_record["title"] != "Terms") { ?> height="100" <?php } ?>><div style="margin: 5px!important;"><?php
													if($single_record["cat_thumb"] != "")
													{
														?><img class="category-image-none cat_image_index" src="<?php echo $single_record["cat_thumb"]; ?>" /><?php
													}
												?></div></td><?php
											}
										?>
										<td align="left" class="<?php if($single_record["title"] == "Terms") { echo "terms_row"; } ?>"><div style="margin: 5px!important;"><?php echo $single_record["title"]; ?></div></td>
										<td align="right" class="<?php if($single_record["title"] == "Terms") { echo "terms_row"; } ?>"><div style="margin: 5px!important;"><?php
										if(
											($single_record["title"] == "Terms")
											&&
											($dpc_setting_ordring_info_and_terms_position == "after_index")
										) {
											echo count($index_arr) + 1;
										}
										else {
											echo ($single_record["page_number_in_index"] + $increment);
										}
										?></div></td>
									</tr>
									<?php
								}
							}
							?>
						</table>
					</div>
					<?php
					if(
						/* ($dpc_setting_enable_images_for_table_of_contents == "yes")
						&& */
						($cols_count_arr[$dpc_setting_table_of_contents_column_amount] == $loop_count)
					) {
						?>

					</div><!-- /display_flex -->
					<?php
					if($show_text_section) {
						?>
						<div class="single_section order_info_near_footer">
						<?php echo product_line_seperator(); ?>
						<?php
							$options = get_option( 'dpc_options' );
							$dpc_last_page_of_table_of_contents = $options['last_page_of_table_of_contents'];
							$term_pages = explode("{pagebreak}",$dpc_last_page_of_table_of_contents);

							foreach($term_pages as $single_term_page_content) {
								if($dpc_last_page_of_table_of_contents != "")
								{
								?>
								<div class="single_section terms_sec">
									<?php echo apply_filters( 'woocommerce_short_description', $single_term_page_content); ?>
								</div>
								<?php
								}
							}

							// return $p_num;
						?>
						</div>
						<?php
					}
					?>
				</div>
				<?php pdf_page_footer( $count ); ?>
			</div>
			<?php
				$loop_count = 0;
				$containers_open = false;
			}
		}
		if($containers_open == true) {
			?>
					</div><!-- /display_flex -->
				</div>
				<?php pdf_page_footer( $count ); ?>
			</div>
			<?php
		}
		// die;
		return $count;
	}
}


function dpc_wp_sorted_attr($attributes) {
	global $wpdb,$post,$product,$wp_query;

	$queried_object = get_queried_object();
	
	$term_id = $queried_object->term_id;
	if (!$term_id) {
		$term_id = $_GET['cat_id'];
	}
	$term = get_term($term_id, 'product_cat');
	
	if(!$queried_object)
	{

		$terms = get_the_terms($product->get_id(), 'product_cat');
		//Get an array of their IDs
		$term_ids = wp_list_pluck($terms, 'term_id');
		//Get array of parents - 0 is not a parent
		$parents = array_filter(wp_list_pluck($terms, 'parent'));
		
		//Get array of IDs of terms which are not parents.
		$term_ids_not_parents = array_diff($term_ids, $parents);

		$term_id = reset($term_ids_not_parents); //get first element from array

		$term = get_term($term_id, 'product_cat');
	}




    $attr_count = count($attributes);
    $atr_mod = array();
    $count_order = 1;

	foreach ($attributes as $atr) {       
		$position = 0;
		
		if (($atr['name'] == 'Filter Size')) {
			$position = 100;
		} else if ($atr['name'] == 'GLF P/N') {
			$position = 200;
		} else if ($atr['name'] == 'pa_disc-fiber') {
			$position = 300;
		} else if ($atr['name'] == 'pa_disc-micron') {
			$position = 400;
		} else if ($atr['name'] == 'pa_discs-per-package') {
			$position = 500;
		} else {
			$position = $count_order+1000;
			$count_order++;
		}        

		$atr['position'] = $position;
		$atr_mod[$position] = $atr;
	}
	
    ksort($atr_mod);
    $attributes = array();
    foreach ($atr_mod as $key => $value) {
        $attributes[$value['name']] = $value;
    }
    return $attributes;
}


function get_single_segment_products($segment_arr) {
	$all_segments_product = array();
	$all_products_combined = array();
	foreach($segment_arr as $single_segment)
	{
		// generate_single_segment($single_segment, $count);
		$count++;

		$segment_products = array();
		if(isset($single_segment["cats"]) && !empty($single_segment["cats"]))
		{
			$segment_args = array(
							'post_type' => 'product',
							'order_by' => "title",
							'order' => "ASC",
							'posts_per_page' => -1 ,
							'tax_query' => array(
												array(
													'taxonomy' => 'product_cat',
													'field'    => 'slug',
													'terms'    => $single_segment["cats"],
													),
												),
						);
			$my_custom_query = new WP_Query( $segment_args );
			if( $my_custom_query->have_posts() ){
				while( $my_custom_query->have_posts() ){
					$my_custom_query->the_post();
					$segment_products[] = get_the_id();
				}
			}
		}
		
		if(isset($single_segment["products"]) && !empty($single_segment["products"]))
		{
			$segment_products = array_merge($segment_products, $single_segment["products"]);
			
			$segment_args = array(
							'post_type' => 'product',
							'order_by' => "title",
							'order' => "ASC",
							'posts_per_page' => -1,
							'post__in' => $segment_products
						);
			$my_custom_query = new WP_Query( $segment_args );
		}
		$all_segments_product[] = $segment_products;
	}
	return $all_segments_product;
}


function get_product_category_by_id( $category_id ) {

	$lvlCat = '';
    $product_parent_categories_all_hierachy = get_ancestors( $category_id, 'product_cat' );  
    // This cuts the array and extracts the last set in the array
    $last_parent_cat = array_slice($product_parent_categories_all_hierachy, -1, 1, true);
    foreach($last_parent_cat as $last_parent_cat_value){
        // $last_parent_cat_value is the id of the most top level category, can be use whichever one like
	    $term = get_term_by( 'id', $last_parent_cat_value, 'product_cat', 'ARRAY_A' );
	    //return $term['name'];
        $lvlCat .= $term['name'].' / ';
    }

    $term_sub = get_term_by( 'id', $category_id, 'product_cat', 'ARRAY_A' );
    //return $term['name'];
    $lvlCat .= $term_sub['name'];
	return $lvlCat;
}


function cover_page($top_parent_category_id, $page_num) {
	// cover page image
	$dpc_cover_image_id = get_term_meta( $top_parent_category_id, 'dpc_cover_image_id', true );
	if( $image = wp_get_attachment_image_url( $dpc_cover_image_id, 'full' ) ) {
		
		$options = get_option( 'dpc_options' );
		$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
		$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
		
		$curr_cat = get_term($top_parent_category_id, 'product_cat');


		?><div coverof="<?php echo $top_parent_category_id; ?>" class="cover_page single_page <?php echo $dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>">
			<img src="<?php echo esc_url( $image ) ?>" />
			<?php /*/ ?>
			<div class="title_on_cover_cont"><div class="title_on_cover <?php if($top_parent_category_id == 10429) { echo "small_font_title"; }?>"><?php echo category_title($curr_cat->term_id, $curr_cat->name); ?></div></div>
			<div class="desc_on_cover_cont"><div class="desc_on_cover"><?php
				$trim_the_desc = explode("For more", $curr_cat->description);
				echo strip_tags($trim_the_desc[0]);
			?></div></div>

			<div class="footer_content cover_page_footer">
				<div class="contact_info_container">
					<div class="contact_ico">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/email_ico.png" style="height: 30px; width: auto"> &nbsp; <a href="mailto:info@acmemills.com">info@acmemills.com</a>
					</div>
					<div class="contact_ico">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phone_ico.png" style="height: 30px; width: auto"> &nbsp; <a href="tel:+18005218565">(800) 521-8565</a>
					</div>
				</div>
				<div class="page_num"><?php echo $page_num; ?></div>
			</div>
			<?php /*/ ?>
		</div>
<style>

</style><?php
	}
}


function create_ordering_info_and_terms_page($p_num) {
		$options = get_option( 'dpc_options' );
		$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
		$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
		$dpc_terms_text = $options['terms_text'];
		$term_pages = explode("{pagebreak}",$dpc_terms_text);

		foreach($term_pages as $single_term_page_content) {
			$p_num = $p_num + 1;
			?>
			<div class="single_page <?php echo $dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>">
				<?php
				/* pdf_page_header( "Ordering Information" ); */
				pdf_page_header( "" );
				?>
				<div class="page_content">
					<?php
					if($dpc_terms_text != "")
					{
					?>
					<div class="single_section terms_sec">
						<?php echo apply_filters( 'woocommerce_short_description', $single_term_page_content); ?>
					</div>
					<?php
					}
					?>
				</div>
				<?php pdf_page_footer( $p_num ); ?>
			</div>
			<?php
		}

		return $p_num;
		
}


function create_chart_page($single_child_for_chart, $page_num = 0, $products_on_first_page, $type = "print") {

	/* if(
		($single_child_for_chart == 33) // 27
	) */
	{

		$heading_to_be_replaced = array(
								'',
							);
		$heading_to_be_replaced_with = array(
								'',
							);
		$string_to_be_replaced = array(
								''
							);
		$string_to_be_replaced_with = array(
								'',
							);
		ob_start();

		$options = get_option( 'dpc_options' );
		$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
		if($dpc_setting_catalog_header_size == "tall_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_tall_header_image_id'];
		}
		elseif($dpc_setting_catalog_header_size == "medium_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_header_image_id'];
		}
		elseif($dpc_setting_catalog_header_size == "short_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_short_header_image_id'];
		}

		
		$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
		if($dpc_setting_catalog_footer_size == "tall_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_tall_footer_image_id'];
		}
		elseif($dpc_setting_catalog_footer_size == "medium_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_footer_image_id'];
		}
		elseif($dpc_setting_catalog_footer_size == "short_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_short_footer_image_id'];
		}


		$header_image = $footer_image = "";
		if($dpc_setting_catalog_header_image_id != "")
		{
			$header_image = wp_get_attachment_image_url( $dpc_setting_catalog_header_image_id, 'full');
		}
		if($dpc_setting_catalog_footer_image_id != "")
		{
			$footer_image = wp_get_attachment_image_url( $dpc_setting_catalog_footer_image_id, 'full');
		}
		?>
		<?php
		if($type == "print")
		{
			?>
				<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
				<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap.css' type='text/css' media='all' />
				<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/html_chart_styles.css?v=<?php echo time(); ?>' type='text/css' media='all' />
				<link property rel='stylesheet' id='fonts-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>fonts/style.css' type='text/css' media='all' /-->
				<style>
					.page_header {
						width: 100%;
						height: 145px;
						background: url('<?php echo $header_image; ?>')!important;
						background-size: cover!important;
						background-repeat: no-repeat!important;
						position: absolute;
						top: 0px;
						background-position: center !important;
					}
					.page_footer {
						width: 100%;
						height: 120px;
						background: url('<?php echo $footer_image; ?>')!important;
						background-size: cover!important;
						background-repeat: no-repeat!important;
						position: absolute;
						bottom: 0px;
						background-position: center !important;
					}
				</style>
			<?php
		}


		$order_by_taxo = get_term_meta( $single_child_for_chart, 'sorting_order_in_pdf_chart', true );
		$args = array(
						'post_type'             => 'product',
						'post_status'           => 'publish',
						'posts_per_page'        => -1,
						'order_by'				=> "title",
						'order'					=> "ASC",
						'tax_query'             => array(
							array(
								'taxonomy'      => 'product_cat',
								'field'			=> 'term_id', //This is optional, as it defaults to 'term_id'
								'terms'         => $single_child_for_chart,
								'operator'      => 'IN' // Possible values are 'IN', 'NOT IN', 'AND'.
							),
							array(
								'taxonomy'      => 'product_visibility',
								'field'         => 'slug',
								'terms'         => 'exclude-from-catalog', // Possibly 'exclude-from-search' too
								'operator'      => 'NOT IN'
							)
						)
					);
		if($order_by_taxo != "")
		{
			$args["orderby"] = $order_by_taxo;
		}
		$sorted_products_array = get_sorted_products_array($args);

		$sorted_product_ids_arr = array();
		foreach($sorted_products_array as $single_product) {
			$sorted_product_ids_arr[] = $single_product["product_id"];
		}
		if($single_child_for_chart == 3303) {
			    $args = array(
				  'post_type'     => 'product',
				  'post_status'   => 'publish',
				  'posts_per_page' => -1,  
				  'orderby' => 'menu_order',  
				  'order' => 'ASC',  
				  'tax_query' => array(
					'relation' => 'AND',
					array(
					  'taxonomy' => 'product_cat',
					  'field' => 'id',
					  'terms' => array( $single_child_for_chart )
					)
				  )
				);
				$query = new WP_Query( $args);
		}
		else {
			if(!empty($sorted_product_ids_arr)) {
				$args = array(
					'post_type'             => 'product',
					'post_status'           => 'publish',
					'posts_per_page'        => -1,
					'orderby'				=> 'post__in', 
					'post__in'				=> $sorted_product_ids_arr
				); 
			}
		}

		$products = new WP_Query($args);
		
		
		$table_head = '';
		// $table_head = '<tr>';
			$count = 0;
			$category_products_counter = 0;
			while (  $products->have_posts() ) : $products->the_post();
				global $product;
				$attributes = $product->get_attributes();
				$attributes  = dpc_wp_sorted_attr($attributes);
				
				$num_of_cols = count($attributes) + 1;
				$break_thead = 100; // break column heads in multiple lines
				if($num_of_cols > 6){
					$break_thead = 2; // break column heads in multiple lines
				}

				if($count == 0) {
					
					$table_head.= '<th style="width:15%;"> Part Number </th>';

					foreach ( $attributes as $attribute ) {
						if(
							($attribute['name'] == "pa_number")
							||
							($attribute['name'] == "Stock")
						) {
							continue;
						}

						// if($attribute["visible"])
						{

							$values = wc_get_product_terms( $product->get_id(), $attribute['name'], array( 'fields' => 'names' ) );
							$attribute_v = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
							
							$contains = "";
							if (str_contains($attribute_v, 'lbs.')) {
								$contains = " (lbs.)";
							}
							elseif (str_contains($attribute_v, 'inch')) {
								$contains = " (inch)";
							}
							

							$col_head = str_replace($heading_to_be_replaced, $heading_to_be_replaced_with, wc_attribute_label($attribute['name'])).$contains;
							
							// please complete the following points for the Filter Bags in the PDF catalogs. (Full Catalog + Filter Bags Catalog)
							// 1. Remove "FLANGE/RING STYLE" and "FILTER VESSEL MENUFACTURER" from the chart
							// 2. Then place them above the chart like in the screenshot below:
							// if(empty($attribute_val_in_desc)) {
								if($single_child_for_chart == 30)
								{
									if(
										($attribute['name'] == "Flange/Ring Style")
										||
										($attribute['name'] == "Filter Vessel Manufacturer")
									) {
										$attribute_val_in_desc[] = array("title"=>$attribute['name'], "val" => str_replace(" | ", ", ", $product->get_attribute($attribute['name'])));
										continue;
									}
								}
							// }

							$head_attributes_order[$attribute['name']] = $attribute;

							$column_head = wordwrap($col_head,$break_thead,"<br>\n",FALSE);
							
							$column_head_lines[] = count(explode("<br>\n", $column_head));

							$table_head.= '<th>';
								// $table_head.= strip_tags($column_head);
								$table_head.= ($column_head);
							$table_head.= '</th>';
						}
					}
				}
				$count++;
			endwhile;
		// $table_head.= '</tr>';
		
		$curr_cat = get_term($single_child_for_chart, 'product_cat');
		if($curr_cat->parent > 0) // most top parent
		{                       // get the parent's hierarchy.
			$cat_hierachy = get_ancestors( $curr_cat->term_id, 'product_cat' );  
			$top_cat_id = end($cat_hierachy); // returns the Level-1 category_ID
			
			$parent_of_curr_cat = get_term($top_cat_id, 'product_cat');
			$title_in_page_header = '<div class="inner_title"><div class="line_one">'.category_title($parent_of_curr_cat->term_id, $parent_of_curr_cat->name).'</div><div class="line_two">'.category_title($curr_cat->term_id, $curr_cat->name)."</div></div>";
			$compatible_Industry_icons_from_this_cat = $parent_of_curr_cat->term_id;
		}
		else
		{
			$title_in_page_header = $curr_cat->name;
			$title_in_page_header = category_title($curr_cat->term_id, $curr_cat->name);
			// $compatible_Industry_icons_from_this_cat = $curr_cat->term_id;
		}


		$thumbnail_id = get_woocommerce_term_meta( $curr_cat->term_id, 'thumbnail_id', true );
		
		$image_category = wp_get_attachment_url( $thumbnail_id );

		$cat_drawing_image = get_term_meta( $curr_cat->term_id, 'cat_image', true );
	
		$cat_drawing = "";
		if($cat_drawing_image != "")
		{
			$cat_drawing = wp_get_attachment_image( $cat_drawing_image, 'medium');
		}

		$cat_information = get_term_meta( $curr_cat->term_id, 'cat_information', true );
		// $cat_label = get_term_meta( $curr_cat->term_id, 'dpc_cat_label', true );
		$dpc_cat_desc = get_term_meta( $curr_cat->term_id, 'dpc_cat_desc', true );

			$loop = new WP_Query( $args );
			$found_posts = $loop->found_posts;

			$count = 1;
			// $page_num = 0;
			$internal_page_num = 0;
			$products_shown = 0;
			if(in_array($single_child_for_chart, categories_order() )) {
				$page_num = 1;
			}

			$records_per_page = (get_records_per_page($dpc_setting_catalog_header_size, $dpc_setting_catalog_footer_size) - 1);
			$products_on_first_page = $records_per_page - 7;

			while (  $products->have_posts() ) : $products->the_post();
				$products_shown++;
				$product = wc_get_product( get_the_ID() );
				// $attributes = $product->get_attributes();
			
				if($count == 1)
				{
					
					$page_num++;
					$internal_page_num++;
					$containers_open = true;
					$records_on_this_page = $records_per_page;
					
					$title_class = "";
					if(
						(strlen($title_in_page_header) > 30)
					)
					{
						$title_class = "small_page_title";
					}

					
					if(isset($lines_per_page["page_".$page_num]))
					{
						$records_on_this_page = $lines_per_page["page_".$page_num];
					}

					$dynamic_lines_counter = 0;
					?>
 
					<div class="single_page single_cat_chart_page <?php echo $title_class." ".$dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>">
					<?php pdf_page_header( $title_in_page_header ); ?>
					<div class="page_content">
						<?php
						if(($internal_page_num == 1))
						{
							$chart_head_lines = array();
							?>
								<?php
								$full_width_head = false;
									
								if(full_width_cat_head($curr_cat->term_id)) {
									$full_width_head = true;
								}


								$desc_col_class= "";
								$cols_container_class= "";
								$cat_head_text_align= "text_center";
								$category_title_word_wrap = "70";
								if($full_width_head == false) {
									$cols_container_class = "two_cols";
									$desc_col_class = "col70";
									$category_title_word_wrap = "32";
									$cat_head_text_align = "text_left";
								}
								?>
								<div class="<?php echo $cols_container_class; ?>">
									<?php
										if($full_width_head == false) {
											?>
											<div class="col30">
												<?php
												if($image_category != "")
												{
													?><div class="cat_image_cont"><img class="category-image-none cat_img" src="<?php echo $image_category; ?>" /></div><?php
													$chart_head_lines[] = 6;
												}
												?>
											</div>
											<?php
										}
									?>
									<div class="<?php echo $desc_col_class; ?>">
										<div class="cat_name_container <?php echo $cat_head_text_align; ?>">
											<?php
												$cat_title = wordwrap(category_title($curr_cat->term_id, $curr_cat->name),$category_title_word_wrap,"<br>\n",FALSE);

												// $title_lines = (count(explode("<br>\n", $cat_title)) * 2) + 1;
												$title_lines = (count(explode("<br>\n", $cat_title)) * 1.5);
												
												// $text_lines_arr = TRs_height();
												// $title_lines = $text_lines_arr[$title_lines];



												echo $cat_title;
											?>
										</div>
										<div class="cat_desc_container <?php echo $cat_head_text_align; ?>">
											<?php
											$desc_lines = 0;
											$text_lines_arr = TRs_height();
											if($curr_cat->description != "")
											{
												$wordwrap_for_chart_head_description = wordwrap_for_chart_head_description($curr_cat);
												$trim_the_desc = explode("For more", $curr_cat->description);
												$desc = wordwrap(strip_tags($trim_the_desc[0]),$wordwrap_for_chart_head_description,"<br>\n",FALSE);
												// $desc = wordwrap(strip_tags($trim_the_desc[0]),$dpc_cat_desc,"<br>\n",FALSE);

												$desc_lines = count(explode("<br>\n", $desc));
												
												$desc_lines = $text_lines_arr[$desc_lines];

												echo $desc;
											}
											
											$attribute_in_desc_lines = 0;
											if(!empty($attribute_val_in_desc)) {
												echo "<div class='attributes_in_desc'>";
												foreach($attribute_val_in_desc as $single_att_val_in_desc) {
													echo "<p><strong>".$single_att_val_in_desc["title"]."</strong><br>".$single_att_val_in_desc["val"]."</p>";
												}
												echo "</div>";
												$attribute_in_desc_lines = 5;
											}
											
											$chart_head_lines[] = $title_lines + $desc_lines + $attribute_in_desc_lines;
											// echo max($chart_head_lines)." -- ".$dynamic_lines_counter." -- ".$minimum_row_space_required_for_table;
											?>
										</div>
									</div>
								</div>
								<?php
									if($full_width_head == true) {
										$images_below_desc = images_below_desc($curr_cat->term_id);
										if(!empty($images_below_desc)) {
											?><div class="cat_images_cont">
												<?php
												foreach($images_below_desc as $single_image) {
													?><img src="<?php echo $single_image; ?>" /><?php
												}
												?>
											</div><?php
										}
										$chart_head_lines[] = 8;
									}
								?>

									<?php
									$count = ($records_per_page - ($products_on_first_page - 1));

								$chart_starting_page_num = $page_num;
								$dynamic_lines_counter = $dynamic_lines_counter + max($chart_head_lines); // if category has 
						}
						?>
						<table id="example" class="charttable table table-hover" border=0 style="/* table-layout:fixed; */">
							<thead>
								<tr>
								<?php
									$custom_columns = custom_columns($single_child_for_chart);
									
									if(!empty($custom_columns)) {
										foreach($custom_columns["head"] as $single_col_head) {
											$col_width = "";
											if($single_col_head == "Image") {
												$col_width = "15%";
											}
											echo '<th align="center" width="'.$col_width.'">'.strip_tags($single_col_head).'</th>';
										}
									}
									else {
										echo $table_head;
									}
									// $dynamic_lines_counter++; // increase counter by one for thead
									if(is_array($column_head_lines)) {
										$dynamic_lines_counter = $dynamic_lines_counter + max($column_head_lines); // increase counter by max lines in thead
									} else {
										$dynamic_lines_counter = $dynamic_lines_counter + 1;
									}
								?>
								</tr>
							</thead>
							<tbody>
					<?php
				}


				$has_any_attr = false;
				ob_start();

					$category_products_counter++;
					if(!empty($custom_columns)) {
						$has_any_attr = true;
						$text_lines_in_row = array(1);
						foreach($custom_columns["cols"] as $single_product_col) {

							if($single_product_col == "featured_image") {
								$col_val = get_the_post_thumbnail( $product->get_id(), 'thumbnail' );
							}
							elseif($single_product_col == "sku") {
								$col_val = $product->get_sku();
							}
							elseif($single_product_col == "title") {
								$col_val = $product->get_title();
							}
							elseif($single_product_col == "title_on_chart_page") {
								if(get_post_meta( $product->get_id(), "title_on_chart_page", true) != ""){
									$col_val = get_post_meta( $product->get_id(), "title_on_chart_page", true);
								}
								else 
									$col_val = $product->get_title();
							}
							elseif(
								($single_product_col == "att_description")
								||
								($single_product_col == "Product Description")
							) {
								if($single_product_col == "att_description")
									$originalText = $product->get_attribute('description');
								elseif($single_product_col == "Product Description")
									$originalText = $product->get_attribute('Product Description');

								// $col_val = $originalText;
								$replaceThis = array(
													" - For Plumbing and Hydraulic Maintenance Applications",
													" - These seals conform to the DIN 3859-1 and DIN 3869 specifications."
												);
								$replaceWith = array(
													"",
													""
												);
								$col_val = str_replace($replaceThis, $replaceWith, $originalText);
							}
							
							$wordwrap_length =  get_wordwrap_length($single_product_col, $col_val, $curr_cat->term_id);
							
							echo "<td class='".$single_product_col."'>";
								if($single_product_col == "featured_image") {
									echo '<a href="'.get_the_permalink().'">';
										echo $col_val;
									echo '</a>';
									$text_lines_in_row[] = 4;
								}
								elseif(($single_product_col == "sku") || ($single_product_col == "title_on_chart_page")) {
									echo '<a href="'.get_the_permalink().'">';
										echo $attribute_val = wordwrap( $col_val, $wordwrap_length, "<br>\n", FALSE );
									echo '</a>';
								}
								else {
										echo $attribute_val = wordwrap( $col_val, $wordwrap_length, "<br>\n", FALSE );
								}
							echo "</td>";

							$text_lines = count(explode("<br>\n", $attribute_val));

							$text_lines_in_row[] = $text_lines;
							
							$text_lines_in_this_tr = $text_lines_arr[$text_lines];
						}
						/* echo "<pre>";
							print_r("text_lines_in_row");
							print_r($text_lines_in_row);
						echo "</pre>";
						die; */

					}
					else
					{

						$this_product_attributes = $product->get_attributes();
						$this_product_attributes  = dpc_wp_sorted_attr($this_product_attributes);
						$text_lines = 1;
						$text_lines_in_row = array(1);
						?>
						<td>
							<a href="<?php the_permalink(); ?>">
								<?php 
								if(get_post_meta( $product->get_id(), "title_on_chart_page", true) != ""){
									$ttl = wordwrap(get_post_meta( $product->get_id(), "title_on_chart_page", true),22,"<br>\n",FALSE);
								}
								elseif($product->get_sku() != "") {
									$ttl = wordwrap($product->get_sku(),22,"<br>\n",FALSE);
								}
								else {
									$ttl = wordwrap($product->get_title(),22,"<br>\n",FALSE);
								}
								
								
									$text_lines = count(explode("<br>\n", $ttl));
									$text_lines_in_row[] = $text_lines;

								echo $ttl;
								?>
							</a>
						</td>
						<?php
						foreach ( $head_attributes_order as $heading_attribute_key=>$heading_attribute ) {
							if(
								($this_product_attributes[$heading_attribute_key]['name'] == "pa_number")
								||
								($this_product_attributes[$heading_attribute_key]['name'] == "Stock")
							) {
								continue;
							}

							$att_name = $this_product_attributes[$heading_attribute_key]['name'];
							?>
							<td>
							<?php
						
							if(isset($this_product_attributes[$heading_attribute_key]))
							{
								$attribute = $this_product_attributes[$heading_attribute_key];
										if ( $attribute['is_taxonomy'] ) {

											$values = wc_get_product_terms( $product->get_id(), $attribute['name'], array( 'fields' => 'names' ) );
											/* $text_lines = count($values);
											$text_lines_in_row[] = count($values); */
											$attribute_v = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
												
											if($attribute_v != "")
											{
												$has_any_attr = true;
												
												$att_val = str_replace($string_to_be_replaced, $string_to_be_replaced_with, $attribute_v);
												// $wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
											}

										}
										else {
											$has_any_attr = true;

											$att_val = implode(", ",$attribute['options']);
										}
										$wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
										echo $attribute_val = wordwrap( $att_val, $wordwrap_length, "<br>\n", FALSE );	

										$text_lines = count(explode("<br>\n", $attribute_val));
										// $text_lines_in_row[] = $text_lines_arr[$text_lines];
										$text_lines_in_row[] = $text_lines;
										
										$text_lines_in_this_tr = $text_lines_arr[$text_lines];

							}
							else
							{
								echo "-";
							}
							?>
							</td>
							<?php 
						}
					}

				$tbody_row_content = ob_get_contents();

				ob_end_clean();
				
/* 
echo "tbody_row_content = ";
echo $tbody_row_content;
echo "has_any_attr = ";
echo $has_any_attr;
die;			
 */
				if($has_any_attr)
				{
					$records_in_current_chart++;
					$total_records_on_current_page++;
					
					// $text_lines_in_row[] = $text_lines;

					// $dynamic_lines_counter = $dynamic_lines_counter + $text_lines_in_this_tr; // increase counter by textlines
					$dynamic_lines_counter = $dynamic_lines_counter + $text_lines_arr[max($text_lines_in_row)]; // increase counter by textlines
					?><tr><?php echo $tbody_row_content; ?><!--td><?php echo ceil($dynamic_lines_counter)." -- ".$text_lines_arr[max($text_lines_in_row)]." -- ".ceil(max($text_lines_in_row)); ?></td--></tr><?php
				}
				else {
					// comment following if dont want to show products with 0 attributes
					$records_in_current_chart++;
					$total_records_on_current_page++;
					
					$dynamic_lines_counter = $dynamic_lines_counter + $text_lines_arr[max($text_lines_in_row)]; // increase counter by textlines
					?><tr><?php echo $tbody_row_content; ?></tr><?php
				}
	
// die;				
				if($dynamic_lines_counter >= $records_per_page)
				{
					?>
							</tbody>
						</table>
						<?php 
						if($type == "print")
						{
						}
						?>
					</div>
					

					<?php
					if($type == "return")
					{
						// pdf_page_footer("{p}");
						// pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat);
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					else
					{
						// pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat);
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					?>
					</div>
					<?php
					$containers_open = false;

					$count = 0;
				}
				$count++;
			endwhile; // end of the loop.
			if($containers_open)
			{
				?>
						</tbody>
					</table>
					<?php 
					if($type == "print")
					{
					}
					
					if($single_child_for_chart == 3303)
					{
						$empty_space_on_curr_page = ceil($records_per_page) - ceil($dynamic_lines_counter);
						if($empty_space_on_curr_page >= 10) {
							?>
							<div class="single_section order_info_near_footer">
							<?php echo product_line_seperator(); ?>
							<?php
								$options = get_option( 'dpc_options' );
								$dpc_terms_text = $options['terms_text'];
								$term_pages = explode("{pagebreak}",$dpc_terms_text);

								foreach($term_pages as $single_term_page_content) {
									if($dpc_terms_text != "")
									{
									?>
									<div class="single_section terms_sec">
										<?php echo apply_filters( 'woocommerce_short_description', $single_term_page_content); ?>
									</div>
									<?php
									}
								}

								// return $p_num;
							?>
							</div>
							<?php
						}
					}
					
					?>
				</div>
				<?php
					if($type == "return") // no page number, page number will be added according to index page
					{
						// pdf_page_footer("{p}");
						// pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat);
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					else
					{
						// pdf_page_footer($page_num, $compatible_Industry_icons_from_this_cat);
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
				?>
				</div>
				<?php
			}
			



		$chart_page = ob_get_contents();
		ob_end_clean();


		ob_start();	
		if(
			(in_array($single_child_for_chart, categories_order() ))
			||
			(in_array($single_child_for_chart, array(34, 26, 38) ))
		) {
			// cover page image
			cover_page($single_child_for_chart, $page_num);
			
			
			$curr_cat = get_term($single_child_for_chart, 'product_cat');
			$thumbnail_id = get_woocommerce_term_meta( $curr_cat->term_id, 'thumbnail_id', true );
			$image_category = wp_get_attachment_url( $thumbnail_id );


			// cover page image
			$catalog_index_info_arr[] = array(
								"title" => $curr_cat->name,
								"cat_thumb" => $image_category,
								"page_number_in_index" => 1
							);

			$catalog_index_info_arr[] = array(
								"title" => "Terms",
								"page_number_in_index" => $page_num
							);

			$total_index_pages = create_index_page($catalog_index_info_arr, $increment, $by_type="", $top_parent_category_id);
			
			echo $chart_page;	

			// cover index page
			create_ordering_info_and_terms_page($page_num);

		} else {
			echo $chart_page;
		}
		$html_content = ob_get_contents();
		ob_end_clean();
		
 		/* 
		echo "html_content = ";
		echo $html_content;
		die;
		*/
		
		if($type == "return")
		{
			return array("start_page" => $chart_starting_page_num, "end_page" => $page_num, "title" => category_title($curr_cat->term_id, $curr_cat->name), "html_content" => $html_content);
		}
		elseif($type == "print")
		{
			/* 
			// echo "<br>---------------------------------------------------------------------------------------------------------------------------------------<br>";
			echo $html_content;
			// echo "<br>---------------------------------------------------------------------------------------------------------------------------------------<br>";
			die;
			*/ 
			$cat_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$single_child_for_chart.".html";

			$cat_dir_name = dirname($cat_file_name);
			if (!is_dir($cat_dir_name)) {
			   mkdir($cat_dir_name, 0755, true);
			}

			$myfile = fopen($cat_file_name, "a") or die("Unable to open file!");
			ftruncate($myfile, 0);
			fwrite($myfile, $html_content);
			fclose($myfile);
		}

	}
}

function full_width_cat_head($cat_id) {
	$full_width_category_head = array(10338);
	if(in_array($cat_id, $full_width_category_head)) {
		return true;
	}
	else {
		return false;
	}
}

function images_below_desc($cat_id) {
	$images_arr = array(
					"10338" => array(
								site_url()."/wp-content/uploads/npt.jpg",
								site_url()."/wp-content/uploads/jic.jpg",
								site_url()."/wp-content/uploads/ftp.jpg",
								site_url()."/wp-content/uploads/MZ-PN-MMA-900x900-1736240113487.jpg",
								site_url()."/wp-content/uploads/bspp-test.jpg"
							)
				);
	if(isset($images_arr[$cat_id])) {
		return $images_arr[$cat_id];
	}
	else {
		return array();
	}
}

function get_records_per_page($dpc_setting_catalog_header_size, $dpc_setting_catalog_footer_size) {
	if(
		($dpc_setting_catalog_header_size == "short_header")
		&&
		($dpc_setting_catalog_footer_size == "short_footer")
	)
	{
		$records_per_page = 28; // if short header and short footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "short_header")
		&&
		($dpc_setting_catalog_footer_size == "medium_footer")
	)
	{
		$records_per_page = 27; // if short header and medium footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "short_header")
		&&
		($dpc_setting_catalog_footer_size == "tall_footer")
	)
	{
		$records_per_page = 27; // if short header and tall footer
	}
	
	
	elseif(
		($dpc_setting_catalog_header_size == "medium_header")
		&&
		($dpc_setting_catalog_footer_size == "short_footer")
	)
	{
		$records_per_page = 27; // if medium header and short footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "medium_header")
		&&
		($dpc_setting_catalog_footer_size == "medium_footer")
	)
	{
		$records_per_page = 25; // if medium header and medium footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "medium_header")
		&&
		($dpc_setting_catalog_footer_size == "tall_footer")
	)
	{
		$records_per_page = 25; // if medium header and tall footer
	}
	
	
	elseif(
		($dpc_setting_catalog_header_size == "tall_header")
		&&
		($dpc_setting_catalog_footer_size == "short_footer")
	)
	{
		$records_per_page = 25; // if tall header and short footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "tall_header")
		&&
		($dpc_setting_catalog_footer_size == "medium_footer")
	)
	{
		$records_per_page = 25; // if tall header and medium footer
	}
	elseif(
		($dpc_setting_catalog_header_size == "tall_header")
		&&
		($dpc_setting_catalog_footer_size == "tall_footer")
	)
	{
		$records_per_page = 26; // if tall header and footer
	}

	return $records_per_page;
}
			
function search_in_array_r($needle, $haystack, $strict = false) {

    foreach ($haystack as $key => $item) {
        if (($strict ? $item === $needle : $item == $needle) || (is_array($item) && search_in_array_r($needle, $item, $strict))) {
            return "key-$key";
        }
    }

    return false;
}


function industry_images($industry) {
	$industry_images_arr = array(
			"aerospace" => site_url()."/wp-content/uploads/2025/08/Heck-Aerospace-Catalog-Cover.jpg",
			"alternative-energy" => site_url()."/wp-content/uploads/2025/08/Heck-Alternative-Energy-Catalog-Cover.jpg",
			"automotive" => site_url()."/wp-content/uploads/2025/08/Heck-Automotive-Catalog-Cover.jpg",
			"heavy-industrial" => site_url()."/wp-content/uploads/2025/08/Heck-Heavy-Industrial-Catalog-Cover.jpg",
			"military-government" => site_url()."/wp-content/uploads/2025/08/Heck-Military-and-Government-Catalog-Cover.jpg",
			"welding-preparation" => site_url()."/wp-content/uploads/2025/08/Heck-Welding-Preparation-Catalog-Cover.jpg"
		);
	if(isset($industry_images_arr[$industry]))
		return $industry_image_url = $industry_images_arr[$industry];
	else
		return "";
}


function lines_on_this_page($single_child_for_chart, $type) {
		
	$lines_for_specific_type = array();
	if(isset($lines_for_specific_type[$single_child_for_chart][$type]))
	{
		return $lines_for_specific_type[$single_child_for_chart][$type];
	}
	else
	{
		return 9;
	}
}


function lines_per_page($c_id, $by_type = "full_catalog")
{
	$lines_per_page_arr = array(
							);
							
	if(isset($lines_per_page_arr[$c_id][$by_type]))
	{
		return $lines_per_page_arr[$c_id][$by_type];
	}
	else
	{
		return false;
	}
}
function lines_per_page_chartpage($c_id)
{
	$lines_per_page_arr = array(
							);
	if(isset($lines_per_page_arr[$c_id]))
	{
		return $lines_per_page_arr[$c_id];
	}
	else
	{
		return false;
	}
}


function create_chart_page_on_same_page($single_child_for_chart, $page_num = 0, $products_on_first_page, $records_on_last_page, $total_category_charts_on_page = 0, $by_type, $new_product_line_started, $dynamic_lines_counter, $last_chart, $next_cat, $remaining_row_space, $type = "print") {
	/* if($single_child_for_chart == 1123) {
		echo "single_child_for_chart = ".$single_child_for_chart;
		echo "in func";
		echo "<br>single_child_for_chart = ".$single_child_for_chart;
		echo "<br>page_num = ".$page_num;
		echo "<br>products_on_first_page = ".$products_on_first_page;
		echo "<br>records_on_last_page = ".$records_on_last_page;
		echo "<br>total_category_charts_on_page = ".$total_category_charts_on_page;
		echo "<br>by_type = ".$by_type;
		echo "<br>new_product_line_started = ".$new_product_line_started;
		echo "<br>dynamic_lines_counter = ".$dynamic_lines_counter;
		echo "<br>last_chart = ".$last_chart;
		echo "<br>next_cat = ".$next_cat;
		echo "<br>type = ".$type;
	} */
	$dpc_break_page_before_next_category = get_term_meta( $next_cat, 'dpc_break_page_before_after_this_category', true );
	$dpc_break_page_before_after_this_category = get_term_meta( $single_child_for_chart, 'dpc_break_page_before_after_this_category', true );
	$dpc_product_line_image_position = get_term_meta( $single_child_for_chart, 'dpc_product_line_image_position', true );

	$page_num_arg = $page_num;
	// $start_new_page_after_this = false;
	
	$lines_on_this_page = lines_on_this_page($single_child_for_chart, $by_type);

	// if($single_child_for_chart == 47)
	{

		$heading_to_be_replaced = array(
								'Recommended ',
							);
		$heading_to_be_replaced_with = array(
								'',
							);
		$string_to_be_replaced = array(
								''
							);
		$string_to_be_replaced_with = array(
								''
							);
		ob_start();

		$options = get_option( 'dpc_options' );
		$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
		if($dpc_setting_catalog_header_size == "tall_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_tall_header_image_id'];
		}
		elseif($dpc_setting_catalog_header_size == "medium_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_header_image_id'];
		}
		elseif($dpc_setting_catalog_header_size == "short_header")
		{
			$dpc_setting_catalog_header_image_id = $options['dpc_setting_catalog_short_header_image_id'];
		}

		
		$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
		if($dpc_setting_catalog_footer_size == "tall_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_tall_footer_image_id'];
		}
		elseif($dpc_setting_catalog_footer_size == "medium_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_footer_image_id'];
		}
		elseif($dpc_setting_catalog_footer_size == "short_footer")
		{
			$dpc_setting_catalog_footer_image_id = $options['dpc_setting_catalog_short_footer_image_id'];
		}

		$header_image = $footer_image = "";
		if($dpc_setting_catalog_header_image_id != "")
		{
			$header_image = wp_get_attachment_image_url( $dpc_setting_catalog_header_image_id, 'full');
		}
		if($dpc_setting_catalog_footer_image_id != "")
		{
			$footer_image = wp_get_attachment_image_url( $dpc_setting_catalog_footer_image_id, 'full');
		}
		?>
		<?php
		/* echo "in function";
		echo "type";
		echo "<br>";
		echo $type;
		die; */
		if($type == "print")
		{
			?>
				<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
				<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap.css' type='text/css' media='all' />
				<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/html_chart_styles.css?v=<?php echo time(); ?>' type='text/css' media='all' />
				<link property rel='stylesheet' id='fonts-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>fonts/style.css' type='text/css' media='all' />
				<style>
					.page_header {
						width: 100%;
						height: 145px;
						background: url('<?php echo $header_image; ?>')!important;
						background-size: cover!important;
						background-repeat: no-repeat!important;
						position: absolute;
						top: 0px;
						background-position: center !important;
					}
					.page_footer {
						width: 100%;
						height: 120px;
						background: url('<?php echo $footer_image; ?>')!important;
						background-size: cover!important;
						background-repeat: no-repeat!important;
						position: absolute;
						bottom: 0px;
						background-position: center !important;
					}
				</style>
			<?php
		}

		$order_by_taxo = get_term_meta( $single_child_for_chart, 'sorting_order_in_pdf_chart', true );
		
			$args = array(
							'post_type'             => 'product',
							'post_status'           => 'publish',
							'posts_per_page'        => -1,
							'order_by'				=> "title",
							'order'					=> "ASC",
							'tax_query'             => array(
								array(
									'taxonomy'      => 'product_cat',
									'field'			=> 'term_id', //This is optional, as it defaults to 'term_id'
									'terms'         => $single_child_for_chart,
									'operator'      => 'IN' // Possible values are 'IN', 'NOT IN', 'AND'.
								),
								array(
									'taxonomy'      => 'product_visibility',
									'field'         => 'slug',
									'terms'         => 'exclude-from-catalog', // Possibly 'exclude-from-search' too
									'operator'      => 'NOT IN'
								)
							)
						);

			// if select indsutries is saved into products 
			if(!empty($_POST["industries"]))
			{
				$selected_industries = $_POST["industries"];

				$meta_key   = 'select_industry';
				$meta_value = $selected_industries; // can be array item too if meta is stored as serialized array

				$args["meta_query"][] = array(
											'key'     => $meta_key,
											'value'   => $meta_value,
											'compare' => 'LIKE',
										);
			}

			if($order_by_taxo != "")
			{
				$args["orderby"] = $order_by_taxo;
				// $args["order'"] = "ASC";
			}
			$sorted_products_array = get_sorted_products_array($args);

			$sorted_product_ids_arr = array();
			foreach($sorted_products_array as $single_product) {
				$sorted_product_ids_arr[] = $single_product["product_id"];
			}
			if(!empty($sorted_product_ids_arr)) {
				$args = array(
					'post_type'             => 'product',
					'post_status'           => 'publish',
					'posts_per_page'        => -1,
					'orderby'				=> 'post__in', 
					'post__in'				=> $sorted_product_ids_arr
				); 
			}
			$products = new WP_Query($args);


		$attribute_val_in_desc = array();
		$table_head = '';
		// $table_head = '<tr>';
			$count = 0;
			while (  $products->have_posts() ) : $products->the_post();
				global $product;
				$attributes = $product->get_attributes();
				$attributes  = dpc_wp_sorted_attr($attributes);
				$num_of_cols = count($attributes) + 1;
				
				$break_thead = 100; // break column heads in multiple lines
				if($num_of_cols > 6){
					$break_thead = 2; // break column heads in multiple lines
				}
				

				if($count == 0) {
					
					$column_head_lines = array();
					$table_head.= '<th style="width:15%;"> Part Number </th>';

					if(!empty($attributes)) {
						foreach ( $attributes as $attribute ) {
							if(
								($attribute['name'] == "pa_number")
								||
								($attribute['name'] == "Stock")
							) {
								continue;
							}
							

							// if($attribute["visible"])
							{
								$values = wc_get_product_terms( $product->get_id(), $attribute['name'], array( 'fields' => 'names' ) );
								$attribute_v = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
								
								$contains = "";
								if (str_contains($attribute_v, 'lbs.')) {
									$contains = " (lbs.)";
								}
								elseif (str_contains($attribute_v, 'inch')) {
									$contains = " (inch)";
								}

								$col_head = str_replace($heading_to_be_replaced, $heading_to_be_replaced_with, wc_attribute_label($attribute['name'])).$contains;

								// please complete the following points for the Filter Bags in the PDF catalogs. (Full Catalog + Filter Bags Catalog)
								// 1. Remove "FLANGE/RING STYLE" and "FILTER VESSEL MENUFACTURER" from the chart
								// 2. Then place them above the chart like in the screenshot below:
								// if(empty($attribute_val_in_desc)) {
									if($single_child_for_chart == 30)
									{
										if(
											($attribute['name'] == "Flange/Ring Style")
											||
											($attribute['name'] == "Filter Vessel Manufacturer")
										) {
											$attribute_val_in_desc[] = array("title"=>$attribute['name'], "val" => str_replace(" | ", ", ", $product->get_attribute($attribute['name'])));
											continue;
										}
									}
								// }
								$head_attributes_order[$attribute['name']] = $attribute;
								

								$column_head = wordwrap($col_head,$break_thead,"<br>\n",FALSE);
								$column_head_lines[] = count(explode("<br>\n", $column_head));



								$table_head.= '<th>';
									$table_head.= $column_head;
								$table_head.= '</th>';
							}
						}
					}
				}
				$count++;
			endwhile;
		// $table_head.= '</tr>';
		
		$curr_cat = get_term($single_child_for_chart, 'product_cat');
		if($curr_cat->parent > 0) // most top parent
		{                       // get the parent's hierarchy.
			$cat_hierachy = get_ancestors( $curr_cat->term_id, 'product_cat' );  
			$top_cat_id = end($cat_hierachy); // returns the Level-1 category_ID
			
			$parent_of_curr_cat = get_term($top_cat_id, 'product_cat');
			$title_in_page_header = '<div class="inner_title"><div class="line_one">'.category_title($parent_of_curr_cat->term_id, $parent_of_curr_cat->name).'</div><div class="line_two">'.category_title($curr_cat->term_id, $curr_cat->name)."</div></div>";
			// $compatible_Industry_icons_from_this_cat = $parent_of_curr_cat->term_id;
		}
		else
		{
			// $title_in_page_header = $curr_cat->name;
			$title_in_page_header = category_title($curr_cat->term_id, $curr_cat->name);
			// $compatible_Industry_icons_from_this_cat = $curr_cat->term_id;
		}

		$thumbnail_id = get_woocommerce_term_meta( $curr_cat->term_id, 'thumbnail_id', true );
		
		$image_category = wp_get_attachment_url( $thumbnail_id );

		$cat_drawing_image = get_term_meta( $curr_cat->term_id, 'cat_image', true );
	
		$cat_drawing = "";
		if($cat_drawing_image != "")
		{
			$cat_drawing = wp_get_attachment_image( $cat_drawing_image, 'medium');
		}

		$cat_information = get_term_meta( $curr_cat->term_id, 'cat_information', true );
		// $cat_label = get_term_meta( $curr_cat->term_id, 'dpc_cat_label', true );
		$dpc_cat_desc = get_term_meta( $curr_cat->term_id, 'dpc_cat_desc', true );

			$loop = new WP_Query( $args );
			$found_posts = $loop->found_posts;

			$count = 1;
			// $inner_count = 1;
			// $page_num = 0;
			$internal_page_num = 0;
			$products_shown = 0;
			
			$records_per_page = (get_records_per_page($dpc_setting_catalog_header_size, $dpc_setting_catalog_footer_size) - 1);

			
			// $minimum_row_space_required_for_table = 14; // minimum space required to start a new chart on same page (category head(6) + thead(1) + tr(1) )
			$minimum_row_space_required_for_table = minimum_row_space_required_for_table($curr_cat);
			
			if($remaining_row_space == 0) {
				$remaining_row_space = $records_per_page - $minimum_row_space_required_for_table;
			}

			$records_in_current_chart = 0;
			$total_records_on_current_page = $records_on_last_page;
			// $text_lines_in_this_tr = 0;

			$total_products_in_this_cat = $products->found_posts;
			while (  $products->have_posts() ) : $products->the_post();
				$products_shown++;
				$product = wc_get_product( get_the_ID() );
				// $attributes = $product->get_attributes();
			
				if($count == 1)
				// if($inner_count == 1)
				{
					$internal_page_num++;
					$containers_open = true;
					
					$title_class = "";
					if(
						(strlen($title_in_page_header) > 30)
					)
					{
						$title_class = "small_page_title";
					}

					if(
						/* ($total_records_on_current_page >= $lines_on_this_page)
						|| */
						($total_records_on_current_page == 0)
						||
						($dpc_break_page_before_after_this_category == true) // if break page is enabled in category settings
						||
						(ceil($dynamic_lines_counter) > ceil($remaining_row_space)) // if break page is enabled in category settings
					)
					{
						$total_category_charts_on_page = 0; // reset counter on new page

						$page_num++;
						// echo "<br>page_num updated == ".$page_num;

						
						?>
					<div class="single_page thisone_<?php echo $curr_cat->term_id; ?> <?php echo $title_class." ".$dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>">
					<?php
						$dynamic_lines_counter = 0;
					?>
					<?php pdf_page_header( $title_in_page_header ); ?>
					<div class="page_content">
						<?php
						if(
							($dpc_break_page_before_after_this_category == true)
							&&
							($products_shown == 1) // to be shown before first product
						)
						{
							if($dpc_product_line_image_position == "show_above")
							{
								$remaining_TRS_space = get_remaining_TRS_space($single_child_for_chart, $records_per_page);
								if($remaining_TRS_space > $remaining_row_space) // to keep space reserved for category head + thead + atleast one prdct tr
								{
									$remaining_TRS_space = $remaining_row_space;
								}
								
								show_product_line_image($single_child_for_chart, $remaining_TRS_space);
								$dynamic_lines_counter = $dynamic_lines_counter + $remaining_TRS_space;
							}
						}
						// $chart_starting_page_num++;
					}
					else
					{
						// if($new_product_line_started)
						{
							echo product_line_seperator();
							$dynamic_lines_counter++; // product line seperator black line	= approx 1 product TR
						}
					}
					?>
						<?php
						if(($internal_page_num == 1))
						{
							$chart_head_lines = array();
							$total_category_charts_on_page++;
							
								
							$full_width_head = false;
							if(full_width_cat_head($curr_cat->term_id)) {
								$full_width_head = true;
							}
							$desc_col_class= "";
							$cols_container_class= "";
							$cat_head_text_align= "text_center";
							$category_title_word_wrap = "70";
							if($full_width_head == false) {
								$cols_container_class = "two_cols";
								$desc_col_class = "col70";
								$category_title_word_wrap = "32";
								$cat_head_text_align = "text_left";
							}
							?>
								<div class="<?php echo $cols_container_class; ?>">
									<?php
									if($full_width_head == false) {
										?>
										<div class="col30">
											<?php
											if($image_category != "")
											{
												?><div class="cat_image_cont"><img class="category-image-none cat_img" src="<?php echo $image_category; ?>" /></div><?php
												$chart_head_lines[] = 6;
											}
											?>
										</div>
										<?php
									}
									?>
									<div class="<?php echo $desc_col_class; ?>">
										<div class="cat_name_container <?php echo $cat_head_text_align; ?>">
											<?php
												$cat_title = wordwrap(category_title($curr_cat->term_id, $curr_cat->name),$category_title_word_wrap,"<br>\n",FALSE);

												// $title_lines = (count(explode("<br>\n", $cat_title)) * 2) + 1;
												$title_lines = (count(explode("<br>\n", $cat_title)) * 1.5);
												
												// $text_lines_arr = TRs_height();
												// $title_lines = $text_lines_arr[$title_lines];



												echo $cat_title;
											?>
										</div>
										<div class="cat_desc_container <?php echo $cat_head_text_align; ?>">
											<?php
											$text_lines_arr = TRs_height();
											$desc_lines = 0;
											if($curr_cat->description != "")
											{
												$wordwrap_for_chart_head_description = wordwrap_for_chart_head_description($curr_cat);

												$trim_the_desc = explode("For more", $curr_cat->description);
												
												if($curr_cat->term_id != 28) {
													$desc = wordwrap(strip_tags($trim_the_desc[0]),$wordwrap_for_chart_head_description,"<br>\n",FALSE);
												} else {
													$desc = $dpc_cat_desc;
												}

												$desc_lines = count(explode("<br>\n", $desc));
												
												$desc_lines = $text_lines_arr[$desc_lines];

												echo $desc;
											}
											
											$attribute_in_desc_lines = 0;
											if(!empty($attribute_val_in_desc)) {
												echo "<div class='attributes_in_desc'>";
												foreach($attribute_val_in_desc as $single_att_val_in_desc) {
													echo "<p><strong>".$single_att_val_in_desc["title"]."</strong><br>".$single_att_val_in_desc["val"]."</p>";
												}
												echo "</div>";
												$attribute_in_desc_lines = 5;
											}
											
											$chart_head_lines[] = $title_lines + $desc_lines + $attribute_in_desc_lines;
											// echo max($chart_head_lines)." -- ".$dynamic_lines_counter." -- ".$minimum_row_space_required_for_table;
											?>
										</div>
									</div>
								</div>
								<?php
									if($full_width_head == true) {
										$images_below_desc = images_below_desc($curr_cat->term_id);
										if(!empty($images_below_desc)) {
											?><div class="cat_images_cont">
												<?php
												foreach($images_below_desc as $single_image) {
													?><img src="<?php echo $single_image; ?>" /><?php
												}
												?>
											</div><?php
										}
										$chart_head_lines[] = 8;
									}
								?>
									<?php
								$chart_starting_page_num = $page_num;
								
								$dynamic_lines_counter = $dynamic_lines_counter + max($chart_head_lines); // if category has image then height	= approx 6 product TRs
						}

						?>
						<table id="example" class="charttable table table-hover" border=0 style="/* table-layout:fixed; */">
							<thead>
								<tr>
								<?php
									$custom_columns = custom_columns($curr_cat->term_id);
									
									if(!empty($custom_columns)) {
										foreach($custom_columns["head"] as $single_col_head) {
											$col_width = "";
											if($single_col_head == "Image") {
												$col_width = "15%";
											}
											echo '<th align="center" width="'.$col_width.'">'.strip_tags($single_col_head).'</th>';
										}
									}
									else {
										echo $table_head;
									}
									// $dynamic_lines_counter++; // increase counter by one for thead
									if(!empty($column_head_lines)) {
										$dynamic_lines_counter = $dynamic_lines_counter + max($column_head_lines); // increase counter by max lines in thead
									} else {
										$dynamic_lines_counter = $dynamic_lines_counter + 1; // increase counter by max lines in thead
									}
										
								?>
								</tr>
							</thead>
							<tbody>
					<?php
				}

				$has_any_attr = false;
				ob_start();
					if(!empty($custom_columns)) {
						$has_any_attr = true;
						$text_lines_in_row = array(1);
						foreach($custom_columns["cols"] as $single_product_col) {

							if($single_product_col == "featured_image") {
								$col_val = get_the_post_thumbnail( $product->get_id(), 'thumbnail' );
							}
							elseif($single_product_col == "sku") {
								$col_val = $product->get_sku();
							}
							elseif($single_product_col == "title") {
								$col_val = $product->get_title();
							}
							elseif($single_product_col == "title_on_chart_page") {
								if(get_post_meta( $product->get_id(), "title_on_chart_page", true) != ""){
									$col_val = get_post_meta( $product->get_id(), "title_on_chart_page", true);
								}
								else 
									$col_val = $product->get_title();
							}
							elseif(
								($single_product_col == "att_description")
								||
								($single_product_col == "Product Description")
							) {
								if($single_product_col == "att_description")
									$originalText = $product->get_attribute('description');
								elseif($single_product_col == "Product Description")
									$originalText = $product->get_attribute('Product Description');

								// $col_val = $originalText;
								$replaceThis = array(
													" - For Plumbing and Hydraulic Maintenance Applications",
													" - These seals conform to the DIN 3859-1 and DIN 3869 specifications."
												);
								$replaceWith = array(
													"",
													""
												);
								$col_val = str_replace($replaceThis, $replaceWith, $originalText);
							}
							
							$wordwrap_length =  get_wordwrap_length($single_product_col, $col_val, $curr_cat->term_id);
							
							echo "<td class='".$single_product_col."'>";
								if($single_product_col == "featured_image") {
									echo '<a href="'.get_the_permalink().'">';
										echo $col_val;
									echo '</a>';
									$text_lines_in_row[] = 4;
								}
								elseif(($single_product_col == "sku") || ($single_product_col == "title_on_chart_page")) {
									echo '<a href="'.get_the_permalink().'">';
										echo $attribute_val = wordwrap( $col_val, $wordwrap_length, "<br>\n", FALSE );
									echo '</a>';
								}
								else {
										echo $attribute_val = wordwrap( $col_val, $wordwrap_length, "<br>\n", FALSE );
								}

							echo "</td>";

							$text_lines = count(explode("<br>\n", $attribute_val));

							$text_lines_in_row[] = $text_lines;
							
							$text_lines_in_this_tr = $text_lines_arr[$text_lines];
						}
						/* echo "<pre>";
							print_r("text_lines_in_row");
							print_r($text_lines_in_row);
						echo "</pre>";
						die; */

					}
					else {
						$this_product_attributes = $product->get_attributes();
						$this_product_attributes  = dpc_wp_sorted_attr($this_product_attributes);
						$text_lines = 1;
						$text_lines_in_row = array(1);
						?>
						<td>
							<a href="<?php the_permalink(); ?>">
								<?php 
								if(get_post_meta( $product->get_id(), "title_on_chart_page", true) != ""){
									$ttl = wordwrap(get_post_meta( $product->get_id(), "title_on_chart_page", true),22,"<br>\n",FALSE);
								}
								elseif($product->get_sku() != "") {
									$ttl = wordwrap($product->get_sku(),22,"<br>\n",FALSE);
								}
								else {
									$ttl = wordwrap($product->get_title(),22,"<br>\n",FALSE);
								}
								
								
									$text_lines = count(explode("<br>\n", $ttl));
									$text_lines_in_row[] = $text_lines;

								echo $ttl;
								?>
							</a>
						</td>
						<?php
						/* foreach ( $head_attributes_order as $heading_attribute_key=>$heading_attribute ) {
							if(
								($this_product_attributes[$heading_attribute_key]['name'] == "pa_number")
								||
								($this_product_attributes[$heading_attribute_key]['name'] == "Stock")
							) {
								continue;
							}

							$att_name = $this_product_attributes[$heading_attribute_key]['name'];
							?>
							<td>
							<?php
						
							if(isset($this_product_attributes[$heading_attribute_key]))
							{
								$attribute = $this_product_attributes[$heading_attribute_key];
										if ( $attribute['is_taxonomy'] ) {

											$values = wc_get_product_terms( $product->get_id(), $attribute['name'], array( 'fields' => 'names' ) );
											$attribute_v = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
												
											if($attribute_v != "")
											{
												$has_any_attr = true;
												
												$att_val = str_replace($string_to_be_replaced, $string_to_be_replaced_with, $attribute_v);
												// $wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
											}

										}
										else {
											$has_any_attr = true;

											$att_val = implode(", ",$attribute['options']);
										}
										$wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
										echo $attribute_val = wordwrap( $att_val, $wordwrap_length, "<br>\n", FALSE );	

										$text_lines = count(explode("<br>\n", $attribute_val));
										// $text_lines_in_row[] = $text_lines_arr[$text_lines];
										$text_lines_in_row[] = $text_lines;
										
										$text_lines_in_this_tr = $text_lines_arr[$text_lines];

							}
							else
							{
								echo "-";
								$text_lines_in_row[] = 1;

								$text_lines_in_this_tr = $text_lines_arr[1];
							}
							?>
							</td>
							<?php 
						} */						
						if(!empty($this_product_attributes)) {

							// foreach ( $this_product_attributes as $attribute_key => $attribute ) {
							foreach ( $head_attributes_order as $heading_attribute_key=>$heading_attribute ) {
								if(
									($this_product_attributes[$heading_attribute_key]['name'] == "pa_number")
									||
									($this_product_attributes[$heading_attribute_key]['name'] == "Stock")
								) {
									continue;
								}

								?>
								<td class='thiscell'>
								<?php
							if(isset($this_product_attributes[$heading_attribute_key]))
							{
								$attribute = $this_product_attributes[$heading_attribute_key];

								$text_lines_arr = TRs_height();

										if ( $attribute['is_taxonomy'] ) {

											$values = wc_get_product_terms( $product->get_id(), $attribute['name'], array( 'fields' => 'names' ) );

											$attribute_v = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
												
											if($attribute_v != "")
											{
												$has_any_attr = true;
												
												$att_val = str_replace($string_to_be_replaced, $string_to_be_replaced_with, $attribute_v);
												// $wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
											}

										}
										else {
											$has_any_attr = true;

											$att_val = implode(", ",$attribute['options']);
										}
										$wordwrap_length =  get_wordwrap_length($attribute['name'], $att_val, $curr_cat->term_id);
										echo $attribute_val = wordwrap( $att_val, $wordwrap_length, "<br>\n", FALSE );	

										$text_lines = count(explode("<br>\n", $attribute_val));
										// $text_lines_in_row[] = $text_lines_arr[$text_lines];
										$text_lines_in_row[] = $text_lines;
										
										$text_lines_in_this_tr = $text_lines_arr[$text_lines];
							}
							else
							{
								echo "-";
							}

										?>
								</td>
							<?php 
							}
						}
					}
				$tbody_row_content = ob_get_contents();
				ob_end_clean();
					
				if($has_any_attr)
				{
					$records_in_current_chart++;
					$total_records_on_current_page++;
					
					$dynamic_lines_counter = $dynamic_lines_counter + $text_lines_arr[max($text_lines_in_row)]; // increase counter by textlines
					?><tr><?php echo $tbody_row_content; ?><!--td><?php echo ceil($dynamic_lines_counter)." -- ".$text_lines_arr[max($text_lines_in_row)]." -- ".ceil(max($text_lines_in_row)); ?></td--></tr><?php
				}
				else {
					// comment following if dont want to show products with 0 attributes
					$records_in_current_chart++;
					$total_records_on_current_page++;
					
					$dynamic_lines_counter = $dynamic_lines_counter + $text_lines_arr[max($text_lines_in_row)]; // increase counter by textlines
					?><tr><?php echo $tbody_row_content; ?></tr><?php
				}
				
				// if($count == $records_per_page)
				if(ceil($dynamic_lines_counter) >= $records_per_page)
				{
					?>
							</tbody>
						</table>
						<?php 
						if($type == "print")
						{
						} 
					// $actual_remaining_space = ($records_per_page - ceil($dynamic_lines_counter));
						
					if(
						/* ($total_records_on_current_page >= $lines_on_this_page)
						|| */
						// ($start_new_page_after_this == true)
						// ||
						/* ($total_category_charts_on_page == 2) // showing maximum 2 categories on single page
						|| */
						($dpc_break_page_before_after_this_category == true) // if break page is enabled in category settings
						||
						($dpc_break_page_before_next_category == true) // if break page is enabled in category settings
						||
						(ceil($dynamic_lines_counter) >= ceil($remaining_row_space)) // if break page is enabled in category settings
						||
						((ceil($dynamic_lines_counter) + $minimum_row_space_required_for_table) > ceil($records_per_page)) // 
						||
						($last_chart == true) // if break page is enabled in category settings
						/* ||
						($actual_remaining_space >= $minimum_row_space_required_for_table) // if remaining space is more or equal to min space reaquired to start a new table */
						
					)
					{

						$total_records_on_current_page = 0;
						$total_category_charts_on_page = 0;

						if(
							($dpc_break_page_before_after_this_category == true)
							&&
							($products_shown == $total_products_in_this_cat) // to be shown after last product
						)
						{
							if($dpc_product_line_image_position == "show_below")
							{
								$remaining_TRS_space = get_remaining_TRS_space($single_child_for_chart, $records_per_page);
								show_product_line_image($single_child_for_chart, $remaining_TRS_space);
							}
						}
						?>
					</div><!-- page_content ends -->
					

					<?php
					if($type == "return")
					{
						// pdf_page_footer("{p}");
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					else
					{
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					?>
					</div><!-- single_page div closed1 -->
					<?php
					}
					$containers_open = false;

					$count = 0;
					// $inner_count = 0;
				}
				$count++;
				// $inner_count++;
			endwhile; // end of the loop.
			if($containers_open)
			{
				?>
						</tbody>
					</table>
					<?php 
					if($type == "print")
					{
					}

				if(
					/* ($total_records_on_current_page >= $lines_on_this_page)
					|| */
					// ($start_new_page_after_this == true)
					// ||
					/* ($total_category_charts_on_page == 2)
					|| */
					($dpc_break_page_before_after_this_category == true) // if break page is enabled in category settings
					||
					($dpc_break_page_before_next_category == true) // if break page is enabled in category settings
					||
					(ceil($dynamic_lines_counter) >= ceil($remaining_row_space)) // if break page is enabled in category settings
					||
					($last_chart == true) // if break page is enabled in category settings
					||
					((ceil($dynamic_lines_counter) + $minimum_row_space_required_for_table) > ceil($records_per_page)) // 
				)
				{
					$total_records_on_current_page = 0;
					$total_category_charts_on_page = 0;

					if(
						($dpc_break_page_before_after_this_category == true)
						&&
						($products_shown == $total_products_in_this_cat) // to be shown after last product
					)
					{
						if($dpc_product_line_image_position == "show_below")
						{
							$remaining_TRS_space = get_remaining_TRS_space($single_child_for_chart, $records_per_page);
							show_product_line_image($single_child_for_chart, $remaining_TRS_space);
						}
					}
					?>
				</div>
				<?php


				// echo ("this line1");
					if($type == "return") // no page number, page number will be added according to index page
					{
						// pdf_page_footer("{p}");
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
					else
					{
						pdf_page_footer($page_num, $curr_cat->term_id);
					}
				?>
				</div><!-- single_page div closed -->
				<?php
				}
				/* else {
					echo "in else";
				} */
			}


		$html_content = ob_get_contents();
		ob_end_clean();
		
/* 
echo $html_content;
die;
 */
		
		if($type == "return")
		{

			if($chart_starting_page_num == "")
			{
				$chart_starting_page_num = $page_num_arg;
			}

			return array("start_page" => $chart_starting_page_num, "end_page" => $page_num, "title" => category_title($curr_cat->term_id, $curr_cat->name), "cat_thumb" => $image_category, "html_content" => $html_content, "records_on_this_page" => $total_records_on_current_page, "total_category_charts_on_page" => $total_category_charts_on_page, "dynamic_lines_counter" => $dynamic_lines_counter, "remaining_row_space" => ceil($remaining_row_space));
		}
		elseif($type == "print")
		{
			/* 
			// echo "<br>---------------------------------------------------------------------------------------------------------------------------------------<br>";
			echo $html_content;
			// echo "<br>---------------------------------------------------------------------------------------------------------------------------------------<br>";
			die;
			*/ 
			$cat_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$single_child_for_chart.".html";

			$cat_dir_name = dirname($cat_file_name);
			if (!is_dir($cat_dir_name)) {
			   mkdir($cat_dir_name, 0755, true);
			}

			$myfile = fopen($cat_file_name, "a") or die("Unable to open file!");
			ftruncate($myfile, 0);
			fwrite($myfile, $html_content);
			fclose($myfile);
		}

	}
}


function product_line_seperator() {
	echo '<hr class="sep_section">';
}

function show_product_line_image($single_child_for_chart, $remaining_TRS_space) {
	$one_tr_height_in_px = 35;
	$remaining_space_in_px = $remaining_TRS_space *  $one_tr_height_in_px;

	$dpc_product_line_image_id = get_term_meta( $single_child_for_chart, 'dpc_product_line_image_id', true );
	$product_line_image = wp_get_attachment_image_url( $dpc_product_line_image_id, 'full' );
	?><div class="remaining_space_container" style="height: <?php echo $remaining_space_in_px; ?>px;">
		<img src="<?php echo esc_url( $product_line_image ) ?>"/>
	</div><?php
}

function get_remaining_TRS_space($single_child_for_chart, $records_per_page) {
	$TotalTRsUsed = space_used_by_chart($single_child_for_chart);
	//////////////////////

	$TRs_leftover = $TotalTRsUsed % $records_per_page; // if have single or multiple pages
	
	if($TotalTRsUsed > $records_per_page) // if more than one pages
	{
		$TRs_leftover = $TRs_leftover + 1; // increment for thead
	}
	
	// echo "total ".$TRsUsed." TRs used in ".$single_child_for_chart.". on last page ".$TRs_leftover;
	//////////////////////
	
	$remaining_space = $records_per_page - $TRs_leftover;
	return $remaining_space;
}

function space_used_by_chart($single_child_for_chart) {
	
	// 1.	count TRs for category header
	$category_thumbnail = get_woocommerce_term_meta($single_child_for_chart, 'thumbnail_id', true);
	$image = wp_get_attachment_url($category_thumbnail);

	$category_head_height_TRs = 0;
	if ($image) {
		$category_head_height_TRs = 6;
	}
	
	// 2.	count TRs for category products
	$args = array(
				'post_type'         => 'product',
				'post_status'       => 'publish',
				'posts_per_page'    => -1,
				'order_by'			=> "title",
				'order'				=> "ASC",
				'tax_query'         => array(
					array(
						'taxonomy'  => 'product_cat',
						'field'		=> 'term_id', //This is optional, as it defaults to 'term_id'
						'terms'     => $single_child_for_chart,
						'operator'  => 'IN' // Possible values are 'IN', 'NOT IN', 'AND'.
					)
				)
			);
	$products_tr_count = 1; // first is for thead
	$text_lines_arr = TRs_height();
	$cat_products = new WP_Query($args);
	while (  $cat_products->have_posts() ) {
		$cat_products->the_post();
		global $product;
		$att_desc_val = $product->get_attribute( 'Description' );

		$vals_arr = explode("|", $att_desc_val);
		if(count($vals_arr) == 1)
		{
			if(strlen($vals_arr[0]) >= 85)
			{
				$products_tr_count = $products_tr_count + $text_lines_arr[2];
			}
			else
			{
				$products_tr_count = $products_tr_count + $text_lines_arr[1];
			}
		}
		elseif(count($vals_arr) == 2) // 2 Text lines in one TR = approx 1.5 product TRs space
		{
			$products_tr_count = $products_tr_count + $text_lines_arr[2];
		}
		elseif(count($vals_arr) == 3) // 3 Text lines in one TR = approx 3 product TRs space
		{
			$products_tr_count = $products_tr_count + $text_lines_arr[3];
		}
		elseif(count($vals_arr) == 4) // 4 Text lines in one TR = approx 2.5 product TRs space
		{
			$products_tr_count = $products_tr_count + $text_lines_arr[4];
		}
	}

	///////////////
	$TRsUsed = $category_head_height_TRs + $products_tr_count;
	return $TRsUsed;
	///////////////
}


function get_wordwrap_length($att_name, $att_val, $cat_id) {
	/* if($att_name == "pa_standard-colors") {
		return 12;
	}
	else */if(
			(
				($cat_id == 19)
				||
				($cat_id == 33)
				||
				($cat_id == 28)
				||
				($cat_id == 25)
			)

			&
			(
				($att_name == "title")
			)
		) {
		return 80;
	}
	elseif(
			($att_name == "pa_description")
			||
			($att_name == "Description")
			||
			($att_name == "Product Description")
		) {
		return 60;
	}
	elseif(
			($att_name == "pa_typee")
		) {
		return 60;
	}
	elseif(
			($att_name == "pa_paper-type")
		) {
		return 10;
	}
	else
		return 20;
}

function minimum_row_space_required_for_table($cat) {
	$chart_head_lines = array();
	$thumbnail_id = get_woocommerce_term_meta( $cat->term_id, 'thumbnail_id', true );
	$image_category = wp_get_attachment_url( $thumbnail_id );
	if($image_category != "")
	{
		$chart_head_lines[] = 6;
	}
	
	
	$cat_title = wordwrap(category_title($cat->term_id, $cat->name),32,"<br>\n",FALSE);

	$title_lines = (count(explode("<br>\n", $cat_title)) * 1.5);
	
	$text_lines_arr = TRs_height();
	// $title_lines = $text_lines_arr[$title_lines];

	$desc_lines = 0;
	if($cat->description != "")
	{
		$wordwrap_for_chart_head_description = wordwrap_for_chart_head_description($cat);
		$desc = wordwrap(strip_tags($cat->description),$wordwrap_for_chart_head_description,"<br>\n",FALSE);

		// $desc_lines = count(explode("<br>\n", $desc));
		// $desc_lines = count(explode("<br>\n", $desc));
		$desc_lines = $text_lines_arr[count(explode("<br>\n", $desc))];
	}
	$chart_head_lines[] = ($title_lines + $desc_lines) + 3; // 2 = seperatorline + th + first td

	return ceil(max($chart_head_lines));
	// minimum space required to start a new chart on same page (category head(6) + thead(count) + tr(1) )
}

function TRs_height() {
	$text_lines_arr = array(
						1 => 1,
						2 => 1.5,
						// 3 => 2,	// medium header footer
						3 => 2,	// short header footer
						4 => 2.5,
						5 => 3,
						6 => 3.5,
						7 => 4,
						8 => 4.5,
						9 => 5.5,
						10 => 6.5,
						11 => 7,
						12 => 7.5,
						13 => 8,
						14 => 8.5,
						15 => 9,
						16 => 9.5,
						17 => 10,
						18 => 10.5,
						19 => 11,
						20 => 11.5
					);
	return $text_lines_arr;
}

function wordwrap_for_chart_head_description($cat) {
	if($cat->term_id == 10338) {
		return 100;
	} else {
		return 70;
	}
}
	
function categories_order() {
	return array(26, 22, 33, 20, 28, 19, 24, 23, 31, 29, 30, 27, 32);	//  can include PDF content page IDs too

}	

function group_ids_by_type(array $ids) {
    $grouped = [
        'product_categories' => [],
        'pages' => [],
    ];

    foreach ($ids as $id) {
        if (is_term($id, 'product_cat')) {
            $grouped['product_categories'][] = $id;
        } elseif (get_post_type($id) === 'page') {
            $title = get_the_title($id);
            $grouped['pages'][] = [
                'ID'    => $id,
                'title' => $title,
            ];
        }
    }

    return $grouped;
}


function array_flatten($array) { 
	if (!is_array($array)) { 
		return FALSE; 
	} 
	$result = array(); 
	foreach ($array as $key => $value) { 
		if (is_array($value)) { 
			$result = array_merge($result, array_flatten($value)); 
		} 
		else { 
			// $result[] = $value; 
			$result[] = $key; 
		} 
	} 
	return $result; 
}

function generate_catgory_index_page($category_index_info_arr, $increment) {
	$page_num = 2;
	?><div class="single_page category_index_page small_page_title">
		<?php pdf_page_header( "Category Index" ); ?>
		<img src="<?php echo site_url(); ?>/wp-content/uploads/Catalog-Index-Updated-scaled.jpg" />
		<div class="category_index_grids">
			<?php
			foreach($category_index_info_arr as $single_cat_grid) {
				?><div class="category_index_grid">
					<div class="category_index_title"><?php echo $single_cat_grid["title"]; ?></div>
					<div class="category_index_range">
						<?php 
							echo "Pgs. ".$single_cat_grid["starts_on_page"] + $increment." - ".$single_cat_grid["ends_on_page"] + $increment; ?></div>
				</div><?php
			}
			?>
		</div>
		<div class="footer_content category_index_page_footer">
			<div class="contact_info_container">
				<div class="contact_ico">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/email_ico.png" style="height: 30px; width: auto"> &nbsp; <a href="mailto:info@acmemills.com">info@acmemills.com</a>
				</div>
				<div class="contact_ico">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phone_ico.png" style="height: 30px; width: auto"> &nbsp; <a href="tel:+18005218565">(800) 521-8565</a>
				</div>
			</div>
			<div class="page_num"><?php echo $page_num; ?></div>
			<div class="date_stamp_container"><?php echo date("F j, Y")?></div>
		</div>		
	</div><?php 
}

function custom_columns($single_child_for_chart) {
	if(
		($single_child_for_chart == 19)
		||
		($single_child_for_chart == 33)
		||
		($single_child_for_chart == 28)
		||
		($single_child_for_chart == 25)
	) {
		$custom_cols = array(
							"head" => array("Part Number", "Product"),
							"cols" => array("sku", "title")
						);
	}
	else {
		$custom_cols = array();
	}
	
	return $custom_cols;
}

function category_title($cat_id, $cat_name) {
	if($cat_id == 1723) {
		return "Adapters BSPP, BSPT, SAE & JIC, and more.";
	}
	else {
		return $cat_name;
	}
}

function categories_tobe_saved_as_pdf() {
	// used in product lines and full catalog files generation
	return array(30, "full_catalog");
}


function flatten(array $array) {
	return iterator_to_array( new \RecursiveIteratorIterator(new \RecursiveArrayIterator($array)) );
}

function get_sorted_products_array($args) {

	$query = new WP_Query( $args );
	$category_id = "";
	if(isset($args["tax_query"][0]["terms"]))
	{
		$category_id = $args["tax_query"][0]["terms"];
	}

	$products_custom_array = array();
	$sorted_product_ids_arr = array();
	$product_attribute_keys = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() )
		{
			$query->the_post();
			global $product;
			$attributes = $product->get_attributes();

			$single_product_array["p_number"] = get_the_title();
			
			foreach ( $attributes as $attribute ) {
				
				if($attribute['name'] != "pa_number")
				{
					$product_attribute_keys[] = $attribute['name'];
					if ( $attribute['is_taxonomy'] ) {
						$values = wc_get_product_terms( $product->id, $attribute['name'], array( 'fields' => 'names' ) );

						if($values[0] == 'LR' )
						{
							$replacements = array(0 => "LR");
							$replacements2 = array(0 => "L");
							$values = array_replace($values, $replacements, $replacements2);
						}
						else if($values[0] == 'SR' )
						{
							$replacements = array(0 => "SR");
							$replacements2 = array(0 => "S");
							$values = array_replace($values, $replacements, $replacements2);
						}

						$att_val = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );

					} else {
						// Convert pipes to commas and display values
						$values = array_map( 'trim', explode( WC_DELIMITER, $attribute['value'] ) );
						$att_val = apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $attribute, $values );
					}
		
					// $att_val = str_replace(array("&#8243;"), array(""), $att_val);
					$single_product_array[$attribute['name']] = $att_val;
				}
			}

			$single_product_array["product_id"] = get_the_ID();
			
			// $products_custom_array[get_the_ID()] = $single_product_array;
			$products_custom_array[] = $single_product_array;
		}

		$product_attribute_keys = array_unique($product_attribute_keys);

		if(!isset($args["orderby"]) and ($args["orderby"] != "menu_order"))
		{		

			usort($products_custom_array, function($a, $b) {
				$product_attribute_keys = $a;
				// unset element which we don't need to be sorted
				unset($a['p_number']);
				unset($a['product_id']);
				unset($b['p_number']);
				unset($b['product_id']);
				
				// te sort with array of keys
				return $a
					   <=>
					   $b;
			});
		}

	}
	wp_reset_postdata();     // Restore original Post Data
	
	$final_array = array();
	foreach($products_custom_array as $single)
	{
		$final_array[] = $single;
	}
	return $final_array;
}



// create "Catalog is loading" page on plugin activation
// Hook into plugin activation
register_activation_hook( __FILE__, 'create_catalog_is_loading_page' );

function create_catalog_is_loading_page() {
    // Define page details
    $page_title   = 'Catalog is Loading';
    $page_slug    = 'catalog-is-loading';
    $page_content = '<div class="blinking-text"><center><h1>Please wait -- Catalog is loading</h1></center></div>[create_and_load_PDF_using_ajax]';

    // Check if page already exists by slug
    $page = get_page_by_path( $page_slug );

    if ( ! $page ) {
        // Page doesn't exist, create it
        $new_page_id = wp_insert_post( array(
            'post_title'   => $page_title,
            'post_name'    => $page_slug,
            'post_content' => $page_content,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );

        if ( ! is_wp_error( $new_page_id ) ) {
            // Optionally store the page ID for future reference
            update_option( 'catalog_is_loading_page_id', $new_page_id );
        }
    }
}



// 1. Add a custom meta box
add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'dpc_custom_checkbox_meta_box',       // ID
        'Select Industries Served',           // Title
        'dpc_custom_checkbox_render',         // Callback
        'product',                             // Post type
        'side',                                // Context
        'default'                              // Priority
    );
});

// 2. Render the checkboxes
function dpc_custom_checkbox_render( $post ) {
    // Retrieve saved industries (array)
    $saved_values = get_post_meta( $post->ID, 'select_industry', true );
    if ( ! is_array( $saved_values ) ) {
        $saved_values = [];
    }

    // Security nonce
    wp_nonce_field( 'dpc_custom_checkbox_nonce_action', 'dpc_custom_checkbox_nonce' );

    // Get industries list from options
    $options = get_option( 'dpc_options' );
    $dpc_industries_list = isset( $options['dpc_industries_list'] ) ? trim( $options['dpc_industries_list'] ) : '';

    if ( ! empty( $dpc_industries_list ) ) {
        $industries_served_array = array_filter( array_map( 'trim', explode( "\n", $dpc_industries_list ) ) );

        echo '<ul>';
        foreach ( $industries_served_array as $single_industry ) {
            $single_industry_arr = array_map( 'trim', explode( ":", $single_industry ) );
            $single_industry_slug = $single_industry_arr[0] ?? '';
            $single_industry_val  = $single_industry_arr[1] ?? $single_industry_slug;

            echo '<li>
                    <label>
                        <input type="checkbox" name="select_industry[]" value="' . esc_attr( $single_industry_slug ) . '" ' . checked( in_array( $single_industry_slug, $saved_values ), true, false ) . ' /> 
                        ' . esc_html( $single_industry_val ) . '
                    </label>
                  </li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No industries found in settings.</p>';
    }
}

// 3. Save the selected industries
add_action( 'save_post_product', function( $post_id ) {
    // Verify nonce
    if ( ! isset( $_POST['dpc_custom_checkbox_nonce'] ) ||
         ! wp_verify_nonce( $_POST['dpc_custom_checkbox_nonce'], 'dpc_custom_checkbox_nonce_action' ) ) {
        return;
    }

    // Prevent autosave overwrite
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Save selected industries as an array
    if ( isset( $_POST['select_industry'] ) && is_array( $_POST['select_industry'] ) ) {
        $selected = array_map( 'sanitize_text_field', $_POST['select_industry'] );
        update_post_meta( $post_id, 'select_industry', $selected );
    } else {
        delete_post_meta( $post_id, 'select_industry' );
    }
});





// get all product by selected industry, and then common categories of those products
function get_common_categories_for_meta( $meta_key, $meta_value ) {
    // Step 1: Get all products that have $industry_slug in saved_industry array
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
		'fields'         => 'ids',
        'meta_query'     => [
            [
                'key'     => $meta_key,
                'value'   => $meta_value,
                'compare' => 'LIKE',
            ]
        ],
    ];

    $product_ids = get_posts( $args );

    if ( empty( $product_ids ) ) {
        return []; // No products found
    }

	// Step 2: Collect categories for each product
	$category_sets = [];
	foreach ( $product_ids as $product_id ) {
		$terms = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'ids' ] );
		if ( empty( $terms ) ) {
			return []; // If any product has no categories, common set is empty
		}
		$category_sets = array_merge( $category_sets, $terms );
	}

	// Get unique IDs
	$unique_category_ids = array_values( array_unique( $category_sets ) );

    return $unique_category_ids; // category IDs
}

?>