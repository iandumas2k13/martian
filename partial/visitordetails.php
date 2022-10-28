<?php

$visitor_id = $_GET["visitors_id"];

require_once("../access/connection.php");

$first_name = "";
$last_name = "";

if ($visitor_id > 0) {
    $sql = "select * from visitor where visitor_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $visitor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = $result->fetch_assoc();

    $first_name = $data["first_name"];
    $last_name = $data["last_name"];
}


?>

<input type="hidden" name="visitor_id" value="<?php echo $visitor_id; ?>" />
<div class="form-floating mb-3 validate-me">
    <input type="text" class="form-control" id="first_name" name="first_name" aria-label=" first_name" placeholder="First name" value="<?php echo $first_name; ?>" required />
    <label for="first_name">First name</label>
    <div class="invalid-feedback">
        Please provide a first name.
    </div>
</div>

<div class="form-floating mb-3 validate-me">
    <input type="text" class="form-control" id="last_name" name="last_name" aria-label=" last_name" placeholder="Last name" value="<?php echo $last_name ?>" required />
    <label for="first_name">Last name</label>
    <div class="invalid-feedback">
        Please provide a last name.
    </div>
</div>


   
</div>

<script>
    var visitor_saving = false;
    $("#frm-martian").unbind("submit").on("submit", function(e) {
        event.preventDefault();
        event.stopPropagation();

        if (visitor_saving)
            return;

            visitor_saving = true;
        var form = $("#frm-martian");

        if (form[0].checkValidity()) {
            $.post('data/savevisitordetails.php', form.serialize(), function(e) {
                if (e == "success") {
                    fnLoadVisitorList();
                    JToast("success", "Success", "Visitor information has been saved.");
                    $('#modal-visitor').modal('hide');
                } else {
                    JToast("error", "Error", "Server error, please try again.");
                }
            });
        }

       $("#frm-martian .validate-me").addClass("was-validated");
    })
</script>

<?php
$mysqli->close();
?>
