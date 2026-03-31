$(document).ready(function () {
    $(document).ajaxStart(function () {
        $.busyLoadFull("show");
    });
    $(document).ajaxStop(function () {
        $.busyLoadFull("hide");
    });

    $.each($(".date-range-picker"), function () {
        $(this).daterangepicker({
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()]
                //'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                //'This Month': [moment().startOf('month'), moment().endOf('month')],
               // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
               // 'Life Time': ['01/02/2021', moment()]
            },
            "startDate": '01/02/2021',
            "endDate": moment(),
        }, function (start, end, label) {
            $('#date-min').val(start.format('YYYY-MM-DD'));
            $('#date-max').val(end.format('YYYY-MM-DD'));
            if (typeof dateRangeFunction == 'function') {
                dateRangeFunction();
            }
            // console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
        });
        if ($(this).attr('data-start-date').length != 0)
            $(this).data('daterangepicker').setStartDate(moment($(this).attr('data-start-date'), 'YYYY-MM-DD'));
        if ($(this).attr('data-end-date').length != 0)
            $(this).data('daterangepicker').setEndDate(moment($(this).attr('data-end-date'), 'YYYY-MM-DD'));
    });
    $('.show_hide_filter').on('click', function (e) {
        $("#filter_row").toggle();
        $(".show_hide_filter").toggle();
    });
    $('.shipnowbtn').on('click', function (e) {

        var order_id = $(this).attr('data-order-id');
        $.ajax({
            url: 'orders/get_delivery_info/' + order_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#fulfillment_info').html(data);
            }
        });
    });
    $('.cancel_order').on('click', function (e) {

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
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.submit-ndr-response').on('click', function (e) {
        var ndr_id = $(this).attr('data-ndr-id');
        $("#ndr_id").val(ndr_id);
    });
    $("#ndr_submit_form").submit(function (event) {
        event.preventDefault();
        $.ajax({
            url: 'ndr/action',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.show_ndr_history').on('click', function (e) {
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
                success: function (data) {
                    if (data.success) {
                        $('.ndr_history_tr_' + ndr_id).show();
                        $('.ndr_history_td_' + ndr_id).html(data.success);
                    } else if (data.error)
                        alert(data.error);
                }
            });
        }

    });
    $('.admin_show_ndr_history').on('click', function (e) {
        e.preventDefault();
        var ndr_id = $(this).attr('data-ndr-id');
        if ($('.admin_ndr_history_tr_' + ndr_id).is(":visible")) {
            $('.admin_ndr_history_tr_' + ndr_id).hide();
        } else {
            $('.admin_ndr_history_tr').hide();
            $.ajax({
                url: 'admin/ndr/action_history',
                type: "POST",
                cache: false,
                data: {
                    ndr_id: ndr_id,
                },
                success: function (data) {
                    if (data.success) {
                        $('.admin_ndr_history_tr_' + ndr_id).show();
                        $('.admin_ndr_history_td_' + ndr_id).html(data.success);
                    } else if (data.error)
                        alert(data.error);
                }
            });
        }

    });
    $('.credit_debit_wallet_button').on('click', function (e) {
        var user_id = $(this).attr('data-user-id');
        $("#wallet_user_id").val(user_id);
    });
    $("#adjust_wallet_form").submit(function (event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/billing/adjust_wallet',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $("#select_all_orders").click(function () {
        if (this.checked) {
            $(".order_id_checkbox").attr('checked', "checked");
        } else {
            $(".order_id_checkbox").removeAttr('checked');
        }
    });
    
    $(".bulk-cancel-button").on('click', function (event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var shipping_ids = [];
        $.each($("input[class='order_id_checkbox']:checked"), function () {
            shipping_ids.push($(this).val());
        });
        $.ajax({
            url: 'shipping/bulk_cancel',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $(".admin-bulk-cancel-button").on('click', function (event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var shipment_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function () {
            shipment_ids.push($(this).val());
        });
        $.ajax({
            url: 'admin/shipping/bulk_cancel_process',
            type: "POST",
            data: {
                shipping_ids: shipment_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.generate-label-button').on('click', function (event) {
        event.preventDefault();
        var shipping_ids = [];
        console.log(shipping_ids);
        $.each($("input[class='order_id_checkbox']:checked"), function () {
            shipping_ids.push($(this).val());
        });
        $.ajax({
            url: 'shipping/generate_label',
            type: "POST",
            data: {
                shipping_ids: shipping_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success)
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.bulk-ship-button').on('click', function (e) {

        $.ajax({
            url: 'orders/getBulkShipCouriers/',
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#fulfillment_info').html(data);
            }
        });
    });
    $('.recharge_wallet_button').on('click', function (e) {
        $.ajax({
            url: 'billing/create_payment',
            type: "POST",
            data: {
                amount: $('#recharge_wallet_amount').val(),
            },
            cache: false,
            success: function (data) {
                if (data.error)
                    alert(data.error);
                if (data.success) {
                    pay_razorpay(data.success.amount, data.success.payment_id);
                }
            }
        });
    });
    $(".bulk-cancel-order-button").on('click', function (event) {
        event.preventDefault();
        if (!confirm('are you sure?'))
            return;
        var order_ids = [];
        $.each($("input[class='order_id_checkbox']:checked"), function () {
            order_ids.push($(this).val());
        });
        $.ajax({
            url: 'orders/bulk_cancel',
            type: "POST",
            data: {
                order_ids: order_ids,
            },
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });


    $("#pricing_calculator_form").submit(function (event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/billing/calculate_pricing',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function (data) {
                if (data.success) {
                    var price_list = data.success;
                    var content = '';
                    for (var i = 0; i < price_list.length; i++) {
                        content += '<tr>';
                        content += '<td>' + (i + 1) + '</td>';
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


    $(".autoship_create_item").submit(function (event) {
        event.preventDefault();
        $.ajax({
            url: 'apps/autoship/add_item',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.edit-autoship-rule-button').on('click', function (e) {
        var rule_id = $(this).attr('data-rule-id');
        $.ajax({
            url: 'apps/autoship/editRule/' + rule_id,
            type: "GET",
            cache: false,
            success: function (data) {
                $('.create_autoship_item').modal('show');
                $('#autoship_create_item_form').html(data);
            }
        });
    });
    $(".create_new_employee_form").submit(function (event) {
        event.preventDefault();
        $.ajax({
            url: 'employees/add_employee',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function (data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
    $('.edit-employee-button').on('click', function (e) {
        var employee_id = $(this).attr('data-employee-id');
        $.ajax({
            url: 'employees/editEmployee/' + employee_id,
            type: "GET",
            cache: false,
            success: function (data) {
                $('.create_new_employee').modal('show');
                $('#create_new_employee_form').html(data);
            }
        });
    });
    $('.set_recharge_amount').on('click', function (e) {
        var recharge_amount = $(this).attr('data-amount');
        $('#recharge_wallet_amount').val(recharge_amount);
    });
    $('.btn_awb_list_seller_wise').on('click', function (e) {

        var seller_id = $(this).attr('data-seller-id');
        $.ajax({
            url: 'admin/remittance/seller_awb_list/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#seller_awb_list_modal').html(data);
            }
        });
    });
    $('.btn_awb_list_expected').on('click', function (e) {

        var seller_id = $(this).attr('data-seller-id');
        $.ajax({
            url: 'admin/remittance/sellerExpectedAwbList/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#seller_awb_list_modal').html(data);
            }
        });
    });
    $('.btn_awb_list_remittance_cycle').on('click', function (e) {

        var seller_id = $(this).attr('data-seller-id');
        $.ajax({
            url: 'admin/remittance/sellerRemittanceCycleAWBs/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#seller_awb_list_modal').html(data);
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



var dttable = $('.datatable').DataTable({
    //DataTable Options
    "pageLength": 5000,
    //"searching": false,
    "bLengthChange": false,
});

$('#searchDatatable').on('keyup click', function () {
    dttable.search($('#searchDatatable').val()).draw();
});


$('.expand_daily_order_summary').on('click', function (e) {
    e.preventDefault();
    var expand_date = $(this).attr('data-expand-date');
    var franchise = $(this).attr('franchise_data_expand');
    var cargo_data = $(this).attr('cargo_data_expand');
    if ($('.expanded_daily_order_summary_tr_' + expand_date).is(":visible")) {
        $('.expanded_daily_order_summary_tr_' + expand_date).hide();
    } else {
        $('.expanded_daily_order_summary_tr').hide();
        $.ajax({
            url: 'admin/reports/daily_order_summary_seller',
            type: "POST",
            cache: false,
            data: {
                expand_date: expand_date, franchise: franchise, cargo_data: cargo_data
            },
            success: function (data) {
                if (data.success) {
                    $('.expanded_daily_order_summary_tr_' + expand_date).show();
                    $('.expanded_daily_order_summary_td_' + expand_date).html(data.success);
                } else if (data.error)
                    alert(data.error);
            }
        });
    }

});

$('.expand_state_order_summary').on('click', function (e) {
    e.preventDefault();
    var expand_state = $(this).attr('data-expand-state');
    var start_date = $(this).attr('data-start-date');
    var end_date = $(this).attr('data-end-date');
    var franchise = $(this).attr('franchise_data_expand');
    var cargo_data = $(this).attr('cargo_data_expand');
    if ($('.expanded_state_order_summary_tr_' + expand_state).is(":visible")) {
        $('.expanded_state_order_summary_tr_' + expand_state).hide();
    } else {
        $('.expanded_state_order_summary_tr').hide();
        $.ajax({
            url: 'admin/reports/state_order_summary_couriers',
            type: "POST",
            cache: false,
            data: {
                expand_state: expand_state,
                start_date: start_date,
                end_date: end_date
                , franchise: franchise, cargo_data: cargo_data
            },
            success: function (data) {
                if (data.success) {
                    $('.expanded_state_order_summary_tr_' + expand_state).show();
                    $('.expanded_state_order_summary_td_' + expand_state).html(data.success);
                } else if (data.error)
                    alert(data.error);
            }
        });
    }

});

$('.expand_courier_hub').on('click', function (e) {
    e.preventDefault();
    var expand_pincode = $(this).attr('data-expand-pincode');
    if ($('.expanded_courier_hub_tr_' + expand_pincode).is(":visible")) {
        $('.expanded_courier_hub_tr_' + expand_pincode).hide();
    }
    else {
        $('.expanded_courier_hub_tr').hide();
        $.ajax({
            url: 'admin/warehouse_hub/couriers_hub_list',
            type: "POST",
            cache: false,
            data: {
                expand_pincode: expand_pincode,
            },
            success: function (data) {
                if (data.success) {
                    $('.expanded_courier_hub_tr_' + expand_pincode).show();
                    $('.expanded_courier_hub_td_' + expand_pincode).html(data.success);
                } else if (data.error)
                    alert(data.error);
            }
        });
    }

});

$("#select_all_checkboxes").click(function () {
    if (this.checked) {
        $('.multiple_checkboxes').each(function () {
            $(this).prop('checked', true).trigger('change');
        });

    } else {
        $('.multiple_checkboxes').each(function () {
            $(this).prop('checked', false).trigger('change');
        });
    }
});

$('.multiple_checkboxes').change(function () {
    var selected_chkbx = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function () {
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


/*--Admin Seller View Page Ajax start here--*/
$(".edit_personal_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/sellerpersonaldetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".seller_plan_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/sellerplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".seller_cargo_plan_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/sellercargoplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});

$('.submit-response').on('click', function (e) {
    var user_id = $(this).attr('data-id');
    $("#user_id").val(user_id);
});


$(".edit_seller_bankdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/bankdetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});


$("#soledocFile").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('soleimage', file_data);
    $.ajax({
        url: 'admin/users/upload_soledoc_img',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#soledoc_preview").attr('src', data.success);
                $("#soledoc_field").val(data.success);
            }
            else {
                $("#solemessage").html(data.message);
            }
        }
    });
});

$("#partenrdocFile1").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo1', file_data);
    $.ajax({
        url: 'admin/users/upload_doc1',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview1").attr('src', data.success);
                $("#doc_field1").val(data.success);
            }
            else {
                $("#documentmessage").html(data.message);
            }
        }
    });
});


$("#partenrdocFile2").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo2', file_data);
    $.ajax({
        url: 'admin/users/upload_doc2',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview2").attr('src', data.success);
                $("#doc_field2").val(data.success);
            }
            else {
                $("#documentmessage2").html(data.message);
            }
        }
    });
});

$(".edit_seller_kycdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/editsellerkycdetails',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});
$(document).on("click", "#user_seting_form", function (event) {
    var dataString = $("#FormId").serialize();
    event.preventDefault();
    var url = "admin/users/settinguser"
    $.ajax({
        type: "POST",
        url: url,
        data: dataString,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});
$(document).on("click", "#user_support_form", function (event) {
    var dataString = $("#FormId_support_category").serialize();
    event.preventDefault();
    var url = "admin/users/supportcategory"
    $.ajax({
        type: "POST",
        url: url,
        data: dataString,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$("#login_franchise_int").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/frachise_int_login',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data)
        {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(document).on("click", "#franchsie_hub_details", function (event)
{
   
   var city=$('#seller_hub_id').val();
   var seller_id=$('#seller_id_hub').val();
    event.preventDefault();
    var url = "admin/cargo_users/frachise_hub_details"
    $.ajax({
        type: "POST",
        url: url,
        data: {
            seller_id:seller_id,
            city:city
        },
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".edit_notesdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/notesdetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});

$(".all_bank_details").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/bank_details/bank_add_form',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

//for edit
$(".all_bank_details_for_edit").submit(function (event) {

    event.preventDefault();
    $.ajax({
        url: 'admin/bank_details/bank_edit_form',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});

//for delete
function delete_bank_details(bankid) {

    $.ajax({
        url: 'admin/bank_details/bank_data_delete',
        type: "POST",
        data: { id: bankid },
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
}
// for other_categories _add

$(".add_orders_categories").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/orders_categories/add',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});
// edit order categories

$(".edit_orders_categories").submit(function (event) {

    event.preventDefault();
    $.ajax({
        url: 'admin/orders_categories/edit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});


// for order categories status change

function order_categories_status(oid, status) {
    //  alert('oid'); 
    $.ajax({
        url: 'admin/orders_categories/change_status',
        type: "POST",
        data: { id: oid, status: status },
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
}

// for delete order categories
function delete_order_categories(oid) {
    var result = confirm("Sure Want to delete?");
    if (result) {
        $.ajax({
            url: 'admin/orders_categories/delete',
            type: "POST",
            data: { id: oid },
            cache: false,
            success: function (data) {
                if (data.success) {
                    alert(data.success);
                    location.reload();
                } else {
                    alert(data.error);
                }
            }
        });
    }
}

$('.postName').select2({
    minimumInputLength: 3,
    placeholder: 'Select a seller',
    ajax: {
        url: 'response/seller_name',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term // search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});


$('.postDataName').select2({
    minimumInputLength: 3,
    placeholder: 'Select Seller',
    ajax: {
        url: 'response/ship_seller_name',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term,// search term
                is_franchies: 'no',
                is_rsc: ''// search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});

$('.selleer_post_name').select2({
    minimumInputLength: 3,
    placeholder: 'Select Seller',
    ajax: {
        url: 'response/ship_seller_name',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term,// search term
                is_franchies: 'yes',
                is_rsc: $('.is_rsc').val(),// search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});

// company name search on remittance page

$('.company_post_name').select2({
    minimumInputLength: 3,
    placeholder: 'Select Company',
    ajax: {
        url: 'admin/users/ship_seller_name',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term,// search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});

$('.allsellername').select2({
    minimumInputLength: 3,
    placeholder: 'Select Seller',
    ajax: {
        url: 'response/all_seller_name',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term,// search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});


$('.getUserlist').select2({
    minimumInputLength: 3,
    placeholder: 'Select Seller',
    ajax: {
        url: 'admin/analytics/getUserAjax',
        dataType: 'json',
        delay: 250,
        data: function (data) {
            return {
                searchTerm: data.term // search term
            };
        },
        processResults: function (response) {
            return {
                results: response
            };
        },
        cache: true
    },
});

$("#gstupload").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('gstfileupload', file_data);
    $.ajax({
        url: 'admin/users/upload_gstfile',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#gst_file2").val(data.success);
            }
            else {
                $("#gstmessage").html(data.message);
            }
        }
    });
});
/*--Admin Seller View Page Ajax stop here--*/

/*--Admin Seller View Page Ajax For Cargo user start here--*/
$(".edit_residential_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/residentialdetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        //alert(data);
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".edit_cargo_personal_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/sellerpersonaldetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".edit_cargo_seller_bankdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/bankdetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});

$(".edit_cargo_seller_kycdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/editsellerkycdetails',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});

$(".seller_user_plan_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/sellerplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".seller_cargo_plan_forms").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/sellercargoplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});


$(document).on("click", "#cargo_user_support_form", function (event) {
    var dataString = $("#FormId_support_category").serialize();
    event.preventDefault();
    var url = "admin/cargo_users/supportcategory"
    $.ajax({
        type: "POST",
        url: url,
        data: dataString,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(document).on("click", "#cargo_user_seting_form", function (event) {
    var dataString = $("#FormId").serialize();
    event.preventDefault();
    var url = "admin/cargo_users/settinguser"
    $.ajax({
        type: "POST",
        url: url,
        data: dataString,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});


$(".edit_cargo_notesdetails").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/notesdetailsedit',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }

        }
    });
});

$("#cmp_accifsc").change(function () {
    var cmp_accifsc = $('#cmp_accifsc').val();
    document.getElementById('errormsg').innerHTML = "";
    if (cmp_accifsc == "") {
        $('#cmp_bankname').val('');
        $('#cmp_bankbranch').val('');
        $('#cmp_bank_add').val('');
        $('#cmp_bank_city').val('');
        $('#cmp_bank_state').val('');
    }
    else {
        $.ajax({
            type: 'POST',
            url: "profile/getbankdetails", //file which read zip code excel file
            data: { 'cmp_accifsc': cmp_accifsc },
            success: function (data) {
                if (data == '') {
                    $('#cmp_bankname').val('');
                    $('#cmp_bankbranch').val('');
                    $('#cmp_bank_add').val('');
                    $('#cmp_bank_city').val('');
                    $('#cmp_bank_state').val('');
                    document.getElementById('errormsg').innerHTML = "Bank details not get please fill.";
                    $('#pincode').focus();
                    return false;
                }
                else {
                    var getData = $.parseJSON(data);
                    $('#cmp_bankname').val(getData.bank_name);
                    $('#cmp_bankbranch').val(getData.branch);
                    $('#cmp_bank_add').val(getData.address);
                    $('#cmp_bank_city').val(getData.city);
                    $('#cmp_bank_state').val(getData.state);
                }
            },
        });
    }
})

$("#respincode").change(function () {

    var respincode = $('#respincode').val();
    document.getElementById('errormsg').innerHTML = "";
    if (respincode == "") {
        $('#getrescity').val('');
        $('#getresstate').val('');
    }
    else {
        $.ajax({
            type: 'POST',
            url: "admin/cargo_users/getrescitystate", //file which read zip code excel file
            data: { 'respincode': respincode },
            success: function (data) {
                if (data == '') {
                    $('#getrescity').val('');
                    $('#getresstate').val('');
                    document.getElementById('errormsg').innerHTML = "Pincode not available";
                    $('#respincode').focus();
                    return false;
                }
                else {
                    var getData = $.parseJSON(data);
                    $('#getrescity').val(getData.district);
                    $('#getresstate').val(getData.state);
                }
            },
        });
    }
});

$("#sellerpincode").change(function () {

    var sellerpincode = $('#sellerpincode').val();
    document.getElementById('errormsg').innerHTML = "";
    if (sellerpincode == "") {
        $('#sellergetcity').val('');
        $('#sellergetstate').val('');
    }
    else {
        $.ajax({
            type: 'POST',
            url: "admin/cargo_users/getrescitystate", //file which read zip code excel file
            data: { 'sellerpincode': sellerpincode },
            success: function (data) {
                if (data == '') {
                    $('#sellergetcity').val('');
                    $('#sellergetstate').val('');
                    document.getElementById('errormsg').innerHTML = "Pincode not available";
                    $('#sellerpincode').focus();
                    return false;
                }
                else {
                    var getData = $.parseJSON(data);
                    $('#sellergetcity').val(getData.district);
                    $('#sellergetstate').val(getData.state);
                }
            },
        });
    }
});

$("#cargocancelchequeimageuplaod").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('chequeimage', file_data);
    $.ajax({
        url: 'admin/cargo_users/cargo_upload_cheque_img',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data)
        {
            if (data.success)
            {
                $("#logo_preview").attr('src', data.success);
                $("#logo_field").val(data.success);
            }
            else
            {
                $("#message").html(data.error);
            }
        }
    });
});

$("#fbacancelchequeimageuplaod").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('chequeimage', file_data);
    $.ajax({
        url: 'admin/fba_users/cargo_upload_cheque_img',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data)
        {
            if (data.success)
            {
                $("#logo_preview").attr('src', data.success);
                $("#logo_field").val(data.success);
            }
            else
            {
                $("#message").html(data.error);
            }
        }
    });
});

$(".seller_fba_plan_forms").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/fba_users/sellerfranchiseplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});

$("#cargosoledocFile").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('soleimage', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_soledoc_img',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#soledoc_preview").attr('src', data.success);
                $("#soledoc_field").val(data.success);
            }
            else {
                $("#solemessage").html(data.message);
            }
        }
    });
});

$("#cargopartenrdocFile1").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo1', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_doc1',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview1").attr('src', data.success);
                $("#doc_field1").val(data.success);
            }
            else {
                $("#documentmessage").html(data.message);
            }
        }
    });
});

$("#cargopartenrdocFile12").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo12', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_doc12',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview12").attr('src', data.success);
                $("#doc_field12").val(data.success);
            }
            else {
                $("#documentmessage1").html(data.message);
            }
        }
    });
});
$("#cargopartenrdocFilepp1").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfopp1', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_docpp',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_previewpp1").attr('src', data.success);
                $("#doc_fieldpp1").val(data.success);
            }
            else {
                $("#documentmessagepp1").html(data.message);
            }
        }
    });
});

$("#cargopartenrdocFilepp2").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfopp2', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_docpp2',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_previewpp2").attr('src', data.success);
                $("#doc_fieldpp2").val(data.success);
            }
            else {
                $("#documentmessagepp2").html(data.message);
            }
        }
    });
});

$("#cargopartenrdocFile2").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo2', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_doc2',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview2").attr('src', data.success);
                $("#doc_field2").val(data.success);
            }
            else {
                $("#documentmessage2").html(data.message);
            }
        }
    });
});

$("#cargopartenrdocFile21").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('documentinfo21', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_doc21',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#doc_preview21").attr('src', data.success);
                $("#doc_field21").val(data.success);
            }
            else {
                $("#documentmessage21").html(data.message);
            }
        }
    });
});

