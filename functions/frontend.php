<?php
$parent_directory_of_root = realpath(ABSPATH . '/..');

require $parent_directory_of_root.'/vendor/autoload.php';
use Knp\Snappy\Pdf;


/////////remove old temp pdf files (files generated dynamically from catalog page)/////////
/** define the directory **/
$temp_dir = WP_CONTENT_DIR."/uploads/html_files_for_pdf/temp/";
/*** cycle through all files in the directory ***/
foreach (glob($temp_dir."*") as $temp_file) {

	/*** if temp_file is 24 hours (86400 seconds) old then delete it ***/
	if(time() - filectime($temp_file) > 86400){
		// echo "remove this temp_file ".$temp_file;
		// echo "<br>";
		unlink($temp_file);
    }
}
///////////////////////////////////////////

function download_pdf_button_on_single_product() {
	global $product;


	if($product->get_attribute( 'pa_item' ) != "")
		$fname = $product->get_attribute( 'pa_item' );
	else
		$fname = $product->get_name();
	
	// And on product pages that have spec sheets, we are going to change the 'Create PDF' button text to: 'Download Catalog Page'
	$spc_sheet_id = get_post_meta($product->get_ID(), 'spc_sheet_id', true);
	if($spc_sheet_id)
	{
		$button_text = "Download Catalog Page";
	}
	else
	{
		$button_text = "Create PDF";
	}


	?>
	<div class="print-link-sinlge-product">
		<a target="_blank" class="btn btn-primary ast-custom-button" href="?generate_pdf=<?php echo $product-> get_ID(); ?>&fn=<?php echo $fname; ?>"><?php echo $button_text; ?></a>
	</div>
	<?php
}

if(isset($_REQUEST['generate_pdf']) && $_REQUEST['generate_pdf'] != "")
{
	generate_pdf_sinlge_product($_REQUEST['generate_pdf']);
}

function generate_pdf_sinlge_product() {
	$product_id = $_REQUEST['generate_pdf'];
	$fn = $_REQUEST['fn'];
	
	$product_file_url = WP_CONTENT_URL."/uploads/html_files_for_pdf/p_".$product_id.".html";
	$product_file_path = WP_CONTENT_DIR."/uploads/html_files_for_pdf/p_".$product_id.".html";
	
	if(file_exists($product_file_path))
	{
		$parent_directory_of_root = realpath(ABSPATH . '/..');
		$snappy = new Pdf($parent_directory_of_root.'/wkhtmltopdf');
		header('Content-Type: application/pdf');
		
		$PDF_file_name = get_bloginfo( 'name' )." ".$fn.".pdf";
		header('Content-Disposition: inline; filename="'.$PDF_file_name.'"'); // to set file name 
		
		$options = array(
				'page-height' => 279.5, //11.00 inch
				'page-width'  => 215,   //8.5 inch
				'page-size'  => "A4",
				'margin-top'  => 0,
				'margin-left'  => 0,
				'margin-bottom'  => 0,
				'margin-right'  => 0
			);

		echo $snappy->getOutput($product_file_url, $options);
		die;
	}
	else
	{
		echo "Bad URL. Please go back and try again.";
		die;
	}
}


