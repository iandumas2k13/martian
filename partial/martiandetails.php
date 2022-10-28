<?php

$martian_id = $_GET["martian_id"];
$base_id = $_GET["base_id"];

require_once("../access/connection.php");

$first_name = "";
$last_name = "";
$super_id = null;

if ($martian_id > 0) {
    $sql = "select * from martian where martian_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $martian_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = $result->fetch_assoc();

    $first_name = $data["first_name"];
    $last_name = $data["last_name"];
    $super_id = $data["super_id"];
}

?>

<input type="hidden" name="martian_id" value="<?php echo $martian_id; ?>" />
<input type="hidden" name="base_id" value="<?php echo $base_id; ?>" />
<div class="form-floating mb-3 validate-me">
    <input type="text" class="form-control" id="first_name" name="first_name"" aria-label=" first_name" placeholder="First name" value="<?php echo $first_name; ?>" required />
    <label for="first_name">First name</label>
    <div class="invalid-feedback">
        Please provide a first name.
    </div>
</div>

<div class="form-floating mb-3 validate-me">
    <input type="text" class="form-control" id="last_name" name="last_name"" aria-label=" last_name" placeholder="Last name" value="<?php echo $last_name ?>" required />
    <label for="first_name">Last name</label>
    <div class="invalid-feedback">
        Please provide a last name.
    </div>
</div>

<div class="form-floating">
    <select class="form-select" id="super_id" name="super_id" aria-label="Floating label select example">
        <option>Select...</option>
        <?php

        $sql = "select martian_id, concat(first_name, ' ', last_name) name from martian where martian_id != ? and base_id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ii", $martian_id, $base_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row["martian_id"] . "'" . ($data["super_id"] == $martian_id ? " selected" : "") . ">" . $row["name"] . "</option>";
        }

        ?>
    </select>
    <label for="floatingSelect">Works with selects</label>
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
            $.post('data/savemartian.php', form.serialize(), function(e) {
                if (e == "success") {
                    fnViewBaseDetails(<?php echo $base_id; ?>);
                    JToast("success", "Success", "Martian information has been saved.");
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