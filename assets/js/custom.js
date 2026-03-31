$(document).ready(function() {

    $(document).ajaxStart(function() {
        $.busyLoadFull("show");
    });
    $(document).ajaxStop(function() {
        $.busyLoadFull("hide");
    });

    $.each($(".date-range-picker"), function() {
        $(this).daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Life Time': ['01/02/2021', moment()]
          
            },
            "startDate": '01/02/2021',
            "endDate": moment(),
        }, function(start, end, label) {
            $('#date-min').val(start.format('YYYY-MM-DD'));
            $('#date-max').val(end.format('YYYY-MM-DD'));
            if (typeof dateRangeFunction == 'function') {
                dateRangeFunction();
            }
            //console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
        });
        if ($(this).attr('data-start-date').length != 0)
            $(this).data('daterangepicker').setStartDate(moment($(this).attr('data-start-date'), 'YYYY-MM-DD'));
        if ($(this).attr('data-end-date').length != 0)
            $(this).data('daterangepicker').setEndDate(moment($(this).attr('data-end-date'), 'YYYY-MM-DD'));
    });

    $.each($(".date-picker"), function() {
        $(this).datepicker({ format: 'yyyy-mm-dd', });
    });

    $('.show_hide_filter').on('click', function(e) {
        $("#filter_row").toggle();
        $(".show_hide_filter").toggle();
    });

    $('.shipnowbtn').on('click', function(e) {

        var order_id = $(this).attr('data-order-id');

        $.ajax({
            url: 'orders/get_delivery_info/' + order_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#fulfillment_info').html(data);
            }
        });

    });




    $('.cancel_order').on('click', function(e) {

        var order_id = $(this).attr('data-order-id');

        if (!confirm('are you sure?'))
            return;


        $.ajax({
            url: 'orders/cancel/',
            type: "POST",
            data: {
                order_id: order_id,
            },
            datatype: "JSON",
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.cancel_cargo').on('click', function(e) {
        var order_id = $(this).attr('data-order-id');

        if (!confirm('are you sure?'))
            return;

        $.ajax({
            url: 'orders/cancel_cargo/',
            type: "POST",
            data: {
                order_id: order_id,
            },
            datatype: "JSON",
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.submit-ndr-response').on('click', function(e) {
        var ndr_id = $(this).attr('data-ndr-id');
        $("#ndr_id").val(ndr_id);
    });

    $("#ndr_submit_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'ndr/action',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });


    $('.show_ndr_history').on('click', function(e) {
        e.preventDefault();
        var ndr_id = $(this).attr('data-ndr-id');
        if ($('.ndr_history_tr_' + ndr_id).is(":visible")) {
            $('.ndr_history_tr_' + ndr_id).hide();
        } else {
            $('.ndr_history_tr').hide();
            $.ajax({
                url: 'ndr/action_history',
                type: "POST",
                cache: false,
                data: {
                    ndr_id: ndr_id,
                },
                success: function(data) {
                    if (data.success) {
                        $('.ndr_history_tr_' + ndr_id).show();
                        $('.ndr_history_td_' + ndr_id).html(data.success);
                    } else if (data.error)
                        alert(data.error);
                }
            });
        }

    });



    $('.credit_debit_wallet_button').on('click', function(e) {
        var user_id = $(this).attr('data-user-id');
        $("#wallet_user_id").val(user_id);
    });

    $("#adjust_wallet_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/billing/adjust_wallet',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });


    $("#select_all_checkboxes").click(function() {
        if (this.checked) {
            $('.multiple_checkboxes').each(function() {
                $(this).prop('checked', true).trigger('change');
            });

        } else {
            $('.multiple_checkboxes').each(function() {
                $(this).prop('checked', false).trigger('change');
            });
        }
    });



    $(".bulk-pickup-button").on('click', function(event) {
        event.preventDefault();
        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/bulk_pickup',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });

    });


    $(".bulk-cancel-button").on('click', function(event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/bulk_cancel',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
               
                if(data.success){
                    if(data.order_type=='cargo') {
                alert("Shipments status is being checked")
                    }
                  location.reload();
               }
                // else if (data.res)
                // {
                //     var awb_list = data.res;
                //     if (awb_list.length>0){
                //         var awb_arr = [];
                //        // alert(JSON.stringify(data.success))
                //         for (var i = 0; i < awb_list.length; i++) {
                //             awb_arr.push( awb_list[i]['awb_no']);
                           
                //         }
                //         alert(awb_arr+' Cannot be cancelled as shipment status is "Out for Pickup"');
                //         location.reload();
                //     }
                // }
                else
                // if(data.error)
                {
                    alert(data.error); 
                }
            }
        });

    });

    $(".admin-bulk-cancel-button").on('click', function(event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'admin/shipping/bulk_cancel_process',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });

    });

    $('.generate-label-button').on('click', function(event) {
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/generate_label',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    

    $('.invoice-label-button').on('click', function(event) {
        
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/invoice_generate_label',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
               
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.cargo-invoice-label-button').on('click', function(event) {
        
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/cargo_invoice_generate_label',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
               
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });


    $('.bulk-ship-button').on('click', function(e) {

        $.ajax({
            url: 'orders/getBulkShipCouriers/',
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#fulfillment_info').html(data);
            }
        });

    });

    $('.recharge_wallet_payu').on('click', function(e) {
        var name = 
        $.ajax({
            url: 'payu/checkoutu',
            type: "POST",
            data: {
                name: $('#firstname').val(),
                email:$('#email').val(),
                phone:$('#phone').val(),
                product_info:$('#productinfo').val(),
                surl:$('#surl').val(),
                furl:$('#furl').val(),
                amount: $('#recharge_wallet_amount').val(),
                            },
            cache: false,
            success: function(data) {
               
                if (data.error)
                    alert(data.error);
                if (data.success) {
                    $('#txnid').val(data.success.taxid);
                    $('#hash').val(data.success.hash);
                    $('#recamt').val(data.success.amount);
                    $('#gethash').hide();
                    $('#conf').show();
                    window.onload = function () {
     
                        document.getElementById('payuForm').submit();

                    };
                    console.log(data.success);
                }
            }
        });
    });


    $('.recharge_wallet_button').on('click', function(e) {
        $.ajax({
            url: 'billing/create_payment',
            type: "POST",
            data: {
                amount: $('#recharge_wallet_amount').val(),
            },
            cache: false,
            success: function(data) {
                if (data.error)
                    alert(data.error);
                if (data.success) {
                    pay_razorpay(data.success.amount, data.success.payment_id, data.success.order_id);
                }
            }
        });
    });

    $("#adjust_wallet_from_remittance_form").submit(function(e) {
        e.preventDefault();
        if (!confirm("Are you sure?"))
            return;
        $.ajax({
            url: 'billing/recharge_from_remittance',
            type: "POST",
            data: {
                amount: $('#remittance_recharge_amount').val(),
            },
            cache: false,
            success: function(data) {
                if (data.error)
                    alert(data.error);
                if (data.success) {
                    alert('Wallet recharge successfull.');
                    location.reload();
                }
            }
        });
    });

    $(".bulk-cancel-order-button").on('click', function(event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var order_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            order_ids.push($(this).val());
        });

        $.ajax({
            url: 'orders/bulk_cancel',
            type: "POST",
            data: {
                order_ids: order_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $("#pricing_calculator_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'billing/calculate_pricing',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    var price_list = data.success;
                    var content = '';
                    for (var i = 0; i < price_list.length; i++) {
                        content += '<tr>';
                        content += '<td>' + (i + 1) + '</td>';
                        content += '<td>' + price_list[i].name + '</td>';
                        content += '<td>' + price_list[i].courier_charges + '</td>';
                        content += '<td>' + price_list[i].cod_charges + '</td>';
                        content += '<td>' + price_list[i].total_price + '</td>';
                        content += '</tr>';
                    }
                    $('#calculated_price').show();
                    $('#calculated_price tbody').html(content);
                } else if (data.error)
                    alert(data.error);
            }
        });
    });
    $("#pricing_calculator_form_b2b").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'billing/calculate_pricing',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    var price_list = data.success;
                    var content = '';
                    for (var i = 0; i < price_list.length; i++) {
                        content += '<tr>';
                        content += '<td>' + price_list[i].name + '</td>';
                       var weight_charges=price_list[i].cargo_charges['weight_charges'].toFixed(2);
                       
                        content += '<td>Rate Per Kg : ' + price_list[i].cargo_charges['rate_per_kg'] + 
                        '<br> Fuel Charges : '+ price_list[i].cargo_charges['fuel_surcharge'] +
                        '<br> Docket Charges : '+ price_list[i].cargo_charges['docket_charges'] +
                        '<br> Weight Charges : '+ weight_charges +
                        '<br> Open Pickup Delivery : '+ price_list[i].cargo_charges['open_pickup_delivery'] +
                        '<br> Fov Charges : '+ price_list[i].cargo_charges['fov'] +
                        '<br> Fod Charges : '+ price_list[i].cargo_charges['fod'] +
                        '<br> Green Charges : '+ price_list[i].cargo_charges['green_tax'] +
                        '<br> Appointment Delivery Charges Per Docket : '+ price_list[i].cargo_charges['appointment_delivery_charges_per_docket'] +
                        '<br> Handling of Shipment : '+ price_list[i].cargo_charges['handling_of_shipment'].toFixed(2)  +
                        '<br> Gst Percentage : '+ price_list[i].cargo_charges['gst_percentage'] +
                        '<br> Base Freight : '+ price_list[i].cargo_charges['base_freight'].toFixed(2)  +
                        '<br> Gst Charges : '+ price_list[i].cargo_charges['gst_charges'] +
                        '<br> Oda Charge : '+ price_list[i].cargo_charges['oda_charges'] +
                        // '<br> Oda Gst : '+ price_list[i].cargo_charges['oda_gst'] +
                        // '<br> Oda Total : '+ price_list[i].cargo_charges['oda_Total'] +
                        '<br> Total Charges (Including Gst) : '+ price_list[i].cargo_charges['total_charges_gst'] + '</td>';
                      
                        content += '</tr>';
                    }
                    $('#calculated_price_b2b').show();
                    $('#calculated_price_b2b tbody').html(content);
                } else if (data.error)
                    alert(data.error);
            }
        });
    });
    $(".create_new_employee_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'employees/add_employee',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.edit-employee-button').on('click', function(e) {
        var employee_id = $(this).attr('data-employee-id');
        $.ajax({
            url: 'employees/editEmployee/' + employee_id,
            type: "GET",
            cache: false,
            success: function(data) {
                $('.create_new_employee').modal('show');
                $('#create_new_employee_form').html(data);
            }
        });
    });

    $('.set_recharge_amount').on('click', function(e) {
        var recharge_amount = $(this).attr('data-amount');
        $('#recharge_wallet_amount').val(recharge_amount);
    });

    $('.btn_awb_list_seller_wise').on('click', function(e) {
        var seller_id = $(this).attr('data-seller-id');

        $.ajax({
            url: 'admin/remittance/seller_awb_list/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#seller_awb_list_modal').html(data);
            }
        });
    });

    $('.btn_awb_list_expected').on('click', function(e) {
        var seller_id = $(this).attr('data-seller-id');

        $.ajax({
            url: 'admin/remittance/sellerExpectedAwbList/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#seller_awb_list_modal').html(data);
            }
        });
    });

    $('.expand_daily_order_summary').on('click', function(e) {
        e.preventDefault();
        var expand_date = $(this).attr('data-expand-date');
        if ($('.expanded_daily_order_summary_tr_' + expand_date).is(":visible")) {
            $('.expanded_daily_order_summary_tr_' + expand_date).hide();
        } else {
            $('.expanded_daily_order_summary_tr').hide();
            $.ajax({
                url: 'reports/daily_order_summary_products',
                type: "POST",
                cache: false,
                data: {
                    expand_date: expand_date,
                },
                success: function(data) {
                    if (data.success) {
                        $('.expanded_daily_order_summary_tr_' + expand_date).show();
                        $('.expanded_daily_order_summary_td_' + expand_date).html(data.success);
                    } else if (data.error)
                        alert(data.error);
                }
            });
        }
    });

    $('.expand_state_order_summary').on('click', function(e) {
        e.preventDefault();
        var expand_state = $(this).attr('data-expand-state');
        var start_date = $(this).attr('data-start-date');
        var end_date = $(this).attr('data-end-date');
        if ($('.expanded_state_order_summary_tr_' + expand_state).is(":visible")) {
            $('.expanded_state_order_summary_tr_' + expand_state).hide();
        } else {
            $('.expanded_state_order_summary_tr').hide();
            $.ajax({
                url: 'reports/state_order_summary_couriers',
                type: "POST",
                cache: false,
                data: {
                    expand_state: expand_state,
                    start_date: start_date,
                    end_date: end_date,
                },
                success: function(data) {
                    if (data.success) {
                        $('.expanded_state_order_summary_tr_' + expand_state).show();
                        $('.expanded_state_order_summary_td_' + expand_state).html(data.success);
                    } else if (data.error)
                        alert(data.error);
                }
            });
        }
    });

    $('.fill_bulk_ndr').on('click', function(event) {
        event.preventDefault();
        var ndr_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            ndr_ids.push($(this).val());
        });

        if (ndr_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#ndr_id").val(ndr_ids);
        $('#ndr_submit_model').modal('show');
    });

    $('.add_remove_tags_button').on('click', function(e) {
        e.preventDefault();
        var action = $(this).attr('data-tag-action');
     
        $.ajax({
            url: 'tags/' + action,
            type: "GET",
            cache: false,
            success: function(data) {
                $('#add_remove_tags').html(data);

            }
        });
    });

    $('.multiple_checkboxes').change(function() {
        var selected_chkbx = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            selected_chkbx.push($(this).val());
        });

        if (selected_chkbx.length > 0) {
            $('.multiple_select_count').html(selected_chkbx.length);
            $('.action_row_selected').show();
            $('.action_row_default').hide();
        } else {
            $('.action_row_selected').hide();
            $('.action_row_default').show();
        }
    });

    $('.revenue_guarantee_button').on('click', function(e) {
        $.ajax({
            url: 'quickkyc/revenue_create_payment',
            type: "POST",
            data: {
                amount: ($('.limit_type').val() == '2') ? $('#additional_revenue_value').val() : $('#user_revenue_value').val(),
                limit_type: $('.limit_type').val()
            },
            cache: false,
            success: function(data) {
                if (data.success) {
                    revenue_guarantee_pay_payu(data.success.amount, data.success.payment_id, data.success.order_id);
                } else {
                    alert(data.error);
                }
            },
            error: function() {
                alert('Payment initialization failed. Please try again.');
            }
        });
    });

    $('.cargo-generate-label-button').on('click', function(event) {
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/cargo_generate_label',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.cargo-generate-lr-button').on('click', function(event) {
        event.preventDefault();

        var shipping_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            shipping_ids.push($(this).val());
        });

        $.ajax({
            url: 'shipping/cargo_generate_lr',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });
});

