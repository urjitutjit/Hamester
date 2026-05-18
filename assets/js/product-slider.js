//[product-slider Javascript]
// Author: Tejveer Singh 
//Project:	Hamster India
//Primary use:	Wine & Beer



jQuery(function ($) {
    "use strict";
	
// Masterslider shop
	 var slider = new MasterSlider();
         
        // slider.control('arrows');  
        slider.control('thumblist' , {autohide:false ,dir:'h',arrows:false, align:'bottom', width:150, height:150, margin:5, space:5});
     
        slider.setup('masterslidershop' , {
            width:540,
            height:500,
            space:5,
            view:'scale'
        });
	
});// End of use strict