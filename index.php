<?php include 'header.php'; ?>
<?php include 'dbcon.php'; ?>

        <div class="box1">
            <h2>Students</h2>

            <!-- trigger modal -->
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Student</button>
        </div>
        <table class="table table-hover table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <!-- db connection -->
            <?php 
                $query = "SELECT * FROM students";

                $result = mysqli_query($conn, $query);

                if(!$result){
                    die("Query Failed". mysqli_error($conn));
                }
                else{
                    while($row = mysqli_fetch_assoc($result)){
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['first_name']; ?></td>
                            <td><?php echo $row['last_name']; ?></td>
                            <td><?php echo $row['age']; ?></td>
                            <td><a href="update_page.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a></td>
                            <td><a href="delete_page.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
                        </tr>
                        <?php
                    }
                }
            ?>

        </tbody>   
            
    </table>
    


    <?php 
        if(isset($_GET['message'])) {
            echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
            ".htmlspecialchars($_GET['message'])."
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
          </div>";
        }


    ?>


    <?php 
        if(isset($_GET['insert_msg'])){
            echo "<h6>".$_GET['insert_msg']."</h6>";
        }    
    ?>
<!-- Modal -->
<form action="insert_data.php" method="POST">
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            
        </button>
      </div>
      <div class="modal-body">
        
            <div class="group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" class="form-control">

                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" class="form-control">

                <label for="age">Age</label>
                <input type="number" id="age" name="age" class="form-control">


            </div>
        
      </div>
      <div class="modal-footer">
        
        <input type="submit" class="btn btn-primary" name="add_students" value="Add">
      </div>
    </div>
  </div>
</div>
</form>
<?php include 'footer.php'; ?>