$("#gstupload").on("change", function () {
    var file_data = $(this).prop('files')[0];
    var form_data = new FormData();
    form_data.append('gstfileupload', file_data);
    $.ajax({
        url: 'admin/cargo_users/upload_gstfile',
        type: "POST",
        data: form_data,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            if (data.error)
                alert(data.error);
            if (data.success) {
                $("#gst_file2").val(data.success);
            }
            else {
                $("#gstmessage").html(data.message);
            }
        }
    });
});

$('#cargo_user_sms_setting_form').click(function () {
    var data = new FormData();
    sms_send = $('.sms_send').val();
    seeler_id_sms=$('#seeler_id_sms').val();
    //alert(sms_send);
    data.append('sms_send', sms_send);
    data.append('user_id', seeler_id_sms);
    
    $.ajax({
        url: 'admin/cargo_users/sms_setting',
        type: 'POST',
        data: data,
        cache: false,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                
            }
            else {
                alert(data.error);
            }
        }
    });
    
})
  /*--Admin Seller View Page Ajax For Cargo user End here--*/

  // Bulk xpressbees employee code...
  $('#bulk_xbempcode_submit').on('click', function(e) {		
    var escalation_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function()
    {
        escalation_ids.push($(this).val());
    });
    if (escalation_ids.length < 1)
    {
        alert('Please select records');
        return;
    }
    
    $("#esc_ids").val(escalation_ids);
    $('#bulk_empcode_modal').modal('show');
});

