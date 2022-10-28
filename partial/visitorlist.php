<?php

require_once("../access/connection.php");
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group">
            <button class="btn btn-sm btn-primary" onclick="fnEditVisitor(0)">New Visitors</button>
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
                            <h5 class="mb-0">Earth</h5>
                        </td>
                    </tr>
                    <tr>
                        <td>
                           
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
                <th>Visitor's Name</th>
                <th>Name of Base </th>
                <th>Name of Martian </th>
                
                <th class='text-center' style="width: 90px">...</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $sql = "SELECT a.visitor_id,concat(a.first_name,' ',a.last_name) visitor,concat(b.first_name,' ',b.last_name) martian,c.base_name FROM `visitor` as a left join martian as b on b.martian_id=a.host_id
            left join base as c on c.base_id=b.base_id";
            $stmt = $mysqli->prepare($sql);
         

            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["visitor"] . "</td>
                            <td>" . $row["base_name"] . "</td>
                            <td>" . $row["martian"] . "</td>
                            <td class='text-center'>
                                <div class='btn-group'>
                                <button type='button' class='btn btn-sm btn-outline-secondary px-3' onclick='fnEditVisitor(" . $row["visitor_id"] . ")'><i class='zmdi zmdi-edit'></i></button>
            
                                    <button type='button' class='btn btn-sm btn-success px-3' onclick='fnVisitMartian(" . $row["visitor_id"] . ")'><i class='zmdi zmdi-airplane'></i></button>
                                    <button type='button' class='btn btn-sm btn-danger px-3' onclick='fnDeleteVisitor(" . $row["visitor_id"] . ")'><i class='zmdi zmdi-delete'></i></button>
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