<?php

$base_id = $_GET["base_id"];

require_once("../access/connection.php");

$base_name = "";
$founded = "";

if ($base_id > 0) {
    $sql = "select * from base where base_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $base_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = $result->fetch_assoc();

    $base_name = $data["base_name"];
    $founded = $data["founded"];
}

?>

<input type="hidden" name="base_id" value="<?php echo $base_id; ?>" />
<div class="form-floating mb-3 validate-me">
    <input type="text" class="form-control" id="base_name" name="base_name"" aria-label=" first_name" placeholder="Name" value="<?php echo $base_name; ?>" required />
    <label for="first_name">Name</label>
    <div class="invalid-feedback">
        Please provide a name.
    </div>
</div>

<div class="form-floating validate-me">
    <input type="date" class="form-control" id="founded" name="founded"" aria-label=" founded" placeholder="Founded date" value="<?php echo $founded; ?>" required />
    <label for="first_name">Date founded</label>
    <div class="invalid-feedback">
        Please provide a date.
    </div>
</div>

<script>
    var base_saving = false;

    $("#frm-base").unbind("submit").on("submit", function(e) {
        event.preventDefault();
        event.stopPropagation();

        if (base_saving)
            return;

        base_saving = true;

        var form = $("#frm-base");

        if (form[0].checkValidity()) {
            $.post('data/savebase.php', form.serialize(), function(e) {
                if (e == "success") {
                    fnLoadBaseList();
                    JToast("success", "Success", "Martian information has been saved.");
                    $('#modal-base').modal('hide');
                } else {
                    JToast("error", "Error", "Server error, please try again.");
                }
            });
        }

        $("#frm-base .validate-me").addClass("was-validated");
    })
</script>