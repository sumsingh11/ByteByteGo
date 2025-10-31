<?php 
$ship_mode = exwoofood_get_option('exwoofood_ship_mode','exwoofood_shpping_options');
$method_ship = exwoofood_get_option('exwoofood_enable_method','exwoofood_shpping_options');
$dine_in = exwoofood_get_option('exwoofood_enable_dinein','exwoofood_shpping_options');
$limit = exwoofood_get_option('exwoofood_autocomplete_limit','exwoofood_shpping_options');
$limit = str_replace(' ', '',$limit)!='' ? json_encode(explode(",",$limit)) : '';
if(($method_ship=='' && $dine_in!='yes') || !exwf_check_open_close_time()){ return;}
$class = '';
$user_address = WC()->session->get( '_user_deli_adress' );
$user_date = WC()->session->get( '_user_deli_date' );
$user_time = WC()->session->get( '_user_deli_time' );
$user_odmethod = WC()->session->get( '_user_order_method' );
//if($user_address == ''){
    //$class = 'ex-popup-active';
//}
global $location;
$loc_sl = exwoofood_loc_field_html($location);
$api = exwoofood_get_option('exwoofood_gg_api','exwoofood_shpping_options');
$cls_method = exwoofood_get_option('exwoofood_cls_method','exwoofood_shpping_options');
$show_datetime = 'no';
$mntimesl = exwoofood_get_option('exwoofood_foodby_timesl');
$cr_url ='';
if($show_datetime == 'yes'){
    $class .= ' exwf-enb-datetime';
    if( exwoofood_get_option('exwoofood_foodby_date')=='yes'){
        $class .= ' exwf-emndate';
        if($mntimesl=='yes'){
            $class .= ' exwf-emndate-time';
        }
    }
    global $wp;
    $cr_url =  home_url( $wp->request );
    $cr_url = apply_filters('exwf_current_link',$cr_url);
    $cr_url = add_query_arg(array('showmt' => 'yes'), $cr_url);
}
?>
<div class="exwf-order-method">
    <script type="text/javascript">
        jQuery(document).ready(function() {
            <?php if($cls_method=='yes' && exwoofood_get_option('exwoofood_enable_loc') !='yes'){?>
                jQuery('body').on('click','.exwf-opcls-info .exwf-method-ct .ex_close',function(event) {
                    jQuery(this).closest('.exwf-opcls-info').remove();
                    sessionStorage.setItem("exwf_cls_method", '1');
                    if(jQuery('.ex-popup-location').length){
                        var $popup_loc = jQuery(".ex-popup-location");
                        $popup_loc.addClass("ex-popup-active");
                    }
                });
                jQuery('body').on('click', '.exwf-opcls-info', function (event) {
                    if (event.target.className == 'exwf-opcls-info ex-popup-active') {
                        jQuery('.exwf-opcls-info').remove();
                        sessionStorage.setItem("exwf_cls_method", '1');
                    }
                });
                var exwf_at_method = sessionStorage.getItem("exwf_cls_method");
                if(exwf_at_method !== '1'){      
                    jQuery('.exwf-opcls-info.exwf-odtype').addClass('ex-popup-active');
                }
                 if(!jQuery('.exwf-order-method .exwf-opcls-info.exwf-odtype.ex-popup-active').length && jQuery('.ex-popup-location').length){
                    var $popup_loc = jQuery(".ex-popup-location");
                    $popup_loc.addClass("ex-popup-active");
                }
            <?php }else{?>
                jQuery('.exwf-opcls-info.exwf-odtype').addClass('ex-popup-active');
            <?php }?>
            jQuery('body').on('click', '.exwf-button', function (event) {
                var $this_bt = jQuery(this);
                var $method = 'delivery';
                if(jQuery(this).closest(".exwf-method-ct").find('.exwf-order-take.at-method').length){
                    $method = 'takeaway';
                }else if(jQuery(this).closest(".exwf-method-ct").find('.exwf-order-dinein.at-method').length){
                    $method = 'dinein';
                }
                jQuery('.exwf-add-error').fadeOut();
                var $addr ='';
                var $cnt = 1;
                if($method != 'takeaway' && $method != 'dinein'){
                    $addr = jQuery(this).closest(".exwf-method-ct").find('[name=exwf-user-address]').val();
                    if($addr==''){ 
                        jQuery('.exwf-del-address .exwf-add-error').fadeIn();
                        $cnt = 0;
                    }
                }
                var $loc = jQuery(this).closest(".exwf-method-ct").find('.exwf-del-log select').val();
                if(jQuery('.exwf-del-log select.ex-logreq').length && ($loc==null || $loc=='' )){ 
                    jQuery('.exwf-del-log .exwf-add-error').fadeIn();
                    $cnt = 0;
                }
                if($cnt == 0){ return;}
                jQuery('.exwf-method-ct').addClass('ex-loading');
                var ajax_url        = jQuery('.ex-fdlist input[name=ajax_url]').val();
                if(jQuery('select[name=exwfood_date_deli]').length){
                    var $_date = jQuery(this).closest(".exwf-method-ct").find('[name=exwfood_date_deli] option:selected').attr('data-date');
                }else{
                    var $_date = jQuery(this).closest(".exwf-method-ct").find('[name=exwfood_date_deli]').attr('data-date');
                }
                var $_time = jQuery('[name=exwfood_time_deli]').length ?  jQuery(this).closest(".exwf-method-ct").find('[name=exwfood_time_deli]').val() : '';
                var param = {
                    action: 'exwf_check_distance',
                    address: $addr,
                    log: $loc,
                    method: $method,
                    date: $_date,
                    time: $_time,
                };
                var url_cr = window.location.href;
                if($method=='takeaway' || $method=='dinein'){
                    if(jQuery('.exwf-del-log select.ex-logreq').length){ 
                        if($loc!='' && $loc!=null){
                            if (url_cr.indexOf("?") > -1){
                                url_cr = url_cr+"&loc="+$loc+"&change-method="+$method;
                            }else{
                                url_cr = url_cr+"?loc="+$loc+"&change-method="+$method;
                            }
                        }
                    }else{
                        if (url_cr.indexOf("?") > -1){
                            url_cr = url_cr+"&change-method="+$method;
                        }else{
                            url_cr = url_cr+"?change-method="+$method;
                        }
                    }
                    if(jQuery('.exwf-enb-datetime').length){
                        if (url_cr.indexOf("?") > -1){
                            url_cr = url_cr+"&menu-date="+$_date+"&menu-time="+$_time;
                        }else{
                            url_cr = url_cr+"?menu-date="+$_date+"&menu-time="+$_time;
                        }
                    }
                    $scr_el = $this_bt.attr('data-scr_el')!='' && $this_bt.attr('data-scr_el') != undefined  ? $this_bt.attr('data-scr_el') : '';
                    url_cr = $scr_el !='' ? url_cr+"#"+$scr_el : url_cr;
                    url_cr = url_cr.replace("showmt=yes","showmt=");
                    window.location = url_cr;
                    return false;
                }
                jQuery.ajax({
                    type: "post",
                    url: ajax_url,
                    dataType: 'json',
                    data: (param),
                    success: function(data){
                        if(data != '0'){
                            jQuery('.exwf-method-ct').removeClass('ex-loading');
                            if(data.mes!=''){
                                jQuery('.exwf-del-address .exwf-add-error').html(data.mes).fadeIn();
                            }else{
                                url_cr = url_cr.replace("?change-address=1","");
                                url_cr = url_cr.replace("&change-address=1","");
                                if(window.location.hash) {
                                    url_cr = url_cr.replace(location.hash , "" );
                                }
                                jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                                if(jQuery('.exwf-del-log select.ex-logreq').length){ 
                                    if($loc!='' && $loc!=null){
                                        if (url_cr.indexOf("?") > -1){
                                            url_cr = url_cr+"&loc="+$loc;
                                        }else{
                                            url_cr = url_cr+"?loc="+$loc;
                                        }
                                    }
                                }else{
                                    //jQuery('.exwf-order-method').fadeOut();
                                }
                                
                                if(jQuery('.exwf-enb-datetime').length){
                                    if (url_cr.indexOf("?") > -1){
                                        url_cr = url_cr+"&menu-date="+$_date+"&menu-time="+$_time;
                                    }else{
                                        url_cr = url_cr+"?menu-date="+$_date+"&menu-time="+$_time;
                                    }
                                }
                                $scr_el = $this_bt.attr('data-scr_el')!='' && $this_bt.attr('data-scr_el') != undefined ? $this_bt.attr('data-scr_el') : '';
                                url_cr = $scr_el !='' ? url_cr+"#"+$scr_el : url_cr;
                                url_cr = url_cr.replace("showmt=yes","showmt=");
                                window.location = url_cr;
                                return false;
                            }
                        }else{jQuery('#'+id_crsc+' .loadmore-exfood').html('error');}
                    }
                });
            });
            jQuery('body').on('click', '.exwf-method-title > div', function (event) {
                jQuery('.exwf-method-title > div').removeClass('at-method');
                jQuery(this).addClass('at-method');
                if(jQuery(this).hasClass('exwf-order-take') || jQuery(this).hasClass('exwf-order-dinein')){
                    jQuery('.exwf-del-address').fadeOut(); 
                }else{
                   jQuery('.exwf-del-address').fadeIn('fast');
                }
            });
            <?php if($api!=''){?>
                jQuery('body').on('click', '#exwf_geolo', function (event) {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(exwf_showPosition);
                    } else {
                        alert("<?php esc_html_e ("Geolocation is not supported by this browser.", 'woocommerce-food'); ?>");
                    }
                });
                function geocodeLatLng(latitude,longitude) {
                    const latlng = {
                        lat: parseFloat(latitude),
                        lng: parseFloat(longitude),
                    };
                    const geocoder = new google.maps.Geocoder();
                    geocoder.geocode({ location: latlng }, (results, status) => {
                        if (status === "OK") {
                            if (results[0]) {
                                var address = results[0].formatted_address;
                                var postcode =  results[0].address_components[6] && results[0].address_components[6].long_name ?  results[0].address_components[6].long_name : '';
                                <?php if($ship_mode != 'postcode'){?>
                                    document.getElementById("exwf-user-address").value = address;
                                <?php }else{?>
                                    document.getElementById("exwf-user-postcode").value = postcode;
                                <?php }?>
                            } else {
                                window.alert("No results found");
                            }
                        } else {
                            window.alert("Geocoder failed due to: " + status);
                        }
                    });
                }
                
                function exwf_showPosition(position) {
                    var lat = position.coords.latitude;
                    var lang = position.coords.longitude;
                    geocodeLatLng(lat,lang);
                }
            <?php }?>
            jQuery('.exwf-method-title > div').on("click", function($){
                if(jQuery(this).closest(".exwf-opcls-info").hasClass('exwf-enb-datetime')){
                    var url = jQuery(this).attr('data-url');
                    var method = jQuery(this).attr('data-method');
                    var ajax_url        = jQuery('.ex-fdlist input[name=ajax_url]').val();
                    if(url!=''){
                        jQuery(this).closest(".exwf-opcls-info").addClass('ex-loading');
                        var param = {
                            action: 'exwf_load_datetime_fields',
                            method: method,
                        };
                        jQuery.ajax({
                            type: "post",
                            url: ajax_url,
                            dataType: 'json',
                            data: (param),
                            success: function(data){
                                if(data.html_time != null && data.html_time !=''){
                                    jQuery('.gr-date-time #exwfood_time_deli_field').html(data.html_time);
                                }
                                if(data.html_date != null && data.html_date !=''){
                                    jQuery('.gr-date-time #exwfood_date_deli_field').html(data.html_date);
                                }
                                jQuery(".exwf-opcls-info").removeClass('ex-loading');
                                jQuery(document).trigger('exwf_datetime_loaded');
                            }
                        });
                        //window.location = url;
                    }
                }else{
                    if(jQuery('.ex-ck-select.exfd-choice-locate').length){
                        var $html_locs = jQuery('.exwf-method-title').attr('data-all_locs');
                        jQuery('.exwf-method-content .exwf-del-log div').empty().append($html_locs);
                        var $disable_log = jQuery(this).attr('disable-locs');
                        jQuery.each(JSON.parse($disable_log) , function(index, val) { 
                            jQuery('.exwf-method-content .exwf-del-log div').find('select option[value='+val+']').remove();
                        });            
                    }
                }
            });
        });
    </script>
    <div class="exwf-opcls-info exwf-odtype <?php esc_attr_e($class);?>">
        <input type="hidden" name="exwf_auto_limit" id="exwf_auto_limit" value="<?php echo esc_attr($limit);?>">
        <div class="exwf-method-ct exwf-opcls-content">
            <?php if($cls_method=='yes' && exwoofood_get_option('exwoofood_enable_loc') !='yes'){ ?>
                <span class="ex_close">×</span>
            <?php }
            $all_locs = exwoofood_loc_field_html('',true);
            ?>
            <div class="exwf-method-title" data-all_locs="<?php echo esc_attr($all_locs);?>">
                <?php if($method_ship!='takeaway' && $method_ship!=''){
                    $exclude_log =  exwoofood_get_option('exwoofood_adv_dislog','exwoofood_advanced_options');?>
                    <div class="exwf-order-deli <?php if(($user_odmethod!='takeaway' && $user_odmethod!='dinein' ) || ($method_ship=='delivery' && $dine_in!='yes') ){?> at-method <?php }?>" data-method="" disable-locs="<?php echo esc_attr(is_array($exclude_log) && !empty($exclude_log) ? str_replace('\/', '/', json_encode($exclude_log)):'[]');?>" data-url="<?php echo esc_url(add_query_arg(array('change-method' => 'delivery'), $cr_url));?>">
                        <?php esc_html_e('Delivery','woocommerce-food');?>
                    </div>
                    <?php 
                }
                if($method_ship!='delivery' && $method_ship!=''){
                    $exclude_log =  exwoofood_get_option('exwoofood_adv_dislog','exwoofood_adv_takeaway_options');
                    ?>
                    <div class="exwf-order-take <?php if($user_odmethod=='takeaway' || $method_ship=='takeaway' && $user_odmethod==''){?> at-method <?php }?>" data-method="takeaway" disable-locs="<?php echo esc_attr(is_array($exclude_log) && !empty($exclude_log) ? str_replace('\/', '/', json_encode($exclude_log)):'[]');?>" data-url="<?php echo esc_url(add_query_arg(array('change-method' => 'takeaway'), $cr_url));?>">
                        <?php esc_html_e('Takeaway','woocommerce-food');?>
                    </div>
                <?php }
                 if($dine_in=='yes'){
                    $exclude_log =  exwoofood_get_option('exwoofood_adv_dislog','exwoofood_adv_dinein_options');?>
                    <div class="exwf-order-dinein <?php if($user_odmethod=='dinein' || $method_ship==''){?> at-method <?php }?>" data-method="dinein" disable-locs="<?php echo esc_attr(is_array($exclude_log) && !empty($exclude_log) ? str_replace('\/', '/', json_encode($exclude_log)):'[]');?>" data-url="<?php echo esc_url(add_query_arg(array('change-method' => 'dinein'), $cr_url));?>">
                        <?php esc_html_e('Dine-In','woocommerce-food');?>
                    </div>
                <?php } ?>
            </div>
            <div class="exwf-method-content">
                <?php if($loc_sl!=''){?>
                    <div class="exwf-del-field exwf-del-log">
                        <span><?php esc_html_e('Ordering area','woocommerce-food');?></span>
                        <div><?php echo $loc_sl; ?></div>
                        <p class="exwf-add-error"><?php esc_html_e('Please choose area you want to order','woocommerce-food');?></p>
                    </div>
                <?php }
                if($show_datetime == 'yes'){
                    $rq_date = exwoofood_get_option('exwoofood_ck_date','exwoofood_advanced_options');
                    $rq_time = exwoofood_get_option('exwoofood_ck_time','exwoofood_advanced_options');
                    $text_datedel = exwf_date_time_text('date');
                    $text_timedel = exwf_date_time_text('time');?>
                    <div class="exwf-del-field exwf-deli-field">
                        <div class="gr-date-time">
                            <?php if($rq_date!='disable'){
                                echo exwf_date_selecter_pu($user_date,$text_datedel);
                            }?>
                            <?php if($rq_time!='disable'){
                                echo '<div id="exwfood_time_deli_field">';
                                echo exwf_time_selecter_pu($rq_time,$rq_date,$user_time);
                                echo '</div>';
                            }?>
                        </div>
                    </div>
                    <?php
                }
                if($method_ship!='takeaway'){?>
                    <div class="exwf-del-field exwf-del-address" <?php if($user_odmethod=='takeaway' || $user_odmethod=='dinein'){?> style="display: none;" <?php } ?>>
                        <span><?php echo $ship_mode != 'postcode' ? esc_html__( 'Please type your address ','woocommerce-food' ) : esc_html__( 'Please add your Postcode','woocommerce-food' );?></span>
                        <div class="">
                            <input type="text" name="exwf-user-address" id="<?php echo $ship_mode != 'postcode' ?  'exwf-user-address' : 'exwf-user-postcode';?>" placeholder="<?php echo $ship_mode != 'postcode' ?  esc_html__( 'Enter a location ','woocommerce-food' ) : esc_html__( 'Postcode','woocommerce-food' );?>" value="<?php echo $user_address!='' ? $user_address : ''; ?>">
                        </div>
                         <?php if($api!=''){?>
                        <span class="exwf-crlog"><a href="javascript:;" id="exwf_geolo"><i class="ion-navigate"></i><?php esc_html_e('Or use my current location','woocommerce-food');?></a></span>
                        <?php }?>
                        <p class="exwf-add-error"><?php ($ship_mode != 'postcode' ? esc_html_e('Please add your address','woocommerce-food') :esc_html_e('Please add your Postcode','woocommerce-food'))?></p>
                    </div>
                <?php }?>
            </div>
            <div class="exwf-method-bt">
                <span class="exwf-button"><?php esc_html_e('Start my order','woocommerce-food');?></span>
            </div>
        </div>
    </div>
</div>