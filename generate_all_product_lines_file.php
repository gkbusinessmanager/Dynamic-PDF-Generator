<?php
include('../../../wp-load.php');

$parent_directory_of_root = realpath(ABSPATH . '/..');
require $parent_directory_of_root.'/vendor/autoload.php';

use Knp\Snappy\Pdf;


//////////process code//////////
$starttime = time();
////////////////////////////////


global $wpdb;
$download = true;
$download_by_indystry = false;
$cat_id = 0;

// if((isset($_REQUEST)) && (!empty($_REQUEST)))
if((isset($_POST)) && (!empty($_POST)))
{
	// download by industries
	if(!empty($_POST["industries"])) {

		$download_by_indystry = true;
		$selected_industries = $_POST["industries"];

		
		// if select indsutries is saved into products 
		$meta_key   = 'select_industry';
		$meta_value = $selected_industries; // can be array item too if meta is stored as serialized array
		$common_cats = get_common_categories_for_meta( $meta_key, $meta_value );

		$common_cats = array_diff($common_cats, array(37)); // exclude new-products category

		$categories = get_terms(
						array(
							'taxonomy'	=>	'product_cat',
							'include'	=>	$common_cats,
							'orderby'	=>	'include'
						)
					);

	}

	// download by selected categories
	// if(!empty($_POST["category_id"]))
	if(!empty($_REQUEST["category_id"]))
	{
		
		if(isset($_REQUEST["request_type"]) && ($_REQUEST["request_type"] == "ajax")) {
			$catsArray = explode("|",$_REQUEST["category_id"]);
		}
		else {
			$catsArray = $_POST["category_id"];
		}

		$categories = get_terms(
						array(
							'taxonomy'	=>	'product_cat',
							'include'	=>	$catsArray,
							'orderby'	=>	'include'
						)
					);
	}

	$generate_pages = false;
	if(!empty($_REQUEST["page_id"]))
	{
		// echo "generate pdf pages";
		$generate_pages = true;
		$PDF_content_pages = $_REQUEST["page_id"];
	}
	
	$download = true;
}
elseif(isset($_REQUEST["page_id"])) {
	$generate_pages = false;
	if(!empty($_REQUEST["page_id"]))
	{
		// echo "generate pdf pages";
		$generate_pages = true;
		$PDF_content_pages = $_REQUEST["page_id"];
	}
	$download = true;
}
else
{
	$by_type="full_catalog";
	
	$categories_tobe_saved_as_pdf = array();
	// if(isset($_REQUEST["save_as"]) and ($_REQUEST["save_as"] == "pdf")) {
		$categories_tobe_saved_as_pdf = categories_tobe_saved_as_pdf();
	// }

	$save_as = "html";
	if(!empty($categories_tobe_saved_as_pdf)) {
		if(in_array("full_catalog", $categories_tobe_saved_as_pdf)) {
			$save_as = "pdf";
		}
	}

	$grouped_ids = group_ids_by_type(categories_order());
	
	$product_categories = array();
	if($grouped_ids["product_categories"]) {
		$product_categories = $grouped_ids["product_categories"];
	}
	
	$generate_pages = false;
	$PDF_content_pages = array();
	if($grouped_ids["pages"]) {
		$generate_pages = true;
		
		foreach($grouped_ids["pages"] as $single_page_details) {
			$PDF_content_pages[] = $single_page_details["ID"];
		}
	}
	// generate single HTML file for all product lines
	$args = array(
		'taxonomy' => 'product_cat',
		/* // 'orderby' => 'parent',
		// 'parent' => $cat_id, */
		'orderby'    => 'include',
		'include'    => $product_categories //exact order id
	);
	$categories = get_categories($args);
	$download = false;
}

	$category_ids_arr = array();
	foreach($categories as $single_cat)
	{
		$end_child_cats = array();

		$child_args = array(
			'taxonomy' => 'product_cat',
			// 'orderby' => 'parent',
			'parent' => $single_cat->term_id,
			// 'exclude' => array(), 
		);
		
		$child_cats = get_categories($child_args);
		if(!empty($child_cats))
		{
			$end_child_cats = get_child_categories($child_cats);
		}
		else
		{
			$end_child_cats[$single_cat->term_id] = category_title($single_cat->term_id, $single_cat->name);
		}
		$category_ids_arr[$single_cat->term_id] = $end_child_cats;
	}


	function get_child_categories($child_cats)
	{
		$return_cat = array();
		foreach($child_cats as $single_child_cat)
		{
			$child_args = array(
				'taxonomy' => 'product_cat',
				// 'orderby' => 'parent',
				'parent' => $single_child_cat->term_id,
			);
			
			$cats = get_categories($child_args);
			if(!empty($cats))
			{
				$return_cat[$single_child_cat->term_id] = get_child_categories($cats);
			}
			else
			{
				$return_cat[$single_child_cat->term_id] = category_title($single_child_cat->term_id, $single_child_cat->name);
			}
		}
		return $return_cat;
	}

	$child_keys = array();
	if(!empty($end_child_cats))
	{
		foreach($end_child_cats as $single_end_child_cat) {
			if(!empty($single_end_child_cat))
			{
				foreach($single_end_child_cat as $single_end_child_key => $single_end_child) {
					$child_keys[] = $single_end_child_key;
				}
			}
		}
	}
