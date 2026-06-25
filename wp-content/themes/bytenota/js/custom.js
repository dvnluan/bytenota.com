/*
 * Custom v4.2
 */

( function( $ ) {

	var bytenota = {

		topMenuInit: function() {
		    var container = $('#menu-topmenu'),
		    	totalOfMenuItems = $('#menu-topmenu .menu-item').length;

		   	var adjustItemWidth = function(widthDevice) {
		   		if (widthDevice >= 975) { // 975 ~ 991 media query width device css
		        	var itemWidth = container.width() / totalOfMenuItems;
		        	$('#menu-topmenu .menu-item').css('width', itemWidth);
		        } else {
		        	$('#menu-topmenu .menu-item').attr('style', '');
		        }
		   	};

		   	// adjust menu items width on page init
		   	adjustItemWidth($(window).width());

		   	// adjust menu items width on window resize
	      	$(window).on('resize', function(event) {
		        var widthDevice = $(this).width();
		        adjustItemWidth(widthDevice);
		    });

		},

		toggleMenuInit: function() {
			$('#toggle-menu-control .toggle-menu-icon').on('click', function(event) {
				$('#top-site-navigation').slideToggle();
				event.preventDefault();
			});
		},
		
		stickyAds3: function() {
			var sticky = new Sticky('#sticky_ad3', {
				marginTop: 55
			});
		}

	};

	// Document Ready
	$( document ).ready( function() {
	    bytenota.topMenuInit();
	    bytenota.toggleMenuInit();
		bytenota.stickyAds3();
	} );

} )( jQuery );