// Bulk xpressbees employee code...
$("#bulk_xb_empcode_submit").on('click', function(e)
{
    var xb_emp_code_id = $('#xb_emp_code').val();
    e.preventDefault();
    var verifyConfirm = confirm("Are you sure");
    if (verifyConfirm == true)
    {
        var user_ids = $('#esc_ids').val();
        $.ajax({
            url: 'admin/users/bulk_xbempcode',
            type: "POST",
            data: {
                user_ids: user_ids,
                xb_emp_code: xb_emp_code_id
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    }
});


$.each($(".date-range-picker-user"), function () {
    $(this).daterangepicker({
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(30, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            //'Life Time': ['01/02/2021', moment()]
        },
        "startDate": '01/02/2021',
        "endDate": moment(),
    }, function (start, end, label) {
        
        if(label == 'Custom Range')
        {
            days = (end- start) / (1000 * 60 * 60 * 24);
            new_days = Math.round(days);
            if(new_days >=60)
            {
            $('#date-min').val(start.format('YYYY-MM-DD'));
            $('#date-max').val(start.add(60, 'days').format('YYYY-MM-DD'));
            }
            else{
                $('#date-min').val(start.format('YYYY-MM-DD'));
                $('#date-max').val(end.format('YYYY-MM-DD'));
            }
        }else{
            $('#date-min').val(start.format('YYYY-MM-DD'));
            $('#date-max').val(end.format('YYYY-MM-DD'));
        }
        // $('#date-min').val(start.format('YYYY-MM-DD'));
        // $('#date-max').val(end.format('YYYY-MM-DD'));
        
        if (typeof dateRangeFunction == 'function') {
            dateRangeFunction();
        }
      //  console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
    if ($(this).attr('data-start-date').length != 0)
        $(this).data('daterangepicker').setStartDate(moment($(this).attr('data-start-date'), 'YYYY-MM-DD'));
    if ($(this).attr('data-end-date').length != 0)
        $(this).data('daterangepicker').setEndDate(moment($(this).attr('data-end-date'), 'YYYY-MM-DD'));
});


$(".seller_franchise_plan_form").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/users/sellerfranchiseplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});


$(".seller_franchise_plan_forms").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/sellerfranchiseplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});


// Billing Block status
$('#cargo_billing_block_status_form').click(function () {
    var data = new FormData();
    billing_block_type = $('.billing_block_type').val();
    seeler_id_billing=$('#seeler_id_billing').val();
    //alert(sms_send);
    data.append('billing_block_type', billing_block_type);
    data.append('user_id', seeler_id_billing);
    
    $.ajax({
        url: 'admin/cargo_users/billling_block_status',
        type: 'POST',
        data: data,
        cache: false,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                
            }
            else {
                alert(data.error);
            }
        }
    });
    
});


  // Bulk credit limit set by user id tat code...
  $('#bulk_tat_credit_limit_status').on('click', function(e) {      
    var escalation_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function()
    {
        escalation_ids.push($(this).val());
    });
    if (escalation_ids.length < 1)
    {
        alert('Please select records');
        return;
    }
    
    $("#cl_ids").val(escalation_ids);
    $('#bulk_credit_limit_modal').modal('show');
});

