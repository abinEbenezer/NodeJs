<div class="row m-t-30">
    <div class="col-sm-12 m-b-30">
        <b>Please select a seller to proceed</b>
    </div>
    <div class="col-sm-3">

        <div class="form-group">
            <select name="filter[seller_id]" class="postName form-control" onchange='show_user_page(this.value)' style="width: 100% !important;">
            <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> </option>
            </select>
        </div>

    </div>
</div>

<script>
    function show_user_page(user_id = false) {
        var page_url = '<?= current_url(); ?>/' + user_id;
        window.location.href = page_url;
    }
</script>