<?php
session_start();

$conn = mysqli_connect("localhost","root","","company_db");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        echo "<script>alert('Passwords do not match');</script>";
    }
    else
    {
        $check = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            echo "<script>alert('Email already exists');</script>";
        }
        else
        {
            $sql = "INSERT INTO users(name,email,password)
                    VALUES('$name','$email','$password')";

            if(mysqli_query($conn,$sql))
            {
                echo "<script>
                alert('Registration Successful. Please login');
                window.location='index.php';
                </script>";
            }
        }
    }
}

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users
              WHERE email='$email'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        // FIXED SESSION ORDER
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // ADMIN LOGIN
        if($user['role'] == 'admin')
        {
            header("Location: admin.php");
            exit();
        }

        // USER → CHECK PROFILE
        $user_id = $user['id'];

        $profileQuery = mysqli_query($conn,
        "SELECT * FROM profiles WHERE user_id='$user_id'");

        $profile = mysqli_fetch_assoc($profileQuery);

        // NO PROFILE
        if(!$profile)
        {
            echo "<script>
            alert('Please create your profile first');
            window.location='profile_form.php';
            </script>";
            exit();
        }

        // PROFILE STATES
        if($profile['status'] == 'approved')
        {
            header("Location: dashboard.php");
            exit();
        }
        elseif($profile['status'] == 'rejected')
        {
            header("Location: tryagain.php");
            exit();
        }
        else
        {
            echo "Your profile is pending approval.";
        }
    }
    else
    {
        echo "Invalid Login";
    }
}

if(isset($_POST['submit']))
{
    if(!isset($_SESSION['user_id']))
    {
        die("User not logged in");
    }

    $user_id = $_SESSION['user_id'];

    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $bio = $_POST['bio'];

    // check existing profile
    $check = mysqli_query($conn,
    "SELECT * FROM profiles WHERE user_id='$user_id'");

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query($conn,
        "UPDATE profiles 
         SET full_name='$full_name',
             phone='$phone',
             bio='$bio',
             status='pending'
         WHERE user_id='$user_id'");
    }
    else
    {
        mysqli_query($conn,
        "INSERT INTO profiles(user_id,full_name,phone,bio,status)
         VALUES('$user_id','$full_name','$phone','$bio','pending')");
    }

    header("Location: dashboard.php");
    exit();
}
?>