function download_pdf_button_on_product_cat_page() {
	if(is_product_category())
	{
		ob_start();
		
		$show_spec_sheet_button = false;
		$spec_sheet_button = "";
		
		$term_children = get_term_children(get_queried_object_id(), "product_cat");
		if(!empty($term_children))
		{
			$button_label = "Download Product Family PDF";
		}
		else
		{
			$button_label = "Create PDF";
			
			// On category pages with spec sheets, we are going to change the 'Create PDF' button text to 'Download Catalog Page'
			$single_product_args = array(
							'post_type' => 'product',
							'order_by' => "title",
							'order' => "ASC",
							'posts_per_page' => 1,
							'tax_query' => array(
												array(
													'taxonomy' => 'product_cat',
													'field'    => 'term_id',
													'terms'    => get_queried_object_id(),
													),
												)
					);

			$single_product_query = new WP_Query( $single_product_args );
			if( $single_product_query->have_posts() ){
				while( $single_product_query->have_posts() ){
					$single_product_query->the_post();
					
					$spc_sheet_id = get_post_meta(get_the_id(), 'spc_sheet_id', true);
					if($spc_sheet_id)
					{
						$spc_sheet_url = wp_get_attachment_url( $spc_sheet_id );
						$button_label = "Download Catalog Page";
						
						$show_spec_sheet_button = true;
						$spec_sheet_button = '<a target="_blank" class="btn btn-primary ast-custom-button product_spec_sheet_button_chart_page" href="'.$spc_sheet_url.'">Spec Sheet</a>';
					}
					else
					{
						$button_label = "Create PDF";
					}
				}
			}
		}
		
		if( is_product_category() ) 
		{
			global $wp_query;
			$cat = $wp_query->get_queried_object();
			$fname = $cat->name;
		}
		?>
		<div class="print-link-product-cat product_line_pdf_button download_pdf_button">
			<?php /*/ ?>
			<a target="_blank" class="btn btn-primary ast-custom-button" href="<?php echo '?generate_pdf_cat='.get_queried_object_id(); ?>&fn=<?php echo $fname; ?>"><?php echo $button_label; ?></a>
			<?php /*/ ?>
			<a target="_blank" class="btn btn-primary ast-custom-button" href="<?php echo site_url().'/catalog-is-loading/?g_pdf_cat='.get_queried_object_id().'&fn='.$fname; ?>"><?php echo $button_label; ?></a>
			<?php
			if($show_spec_sheet_button == true)
			{
				echo $spec_sheet_button;
			}
			?>
		</div>
		<?php
		$return_button = ob_get_contents();
		ob_end_clean();
		echo $return_button;
	}
	// return $return_button;
}
/* function tmp() {
	echo "this temp line";
} */
if(isset($_REQUEST['generate_pdf_cat']) && $_REQUEST['generate_pdf_cat'] != "")
{
	generate_pdf_category($_REQUEST['generate_pdf_cat']);
}

function generate_pdf_category() {
	// echo "generating pdf for category ".$_REQUEST['generate_pdf_cat'];
	$c_id = $_REQUEST['generate_pdf_cat'];
	$fn = $_REQUEST['fn'];

	$cat_file_url = WP_CONTENT_URL."/uploads/html_files_for_pdf/".$c_id.".html";
	$cat_file_path = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$c_id.".html";
	
	if(file_exists($cat_file_path))
	{
		$parent_directory_of_root = realpath(ABSPATH . '/..');
		$snappy = new Pdf($parent_directory_of_root.'/wkhtmltopdf');
		header('Content-Type: application/pdf');
		
		$PDF_file_name = get_bloginfo( 'name' )." ".$fn.".pdf";
		header('Content-Disposition: inline; filename="'.$PDF_file_name.'"'); // to set file name 
		
		$options = array(
					'page-height' => 279.5, //11.00 inch
					'page-width'  => 215,   //8.5 inch
					'page-size'  => "A4",
					'margin-top'  => 0,
					'margin-left'  => 0,
					'margin-bottom'  => 0,
					'margin-right'  => 0
				);

		echo $snappy->getOutput($cat_file_url, $options);
		die;
	}
	else
	{
		echo "Bad URL. Please go back and try again.";
		die;
	}
}

