    @extends('layout')
    @section('content')
    <div class="cs_site_header_height_1"></div>
    <div class="cs_cart_card_wrap">
      <div class="cs_cart_card">
        <div class="cs_cart_card_head cs_gray_bg">
          <h3 class="mb-0 cs_fs_18 cs_semibold">Your Cart (3)</h3>
          <button class="cs_cart_close">Close</button>
        </div>
        <div class="cs_cart_card_body">
          <div class="cs_cart_card_body_in">
            <ul class="cs_cart_card_list cs_mp_0">
              <li>
                <div class="cs_cart_card_item">
                  <div class="cs_cart_card_item_left">
                    <img src="assets/images/product_1.png" alt="Product">
                  </div>
                  <div class="cs_cart_card_item_right">
                    <h3 class="cs_fs_18 cs_medium">Rosewater Hydrating Mist</h3>
                    <div class="cs_quantity cs_style_1">
                      <button class="cs_quantity_button cs_decrement">
                        <i class="fa-solid fa-minus"></i>                      
                      </button>
                      <span class="cs_quantity_input cs_primary_color cs_medium">1</span>
                      <button class="cs_quantity_button cs_increment">
                        <i class="fa-solid fa-plus"></i>                      
                      </button>
                    </div>
                    <p class="mb-0">1 x <span class="cs_primary_color cs_medium"> $19.99</span></p>
                    <button class="cs_cart_card_item_remove" type="button"><i class="fa-regular fa-circle-xmark"></i></button>
                  </div>
                </div>
              </li>
              <li>
                <div class="cs_cart_card_item">
                  <div class="cs_cart_card_item_left">
                    <img src="assets/images/product_2.png" alt="Product">
                  </div>
                  <div class="cs_cart_card_item_right">
                    <h3 class="cs_fs_18 cs_medium">Charcoal Detoxifying Mask</h3>
                    <div class="cs_quantity cs_style_1">
                      <button class="cs_quantity_button cs_decrement">
                        <i class="fa-solid fa-minus"></i>                      
                      </button>
                      <span class="cs_quantity_input cs_primary_color cs_medium">1</span>
                      <button class="cs_quantity_button cs_increment">
                        <i class="fa-solid fa-plus"></i>                      
                      </button>
                    </div>
                    <p class="mb-0">1 x <span class="cs_primary_color cs_medium"> $14.99</span></p>
                    <button class="cs_cart_card_item_remove" type="button"><i class="fa-regular fa-circle-xmark"></i></button>
                  </div>
                </div>
              </li>
              <li>
                <div class="cs_cart_card_item">
                  <div class="cs_cart_card_item_left">
                    <img src="assets/images/product_3.png" alt="Product">
                  </div>
                  <div class="cs_cart_card_item_right">
                    <h3 class="cs_fs_18 cs_medium">Rosewater Hydrating Mist</h3>
                    <div class="cs_quantity cs_style_1">
                      <button class="cs_quantity_button cs_decrement">
                        <i class="fa-solid fa-minus"></i>                      
                      </button>
                      <span class="cs_quantity_input cs_primary_color cs_medium">0</span>
                      <button class="cs_quantity_button cs_increment">
                        <i class="fa-solid fa-plus"></i>                      
                      </button>
                    </div>
                    <p class="mb-0">1 x <span class="cs_primary_color cs_medium"> $19.99</span></p>
                    <button class="cs_cart_card_item_remove" type="button"><i class="fa-regular fa-circle-xmark"></i></button>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="cs_cart_card_footer">
          <div class="cs_cart_card_subtotal">
            <span>Subtotal:</span>
            <span class="cs_primary_color cs_semibold">$54.97</span>
          </div>
          <a href="cart.html" class="cs_btn cs_style_2 cs_medium cs_type_1 w-100">                                               
            <span>View Cart</span>
          </a>
          <div class="cs_height_10 cs_height_lg_10"></div>
          <a href="checkout.html" class="cs_btn cs_style_1 cs_medium cs_type_1 w-100">                                               
            <span>Checkout</span>
          </a>
        </div>
      </div>
      <div class="cs_cart_overlay"></div>
    </div>
    <!-- End Header Section -->
    <!-- Start Breadcamp -->
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
      <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="assets/images/breadcamp_bg_7.jpg">
        <div>
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Contact Us</h1>
          <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
            <li class="breadcrumb-item active">Contact</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- End Breadcamp -->

    <div class="cs_height_120 cs_height_lg_70"></div>
    <div class="container">
      <div class="cs_contact_section cs_gray_bg_4 cs_radius_10">
        <div class="row align-items-center cs_gap_y_40">
          <div class="col-lg-6">
            <div class="cs_contact_form_wrap">
              <h2 class="cs_fs_36 cs_medium text-uppercase cs_secondary_font">GET IN TOUCH</h2>
              <p class="cs_light">Have a question or need assistance? Feel free to reach out to us by filling out the contact form below. We'll get back to you as soon as possible.</p>
              <form action="#" class="cs_contact_form">
                <div class="row">
                  <div class="col-lg-6">
                    <label class="cs_semibold">Name<span>*</span></label>
                    <input type="text" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-6">
                    <label class="cs_semibold">Email Address<span>*</span></label>
                    <input type="email" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-12">
                    <label class="cs_semibold">Subject<span>*</span></label>
                    <input type="text" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-12">
                    <label class="cs_semibold">Message<span>*</span></label>
                    <textarea cols="30" rows="10" class="cs_form_field"></textarea>
                    <div class="cs_height_30 cs_height_lg_30"></div>
                  </div>
                  <div class="col-lg-12">
                    <button class="cs_btn cs_style_1 cs_fs_18 w-100"><span>SEND MESSAGE</span></button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-xl-5 col-lg-6 offset-xl-1">
            <div class="cs_contact_info cs_radius_8 cs_accent_bg">
              <img src="assets/images/contact_info_img.svg" alt="" class="cs_contact_info_img">
              <h2 class="cs_normal cs_fs_36 cs_white_color cs_secondary_font">CONTACT INFORMATION</h2>
              <p class="cs_white_color cs_light">For immediate assistance, you can contact us directly:</p>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="assets/images/icons/contact_icon_1.svg" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Customer Support</h4>
                  <a href="https://html.laralink.com/cdn-cgi/l/email-protection#5b282e2b2b34292f1b3c37342c323d2275383436" class="cs_light cs_white_color"><span class="__cf_email__" data-cfemail="e0939590908f9294a0878c8f97898699ce838f8d">[email&#160;protected]</span></a>
                </div>
              </div>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="assets/images/icons/contact_icon_2.svg" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Sales Inquiries</h4>
                  <a href="https://html.laralink.com/cdn-cgi/l/email-protection#3a495b565f497a5d56554d535c4314595557" class="cs_light cs_white_color"><span class="__cf_email__" data-cfemail="84f7e5e8e1f7c4e3e8ebf3ede2fdaae7ebe9">[email&#160;protected]</span></a>
                </div>
              </div>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="assets/images/icons/contact_icon_3.svg" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Phone</h4>
                  <a href="tel:+1-800-123-4567" class="cs_light cs_white_color">+1-800-123-4567</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="cs_height_120 cs_height_lg_70"></div>
      <!-- Start Google Map -->
      <div class="cs_map">
        <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96652.27317354927!2d-74.33557928194516!3d40.79756494697628!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3a82f1352d0dd%3A0x81d4f72c4435aab5!2sTroy+Meadows+Wetlands!5e0!3m2!1sen!2sbd!4v1563075599994!5m2!1sen!2sbd" allowfullscreen></iframe>
      </div>
      <!-- End Google Map -->
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
    <!-- Start Footer Section -->
    @endsection