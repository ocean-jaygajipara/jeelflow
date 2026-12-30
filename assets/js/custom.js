function updateBoxAndBagFromQty(t) {
    var row = $(t).parent('td').parent('tr');
    var db_box_value = parseFloat($(row).find("input.box_value").val());
    var db_bag_value = parseFloat($(row).find("input.bag_value").val());
    var quantity = parseFloat($(row).find("td").find("input.qty").val());

    var boxCount = Math.floor(quantity / db_box_value);
    var remaining = quantity % db_box_value;
    var bagCount = Math.floor(remaining / db_bag_value);
    var looseCount = remaining % db_bag_value;

    $(row).find("td").find("input.box").val(boxCount);
    $(row).find("td").find("input.bag").val(bagCount);
    $(row).find("td").find("input.loose").val(looseCount);

    recalculateRow(t);
}

function changeQty(t, type) {
    var row = $(t).parent('td').parent('tr');
    var db_box_value = parseFloat($(row).find("input.box_value").val());
    var db_bag_value = parseFloat($(row).find("input.bag_value").val());

    var bag = parseFloat($(row).find("td").find("input.bag").val());
    var box = parseFloat($(row).find("td").find("input.box").val());
    var quantity = 0;

    if (type == 1) { // box
        $(row).find("td").find("input.bag").val('');
        quantity = box * db_box_value;
    } else if (type == 2) { // bag
        $(row).find("td").find("input.box").val('');
        quantity = bag * db_bag_value;
    }

    $(row).find("td").find("input.qty").val(quantity);
    recalculateRow(t);
}

