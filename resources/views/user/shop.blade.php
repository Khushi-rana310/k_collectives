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
    <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed" data-src="assets/images/breadcamp_bg_1.jpg">
      <div class="container">
        <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Discover Our Beauty Collection</h1>
        <ol class="breadcrumb cs_fs_18 mb-0">
          <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
          <li class="breadcrumb-item active">Products</li>
        </ol>
      </div>
    </div>
    <!-- End Breadcamp -->
    <!-- Start All Products  -->
    <div class="cs_height_80 cs_height_lg_70"></div>
    <div class="container">
      <button class="cs_drawer_btn cs_type_1 cs_accent_bg">
        <svg width="17" height="32" viewBox="0 0 17 32" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M17 15.5833C17 15.221 16.8615 14.8584 16.5849 14.5818L2.41833 0.41517C1.86477 -0.13839 0.968375 -0.13839 0.41517 0.41517C-0.138036 0.968729 -0.13839 1.86512 0.41517 2.41833L13.5802 15.5833L0.41517 28.7484C-0.13839 29.3019 -0.13839 30.1983 0.41517 30.7515C0.968729 31.3047 1.86512 31.3051 2.41833 30.7515L16.5849 16.5849C16.8615 16.3083 17 15.9457 17 15.5833Z" fill="white"></path>
        </svg>        
      </button>
      <div class="cs_products_with_sidebar">
        <div class="cs_filter_widgets">
          <div class="cs_filter_widget">
            <h3 class="cs_filter_widget_title cs_fs_18 cs_normal cs_secondary_font">
              Categories
              <svg width="9" height="5" viewBox="0 0 9 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.434142 5H8.56588C8.95069 5 9.14672 4.52889 8.87082 4.24917L4.80495 0.126978C4.63796 -0.042326 4.36206 -0.042326 4.195 0.126978L0.129129 4.24917C-0.146696 4.52889 0.0493364 5 0.434142 5Z" fill="currentColor"/>
              </svg>                  
            </h3>
            <div class="cs_filter_widget_content">
              <ul class="cs_filter_widget_list cs_mp_0">
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Skincare</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Makeup</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Haircare</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Fragrance</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Makeup Tools</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Bath & Body</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Oral Care</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Nail Care</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Wellness</span>
                  </div>
                </li>
              </ul>
              <span class="cs_more_widget_btn cs_semibold">More Categories</span>
            </div>
          </div>
          <div class="cs_filter_widget">
            <h3 class="cs_filter_widget_title cs_fs_18 cs_normal cs_secondary_font">
              Brands
              <svg width="9" height="5" viewBox="0 0 9 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.434142 5H8.56588C8.95069 5 9.14672 4.52889 8.87082 4.24917L4.80495 0.126978C4.63796 -0.042326 4.36206 -0.042326 4.195 0.126978L0.129129 4.24917C-0.146696 4.52889 0.0493364 5 0.434142 5Z" fill="currentColor"/>
              </svg>                  
            </h3>
            <div class="cs_filter_widget_content">
              <ul class="cs_filter_widget_list cs_mp_0">
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Glowify Beauty</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Luxe Lashes</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>PureGlow</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Radiant Skincare</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>HairLux</span>
                  </div>
                </li>
              </ul>
              <span class="cs_more_widget_btn cs_semibold">More Categories</span>
            </div>
          </div>
          <div class="cs_filter_widget">
            <h3 class="cs_filter_widget_title cs_fs_18 cs_normal cs_secondary_font">
              Price Range
              <svg width="9" height="5" viewBox="0 0 9 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.434142 5H8.56588C8.95069 5 9.14672 4.52889 8.87082 4.24917L4.80495 0.126978C4.63796 -0.042326 4.36206 -0.042326 4.195 0.126978L0.129129 4.24917C-0.146696 4.52889 0.0493364 5 0.434142 5Z" fill="currentColor"/>
              </svg>                  
            </h3>
            <div class="cs_filter_widget_content">
              <div class="cs_price_range cs_light">
                <div class="cs_price_range_in">
                  <div class="cs_price_range_left">
                    <span>Min Price</span>
                    <input type="text" placeholder="$20">
                  </div>
                  <div class="cs_price_range_right">
                    <span>Min Price</span>
                    <input type="text" placeholder="$100">
                  </div>
                </div>
                <button class="cs_btn cs_style_1 cs_medium cs_size_md w-100"><span>APPLY</span></button>
              </div>
            </div>
          </div>
          <div class="cs_filter_widget">
            <h3 class="cs_filter_widget_title cs_fs_18 cs_normal cs_secondary_font">
              Rating
              <svg width="9" height="5" viewBox="0 0 9 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.434142 5H8.56588C8.95069 5 9.14672 4.52889 8.87082 4.24917L4.80495 0.126978C4.63796 -0.042326 4.36206 -0.042326 4.195 0.126978L0.129129 4.24917C-0.146696 4.52889 0.0493364 5 0.434142 5Z" fill="currentColor"/>
              </svg>                  
            </h3>
            <div class="cs_filter_widget_content">
              <ul class="cs_filter_widget_list cs_mp_0">
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>
                      <span class="cs_rating" data-rating="5">
                        <span class="cs_rating_percentage"></span>
                      </span>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>
                      <span class="cs_rating" data-rating="4">
                        <span class="cs_rating_percentage"></span>
                      </span>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>
                      <span class="cs_rating" data-rating="3">
                        <span class="cs_rating_percentage"></span>
                      </span>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>
                      <span class="cs_rating" data-rating="2">
                        <span class="cs_rating_percentage"></span>
                      </span>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>
                      <span class="cs_rating" data-rating="1">
                        <span class="cs_rating_percentage"></span>
                      </span>
                    </span>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="cs_filter_widget">
            <h3 class="cs_filter_widget_title cs_fs_18 cs_normal cs_secondary_font">
              Skin Type
              <svg width="9" height="5" viewBox="0 0 9 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.434142 5H8.56588C8.95069 5 9.14672 4.52889 8.87082 4.24917L4.80495 0.126978C4.63796 -0.042326 4.36206 -0.042326 4.195 0.126978L0.129129 4.24917C-0.146696 4.52889 0.0493364 5 0.434142 5Z" fill="currentColor"/>
              </svg>                  
            </h3>
            <div class="cs_filter_widget_content">
              <ul class="cs_filter_widget_list cs_mp_0">
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Normal Skin</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Dry Skin</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Oily Skin</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Combination Skin</span>
                  </div>
                </li>
                <li>
                  <div class="cs_custom_checkbox">
                    <input type="checkbox">
                    <span>Sensitive Skin</span>
                  </div>
                </li>
              </ul>
              <span class="cs_more_widget_btn cs_semibold">More Categories</span>
            </div>
          </div>
        </div>
        <div class="cs_products_wrap">
          <div class="cs_filter_heading cs_style_1">
            <div class="cs_filter_heading_left">
              <h3>Sort by</h3>
              <select class="cs_custom_select">
                <option value="1">Default sorting</option>
                <option value="1">Sort by popularity</option>
                <option value="2">Sort by latest</option>
                <option value="3">Low to high price</option>
                <option value="4">High to low price</option>
              </select>
            </div>
            <div class="cs_filter_heading_right cs_light">
              <div class="cs_view_box">
                <span>Showing 1 - 16 of 98 results</span>
                <div class="cs_view_box_in">
                  <button type="button" class="cs_list_view">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <g clip-path="url(#clip0_57_2940)">
                      <path d="M22.5 21H1.50001C0.671548 21 0 20.3284 0 19.5C0 18.6716 0.671548 18 1.50001 18H22.5C23.3285 18 24.0001 18.6716 24.0001 19.5C24 20.3284 23.3285 21 22.5 21Z" fill="currentColor"/>
                      <path d="M22.5 13.5H1.50001C0.671548 13.5 0 12.8284 0 12C0 11.1716 0.671548 10.5 1.50001 10.5H22.5C23.3285 10.5 24.0001 11.1715 24.0001 12C24.0001 12.8285 23.3285 13.5 22.5 13.5Z" fill="currentColor"/>
                      <path d="M22.5 5.99996H1.50001C0.671548 5.99996 0 5.32841 0 4.49995C0 3.67149 0.671548 2.99994 1.50001 2.99994H22.5C23.3285 2.99994 24.0001 3.67149 24.0001 4.49995C24.0001 5.32841 23.3285 5.99996 22.5 5.99996Z" fill="currentColor"/>
                      </g>
                      <defs>
                      <clipPath id="clip0_57_2940">
                      <rect width="24" height="24" fill="white"/>
                      </clipPath>
                      </defs>
                    </svg>                                 
                  </button>
                  <button type="button" class="cs_grid_view active">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M21.1875 12.9375H15.75C14.1992 12.9375 12.9375 14.1992 12.9375 15.75V21.1875C12.9375 22.7383 14.1992 24 15.75 24H21.1875C22.7383 24 24 22.7383 24 21.1875V15.75C24 14.1992 22.7383 12.9375 21.1875 12.9375ZM22.125 21.1875C22.125 21.7044 21.7044 22.125 21.1875 22.125H15.75C15.2331 22.125 14.8125 21.7044 14.8125 21.1875V15.75C14.8125 15.2331 15.2331 14.8125 15.75 14.8125H21.1875C21.7044 14.8125 22.125 15.2331 22.125 15.75V21.1875ZM8.25 12.9375H2.8125C1.26169 12.9375 0 14.1992 0 15.75V21.1875C0 22.7383 1.26169 24 2.8125 24H8.25C9.80081 24 11.0625 22.7383 11.0625 21.1875V15.75C11.0625 14.1992 9.80081 12.9375 8.25 12.9375ZM9.1875 21.1875C9.1875 21.7044 8.76694 22.125 8.25 22.125H2.8125C2.29556 22.125 1.875 21.7044 1.875 21.1875V15.75C1.875 15.2331 2.29556 14.8125 2.8125 14.8125H8.25C8.76694 14.8125 9.1875 15.2331 9.1875 15.75V21.1875ZM8.25 0H2.8125C1.26169 0 0 1.26169 0 2.8125V8.25C0 9.80081 1.26169 11.0625 2.8125 11.0625H8.25C9.80081 11.0625 11.0625 9.80081 11.0625 8.25V2.8125C11.0625 1.26169 9.80081 0 8.25 0ZM9.1875 8.25C9.1875 8.76694 8.76694 9.1875 8.25 9.1875H2.8125C2.29556 9.1875 1.875 8.76694 1.875 8.25V2.8125C1.875 2.29556 2.29556 1.875 2.8125 1.875H8.25C8.76694 1.875 9.1875 2.29556 9.1875 2.8125V8.25ZM21.1875 0H15.75C14.1992 0 12.9375 1.26169 12.9375 2.8125V8.25C12.9375 9.80081 14.1992 11.0625 15.75 11.0625H21.1875C22.7383 11.0625 24 9.80081 24 8.25V2.8125C24 1.26169 22.7383 0 21.1875 0ZM22.125 8.25C22.125 8.76694 21.7044 9.1875 21.1875 9.1875H15.75C15.2331 9.1875 14.8125 8.76694 14.8125 8.25V2.8125C14.8125 2.29556 15.2331 1.875 15.75 1.875H21.1875C21.7044 1.875 22.125 2.29556 22.125 2.8125V8.25Z" fill="currentColor"/>
                      </svg>                                
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="cs_height_50 cs_height_lg_50"></div>
          <div class="cs_grid_style_2 cs_products_view cs_style_1 cs_type_1">
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_1.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">GLOWIFY BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Rosewater Hydrating Mist</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span>| 143 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_2.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">LUXE LASHES</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Silk Lash Extensions</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4/5)</span>
                          <span>| 215 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_3.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">PURE GLOW</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Charcoal Detoxifying</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$14.99 <small>16.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(5/5)</span>
                          <span>| 251 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_4.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">RADIANT SKINCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Vitamin C Serum</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span>| 371 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_5.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">HAIR LUX</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Argan Oil Hair Serum</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$12.99 <small>$13.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4/5)</span>
                          <span>| 281 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_6.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">LUMINA BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Dewy Finish Foundation</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$39.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span>| 187 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_7.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">ARTISTRY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Pro-Blend Makeup</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.8/5)</span>
                          <span>| 211 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_8.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">PUREGLOW NATURALS</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Organic Facial Cleanser</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.3/5)</span>
                          <span>| 293 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_9.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">SILK & SHINE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Nourishing Hair Mask</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.7">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.7/5)</span>
                          <span>| 221 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_10.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">CHROMA COSMETICS</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Bold Matte Lipstick</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$14.99 <small>15.25</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.6/5)</span>
                          <span>| 285 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_11.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">GLOWGENIX</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Petroluemeum Jelly</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$39.99 <small>$45.5</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span>| 369 Sold</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_12.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">LUMINOUS COSMETICS</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Eyeshadow Palette</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.8/5)</span>
                          <span>| 183 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_13.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">HYDRALUX</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Hyaluronic Acid Serum</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.3">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.3/5)</span>
                          <span>| 256 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_14.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">CURLS & COILS</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Curl Defining Cream</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.7/5)</span>
                          <span>| 325 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_15.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">INKLINE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Liquid Eyeliner</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$14.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.6">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.6/5)</span>
                          <span>| 198 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
            <div class="cs_grid_col">
              <div class="cs_product_card cs_style_3 cs_radius_12">
                <div class="cs_product_card_in">
                  <div class="cs_product_thumb cs_center">
                    <img src="assets/images/product_16.png" alt="Product">
                    <span class="cs_hover_icon cs_accent_color">
                      <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M25.3019 0H18.1729C17.9505 0 17.7371 0.0883638 17.5798 0.245652C17.4225 0.402941 17.3342 0.61627 17.3342 0.83871C17.3342 1.06115 17.4225 1.27448 17.5798 1.43177C17.7371 1.58906 17.9505 1.67742 18.1729 1.67742H23.2085L15.497 9.03835C15.4173 9.11441 15.3534 9.20541 15.3089 9.30617C15.2643 9.40693 15.2401 9.51547 15.2375 9.62559C15.235 9.73571 15.2541 9.84527 15.2939 9.94799C15.3336 10.0507 15.3933 10.1446 15.4693 10.2243C15.5454 10.304 15.6364 10.3679 15.7371 10.4124C15.8379 10.4569 15.9464 10.4812 16.0565 10.4837C16.1667 10.4863 16.2762 10.4672 16.3789 10.4274C16.4817 10.3876 16.5756 10.328 16.6552 10.252L24.4632 2.79877V7.96774C24.4632 8.19018 24.5516 8.40351 24.7089 8.5608C24.8662 8.71809 25.0795 8.80645 25.3019 8.80645C25.5244 8.80645 25.7377 8.71809 25.895 8.5608C26.0523 8.40351 26.1406 8.19018 26.1406 7.96774V0.83871C26.1406 0.61627 26.0523 0.402941 25.895 0.245652C25.7377 0.0883638 25.5244 0 25.3019 0Z" fill="currentColor"></path>
                        <path d="M25.3018 17.1935C25.0793 17.1935 24.866 17.2819 24.7087 17.4392C24.5514 17.5965 24.4631 17.8098 24.4631 18.0322V23.1366L16.6689 15.3425C16.5107 15.1897 16.2989 15.1052 16.079 15.1071C15.8591 15.109 15.6487 15.1972 15.4932 15.3527C15.3377 15.5082 15.2495 15.7186 15.2476 15.9385C15.2457 16.1584 15.3302 16.3702 15.483 16.5284L23.2771 24.3226H18.1727C17.9503 24.3226 17.737 24.4109 17.5797 24.5682C17.4224 24.7255 17.334 24.9388 17.334 25.1613C17.334 25.3837 17.4224 25.597 17.5797 25.7543C17.737 25.9116 17.9503 26 18.1727 26H25.3018C25.5242 26 25.7375 25.9116 25.8948 25.7543C26.0521 25.597 26.1405 25.3837 26.1405 25.1613V18.0322C26.1405 17.8098 26.0521 17.5965 25.8948 17.4392C25.7375 17.2819 25.5242 17.1935 25.3018 17.1935Z" fill="currentColor"></path>
                        <path d="M9.19282 15.7618L1.81804 23.1366V18.0322C1.81804 17.8098 1.72968 17.5964 1.57239 17.4391C1.4151 17.2818 1.20177 17.1935 0.979335 17.1935C0.756895 17.1935 0.543566 17.2818 0.386277 17.4391C0.228989 17.5964 0.140625 17.8098 0.140625 18.0322V25.1612C0.140625 25.3837 0.228989 25.597 0.386277 25.7543C0.543566 25.9116 0.756895 25.9999 0.979335 25.9999H8.10837C8.33081 25.9999 8.54414 25.9116 8.70142 25.7543C8.85871 25.597 8.94708 25.3837 8.94708 25.1612C8.94708 24.9388 8.85871 24.7255 8.70142 24.5682C8.54414 24.4109 8.33081 24.3225 8.10837 24.3225H3.00398L10.3788 16.9477C10.5315 16.7896 10.6161 16.5777 10.6142 16.3578C10.6122 16.1379 10.524 15.9275 10.3685 15.772C10.213 15.6165 10.0027 15.5283 9.78277 15.5264C9.56286 15.5245 9.351 15.609 9.19282 15.7618Z" fill="currentColor"></path>
                        <path d="M3.00398 1.67742H8.10837C8.33081 1.67742 8.54414 1.58906 8.70142 1.43177C8.85871 1.27448 8.94708 1.06115 8.94708 0.83871C8.94708 0.61627 8.85871 0.402941 8.70142 0.245652C8.54414 0.0883638 8.33081 0 8.10837 0H0.979335C0.756895 0 0.543566 0.0883638 0.386277 0.245652C0.228989 0.402941 0.140625 0.61627 0.140625 0.83871V7.96774C0.140625 8.19018 0.228989 8.40351 0.386277 8.5608C0.543566 8.71809 0.756895 8.80645 0.979335 8.80645C1.20177 8.80645 1.4151 8.71809 1.57239 8.5608C1.72968 8.40351 1.81804 8.19018 1.81804 7.96774V2.86335L9.19282 10.2381C9.351 10.3909 9.56286 10.4754 9.78277 10.4735C10.0027 10.4716 10.213 10.3834 10.3685 10.2279C10.524 10.0724 10.6122 9.86205 10.6142 9.64214C10.6161 9.42224 10.5315 9.21038 10.3788 9.05219L3.00398 1.67742Z" fill="currentColor"></path>
                      </svg>
                    </span>                
                  </div>
                  <div class="cs_product_info">
                    <div class="cs_product_info_in">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="shop-v2.html">VELVETEEN BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Matte Setting Powder</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$12.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.4">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.4/5)</span>
                          <span>| 253 Reviews</span>
                        </div>
                      </div>
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="assets/images/icons/cart_white.svg" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"></path>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"></path>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <a href="product-details-v2.html" class="cs_product_link"></a>
              </div>
            </div>
          </div>
          <div class="cs_height_70 cs_height_lg_40"></div>
          <ul class="cs_pagination_box">
            <li>
              <a href="#" class="cs_pagination_arrow cs_pagination_arrow_left cs_center cs_accent_color">
                <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M11 0.96476L11 19.0353C11 19.8904 9.96356 20.326 9.34818 19.7129L0.279353 10.6777C-0.0931162 10.3066 -0.0931163 9.69347 0.279353 9.32222L9.34818 0.286953C9.96356 -0.325993 11 0.109636 11 0.96476Z" fill="currentColor"/>
                </svg>              
              </a>
            </li>
            <li>
              <a class="cs_pagination_item cs_center active" href="#">1</a>
            </li>
            <li>
              <a class="cs_pagination_item cs_center" href="#">2</a>
            </li>
            <li>
              <a class="cs_pagination_item cs_center" href="#">3</a>
            </li>
            <li>
              <span class="cs_pagination_item cs_center">...</span>
            </li>
            <li>
              <a class="cs_pagination_item cs_center" href="#">8</a>
            </li>
            <li>
              <a href="#" class="cs_pagination_arrow cs_pagination_arrow_right cs_center cs_accent_color">
                <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.32057e-07 0.964762L4.21688e-08 19.0353C4.79022e-09 19.8904 1.03644 20.326 1.65182 19.7129L10.7206 10.6777C11.0931 10.3066 11.0931 9.69347 10.7206 9.32222L1.65182 0.286955C1.03644 -0.32599 8.69435e-07 0.109639 8.32057e-07 0.964762Z" fill="currentColor"/>
                </svg>              
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="cs_height_150 cs_height_lg_80"></div>
    <!-- End All Products  -->
    
    <!-- Start Footer Section -->
    <div class="cs_newsletter_2_wrap">
      <div class="container">
        <div class="cs_newsletter cs_style_2 cs_bg_filed cs_radius_16 text-center" data-src="assets/images/newsletter_2.jpg">
          <div class="cs_newsletter_in">
            <h2 class="cs_newsletter_title cs_fs_54 cs_semibold">Subscribe to our newsletter and be the first to know about new arrivals, exclusive offers, and beauty tips.</h2>
            <form action="#" class="cs_subscribe_form">
              <input type="text" placeholder="Enter your email address ...">
              <button class="cs_btn cs_style_1 cs_fs_18 cs_medium">SUBSCRIBE</button>
            </form>
          </div>
          <div class="cs_star_shape_1 cs_accent_strong_color">
            <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.55475 13.7329L4.71528 12.5414C6.58887 12.012 8.29557 11.0096 9.67204 9.63019C11.0485 8.25073 12.0487 6.54034 12.5769 4.66269L13.7659 0.493151C13.8257 0.347273 13.9274 0.222502 14.0581 0.134693C14.1888 0.0468833 14.3426 0 14.5 0C14.6574 0 14.8112 0.0468833 14.9419 0.134693C15.0726 0.222502 15.1743 0.347273 15.2341 0.493151L16.4231 4.66269C16.9513 6.54034 17.9515 8.25073 19.328 9.63019C20.7044 11.0096 22.4111 12.012 24.2847 12.5414L28.4452 13.7329C28.605 13.7783 28.7456 13.8748 28.8457 14.0075C28.9458 14.1403 29 14.3022 29 14.4686C29 14.635 28.9458 14.7969 28.8457 14.9297C28.7456 15.0624 28.605 15.1589 28.4452 15.2043L24.2847 16.3958C22.4111 16.9252 20.7044 17.9276 19.328 19.307C17.9515 20.6865 16.9513 22.3969 16.4231 24.2745L15.2341 28.444C15.1888 28.6041 15.0926 28.745 14.9601 28.8454C14.8276 28.9457 14.6661 29 14.5 29C14.3339 29 14.1724 28.9457 14.0399 28.8454C13.9074 28.745 13.8112 28.6041 13.7659 28.444L12.5769 24.2745C12.0487 22.3969 11.0485 20.6865 9.67204 19.307C8.29557 17.9276 6.58887 16.9252 4.71528 16.3958L0.55475 15.2043C0.395 15.1589 0.2544 15.0624 0.154284 14.9297C0.0541674 14.7969 0 14.635 0 14.4686C0 14.3022 0.0541674 14.1403 0.154284 14.0075C0.2544 13.8748 0.395 13.7783 0.55475 13.7329Z" fill="currentColor"/>
            </svg>              
          </div>
          <div class="cs_star_shape_2 cs_accent_strong_color">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.459103 11.3652L3.9023 10.3791C5.45286 9.94098 6.8653 9.11143 8.00445 7.96981C9.1436 6.82819 9.97135 5.4127 10.4085 3.85878L11.3925 0.408125C11.4419 0.287398 11.5261 0.18414 11.6343 0.11147C11.7425 0.0388 11.8698 0 12 0C12.1302 0 12.2575 0.0388 12.3657 0.11147C12.4739 0.18414 12.5581 0.287398 12.6075 0.408125L13.5915 3.85878C14.0286 5.4127 14.8564 6.82819 15.9956 7.96981C17.1347 9.11143 18.5471 9.94098 20.0977 10.3791L23.5409 11.3652C23.6731 11.4028 23.7895 11.4826 23.8723 11.5924C23.9552 11.7023 24 11.8363 24 11.974C24 12.1117 23.9552 12.2457 23.8723 12.3556C23.7895 12.4655 23.6731 12.5453 23.5409 12.5829L20.0977 13.569C18.5471 14.0071 17.1347 14.8366 15.9956 15.9782C14.8564 17.1198 14.0286 18.5353 13.5915 20.0892L12.6075 23.5399C12.57 23.6724 12.4904 23.789 12.3808 23.872C12.2711 23.9551 12.1374 24 12 24C11.8626 24 11.7289 23.9551 11.6192 23.872C11.5096 23.789 11.43 23.6724 11.3925 23.5399L10.4085 20.0892C9.97135 18.5353 9.1436 17.1198 8.00445 15.9782C6.8653 14.8366 5.45286 14.0071 3.9023 13.569L0.459103 12.5829C0.326896 12.5453 0.210537 12.4655 0.127682 12.3556C0.0448274 12.2457 -7.7486e-07 12.1117 -7.7486e-07 11.974C-7.7486e-07 11.8363 0.0448274 11.7023 0.127682 11.5924C0.210537 11.4826 0.326896 11.4028 0.459103 11.3652Z" fill="currentColor"/>
            </svg>              
          </div>
          <div class="cs_star_shape_3 cs_accent_strong_color">
            <svg width="51" height="51" viewBox="0 0 51 51" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.975594 24.1509L8.29239 22.0555C11.5873 21.1246 14.5888 19.3618 17.0095 16.9358C19.4302 14.5099 21.1891 11.502 22.1181 8.1999L24.209 0.867266C24.3141 0.610722 24.493 0.391297 24.7229 0.236873C24.9528 0.0824499 25.2233 0 25.5 0C25.7767 0 26.0472 0.0824499 26.2771 0.236873C26.507 0.391297 26.6859 0.610722 26.791 0.867266L28.8819 8.1999C29.8109 11.502 31.5698 14.5099 33.9905 16.9358C36.4112 19.3618 39.4127 21.1246 42.7076 22.0555L50.0244 24.1509C50.3053 24.2309 50.5526 24.4004 50.7287 24.6339C50.9047 24.8674 51 25.1521 51 25.4448C51 25.7375 50.9047 26.0221 50.7287 26.2556C50.5526 26.4891 50.3053 26.6587 50.0244 26.7386L42.7076 28.834C39.4127 29.765 36.4112 31.5278 33.9905 33.9537C31.5698 36.3797 29.8109 39.3876 28.8819 42.6897L26.791 50.0223C26.7113 50.3038 26.5421 50.5516 26.3091 50.7281C26.0761 50.9045 25.792 51 25.5 51C25.208 51 24.9239 50.9045 24.6909 50.7281C24.4579 50.5516 24.2887 50.3038 24.209 50.0223L22.1181 42.6897C21.1891 39.3876 19.4302 36.3797 17.0095 33.9537C14.5888 31.5278 11.5873 29.765 8.29239 28.834L0.975594 26.7386C0.694654 26.6587 0.447391 26.4891 0.271325 26.2556C0.0952584 26.0221 -1.43051e-06 25.7375 -1.43051e-06 25.4448C-1.43051e-06 25.1521 0.0952584 24.8674 0.271325 24.6339C0.447391 24.4004 0.694654 24.2309 0.975594 24.1509Z" fill="currentColor"/>
            </svg>              
          </div>
        </div>
      </div>
    </div>
    @endsection