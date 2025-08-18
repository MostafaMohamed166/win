<?php
$firstName = $_POST['firstName'];
$lastName =  $_POST['lastName'];
$email =     $_POST['email'];

$errors = 
[   'firstNAmeError' => '',
    'lastNameError' => '',
    'emailError' => '',   ];


if (isset($_POST['submit']))
{

    if(empty($firstName)) {
        $errors['firstNameError'] = 'يرجى ادخال الاسم الاول';
    }
    if(empty($lastName)) {
        $errors['lastNameError'] = 'يرجى ادخال الاسم الاخير';
    }
    if(empty($email)) {
        $errors['emailError'] = 'يرجى ادخال البريد الالكتروني';
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['emailError'] = 'يرجى ادخال بريد الكتروني صحيح';
    }

    //التحقق من عدم وجود اخطاء
    if(!array_filter($errors)){

    //كتبنا ال3 سطور دول عشان المدخلات متاخدش غير سترينج بس ومحدش يقدر يكتب فيها اي سكربت
    $firstName = mysqli_real_escape_string($conn,$_POST['firstName']);
    $lastName =  mysqli_real_escape_string($conn,$_POST['lastName']);
    $email =     mysqli_real_escape_string($conn,$_POST['email']); 

    $sql = "INSERT INTO users (firstName,lastName,email) 
            VALUES ('$firstName','$lastName','$email')";

        if (mysqli_query($conn, $sql)) {
        header('Location: ' . $_SERVER['PHP_SELF']);
    }else {
      echo 'Error: ' . mysqli_error($conn);
    }}}
?>