function loader(show_hide = 'show') {
    alert(show_hide);
    if (show_hide == 'show')
        $('.load_screen').show();
    else
        $('.load_screen').hide();
}

$(".js-example-tokenizer").select2({
    tags: true,
    tokenSeparators: [',']
});

/*----Remark Text limit in seller escalations----*/
$('#remarktextarea').keyup(function(e) {
    var tval = $('#remarktextarea').val(),
        tlength = tval.length,
        set = 300,
        remain = parseInt(set - tlength);
    $('.countdown').text(remain);
    if (remain <= 0 && e.which !== 0 && e.charCode !== 0) {
        $('#remarktextarea').val((tval).substring(0, tlength - 1))
    }
});

$('.bulk-ship-franchise-button').on('click', function(e) {

    $.ajax({
        url: 'orders/getBulkShipFranchise/',
        type: "GET",
        datatype: "JSON",
        data: {"courier_type": "b2c"},
        cache: false,
        success: function(data) {
            $('#fulfillment_info').html(data);
        }
    });

});

$('.b2ch-generate-label-button').on('click', function(event) {
    event.preventDefault();

    var shipping_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function() {
        shipping_ids.push($(this).val());
    });

    $.ajax({
        url: 'shipping/b2ch_generate_label',
        type: "POST",
        data: {
            shipping_ids: shipping_ids,
        },
        cache: false,
        success: function(data) {
            if (data.success)
                window.open(data.success, '_blank');
            else if (data.error)
                alert(data.error);
        }
    });
});