function download_product_family_pdf_button_func($atts) {
	if(is_admin())
	{
		return false;
	}
	
	$shortcode_atts = shortcode_atts( array(
		'type' => ''
	), $atts );
	
	ob_start();

	$button_label = "Download Full Catalog";

	?>
	<div class="print-link-product-cat full_product_line_pdf_button">
		<?php
		if(isset($shortcode_atts["type"]) && ($shortcode_atts["type"] == "loading_screen")) {
			
			$generating_catalog_for = "Heck Industries";
			
			$pdf_file_url = WP_CONTENT_URL."/uploads/html_files_for_pdf/".$generating_catalog_for.".pdf";
			$pdf_file_path = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$generating_catalog_for.".pdf";
			
			$categories_tobe_saved_as_pdf = array();
			$categories_tobe_saved_as_pdf = categories_tobe_saved_as_pdf();

			$button_url = site_url()."/catalog-is-loading/?g_pdf_cat=productline&fn=Heck Industries - Full Catalog";
			if(!empty($categories_tobe_saved_as_pdf)) {
				if(
					(in_array("full_catalog", $categories_tobe_saved_as_pdf))
					&&
					(file_exists($pdf_file_path))
				)
				{
					$button_url = $pdf_file_url;
				}
			}
		?>
			<a target="_blank" class="btn btn-primary" href="<?php echo $button_url; ?>"><?php echo $button_label; ?></a>
		<?php
		}
		else {
		?>
			<a target="_blank" class="btn btn-primary" href="<?php echo '?generate_pdf_cat=productline&fn=Heck Industries - Full Catalog' ?>"><?php echo $button_label; ?></a>
		<?php
		}
		?>
	</div>
	<?php
	$return_button = ob_get_contents();
	ob_end_clean();
	// echo $return_button;
	return $return_button;
}

