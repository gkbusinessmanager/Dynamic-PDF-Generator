<?php
include('../../../wp-load.php');


//////////process code//////////
$starttime = time();
////////////////////////////////


$options = get_option( 'dpc_options' );

global $wpdb;
$args = array(
	'post_type'             => 'product',
	'post_status'           => 'publish',
	'posts_per_page'        => -1,
	'orderby'     			=> 'modified',
	'order'       			=> 'DESC',
	/* 'tax_query'             => array(
		array(
			'taxonomy'      => 'product_visibility',
			'field'         => 'slug',
			'terms'         => 'exclude-from-catalog', // Possibly 'exclude-from-search' too
			'operator'      => 'NOT IN'
		)
	) */
);
$products = new WP_Query($args);

while (  $products->have_posts() ) : $products->the_post();
	
	//////////process code//////////
	// stop after 3 minutes
	if((time() - $starttime) > (60*3))
	{
		ob_end_clean();
		echo "Process Timed Out. Ending Process!";
		exit;
	}
	// proc_terminate($process);
	////////////////////////////////

	$product_id = get_the_ID();
	$product = wc_get_product( $product_id );

/* if(
	($product_id != 411)
)
{
	continue;
} */
	
	$html_created = get_post_meta($product_id, "html_created", true);
	$html_create_date = get_post_meta($product_id, "html_create_date", true);
	$last_modification = strtotime($product->get_date_modified());
	
	$create_html = false;
	if(!$html_created)
	{
		$create_html = true;
		$html_create_date = 0;
	}
	if(($last_modification >= $html_create_date))
	{
		$create_html = true;
	}

	$create_html = true;
	if($create_html)
	{

		ob_start();
		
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
			<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
			<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap.css' type='text/css' media='all' />
			<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/html_chart_styles.css?v=<?php echo time(); ?>' type='text/css' media='all' />
			<link property rel='stylesheet' id='fonts-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>fonts/style.css?v=<?php echo time(); ?>' type='text/css' media='all' />
			<!--link rel="preconnect" href="https://fonts.googleapis.com">
			<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
			<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"-->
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
			$page_num = 1;
			echo get_product_details( get_the_ID(), $page_num);

		$html_content = ob_get_contents();
		ob_end_clean();
		
		
		$product_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/p_".$product_id.".html";
		// echo "<br>product_file_name = ".$product_file_name;

		$cat_dir_name = dirname($product_file_name);
		if (!is_dir($cat_dir_name)) {
		   mkdir($cat_dir_name, 0755, true);
		}


		/*
		// echo "<br>-------------------------------------------------------------------------------------------------------------------------------------------<br>";
		// echo $product_id."<br>";
		echo $html_content;
		// echo "<br>-------------------------------------------------------------------------------------------------------------------------------------------<br>";
		die;
		*/

		$myfile = fopen($product_file_name, "a") or die("Unable to open file!");
		ftruncate($myfile, 0);
		fwrite($myfile, $html_content);
		fclose($myfile);

		update_post_meta($product_id, "html_created", true);
		update_post_meta($product_id, "html_create_date", time());
		/* 
		die;
		*/ 
	}
	/* else
	{
		echo "no need to create file";
	} */
	
endwhile; // end of the loop.
echo "Done";