$('#billing_block_status').on('click', function(e) {      
    var escalation_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function()
    {
        escalation_ids.push($(this).val());
    });
    if (escalation_ids.length < 1)
    {
        alert('Please select records');
        return;
    }
    
    $("#cl_ids_block").val(escalation_ids);
    $('#billing_block_limit_modal').modal('show');
});


$("#change_credit_limit_stauts_submit").on('click', function(e) {
            
    var credit_limit_status_tat_id = $('select#credit_limit_status_tat_id option:selected').val();
    e.preventDefault();
    var verifyConfirm = confirm("Are you sure");
    if (verifyConfirm == true) {
        var user_ids = $('#cl_ids').val();
        //alert(user_ids);
        $.ajax({
            url: 'admin/cargo_users/credit_limit_form',
            type: "POST",
            data: {
                user_ids: user_ids,
                credit_limit_status_tat_id: credit_limit_status_tat_id
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    }
});


$("#change_billing_block_status").on('click', function(e) {
            
    var billing_block = $('select#invaoice_tat_type option:selected').val();
    e.preventDefault();
    var verifyConfirm = confirm("Are you sure");
    if (verifyConfirm == true) {
        var user_ids = $('#cl_ids_block').val();
        //alert(user_ids);
        $.ajax({
            url: 'admin/cargo_users/billing_block_form',
            type: "POST",
            data: {
                user_ids: user_ids,
                billing_block: billing_block
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    }
});


$(".seller_b2ch_plan_forms").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/sellerb2chsplan',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data) {
            if (data.success) {
                alert(data.success);
                location.reload();
            } else {
                alert(data.error);
            }
        }
    });
});

$(".create_remittance").on('click', function (event)
{
    event.preventDefault();
    if (!confirm('Are You Sure To Create Remittance ?'))
        return;
    var user_ids = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function () {
        user_ids.push($(this).val());
    });
    var checkValues = user_ids.join(",");
    $.ajax({
        url: 'admin/remittance/create_bulk_remittance_process',
        type: "POST",
        data: 'ids=' + checkValues,
        cache: false,
        success: function (data)
        {
            if (data.success)
            {
                alert(data.success);
                location.reload();
            }
            else
            {
                alert(data.error);
            }
        }
    });
});

$("#remittance_cycle_change").submit(function (event) {
    event.preventDefault();
    $.ajax({
        url: 'admin/cargo_users/freeze_remittance',
        type: "POST",
        data: $(this).serialize(),
        cache: false,
        success: function (data)
        {
            if (data.success) {
                alert(data.success);
                location.reload();
            }
            else {
                alert(data.error);
            }
        }
    });
});

$(".user_add_remove_tags_button").on("click", function (e) {
    e.preventDefault();
    var action = $(this).attr("data-tag-action");
    $.ajax({
        url: "tags/" + action,
        type: "GET",
        cache: false,
        success: function (data) {
            $("#user_add_remove_tags").html(data);
        },
    });
});