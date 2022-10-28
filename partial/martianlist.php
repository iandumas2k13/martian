<?php

$base_id = $_GET["base_id"];

require_once("../access/connection.php");

$sql = "select * from base where base_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $base_id);

$stmt->execute();
$result = $stmt->get_result();
$base_info = $result->fetch_assoc();

?>

<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary" onclick="fnLoadBaseList()"><i class="zmdi zmdi-chevron-left"></i>&nbsp;Back</button>
            <button class="btn btn-sm btn-primary" onclick="fnEditMartian(0, <?php echo $base_id; ?>)">New Martian</button>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-block border-bottom pb-2">
            <table>
                <tbody>
                    <tr>
                        <td>
                            <span><i class="zmdi zmdi-satellite"></i></span>&nbsp;
                        </td>
                        <td>
                            <h5 class="mb-0"><?php echo $base_info["base_name"]; ?></h5>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="mb-0"><i class="zmdi zmdi-calendar-alt"></i></span>
                        </td>
                        <td>
                            <?php echo ($base_info["founded"] == "" ? "N/A" : date('M. d, Y', strtotime($base_info["founded"]))); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Supervisor</th>
                <th class='text-center' style="width: 90px">...</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $sql = "select a.martian_id, CONCAT(a.first_name, ' ', a.last_name) name, CONCAT(b.first_name, ' ', b.last_name) super_name,(select count(visitor_id) from visitor as c where c.host_id = a.martian_id) visit from martian a
                    left join martian b on b.martian_id = a.super_id   where a.base_id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $base_id);

            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["name"] . "</td>
                            <td>" . $row["super_name"] . "</td>
                            <td class='text-center'>
                                <div class='btn-group'>
                                    <button type='button' class='btn btn-sm btn-outline-secondary px-3' onclick='fnEditMartian(" . $row["martian_id"] . "," . $base_id . ")'><i class='zmdi zmdi-edit'></i></button>
                                    <button type='button' class='btn btn-sm btn-outline-secondary px-3' onclick='fnViewVisitor(" . $row["martian_id"] . ")'>(" . $row["visit"] . ")<i class='zmdi zmdi-home'></i></button>
                               
                                    <button type='button' class='btn btn-sm btn-danger px-3' onclick='fnDeleteMartian(" . $row["martian_id"] . "," . $base_id . ")'><i class='zmdi zmdi-delete'></i></button>
                                </div>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td class='text-center' colspan='3'>No matians found...</td></tr>";
            }

            ?>
        </tbody>
    </table>
</div>