/////////////////
/////////////////
/* 
echo "<pre>";
	print_r("PDF_content_pages");
	print_r($PDF_content_pages);
echo "</pre>";
die;
 */

	ob_start();
	?>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap-tables.css' type='text/css' media='all' />
	<?php /*/ ?>
	<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap.css' type='text/css' media='all' />
	<?php /*/ ?>
	<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/html_chart_styles.css?v=<?php echo time(); ?>' type='text/css' media='all' />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
	<?php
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
	
	if(isset($options['dpc_setting_ordring_info_and_terms_position']))
		$dpc_setting_ordring_info_and_terms_position == $options['dpc_setting_ordring_info_and_terms_position'];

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

	$ct = 0;
	// to add chart pages of children categories
	$catalog_index_info_arr = array();
	$ids_in_catalog_index_info_arr = array();
	$category_index_info_arr = array();
		
	$index_page_num = 0;
	$records_on_last_page = 0;
	$dynamic_lines_counter = 0;
	$prev_category_index_key = 0;

	
		// if terms is shown after index page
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


			$catalog_index_info_arr[] = array(
											"title" => "Terms",
											"page_number_in_index" => 1
										);
			$catalog_index_info_arr[] = array(
											"title" => "sep_line",
											"page_number_in_index" => $index_start_page_num
										);

										
			// $index_page_num = $num_of_term_pages;
		}
		
		
		
		
		
	ob_start();


	$loop_count = -1;
	foreach($category_ids_arr as $top_parent_category_id => $children_categories )
	{
		/* if(
			($top_parent_category_id <> 10429)
			&&
			($top_parent_category_id <> 4103)
		) {
			continue;
		} */

		// die;
		//////////process code//////////
		// stop after 3 minutes
		if((time() - $starttime) > (60*3))
		{
			ob_end_clean();
			echo "Process Timed Out. Ending Process!";
			exit;
		}
		////////////////////////////////

		// /* echo generate_product_line_catalog($top_parent_category_id, $children_categories); */ not needed in this file
/////////////////////////////////////////////////////////////////	
	// cover and chart pages start

		$sub_cat_chart_pages = "";
		
		$term_children_all = get_term_children($top_parent_category_id, "product_cat");
		$term_children_non_empty = array();
		// foreach($term_children_all as $t_child) {
		foreach($term_children_all as $single_child_for_chart_name => $single_child_for_chart) {
			if($download_by_indystry == true)
			{
				$industries_for_this_cat = get_term_meta( $single_child_for_chart, 'select_industry', true );
				if(!empty($industries_for_this_cat))
				{
					if(!in_array($selected_industries, $industries_for_this_cat))
					{
						// if no selected industry
						continue;
						// echo $industries_for_this_cat." is not ".$selected_industries;
					}
				}
				else
				{
					// if none industries
					continue;
				}
			}
			
			$term = get_term_by( 'id', $single_child_for_chart, "product_cat" );
			if($term->count > 0)
			{
				$term_children_non_empty[] = $single_child_for_chart;
			}
		}
		
		// print subcategory chart pages
		if(count($category_ids_arr) > 1) {
			$dpc_cover_image_id = get_term_meta( $top_parent_category_id, 'dpc_cover_image_id', true );
			if((wp_get_attachment_image_url( $dpc_cover_image_id, 'full' ) ) && ($top_parent_category_id != ""))
			{
				if($loop_count >= 0) {
					$category_index_info_arr[$loop_count]["ends_on_page"] = $index_page_num;
				}
												
				$cover_cat = get_term($top_parent_category_id, 'product_cat');
				$thumbnail_id = get_woocommerce_term_meta( $cover_cat->term_id, 'thumbnail_id', true );
				$cover_cat_image = wp_get_attachment_url( $thumbnail_id );

				$index_page_num = $index_page_num + 1;
				// cover page image
				cover_page($top_parent_category_id, $index_page_num);
				
												
 				if(!in_array($cover_cat->term_id, $ids_in_catalog_index_info_arr)) {
					$catalog_index_info_arr[] = array(
														"cat_id" => $cover_cat->term_id,
														"main_cover" => "",
														"title" => "<strong>".category_title($cover_cat->term_id, $cover_cat->name)."</strong>",
														"cat_thumb" => $cover_cat_image,
														"page_number_in_index" => $index_page_num
													);
					$ids_in_catalog_index_info_arr[] = $cover_cat->term_id;
				}
												
				$loop_count++;
				$category_index_info_arr[$loop_count] = array(
													"cat_id" => $cover_cat->term_id,
													"title" => category_title($cover_cat->term_id, $cover_cat->name),
													"cat_thumb" => $cover_cat_image,
													"starts_on_page" => $index_page_num
												);

				// echo $sub_cat_chart_pages;
			}
		}


		$term_children = $term_children_non_empty;
		
		$category_ids_flatten = array_flatten($category_ids_arr[$top_parent_category_id]);

/* echo "<pre>";
	print_r($top_parent_category_id." - term_children");
	print_r($term_children);
	print_r("category_ids_flatten");
	print_r($category_ids_flatten);
	print_r("category_ids_arr");
	print_r($category_ids_arr);
echo "</pre>";
die; */
		// if(!empty($term_children))
		if(!empty($category_ids_flatten))
		{

			/* 
			$term_children_order_by_name= array();
			// sort by category name starts
			foreach ($term_children as $t_child) {
				$term = get_term_by( 'id', $t_child, "product_cat" );

				// $namearray[$term->name]= get_term_link( $term->name, "product_cat" );
				$term_children_order_by_name[$term->name]= $t_child;
			}

			ksort($term_children_order_by_name);

			// sort by category name ends */

			$new_product_line_started = true;
			$charts_counter = 0;
			$remaining_row_space = 0;

			// foreach($term_children as $single_child_for_chart) {
			// foreach($term_children_order_by_name as $single_child_for_chart_name => $single_child_for_chart) {
			// foreach($term_children as $single_child_for_chart_name => $single_child_for_chart) {
			foreach($category_ids_flatten as $single_child_for_chart_name => $single_child_for_chart) {
				// echo "<br>single_child_for_chart = ".$single_child_for_chart;
				if(
					($single_child_for_chart == 230)
				) {
					continue;
				}

				$charts_counter++;

				$t_children = get_term_children($single_child_for_chart, "product_cat"); // if current cat has child categories
				if(!empty($t_children))
				{
					continue;
				}
				
				if(lines_per_page($single_child_for_chart, $by_type))
				{
					$lines_per_page = lines_per_page($single_child_for_chart, $by_type);
					if(isset($lines_per_page["first_page"]))
					{
						$products_on_first_page = $lines_per_page["first_page"];
					}
					else
					{
						$products_on_first_page = 16;
					}
				}
				else
				{
					$products_on_first_page = 16;
				}

				$last_chart = false;
				// if($charts_counter == count($term_children))
				if($charts_counter == count($category_ids_flatten))
				{
					$last_chart = true;
					$next_cat = ""; // last category
				}
				else
				{
					// $next_cat = $term_children[$charts_counter];
					$next_cat = $category_ids_flatten[$charts_counter];
				}


					
				$cover_start_page_num = $index_page_num;
				$return = create_chart_page_on_same_page($single_child_for_chart, $index_page_num, $products_on_first_page, $records_on_last_page, $total_category_charts_on_page, $by_type, $new_product_line_started, $dynamic_lines_counter, $last_chart, $next_cat, $remaining_row_space, "return");
				
				if(isset($return['records_on_this_page']))
					$records_on_last_page = $return['records_on_this_page'];
				
				$sub_cat_chart_pages .= $return["html_content"];
				
				$index_page_num = $return["end_page"];
				$index_start_page_num = $return["start_page"];
				$index_page_title = $return["title"];
				$cat_thumb = $return["cat_thumb"];
				$total_category_charts_on_page = $return["total_category_charts_on_page"];
				$dynamic_lines_counter = $return["dynamic_lines_counter"];
				$remaining_row_space = $return["remaining_row_space"];


				if(!in_array($single_child_for_chart, $ids_in_catalog_index_info_arr)) {
					$catalog_index_info_arr[] = array(
														"cat_id" => $single_child_for_chart,
														"title" => $index_page_title,
														"cat_thumb" => $cat_thumb,
														"page_number_in_index" => $index_start_page_num
													);
					$ids_in_catalog_index_info_arr[] = $single_child_for_chart;
				}
					$sep_line = false;


					$new_product_line_started = false;

					
			}

			if($sep_line == false)
			{
				/* $catalog_index_info_arr[] = array(
													"title" => "sep_line",
													"page_number_in_index" => $index_start_page_num
												); */
				$sep_line = true;
			}
		}
			
		// print subcategory chart pages
		if($sub_cat_chart_pages != "")
		{
			// $index_page_num = $index_page_num + 1;
			// cover page image
			// cover_page($top_parent_category_id, $cover_start_page_num);
			/* $catalog_index_info_arr[] = array(
												"title" => $top_parent_category_id,
												// "cat_thumb" => $cat_thumb,
												"page_number_in_index" => $cover_start_page_num
											); */
			echo $sub_cat_chart_pages;
		}
 
 
		// cover and chart pages end
/////////////////////////////////////////////////////////////////		
	}
		
	//////////////////
	//////////////////
	if(!empty($category_ids_arr)) {
		$page_num = $index_page_num;
		$page_num++;
	} else {
		$page_num = 0;
	}
	$PDF_Content_pages_counter = 0;

	// PDF Content pages
	$PDF_content_pages_html = "";
	if($generate_pages == true)
	{

		ob_start();
		foreach($PDF_content_pages as $single_PDF_content_page) {

			if (!function_exists('get_page_html')) {
				$plugin_main_file = WP_PLUGIN_DIR . '/Dynamic-WebPage-PDF/Dynamic-WebPage-PDF.php';
				$plugin_functions_file = WP_PLUGIN_DIR . '/Dynamic-WebPage-PDF/functions/frontend.php';
				if (file_exists($plugin_main_file)) {
					include_once $plugin_main_file;
					include_once $plugin_functions_file;
				}
			}
			
			if (function_exists('get_page_html')) {

				// $page_id = $_REQUEST["generate_webpage_pdf"];
				$page_data = get_page($single_PDF_content_page);

				$page_header_title = str_replace(array("&#8211; PDF Content", " – PDF Content"), array("", ""), $page_data->post_title);
				$cat_thumb = get_the_post_thumbnail_url( $single_PDF_content_page, 'thumbnail' );
				
					$title_class = "";
					if(
						(strlen($page_header_title) > 30)
					)
					{
						$title_class = "small_page_title";
					}
					$options = get_option( 'dpc_options' );
	
					$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
					$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];




				// Safe to use functions/classes from the other plugin
				// echo get_page_html($single_PDF_content_page, false);	// $include_theme_stylesheet = false

				// to load required css, Will not load pages html, Pages html is loaded below to show heder/footers and page numbers according to the currenct PDF
				echo get_page_html($single_PDF_content_page, false, $title_class, $dpc_setting_catalog_header_size, $dpc_setting_catalog_footer_size);	// $include_theme_stylesheet = false
				
				
				/////////////////
				/////////////////
				// Pages html is loaded below to show heder/footers and page numbers according to the currenct PDF

				if($page_data->post_content != "")
				{

					$catalog_index_info_arr[] = array(
													"title" => "<strong>".$page_header_title."</strong>",
													"cat_thumb" => $cat_thumb,
													"page_number_in_index" => $page_num
												);

					$pdf_pages_data = explode('<div class="page-break"></div>', do_blocks($page_data->post_content));
					$total_pages = count($pdf_pages_data);
					foreach($pdf_pages_data as $single_page)
					{
						$PDF_Content_pages_counter++;

						$page_num++;
						?>
						<body id="greatlakesfilters_pages">
							<div id="<?php echo $page_content_id; ?>" class="single_page <?php echo $title_class." ".$dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size;?>"">
								<?php
								// header before content
								// webpage_pdf_page_header();
								pdf_page_header( $page_header_title );
								// main content
								?><div class="page_content">
									<main class='om_theme content'>
										<?php
											// echo apply_filters('the_content', do_shortcode($single_page));
											echo apply_filters('the_content', $single_page);
										?>
									</main>
								</div><?php

								// footer after content
								// webpage_pdf_page_footer($page_num);
								if($by_type == "full_catalog") {
									pdf_page_footer( $page_num + 1 + 1);
								} else {
									pdf_page_footer( $page_num );
								}
								?>
							</div>
						</body>
						<!--div class="page-break"></div-->
						<?php

					}
					// $page_num++;
				}
				/////////////////
				/////////////////
				
			}
		}
		?><style>body#greatlakesfilters_pages .alignfull.row_full_width {
			margin-left: -80px!important;
			margin-right: -80px!important;
		}
		/* body#greatlakesfilters_pages .alignfull.row_full_width > div {
			margin: 0 auto;
			max-width: 89%!important;
		} */
		body#greatlakesfilters_pages strong {
			font-weight: 700;
		}</style><?php
		$PDF_content_pages_html = ob_get_contents();
		ob_end_clean();
		
		// replacing css classes from "Dynamic WebPage PDF" styles, which are commont with "Dynamic PDF Catalog". to avoid css confliction
		$replace_these = array(".single_page", "main {", "body", ".page_header", ".page_footer", ".page_num", ".page_content", ".two_cols", ".three_cols");
		$replace_with = array(".single_PDF_content_page", ".single_PDF_content_page main {", "PDF_content_page_body", ".single_PDF_content_page .page_header", ".single_PDF_content_page .page_footer", ".single_PDF_content_page .page_num", ".single_PDF_content_page .page_content", ".single_PDF_content_page .two_cols", ".single_PDF_content_page .three_cols");
		$PDF_content_pages_html = str_replace($replace_these, $replace_with, $PDF_content_pages_html);

	}

	$index_page_num = $index_page_num + $PDF_Content_pages_counter;
	//////////////////
	//////////////////		


	// die;
	$total_product_cross_reference_pages = 0/* 3 */;

	if(
		(isset($options['dpc_setting_ordring_info_and_terms_position']))
		&&
		($options['dpc_setting_ordring_info_and_terms_position'] == "at_the_end")
	)
	{
		$category_index_info_arr[$loop_count]["ends_on_page"] = $index_page_num+$total_product_cross_reference_pages;

		$catalog_index_info_arr[] = array(
										"title" => "Terms",
										"page_number_in_index" => $index_page_num+$total_product_cross_reference_pages + 1
									);
	}

	$all_cover_and_chart_pages = ob_get_contents();
	ob_end_clean();
		
		
		
		
		
	/* 
	echo "<br><br><br><br><br>PDF_content_pages_html";
	echo $PDF_content_pages_html;
	die;
	*/
		
		
		
		

	
	$dpc_setting_catalog_header_size = $options['dpc_setting_catalog_header_size'];
	$dpc_setting_catalog_footer_size = $options['dpc_setting_catalog_footer_size'];
	// Main Cover page
	if($download_by_indystry == true) // if downloading by industry, show particular industry as main cover
	{
		
		$industry_cover_image = industry_images($selected_industries);
		if( $industry_cover_image != "" ) {
			?><div class="single_page <?php echo $dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size; ?>"><img src="<?php echo esc_url( $industry_cover_image ) ?>" /></div><?php
		}
	}
	else
	{
		if(count($category_ids_arr) > 1) {
			$dpc_setting_catalog_main_cover_id = $options['dpc_setting_catalog_main_cover_id'];
			if( $dpc_setting_catalog_main_cover_image = wp_get_attachment_image_url( $dpc_setting_catalog_main_cover_id, 'full' ) ) {
				?><div class="single_page main_cover_page <?php echo $dpc_setting_catalog_header_size." ".$dpc_setting_catalog_footer_size; ?>"><img src="<?php echo esc_url( $dpc_setting_catalog_main_cover_image ) ?>" /></div><?php
			}
		} else {
			cover_page($top_parent_category_id, "");
		}
	}




	if(!empty($category_ids_arr)) {
		// index page for categories only not for pseudo category pages
		$increment = 0;
		ob_start();
		$total_index_pages = create_index_page($catalog_index_info_arr, $increment, $by_type);
		$index_pages = ob_get_contents();
		ob_end_clean();
		
		/* page numer is adjusted in create_index_page function
		if($by_type == "full_catalog") {
			generate_catgory_index_page($category_index_info_arr, $total_index_pages);
		} */

	
		// echo "total_index_pages = ".$total_index_pages;
		echo $index_pages;
	}
	// die;
	// ordering info page
	if(
		(isset($options['dpc_setting_ordring_info_and_terms_position']))
		&&
		($options['dpc_setting_ordring_info_and_terms_position'] == "after_index")
		&&
		(!empty($category_ids_arr))
	)
	{
		$total_ordering_pages = create_ordering_info_and_terms_page($total_index_pages);
		$total_index_pages = ($total_ordering_pages);
	}
	
	
	// cover and chart pages
	// echo $all_cover_and_chart_pages;
	//////////////////
	//////////////////
	//////////////////
	//////////////////

	// update page numbers in chart pages according to index
	$updated_cover_and_chart_pages = "";
	preg_match_all('/<div class=\"page_num(.*?)\">(.*?)<\/div>/s',$all_cover_and_chart_pages,$vv,PREG_SET_ORDER);
	// echo "<div class='found_pages'>";
	$replace_this = $replace_with = array();
	foreach($vv as $v)
	{    
		$replace_this[] = $v[0];
		// /* echo "v2 = ".(int)$v[2];
		// echo "<br>total_index_pages = ".(int)$total_index_pages;
		// die; * /
		$updated_page_num = ((int)$v[2]+(int)$total_index_pages);
		$replace_with[] = '<div class="page_num">'." ".$updated_page_num.'</div>';
		// echo "<br>".$v[2]." -- ".$v[0];
	}

	$updated_cover_and_chart_pages = str_replace($replace_this, $replace_with, $all_cover_and_chart_pages);
	echo $updated_cover_and_chart_pages;
	//////////////////
	//////////////////
	echo $PDF_content_pages_html;
	//////////////////
	//////////////////
	
	

	// ordering info page
	if(
		(isset($options['dpc_setting_ordring_info_and_terms_position']))
		&&
		($options['dpc_setting_ordring_info_and_terms_position'] == "at_the_end")
		&&
		(!empty($category_ids_arr))
	)
	{
		create_ordering_info_and_terms_page($index_page_num+$total_index_pages+$total_product_cross_reference_pages);
	}



	$all_content = ob_get_contents();
	
	ob_end_clean();
