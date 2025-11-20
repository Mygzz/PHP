<?php include 'header.php'; ?>
<?php include 'dbcon.php'; ?>


<?php 
if(isset($_GET['id'])) {
    $student_id = $_GET['id'];

    $query = "SELECT * FROM students WHERE id='$student_id'";
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("Query Failed". mysqli_error($conn));
    }
    else{
        $row = mysqli_fetch_assoc($result);
        if(!$row){
            die("Student not found.");
        }
        $fname = $row['first_name'];
        $lname = $row['last_name'];
        $age = $row['age'];
    }
}
?>

<?php 
if(isset($_POST['update_student'])) {
    if(!isset($_GET['id'])) {
        die("Student ID is missing.");
    }
    $student_id = $_GET['id'];

    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $age = (int)$_POST['age'];

    $query = "UPDATE students SET first_name='$fname', last_name='$lname', age='$age' WHERE id='$student_id'";
    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: index.php?message=Student Updated Successfully");
        exit();
    } else {
        die("Update Failed: " . mysqli_error($conn));
    }
}
?>


    <form action= "update_page.php?id=<?php echo isset($student_id) ? $student_id : ''; ?>" method="POST">
    <div class="form-group">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" class="form-control" value="<?php echo isset($fname) ? htmlspecialchars($fname) : ''; ?>">

    </div>
    <div class="form-group">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" class="form-control" value="<?php echo isset($lname) ? htmlspecialchars($lname) : ''; ?>">
    </div>  
    <div class="form-group">
        <label for="age">Age</label>
        <input type="number" id="age" name="age" class="form-control" value="<?php echo isset($age) ? htmlspecialchars($age) : ''; ?>"> 
    </div>
    <input type="submit" class="btn btn-primary" name="update_student" value="Update">
    </form>

<?php include 'footer.php'; ?>