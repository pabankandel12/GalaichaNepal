<?php
// session_start();
// include('admin/config.php');
// ?>

// <?php
// if(isset($_POST['submit1'])){
//   $Fullname = $_POST['fullname'];
//   $username = $_POST['username'];
//   $email = $_POST['email'];
//   $number = $_POST['number'];
//   $address =$_POST['address'];
//   $password = $_POST['password'];
//   $cpassword = $_POST['cpassword'];

//    $encriptionPassword = password_hash($password,PASSWORD_DEFAULT);

//   $file_name=$_FILES['profileImage']['name'];
//   $file_tmp=$_FILES['profileImage']['tmp_name'];
//   $file_size=$_FILES['profileImage']['size'];
//   $file_type=$_FILES['profileImage']['type'];

//   $upload= move_uploaded_file($file_tmp,"user-image/".$file_name);
//     // Check if all fields are filled
//     if (empty($Fullname) || empty($username) || empty($number) || empty($email) || empty($address) || empty($password) || empty($cpassword)) {
//       die('Please fill all the fields.');
//   }

//   // Validate email
//   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//       die('Invalid email format.');
//   }

//   // Validate phone number (example: 10 digits)
//   if (!preg_match('/^\d{10}$/', $number)) {
//       die('Invalid phone number.');
//   }
//   if($password === $cpassword){
//     $sql = "INSERT INTO User(name,username,email,phone,password,pro_image,address) Values('$Fullname','$username','$email','$number',' $encriptionPassword', '$file_name','$address')";
//     if(mysqli_query($conn,$sql)){
//         header("Location: index.php");
//     } else {

//         echo "Error: " . $sql . "<br>" . mysqli_error($conn);
//     }
//   }else{
//     echo "<script>alert('password does't match!'); window.location='index.php';</script>";
//   }
// }

// ?>

// <?php   
// if(isset($_POST['submit'])){
//   $username = $_POST['email'];
//   $password = $_POST['password'];

//   if(!empty($username) && !empty($password)){
//       $sql = "SELECT * FROM user";
//       $result = mysqli_query($conn, $sql);

//       if(mysqli_num_rows($result) > 0){
//           while($row = mysqli_fetch_assoc($result)){
//               if($row['email'] == $username && password_verify($password, $row['password'])){
//                   $_SESSION['Normal_username'] = $username;
//                   echo "<script>alert('You are Login!'); window.location='index.php';</script>";
//                   exit; // stop the script from continuing
//               }
//           }
//           echo "<script>alert('wrong username or password!!'); window.location='index.php';</script>";
//       } else {
//           echo "<script>alert('No users found!'); window.location='index.php';</script>";
//       }
//   }
// }



session_start();
include('admin/config.php');

// -------------------- SIGNUP --------------------
if (isset($_POST['submit1'])) {
    $Fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $number   = $_POST['number'];
    $address  = $_POST['address'];
    $password = $_POST['password'];
    $cpassword= $_POST['cpassword'];
    $role = "normal";
    // Validate empty fields
    if (empty($Fullname) || empty($username) || empty($number) || empty($email) || empty($address) || empty($password) || empty($cpassword)) {
        die('Please fill all the fields.');
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email format.');
    }

    // Validate phone number (10 digits)
    if (!preg_match('/^\d{10}$/', $number)) {
        die('Invalid phone number.');
    }

    // Confirm password
    if ($password !== $cpassword) {
        echo "<script>alert('Password doesn’t match!'); window.location='index.php';</script>";
        exit;
    }

    // Hash password
    $encriptionPassword = password_hash($password, PASSWORD_DEFAULT);

    // File upload
    $file_name = $_FILES['profileImage']['name'];
    $file_tmp  = $_FILES['profileImage']['tmp_name'];
    if (!empty($file_name)) {
        move_uploaded_file($file_tmp, "user-image/" . $file_name);
    } else {
        $file_name = ""; // default blank
    }
    
    // Insert into DB
    $sql = "INSERT INTO user (name, username, email, phone, password, pro_image, address,role) 
            VALUES ('$Fullname', '$username', '$email', '$number', '$encriptionPassword', '$file_name', '$address','$role')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('You are sign up!');</script>";
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

// -------------------- LOGIN --------------------
if (isset($_POST['submit'])) {
    $username = $_POST['email'];   // actually email
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        // Select user by email
        $sql = "SELECT * FROM user WHERE email='$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // Verify password
            if (password_verify($password, $row['password'])) {

                // Check user role
                if (isset($row['role']) && strtolower($row['role']) == 'normal') {
                    $_SESSION['Normal_username'] = $row['username'];
                    echo "<script>alert('You are Logged In as Normal User!'); window.location='index.php';</script>";
                } else {
                    $_SESSION['Admin_username'] = $row['username'];
                    echo "<script>alert('You are Logged In as Admin!'); window.location='admin/dashboard.php';</script>";
                }
                exit;
            } else {
                echo "<script>alert('Wrong password!'); window.location='index.php';</script>";
            }
        } else {
            echo "<script>alert('Email not registered!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Please enter both email and password.'); window.location='index.php';</script>";
    }
}
    
 ?>