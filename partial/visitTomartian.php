<?php

$visitors_id = $_GET["visitors_id"];


require_once("../access/connection.php");

$first_name = "";
$last_name = "";
?>
<script>
    $(document).ready( function(){

$(document).on('change', '.base-select-box', function(e){

    let fd = new FormData();
    let thana = $(this).val();
    fd.append('base_id', thana);
    // In this part of the code according to the selected thana, we are going to fetch
    // the rows from the second table Area, the php will return a json structure that contains the  rows
    // or more with the  Area that belong to thana.

    $.ajax({
        url: "partial/get_options.php",
        type: "POST",
        data: fd,
        processData: false,
        contentType: false,

        complete: function (results) {
            try {
                let str = JSON.parse(results.responseText);
                updateDOM(str)
                console.log(str)
            } catch (e) {
                console.error(e.message);
            }
        },
    });


});

updateDOM = (options) => {

    let areaSelectBox = $('.martian-select-box');
    let options_dom = '';

    $.each(options, function(i, v) {
     options_dom += `<option value="${v.martian_id}">${v.name}</option>`;
    });
    areaSelectBox.html ('');
    areaSelectBox.append(options_dom);
};


})
    </script>

<input type="hidden" name="visitors_id" value="<?php echo $visitors_id; ?>" />



<div class="form-floating">
    <select class="base-select-box form-select" id="base_id" name="base_id" aria-label="Floating label select example">
        <option>Select...</option>
        <?php

        $sql = "select  base_id,base_name from Base";
        $stmt = $mysqli->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row["base_id"] . "'>" . $row["base_name"] . "</option>";
        }

        ?>
    </select>
    <label for="floatingSelect">Select Base</label>
</div>
<div class="form-floating">
    <select class="martian-select-box  form-select" id="host_id" name="host_id" aria-label="Floating label select example">
        <option>Select...</option>
    
      
    </select>
    <label for="floatingSelect">Select Martian</label>
</div>

<script>
    var martian_saving = false;
    $("#frm-martian").unbind("submit").on("submit", function(e) {
        event.preventDefault();
        event.stopPropagation();

        if (martian_saving)
            return;

        martian_saving = true;
        var form = $("#frm-martian");

        if (form[0].checkValidity()) {
            $.post('data/savevisitor.php', form.serialize(), function(e) {
                if (e == "success") {
                    fnLoadVisitorList();
                    JToast("success", "Success", "Visitor  has been saved.");
                    $('#modal-martian').modal('hide');
                } else {
                    JToast("error", "Error", "Server error, please try again.");
                }
            });
        }

        $("#frm-martian .validate-me").addClass("was-validated");
    })
</script>

<?php

$result->free_result();

$mysqli->close();

?>