function PDF_export_selection_form_func( $atts ) {
	if(is_admin())
	{
		return false;
	}
	$shortcode_atts = shortcode_atts( array(
		'type' => ''
	), $atts );
	
	ob_start();
	$cat_id = 0;
	$grouped_ids = group_ids_by_type(categories_order());
	
	$product_categories_to_include = array();
	if($grouped_ids["product_categories"]) {
		$product_categories_to_include = $grouped_ids["product_categories"];
	}
	
	$PDF_content_pages_to_include = array();
	if($grouped_ids["pages"]) {
		$PDF_content_pages_to_include = $grouped_ids["pages"];
	}
	

	$args = array(
		'taxonomy' => 'product_cat',
		// 'orderby' => 'parent',
		'orderby'    => 'include',
		'include'    => $product_categories_to_include, //exact order id
		// 'parent' => $cat_id,
		// 'exclude' => array(10416), // uncategorized
	);
	$unfiltered_categories = get_categories($args);
	$categories = array_filter($unfiltered_categories, function($category) {
		return $category->name !== 'Uncategorized';
	});
	?>
	<link property rel='stylesheet' id='style-css' href='<?php echo plugin_dir_url( __DIR__ ); ?>css/styles.css?v=<?php echo time(); ?>' type='text/css' media='all' />
	<div class="two_cols pdf_export_select">
		<div class="col50 form_container">
			<?php
			if(isset($shortcode_atts["type"]) && ($shortcode_atts["type"] == "loading_screen")) {
				$form_class="category_catalog_with_loading_screen";
				?>
				<form action="<?php echo site_url(); ?>/catalog-is-loading/" class="<?php echo $form_class; ?>" method="post" target="_blank">
			<?php }
			else {
				$form_class="category_catalog";
				?>
				<form action="<?php echo plugin_dir_url( __DIR__ ); ?>generate_all_product_lines_file.php" class="<?php echo $form_class; ?>" method="post" target="_blank">
			<?php } ?>
				<div class="input_group">
					<h3>Custom Catalog Download</h3>
					<div class="field_head">Select Product Line(s) :</div>
					<?php
					// categories as checkboxes
					foreach($categories as $single_parent_category)
					{
						?>
						<div>
							<label>
								<input type="checkbox" name="category_id[]" value="<?php echo $single_parent_category->term_id; ?>"> <?php echo $single_parent_category->name; ?>
							</label>
						</div>
						<?php
					}
					
					// pages as checkboxes
					foreach($PDF_content_pages_to_include as $single_PDF_content_page)
					{
						?>
						<div>
							<label>
								<input type="checkbox" name="page_id[]" value="<?php echo $single_PDF_content_page["ID"]; ?>"> <?php echo $single_PDF_content_page["title"]; ?>
							</label>
						</div>
						<?php
					}
					?>
					<div class="validation_msg">Plese select at least one category to generate catalog.</div>
				</div>
				<input class="btn btn-primary" type="button" value="Generate PDF Catalog">
			</form>
		</div>
		<div class="col50 form_container">
			<div class="input_group">
				<?php
				$options = get_option( 'dpc_options' );
				$dpc_industries_list = isset( $options['dpc_industries_list'] ) ? trim( $options['dpc_industries_list'] ) : '';

				if ( ! empty( $dpc_industries_list ) ) {
					$industries_served_array = array_filter( array_map( 'trim', explode( "\n", $dpc_industries_list ) ) );

					echo '<form action="'.plugin_dir_url( __DIR__ ).'generate_all_product_lines_file.php" method="post" target="_blank">';
					echo '<h3>Industry Specific Catalogs:</h3>';
					echo '<div class="field_head">Select Your Industry :</div>';
					echo '<select name="industries" required="required">
						<option value="">Select Industry</option>';
						foreach ( $industries_served_array as $single_industry ) {
							$single_industry_arr = array_map( 'trim', explode( ":", $single_industry ) );
							$single_industry_slug = $single_industry_arr[0] ?? '';
							$single_industry_val  = $single_industry_arr[1] ?? $single_industry_slug;

							echo '<option value="'.$single_industry_slug.'">'.$single_industry_val.'</option>';
						}
					echo '</select>';
					echo '<div class="validation_msg">Plese select an industry to generate catalog.</div>';

					echo '<input type="submit" value="Download" class="industry_submit_button">
				</form>';

				}
				?>
			</div>
			
			<script>
				jQuery(document).ready(function() {
					jQuery(".<?php echo $form_class; ?> input[name='category_id[]']").change(function(e) {
						var $category_ids = jQuery('.<?php echo $form_class; ?> input[name="category_id[]"]:checked').length;

						/* if($category_ids > 0)
						{
							jQuery('.<?php echo $form_class; ?> .validation_msg').html("");
						} */
					});

					jQuery(".<?php echo $form_class; ?> .btn").click(function(e) {
						e.preventDefault;
						
						// var allChecked = jQuery('.<?php echo $form_class; ?> input[name="category_id[]"]:checked').length === jQuery('.<?php echo $form_class; ?> input[name="category_id[]"]').length;
						var allChecked = jQuery('.<?php echo $form_class; ?> input[type="checkbox"]:checked').length === jQuery('.<?php echo $form_class; ?> input[type="checkbox"]').length;

						if (allChecked) {
							
							// All checkboxes are checked
							console.log("allChecked");

							// to open full catalog PDF file instead of creating new
							window.open(jQuery(".download_product_family_pdf_button a").attr("href"), '_blank');
							
							// to create new PDF for all selected options
							// jQuery(".<?php echo $form_class; ?>").submit();


						} else {
							
							// Not all checkboxes are checked
							console.log("not allChecked");
						
							var $category_ids = jQuery('.<?php echo $form_class; ?> input[name="category_id[]"]:checked').length;
							var $page_ids = jQuery('.<?php echo $form_class; ?> input[name="page_id[]"]:checked').length;

							if(
								($category_ids > 0)
								||
								($page_ids > 0)
							) {
								/* jQuery('.<?php echo $form_class; ?> .validation_msg').html(""); */
								jQuery(".<?php echo $form_class; ?>").submit();
							}
							/* else
							{
								jQuery('.<?php echo $form_class; ?> .validation_msg').html("Plese select atleast one category to generate catalog.");
							} */
						}
					});
				});
			</script>
		</div>
	</div>
	<?php

	$return_form = ob_get_contents();
	ob_end_clean();
	// echo $return_form;
	return $return_form;
}
 
 
 
if(isset($_REQUEST['generate']) && $_REQUEST['generate'] != "")
{
	if(
		($_REQUEST['generate'] != "chartpages")
		&&
		($_REQUEST['generate'] != "product_line")
	){
		generate_pdf_all_product_lines($_REQUEST['generate']);
	}
	
}