function recalculateRow(t, discount_type = "") {
    var row = $(t).parent('td').parent('tr');
    var total_row = $('#productBody tr').length;

    if (discount_type == 1) {
        $(row).find("td").find("input.discount_percentage").val("");
    } else if (discount_type == 2) {
        $(row).find("td").find("input.discount_flat").val("");
    }

    var price = $(row).find("td").find("input.price").val();
    var qty = $(row).find("td").find("input.qty").val();
    var discount_flat = $(row).find("td").find("input.discount_flat").val();
    var discount_percentage = $(row).find("td").find("input.discount_percentage").val();
    var taxable_amount = $(row).find("td").find("input.taxable_amount").val();

    var master_quantity = $("#master_quantity").val();
    var master_amount = $("#master_amount").val();
    var master_taxable_amount = $("#master_taxable_amount").val();
    var master_gst_amount = $("#master_gst_amount").val();
    var master_sub_total = $("#master_sub_total").val();

    var cash_discount_percentage = $("#cash_discount_percentage").val();
    var additional_discount_percentage = $("#additional_discount_percentage").val();

    var packing_forwarding_charge = $("#packing_forwarding_charge").val();
    var transport = $("#transport").val();

    if (qty && event != undefined) {
        if (event.keyCode == 46 || event.keyCode == 8) {
        } else if (/\D/g.test(qty)) {
            if (qty_allow_option == 0) {
                toastr.error("Only Digits Allowed");
                qty = qty.replace(/\D/g, '');
            }
        }
    }

    if (discount_flat < 0) {
        toastr.error("Minus Value Not Allowed!");
        $(row).find("td").find("input.discount_flat").val("");
        discount_flat = 0;
    }

    if (discount_percentage < 0) {
        toastr.error("Minus Value Not Allowed!");
        $(row).find("td").find("input.discount_percentage").val("");
        discount_percentage = 0;
    }

    if (isNaN(packing_forwarding_charge) || packing_forwarding_charge == "NaN" || packing_forwarding_charge == "") {
        packing_forwarding_charge = 0;
    }

    if (isNaN(transport) || transport == "NaN" || transport == "") {
        transport = 0;
    }

    if (isNaN(master_quantity) || master_quantity == "NaN" || master_quantity == "") {
        master_quantity = 0;
    }

    if (isNaN(master_amount) || master_amount == "NaN" || master_amount == "") {
        master_amount = 0;
    }

    if (isNaN(master_taxable_amount) || master_taxable_amount == "NaN" || master_taxable_amount == "") {
        master_taxable_amount = 0;
    }

    if (isNaN(master_gst_amount) || master_gst_amount == "NaN" || master_gst_amount == "") {
        master_gst_amount = 0;
    }

    if (isNaN(master_sub_total) || master_sub_total == "NaN" || master_sub_total == "") {
        master_sub_total = 0;
    }

    if (isNaN(qty) || qty == "NaN" || qty == "") {
        qty = 0;
    }

    if (isNaN(discount_flat) || discount_flat == "NaN" || discount_flat == "") {
        discount_flat = 0;
    }

    if (isNaN(discount_percentage) || discount_percentage == "NaN" || discount_percentage == "") {
        discount_percentage = 0;
    }

    if (isNaN(cash_discount_percentage) || cash_discount_percentage == "NaN" || cash_discount_percentage == "") {
        cash_discount_percentage = 0;
    }

    if (isNaN(additional_discount_percentage) || additional_discount_percentage == "NaN" || additional_discount_percentage == "") {
        additional_discount_percentage = 0;
    }

    if (isNaN(taxable_amount) || taxable_amount == "NaN" || taxable_amount == "") {
        taxable_amount = 0;
    }

    var per_product_packing_charge = parseFloat(packing_forwarding_charge / total_row);
    var per_transport_charge = parseFloat(transport / total_row);

    var amount = price * qty;
    if (discount_flat != "" && discount_flat != 0) {
        var rate_in_amount = (parseFloat(price) - parseFloat(discount_flat));
    } else {
        var rate_in_amount = (parseFloat(price) * (1 - (parseFloat(discount_percentage) / 100)));
    }
    amount = parseFloat(rate_in_amount) * parseFloat(qty);

    $(row).find("td").find("input.rate_in_amount").val(rate_in_amount.toFixed(2));
    $(row).find("td").find("input.amount").val(amount.toFixed(2));
    $(row).find("td").find("input.taxable_amount").val(amount.toFixed(2));

    let totalQty = 0;
    $('input[name="qty[]"]').each(function () {
        let qty = parseFloat($(this).val()) || 0;
        totalQty += qty;
    });

    let totalamount = 0;
    let total_taxable_amount = 0;
    let total_cash_discount_amount = 0;
    let total_additional_discount_amount = 0;

    $('input[name="amount[]"]').each(function (index) {
        let amount = parseFloat($(this).val()) || 0;
        let gst_in_percentage = $('input[name="gst_in_percentage[]"]').eq(index).val();

        var input_cash_discount_amount = $("#cash_discount_amount").val() || 0;
        var input_cash_discount_amount_per_product = parseFloat(input_cash_discount_amount) / total_row;

        var input_additional_discount_amount = $("#additional_discount_amount").val() || 0;
        var input_additional_discount_amount_per_product = parseFloat(input_additional_discount_amount) / total_row;

        totalamount += amount;
        let cash_discount_amount = (cash_discount_percentage !== 0) ? (amount * (cash_discount_percentage / 100)) : input_cash_discount_amount_per_product;
        let discounted_amount = amount - cash_discount_amount;
        total_cash_discount_amount += parseFloat(cash_discount_amount);

        let additional_discount_amount = (additional_discount_percentage !== 0) ? (discounted_amount * (additional_discount_percentage / 100)) : input_additional_discount_amount_per_product;
        let new_taxable_amount = discounted_amount - additional_discount_amount;
        total_additional_discount_amount += parseFloat(additional_discount_amount);

        new_taxable_amount += per_product_packing_charge + per_transport_charge;
        $('input[name="taxable_amount[]"]').eq(index).val(new_taxable_amount.toFixed(2));
        total_taxable_amount += new_taxable_amount;

        var gst_amount = new_taxable_amount * (parseFloat(gst_in_percentage) / 100);
        var sub_total = parseFloat(new_taxable_amount) + parseFloat(gst_amount);

        $('input[name="gst_amount[]"]').eq(index).val(gst_amount.toFixed(2));
        $('input[name="subtotal[]"]').eq(index).val(sub_total.toFixed(2));
    });

    let total_gst_amount = 0;
    $('input[name="gst_amount[]"]').each(function () {
        let gst_amount = parseFloat($(this).val()) || 0;
        total_gst_amount += gst_amount;
    });

    $("#master_quantity").val(totalQty);
    $("#master_amount").val(totalamount.toFixed(2));
    $("#master_taxable_amount").val(total_taxable_amount.toFixed(2));
    $('#total_taxable').val(total_taxable_amount.toFixed(2));
    $("#master_gst_amount").val(total_gst_amount.toFixed(2));
    $("#master_sub_total").val(parseFloat(total_gst_amount.toFixed(2)) + parseFloat(total_taxable_amount.toFixed(2)));

    total_cash_discount_amount = parseFloat(total_cash_discount_amount) || 0;
    $("#cash_discount_amount").val(total_cash_discount_amount.toFixed(2));

    total_additional_discount_amount = parseFloat(total_additional_discount_amount) || 0;
    $("#additional_discount_amount").val(total_additional_discount_amount.toFixed(2));

    if ($("#gst_on_off_switch").is(":checked")) {
        $('#gst_amount').val(total_gst_amount.toFixed(2));
    } else {
        $('#gst_amount').val(0.00);
    }

    if ($("#is_tcs_applicable").is(":checked")) {
        var temp_total = parseFloat($('#gst_amount').val()) + total_taxable_amount;
        var tcs_amount = temp_total * (0.1 / 100);
        $('#tcs_amount').val(tcs_amount.toFixed(2));
    } else {
        $('#tcs_amount').val(0.00);
    }

    var grand_total = parseFloat($('#gst_amount').val()) + total_taxable_amount + parseFloat($('#tcs_amount').val());
    let decimalPart = grand_total % 1;
    $('#round_off').val(decimalPart.toFixed(2));
    $('#grand_total').val(Math.round(grand_total.toFixed(2)));
}

$('#gst_on_off_switch').click(function () {
    recalculateRow();
});

$('#is_tcs_applicable').click(function () {
    recalculateRow();
});