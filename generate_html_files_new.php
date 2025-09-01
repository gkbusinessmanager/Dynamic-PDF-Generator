<?php
include('../../../wp-load.php');

$parent_directory_of_root = realpath(ABSPATH . '/..');
require $parent_directory_of_root.'/vendor/autoload.php';
use Knp\Snappy\Pdf;


$generate = "chartpages";
if(isset($_REQUEST["generate"]) && ($_REQUEST["generate"] != ""))
{
	$generate = $_REQUEST["generate"];
}


//////////process code//////////
$starttime = time();
////////////////////////////////


global $wpdb;

$cat_id = 0;
/////////////////////
/////////////////////
/////////////////////
/////////////////////
	
	/* if($generate == "product_line") { */
		/* $args = array(
			'taxonomy' => 'product_cat',
			'orderby'    => 'include',
			'include'    => categories_order() //exact order id
		); */
		$args = array(
			'taxonomy' => 'product_cat',
			// 'include' => array(24),
			'exclude' => array(10416)
		);
	/* }
	else {
		$args = array(
			'taxonomy' => 'product_cat',
			// 'orderby' => 'parent',
			'parent' => $cat_id,
			// 'orderby' => 'name',
			'order' => 'ASC'
		);
	} */
	$categories = get_categories($args);

	$categories_tobe_saved_as_pdf = array();
	// if(isset($_REQUEST["save_as"]) and ($_REQUEST["save_as"] == "pdf")) {
		$categories_tobe_saved_as_pdf = categories_tobe_saved_as_pdf();
	// }

	$c_arr = array();
	foreach($categories as $single_cat)
	{
		/* // generating product lines of 24 cat only for testing starts
			$product_parent_categories_all_hierachy = get_ancestors( $single_cat->term_id, 'product_cat' );  

			$last_parent_cat = array_slice($product_parent_categories_all_hierachy, -1, 1, true);

			if($generate == "product_line") {
				if($last_parent_cat[0] <> 24) { 
					continue;
				}
			}
		// generating product lines of 24 cat only for testing ends */
		
		$end_child_cats = array();

		$child_args = array(
			'taxonomy' => 'product_cat',
			// 'orderby' => 'parent',
			'parent' => $single_cat->term_id,
			'exclude' => array(437, 416), // Internal Skive Tools, PRE-INSTALLATION BODIES (for metric bite-type fittings)
		);
		
		$child_cats = get_categories($child_args);
		if(!empty($child_cats))
		{
			if($generate == "product_line")
			{
				$end_child_cats = get_child_categories($child_cats);
				echo "----------------------------------------------";
				echo "<br>product_line page<br>";
				echo $single_cat->term_id;
				echo "<pre>";
					print_r($end_child_cats);
				echo "</pre>";
				echo "----------------------------------------------";
				$save_as = "html";
				if(!empty($categories_tobe_saved_as_pdf)) {
					if(in_array($single_cat->term_id, $categories_tobe_saved_as_pdf)) {
						$save_as = "pdf";
					}
				}

				// generate_product_line_catalog($single_cat->term_id, $end_child_cats, $save_as);
			}
		}
		else
		{
			$end_child_cats[$single_cat->term_id] = $single_cat->name;
			
			if($generate == "chartpages")
			{
				if($single_cat->term_id == 230) {
					continue;
				}
				if(lines_per_page_chartpage($single_cat->term_id))
				{
					$lines_per_page = lines_per_page_chartpage($single_cat->term_id);
					if(isset($lines_per_page["first_page"]))
					{
						$products_on_first_page = $lines_per_page["first_page"];
					}
					else
					{
						$products_on_first_page = 9;
					}
				}
				else
				{
					$products_on_first_page = 14;
				}
				
				// create_chart_page($single_cat->term_id, 0, $products_on_first_page, "print");


				echo "----------------------------------------------";
				echo "<br>chart page<br>";
				echo $single_cat->term_id;
				echo "<pre>";
					print_r($single_cat->name);
				echo "</pre>";
				echo "----------------------------------------------";
			}
		}
		$category_ids_arr[$single_cat->term_id] = $end_child_cats;
	}
	echo $generate." Generated!";
	die;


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
				$return_cat[$single_child_cat->term_id] = $single_child_cat->name;
			}
		}
		return $return_cat;
	}

	/* $child_keys = array();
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
	
	
	// foreach($child_keys as $single_child)
	foreach($category_ids_arr as $top_parent_category_id => $children_categories )
	{
		//////////process code//////////
		// stop after 3 minutes
		if((time() - $starttime) > (60*3))
		{
			echo "Process Timed Out. Ending Process!";
			exit;
		}
		////////////////////////////////
		
		if($generate == "product_line")
		{
			$save_as = "html";
			if(!empty($categories_tobe_saved_as_pdf)) {
				if(in_array($top_parent_category_id, $categories_tobe_saved_as_pdf)) {
					$save_as = "pdf";
				}
			}

			generate_product_line_catalog($top_parent_category_id, $children_categories, $save_as);
		}
		///
		if($generate == "chartpages")
		{
			$term_children = get_term_children($top_parent_category_id, "product_cat");
			if(!empty($term_children))
			{
				foreach($term_children as $single_child_for_chart) {
					if($single_child_for_chart == 230) {
						continue;
					}
					if(lines_per_page_chartpage($single_child_for_chart))
					{
						$lines_per_page = lines_per_page_chartpage($single_child_for_chart);
						if(isset($lines_per_page["first_page"]))
						{
							$products_on_first_page = $lines_per_page["first_page"];
						}
						else
						{
							$products_on_first_page = 9;
						}
					}
					else
					{
						$products_on_first_page = 14;
					}
					
					create_chart_page($single_child_for_chart, 0, $products_on_first_page, "print");
				}

			}

		}
	
		///
	}
	echo $generate." Generated!";
	die; */

