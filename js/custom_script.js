jQuery( function($){
	/* set cols on enable_images_for_table_of_contents change */
	$( document ).ready(function( event ){
		var selected_images_for_table_of_contents = $("select#enable_images_for_table_of_contents").val();
		perform_action_for_images_for_table_of_contents(selected_images_for_table_of_contents);
	});
	$( 'body' ).on( 'change', 'select#enable_images_for_table_of_contents', function( event ){
		var selected_images_for_table_of_contents = $(this).val();
		perform_action_for_images_for_table_of_contents(selected_images_for_table_of_contents);
	});
	
	function perform_action_for_images_for_table_of_contents(selected_opt) {
		
		if(selected_opt == "yes") {
			jQuery('select#table_of_contents_column_amount').removeAttr("disabled");
		}
		else if(selected_opt == "no") {
			jQuery('select#table_of_contents_column_amount').val("one_col").change();
			jQuery('select#table_of_contents_column_amount').attr("disabled", "disabled");
		}
		
	}
	
	
	
	/* show hide selected header/footer images according to dropdowns */
	$( 'body' ).on( 'change', 'select#header_size', function( event ){
		event.preventDefault(); // prevent default
		var selected_header_size = $(this).val();

		show_selected_header_image(selected_header_size);
	});
	$( document ).ready(function( event ){
		var selected_header_size = $("select#header_size").val();
		show_selected_header_image(selected_header_size);
	});
	
	function show_selected_header_image(selected_header_size) {
		$(".header_image_container").hide();
		$("."+selected_header_size+"_image_container").show();
	}


	$( 'body' ).on( 'change', 'select#footer_size', function( event ){
		event.preventDefault(); // prevent default
		var selected_footer_size = $(this).val();

		show_selected_footer_image(selected_footer_size);
	});
	$( document ).ready(function( event ){

		var selected_footer_size = $("select#footer_size").val();
		show_selected_footer_image(selected_footer_size);
	});
	
	function show_selected_footer_image(selected_footer_size) {
		$(".footer_image_container").hide();
		$("."+selected_footer_size+"_image_container").show();
	}
	
/* ////////////////////////////////////////////////////////////////////////////
//////////////////////////// Tall Header Size ////////////////////////////
////////////////////////////////////////////////////////////////////////////
	// on upload button click 
	$( 'body' ).on( 'click', '.dpc-upload-tall', function( event ){
		event.preventDefault(); // prevent default link click and page refresh
		
		const button = $(this)
		const imageId = button.next().next().val();
		
		const customUploader = wp.media({
			title: 'Insert image', // modal window title
			library : {
				// uploadedTo : wp.media.view.settings.post.id, // attach to the current post?
				type : 'image'
			},
			button: {
				text: 'Use this image' // button label text
			},
			multiple: false
		}).on( 'select', function() { // it also has "open" and "close" events
			const attachment = customUploader.state().get( 'selection' ).first().toJSON();
			button.removeClass( 'button' ).html( '<img src="' + attachment.url + '">'); // add image instead of "Upload Image"
			button.next().show(); // show "Remove image" link
			button.next().next().val( attachment.id ); // Populate the hidden field with image ID
		})
		
		// already selected images
		customUploader.on( 'open', function() {

			if( imageId ) {
			  const selection = customUploader.state().get( 'selection' )
			  attachment = wp.media.attachment( imageId );
			  attachment.fetch();
			  selection.add( attachment ? [attachment] : [] );
			}
		})

		customUploader.open()
	
	}); */

////////////////////////////////////////////////////////////////////////////
//////////////////////////// Medium Header Size ////////////////////////////
////////////////////////////////////////////////////////////////////////////
	// on upload button click 
	$( 'body' ).on( 'click', '.dpc-upload', function( event ){
		event.preventDefault(); // prevent default link click and page refresh
		
		const button = $(this)
		const imageId = button.next().next().val();
		
		const customUploader = wp.media({
			title: 'Insert image', // modal window title
			library : {
				// uploadedTo : wp.media.view.settings.post.id, // attach to the current post?
				type : 'image'
			},
			button: {
				text: 'Use this image' // button label text
			},
			multiple: false
		}).on( 'select', function() { // it also has "open" and "close" events
			const attachment = customUploader.state().get( 'selection' ).first().toJSON();
			button.removeClass( 'button' ).html( '<img src="' + attachment.url + '">'); // add image instead of "Upload Image"
			button.next().show(); // show "Remove image" link
			button.next().next().val( attachment.id ); // Populate the hidden field with image ID
		})
		
		// already selected images
		customUploader.on( 'open', function() {

			if( imageId ) {
			  const selection = customUploader.state().get( 'selection' )
			  attachment = wp.media.attachment( imageId );
			  attachment.fetch();
			  selection.add( attachment ? [attachment] : [] );
			}
			
		})

		customUploader.open()
	
	});


/* ////////////////////////////////////////////////////////////////////////////
//////////////////////////// Tall Header Size ////////////////////////////
////////////////////////////////////////////////////////////////////////////
	// on upload button click 
	$( 'body' ).on( 'click', '.dpc-upload-tall', function( event ){
		event.preventDefault(); // prevent default link click and page refresh
		
		const button = $(this)
		const imageId = button.next().next().val();
		
		const customUploader = wp.media({
			title: 'Insert image', // modal window title
			library : {
				// uploadedTo : wp.media.view.settings.post.id, // attach to the current post?
				type : 'image'
			},
			button: {
				text: 'Use this image' // button label text
			},
			multiple: false
		}).on( 'select', function() { // it also has "open" and "close" events
			const attachment = customUploader.state().get( 'selection' ).first().toJSON();
			button.removeClass( 'button' ).html( '<img src="' + attachment.url + '">'); // add image instead of "Upload Image"
			button.next().show(); // show "Remove image" link
			button.next().next().val( attachment.id ); // Populate the hidden field with image ID
		})
		
		// already selected images
		customUploader.on( 'open', function() {

			if( imageId ) {
			  const selection = customUploader.state().get( 'selection' )
			  attachment = wp.media.attachment( imageId );
			  attachment.fetch();
			  selection.add( attachment ? [attachment] : [] );
			}
		})

		customUploader.open()
	
	}); */

	// on remove button click
	$( 'body' ).on( 'click', '.dpc-remove', function( event ){
		event.preventDefault();
		const button = $(this);
		button.next().val( '' ); // emptying the hidden field
		button.hide().prev().addClass( 'button' ).html( 'Upload image' ); // replace the image with text
	});
	
	// show hide fields conditionally
	// on page load
	if($("#dpc_break_page_before_after_this_category").is(':checked'))
	{
		$(".product_line_image_container, .image_position_container").show("slow");
	}
	else {
		$(".product_line_image_container, .image_position_container").hide("slow");
	}
	// on click
	$( 'body' ).on( 'click', '#dpc_break_page_before_after_this_category', function( event ){

		if($(this).is(':checked'))
		{
			$(".product_line_image_container, .image_position_container").show("slow");
		}
		else {
			$(".product_line_image_container, .image_position_container").hide("slow");
		}
	});
	
	
	// validation checks
	$( 'body' ).on( 'submit', '#edittag', function( event ){

		// if page break is enabled
		if($("#dpc_break_page_before_after_this_category").is(':checked'))
		{
			
			$selected_product_line_image_id = $("input[name=dpc_product_line_image_id]").val();
			$selected_product_line_image_position = $("select[name=dpc_product_line_image_position] option:selected").val();
			
			$(".validation_msg").text("");

			$error = 0;
			if($selected_product_line_image_id == "")
			{
				$error++
			}
			if($selected_product_line_image_position == "")
			{
				$error++
			}

			
			// both of the following need be selected together. $error should be 0 or 2 to be submitted
			if(
				($error == 1)
			) {
				
				event.preventDefault();

				$error_container = '';
				if($selected_product_line_image_id == "")
				{
					$(".product_line_image_container .validation_msg").text("Please Upload an Image.");
					$error_container = 'product_line_image_container';
				}
				
				if($selected_product_line_image_position == "")
				{
					$(".image_position_container .validation_msg").text("Please Select a position to display Image.");
					$error_container = 'image_position_container';
				}
					
				if($error_container != "")
				{
					$('html, body').animate({
						scrollTop: ($('.'+$error_container).offset().top - 100)
					}, 2000);
				}
			}
		}

	});
	
	
});