/* 
echo "<pre>";
	print_R("catalog_index_info_arr");
	print_R($catalog_index_info_arr);
echo "</pre>";
*/
/*
if(isset($_REQUEST["testing"]) && ($_REQUEST["testing"] == true)) {
	echo "<br><br><br><br><br>all content";
	echo $all_content;
	die;
}
*/

	if($download == true)
	{
		$temp_file_name = time();
		
		$cat_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/temp/".$temp_file_name.".html";
		
		//
		$PDF_file_name = get_bloginfo( 'name' )." Custom Catalog.pdf";
		if($download_by_indystry == true)
		{
			$industries_for_this_cat = get_term_meta( $single_child_for_chart, 'select_industry', true );
			$PDF_file_name = get_bloginfo( 'name' )." ".$selected_industries.".pdf";
		}
		
		if(($generate_pages == true) && count($PDF_content_pages) == 1) {

			$page_data = get_page($PDF_content_pages[0]);
			$PDF_file_name = str_replace(array("&#8211; PDF Content", " – PDF Content"), array("", ""), $page_data->post_title).".pdf";
		}


		$cat_dir_name = dirname($cat_file_name);
		if (!is_dir($cat_dir_name)) {
		   mkdir($cat_dir_name, 0755, true);
		}

		$myfile = fopen($cat_file_name, "a") or die("Unable to open file!");
		ftruncate($myfile, 0);
		fwrite($myfile, $all_content);
		fclose($myfile);
		
		///
		if(isset($_SERVER["HTTP_REFERER"]))
		{
			$bits = explode('?',$_SERVER['HTTP_REFERER']);
			$REFERER = $bits[0];

			if(isset($_REQUEST["request_type"]) && ($_REQUEST["request_type"] == "ajax")) {
				echo($REFERER."?generate=all_product_lines&fl=".$temp_file_name."&fn=".$PDF_file_name);
			}
			else {
				header("Location:".$REFERER."?generate=all_product_lines&fl=".$temp_file_name."&fn=".$PDF_file_name);
			}
			die;
		}
	}
	else
	{
		if($save_as == "pdf") {

			$parent_directory_of_root = realpath(ABSPATH . '/..');
			$snappy = new Pdf($parent_directory_of_root.'/wkhtmltopdf');
			
			$options = array(
					'page-height' => 279.5, //11.00 inch
					'page-width'  => 215,   //8.5 inch
					'page-size'  => "A4",
					'margin-top'  => 0,
					'margin-left'  => 0,
					'margin-bottom'  => 0,
					'margin-right'  => 0
				);

			$overwrite = true;
			$pdf_file_name = "Heck-Industries-Full-Catalog";
			$snappy->generateFromHtml($all_content, WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$pdf_file_name.".pdf", $options, $overwrite);
			
		}
		else {
			$cat_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/productline.html";

			$cat_dir_name = dirname($cat_file_name);
			if (!is_dir($cat_dir_name)) {
			   mkdir($cat_dir_name, 0755, true);
			}

			$myfile = fopen($cat_file_name, "a") or die("Unable to open file!");
			ftruncate($myfile, 0);
			fwrite($myfile, $all_content);
			fclose($myfile);
			
			echo "Files Generated!";
			die;
		}
	}

/////////////////////
/////////////////////
/////////////////////
/////////////////////



