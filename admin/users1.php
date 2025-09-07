<?php include "header.php";
if($_SESSION["user_role"] == '0'){
  header("Location: {$hostname}/admin/post.php");
}
?>
<?php
include "config.php";
$limit = 4;
if(isset($_GET['page'])){
    $page = $_GET['page'];
}
else{
    $page=1;
}
$offset = ($page-1)*$limit;
$sql = "SELECT * FROM user ORDER BY user_id DESC LIMIT {$offset},{$limit}";
$result = mysqli_query($conn, $sql) or die("Query Failed.");
if(mysqli_num_rows($result) > 0)
{
?>
                 <table class="content-table">
                      <thead>
                          <th>S.No.</th>
                          <th>Full Name</th>
                          <th>User Name</th>
                          <th>Role</th>
                          <th>Edit</th>
                          <th>Delete</th>
                      </thead>
                      <tbody>
                        <?php
                          $serial = $offset + 1;
                          while($row = mysqli_fetch_assoc($result)) {
                        ?>
                          <tr>
                              <td class='id'><?php echo $serial; ?></td>
                              <td><?php echo $row['first_name'] . " ". $row['last_name']; ?></td>
                              <td><?php echo $row['username']; ?></td>
                              <td><?php
                                  if($row['role'] == 1){
                                    echo "Admin";
                                  }else{
                                    echo "Normal";
                                  }
                               ?></td>
                              <td class='edit'><a href='update-user.php?id=<?php echo $row["user_id"]; ?>'><i class='fa fa-edit'></i></a></td>
                              <td class='delete'><a href='delete-user.php?id=<?php echo $row["user_id"]; ?>'><i class='fa fa-trash-o'></i></a></td>
                          </tr>
                        <?php
                          $serial++;
                        } ?>
                      </tbody>
                  </table>
<?php
}else{
    echo "no result found";
}
$sql1 = "SELECT * FROM user";
$result1 = mysqli_query($conn, $sql1) or die("Query Failed.");
if(mysqli_num_rows($result1) > 0)
{
    $total_records = mysqli_num_rows($result1);
    $total_page = ceil($total_records/$limit);
    echo '<ul class="pagination admin-pagination">';
    if($page > 1){
      echo '<li><a href="users1.php?page='.($page - 1).'">Prev</a></li>';
    }
    for($i = 1; $i <= $total_page; $i++){
        if($i == $page){
          $active = "active";
        }else{
          $active = "";
        }
        echo '<li class="'.$active.'"><a href="users1.php?page='.$i.'">'.$i.'</a></li>';
      }
      if($total_page > $page){
        echo '<li><a href="users1.php?page='.($page + 1).'">Next</a></li>';
      }

      echo '</ul>';
    }
      ?>