/////////////////////
/////////////////////
/////////////////////
/////////////////////
function generate_product_line_catalog($top_parent_category_id, $children_categories, $save_as) {
	
	/* if($top_parent_category_id <> 24)
	{
		return;
	} */
	
	$by_type="";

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
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link property rel='stylesheet' id='bootstrap-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/bootstrap.css' type='text/css' media='all' />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
	<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __FILE__ ); ?>css/html_chart_styles.css?v=<?php echo time(); ?>' type='text/css' media='all' /-->
	<style>
	.page_header {
		width: 100%;
		background: url(<?php echo $header_image; ?>)!important;
		height: 168px;
		background-size: cover!important;
		background-repeat: no-repeat!important;
		position: absolute;
		top: 0px;
	}
	.page_footer {
		width: 100%;
		height: 360px;
		background: url(<?php echo $footer_image; ?>)!important;
		background-size: contain!important;
		background-repeat: no-repeat!important;
		position: absolute;
		bottom: -15px;
		background-position: bottom!important;
		z-index: -9;
	}
	</style>
	<?php
	// cover page image
	cover_page($top_parent_category_id, $index_page_num);

		
		// to add chart pages of children categories
		$catalog_index_info_arr = array();
		$sub_cat_chart_pages = "";
		$term_children = get_term_children($top_parent_category_id, "product_cat");
		
		$child_args = array(
			'taxonomy' => 'product_cat',
			// 'orderby' => 'parent',
			'parent' => $top_parent_category_id,
			'exclude' => array(437, 416), // Internal Skive Tools, PRE-INSTALLATION BODIES (for metric bite-type fittings)
		);
		
		$exclude_these_cats = array(437, 416);
		foreach($exclude_these_cats as $exclude_this) {
			$keys_to_be_removed = array_keys($term_children, $exclude_this);
			foreach ($keys_to_be_removed as $remove_key) {
				unset($term_children[$remove_key]);
			}
		}
		
		$children_categories = flatten($children_categories);
		
		
		// if(!empty($term_children))
		if(!empty($children_categories))
		{
			
			$index_page_num = 0;
			$products_on_first_page = 14;
			$dynamic_lines_counter = 0;
			$charts_counter = 0;
			$remaining_row_space = 0;
			
				
			// foreach($term_children as $single_child_for_chart_name => $single_child_for_chart) {
			foreach($children_categories as $single_child_for_chart => $single_child_for_chart_name) {


				if($single_child_for_chart == 230)
					continue;
				
				    // if this is empty
					$child = get_term_by( 'id', $single_child_for_chart, 'product_cat' );
					// Skip empty terms
					if( $child->count <= 0 ) {
						continue;
					}

				$return = array();
				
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
				if($charts_counter == count($children_categories))
				{
					$last_chart = true;
					$next_cat = ""; // last category
				}
				else
				{
					// $next_cat = $term_children[$charts_counter];
					$next_cat = $children_categories[$charts_counter];
				}
				
				$return = create_chart_page_on_same_page($single_child_for_chart, $index_page_num, $products_on_first_page, $records_on_last_page, $total_category_charts_on_page, $by_type, $new_product_line_started, $dynamic_lines_counter, $last_chart, $next_cat, $remaining_row_space, "return");

				if(isset($return['records_on_this_page']))
					$records_on_last_page = $return['records_on_this_page'];
				
				$sub_cat_chart_pages .= $return["html_content"];
				
				// $index_page_num = $index_page_num + $return["pages"];
				$index_page_num = $return["end_page"];
				$index_start_page_num = $return["start_page"];
				$index_page_title = $return["title"];
				$cat_thumb = $return["cat_thumb"];
				$total_category_charts_on_page = $return["total_category_charts_on_page"];
				$dynamic_lines_counter = $return["dynamic_lines_counter"];
				$remaining_row_space = $return["remaining_row_space"];


				if($index_start_page_num != "")
				{
					$catalog_index_info_arr[] = array(
													"title" => $index_page_title,
													"cat_thumb" => $cat_thumb,
													"page_number_in_index" => $index_start_page_num
												);
				}
																		
			}
		}
		
		$total_product_cross_reference_pages = 0/* 3 */;

		$catalog_index_info_arr[] = array(
										"title" => "Terms",
										"page_number_in_index" => $index_page_num+$total_product_cross_reference_pages + 1
									);
		
		// print index page
		$increment = 0;
		$total_index_pages = create_index_page($catalog_index_info_arr, $increment, $by_type="", $top_parent_category_id);
		
		//////////////////
		//////////////////
		//////////////////
		//////////////////
		$updated_sub_cat_chart_pages = "";
		preg_match_all('/<div class=\"page_num(.*?)\">(.*?)<\/div>/s',$sub_cat_chart_pages,$vv,PREG_SET_ORDER);

		$replace_this = $replace_with = array();
		foreach($vv as $v)
		{    
			$replace_this[] = $v[0];
			$updated_page_num = ((int)$v[2]+(int)$total_index_pages);
			$replace_with[] = '<div class="page_num">'.$updated_page_num.' </div>';
		}
		
		$updated_sub_cat_chart_pages = str_replace($replace_this, $replace_with, $sub_cat_chart_pages);
		echo $updated_sub_cat_chart_pages;
		//////////////////
		//////////////////
		//////////////////
		//////////////////
	
		// ordering info page
		create_ordering_info_and_terms_page($index_page_num+$total_index_pages+$total_product_cross_reference_pages);

	
		// Terms page
		// create_terms_page();

	$html_content = ob_get_contents();
	ob_end_clean();
	
	
	/* 
	echo $html_content;
	die;
	*/
	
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
		$product_line_arr = get_term_by( 'id', $top_parent_category_id, "product_cat" );
		$product_line_name = $product_line_arr->name;
		$snappy->generateFromHtml($html_content, WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$product_line_name.".pdf", $options, $overwrite);
	}
	elseif($save_as == "html") {
		$cat_file_name = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$top_parent_category_id.".html";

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