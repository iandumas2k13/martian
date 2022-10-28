<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
  <?php

      require_once("../access/connection.php");

      $sql = "select a.*, count(b.martian_id) martian_cnt from base a
              left join martian b on b.base_id = a.base_id 
              group by a.base_id 
              order by a.base_name ";
      $result = $mysqli -> query($sql);
      while($row = $result -> fetch_assoc()) {
        echo "<div class='col'>
                <div class='card'>
                  <div class='card-header d-flex justify-content-between'>
                    <div class='pt-1 ellipsis ellipsis ellipsis-line-1'>".$row["base_name"]."</div>
                    <button type='button' class='btn btn-sm btn-outline-secondary px-3' onclick='fnEditBase(".$row["base_id"].")'><i class='zmdi zmdi-edit'></i></button>
                  </div>
                  <div class='card-body'>
                    <h6 class='card-title d-flex justify-content-between border-bottom pb-2'>
                      <span><i class='zmdi zmdi-calendar-alt'></i>&nbsp;".($row["founded"] == ""? "N/A":date('M. d, Y', strtotime($row["founded"])))."</span>
                      <span><i class='zmdi zmdi-accounts-alt'></i>&nbsp;".$row["martian_cnt"]."</span>
                    </h6>
                    <button class='btn btn-outline-secondary btn-sm w-100' onclick='fnViewBaseDetails(".$row["base_id"].")'><i class='zmdi zmdi-accounts-alt'></i>&nbsp; Martian</button>
                  </div>
                </div>
              </div>";
      }
      echo "<div class='col d-flex align-items-stretch'>
            <button type='button' class='btn btn-outline-secondary w-100 fs-1' onclick='fnEditBase(0)' style='min-height: 149px'><i class='zmdi zmdi-plus'></i></button>
          </div>";
  ?>
</div>