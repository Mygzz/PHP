
<?php 

    if(isset($_POST['add_students'])) {
        include 'dbcon.php';

        $fname = $_POST['first_name'];
        $lname = $_POST['last_name'];
        $age = $_POST['age'];

        if($fname == '' || empty($fname)) {
            header("location:index.php?message=First Name is required");
        }
        elseif($lname == '' || empty($lname)) {
            header("location:index.php?message=Last Name is required");
        }
        elseif($age == '' || empty($age)) {
            header("location:index.php?message=Age is required");
        }   


        else{
            $query = "INSERT INTO students (first_name, last_name, age) VALUES ('$fname', '$lname', '$age')";
            $result = mysqli_query($conn, $query);

            if($result){
                header("Location: index.php?message=Student Added Successfully");
                exit();
            } else {
                die("Insertion Failed: " . mysqli_error($conn));
            }
        }
    }
?>