function generate_pdf_all_product_lines() {

	$file_name = $_REQUEST['fl'];
	$fn = $_REQUEST['fn'];

	$file_url = WP_CONTENT_URL."/uploads/html_files_for_pdf/temp/".$file_name.".html";
	$file_path = WP_CONTENT_DIR."/uploads/html_files_for_pdf/temp/".$file_name.".html";
	
	if(file_exists($file_path))
	{
		// $snappy = new Pdf('/var/www/vhosts/globepipehanger.com/wkhtmltopdf');
		$parent_directory_of_root = realpath(ABSPATH . '/..');
		
		$snappy = new Pdf($parent_directory_of_root.'/wkhtmltopdf');
		header('Content-Type: application/pdf');
		
		$PDF_file_name = $fn;
		header('Content-Disposition: inline; filename="'.$PDF_file_name.'"'); // to set file name 
		
		$options = array(
					'page-height' => 279.5, //11.00 inch
					'page-width'  => 215,   //8.5 inch
					'page-size'  => "A4",
					'margin-top'  => 0,
					'margin-left'  => 0,
					'margin-bottom'  => 0,
					'margin-right'  => 0
				);

		echo $snappy->getOutput($file_url, $options);
		
		// unlink($file_path);
		die;
	}
	else
	{
		if(isset($_SERVER["HTTP_REFERER"]))
		{
			$bits = explode('?',$_SERVER['HTTP_REFERER']);
			$REFERER = $bits[0];

			header("Location:".$REFERER);
			die;
		}
		echo "Bad URL. Please go back and try again.";
		die;
	}
}


function create_and_load_PDF_using_ajax_func() {
	ob_start();
	?>
	<style>
		@keyframes blink {
			0% {
				opacity: 1;
			}
			50% {
				opacity: 0;
			}
			100% {
				opacity: 1;
			}
		}

		.blinking-text {
			margin-top: 10px;
			animation: blink 2s infinite;
		}
    </style>
	<?php
	if(isset($_POST['category_id'])) { // while generating PDF dynamically
		$pdf_exist = false;
		if(
			(count($_POST['category_id']) == 1)
			&&
			($_POST['category_id'] != "")
		) {
			$cat_id = $_POST['category_id'][0];

			$product_line_arr = get_term_by( 'id', $cat_id, "product_cat" );
			$generating_catalog_for = $product_line_arr->name;
			
			$pdf_file_url = WP_CONTENT_URL."/uploads/html_files_for_pdf/".$generating_catalog_for.".pdf";
			$pdf_file_path = WP_CONTENT_DIR."/uploads/html_files_for_pdf/".$generating_catalog_for.".pdf";
			
			$categories_tobe_saved_as_pdf = array();
			$categories_tobe_saved_as_pdf = categories_tobe_saved_as_pdf();

			if(!empty($categories_tobe_saved_as_pdf)) {
				if(
					(in_array($cat_id, $categories_tobe_saved_as_pdf))
					&&
					(file_exists($pdf_file_path))
				)
				{
					$pdf_exist = true;
				}
			}
		}
		?>
		<script>
			jQuery(document).ready(function() {
				<?php
				if($pdf_exist) {
					?>
					document.location.href = "<?php echo $pdf_file_url; ?>";
					<?php
				}
				else {
					?>
					jQuery.ajax({
						type: "post",
						// dataType: "json",
						url: "<?php echo plugin_dir_url( __DIR__ ); ?>generate_all_product_lines_file.php",
						data: {
							"category_id": "<?php echo implode("|",$_POST['category_id']); ?>",
							"request_type": "ajax",
						},
						success: function(response){
							document.location.href = response;
						}
					});
					<?php
				}
				?>
			});
		</script>
		<?php
	}
	elseif(isset($_GET['g_pdf_cat'])) { // while creating PDF from HTML files
	
		?>
		<script>
			jQuery(document).ready(function() {
				// console.log("<?php echo site_url().'/catalog-is-loading/?generate_pdf_cat='.$_GET['g_pdf_cat'].'&fn='.$_GET['fn']; ?>");
				document.location.href = "<?php echo site_url().'/catalog-is-loading/?generate_pdf_cat='.$_GET['g_pdf_cat'].'&fn='.$_GET['fn']; ?>";
			});
		</script>
		<?php
	}
	$page_content = ob_get_contents();
	ob_end_clean();
	return $page_content;
}
?>