$('.b2ch-invoice-label-button').on('click', function(event) {
        
    event.preventDefault();

    var shipping_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function() {
        shipping_ids.push($(this).val());
    });

    $.ajax({
        url: 'shipping/b2ch_invoice_generate_label',
        type: "POST",
        data: {
            shipping_ids: shipping_ids,
        },
        cache: false,
        success: function(data) {
            if (data.success)
           
                window.open(data.success, '_blank');
            else if (data.error)
                alert(data.error);
        }
    });
});

$(".b2ch-bulk-pickup-button").on('click', function(event) {
    event.preventDefault();
    var shipping_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function() {
        shipping_ids.push($(this).val());
    });

    $.ajax({
        url: 'shipping/b2ch_bulk_pickup',
        type: "POST",
        data: {
            shipping_ids: shipping_ids,
        },
        cache: false,
        success: function(data) {
            if (data.success)
                location.reload();
            else if (data.error)
                alert(data.error);
        }
    });

});

$(".b2ch-bulk-cancel-button").on('click', function(event) {
    event.preventDefault();
    if (!confirm('are you sure?'))
        return;
    var shipping_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function() {
        shipping_ids.push($(this).val());
    });

    $.ajax({
        url: 'shipping/b2ch_bulk_cancel',
        type: "POST",
        data: {
            shipping_ids: shipping_ids,
        },
        cache: false,
        success: function(data) {
            if (data.success)
                location.reload();
            else if (data.error)
                alert(data.error);
        }
    });

});