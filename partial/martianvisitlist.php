<?php

$martian_id = $_GET["martian_id"];

require_once("../access/connection.php");

?>


<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>Name</th>
          
            </tr>
        </thead>
        <tbody>
            <?php

            $sql = "select  CONCAT(a.first_name, ' ', a.last_name) name from visitor as a where host_id = ? ";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("i", $martian_id);

            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["name"] . "</td>
                           
                        </tr>";
                }
            } else {
                echo "<tr><td class='text-center' colspan='3'>No Visitor found...</td></tr>";
            }

            ?>
        </tbody>
    </table>
</div>