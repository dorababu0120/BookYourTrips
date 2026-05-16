<?php
include 'db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and initialize form data with default values
    $fullname = $_POST['fullname'];
    $birth = $_POST['placebirth'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $nationality = $_POST['nationality'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phonenumber = $_POST['phone'];
   
    $membership = $_POST['membershipch'];

      $membershipString=implode(", ", $membership);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM membership WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $query = $stmt->get_result();

//    if ($query->num_rows > 0) {
//        $errors[] = "Email already exists";
//        echo "<script>alert('Email already exists');</script>";
//    }

    // Close the select statement
    $stmt->close();

    // If there are errors, display them
    if (count($errors) > 0) {
        foreach ($errors as $error) {
            echo "<div>$error</div>";
        }
    } else{
        $sql = "INSERT INTO membership (Full_Name, Place_of_Birth, Birth_Date, Full_Address, Nationality, City, Gender, Email, Phone_Number, Membership_Type) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssssssss', $fullname, $birth, $dob, $address, $nationality, $city, $gender, $email, $phonenumber, $membershipString);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful');</script>";
        } else {
            echo "<script>alert('Please enter valid information');</script>";
        }

        // Close the insert statement
        $stmt->close();
    }

    // Close the database connection
    $conn->close();
}
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Membership Form</title>
        <link rel="stylesheet" href="form1.css">
    </head>
    <body>
        
<!--        <script src="Membershipvalidation.js"></script>-->
        
        <div class="header-content">
            <div class="image">
                <img src="https://as1.ftcdn.net/v2/jpg/02/18/06/48/1000_F_218064888_Mak4I5YE9IIRVznPqsN8MtQd2lh15WmH.jpg" 
                     alt="birdlogo" class="img">
            </div>
            <div class="header">
                <h1>Membership Form</h1>
                <h2 style=' letter-spacing: 6px; padding-left: 60px'>Fradel and Spies Fitness</h2>
            </div>
        </div>
            <div class="section-title">Personal Information</div>
            <div class="container">
                <form name="form1" method="post" onsubmit="return membershipValidate()">
                <div class="table1">
                <table cellpadding="10px">
                    <tr>
                        <td> <label for="fullname">Full Name</label></td>
                        <td>:</td>
                        <td><input type="text" id="fullname" name="fullname" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td> <label for="placebirth">Place of Birth</label></td>
                        <td>:</td>
                        <td> <input type="text" id="placebirth" name="placebirth" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td><label for="birthdate">Birth Date</label></td>
                        <td>:</td>
                        <td> <input type="date" id="birthdate" name="dob" style="width:500px; height: 25px;"></td>
                    </tr>
                    <tr>
                        <td> <label for="address">Full Address</label></td>
                        <td>:</td>
                        <td> <input type="text" id="address" name="address" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td><label for="nationality">Nationality</label></td>
                        <td>:</td>
                        <td> <input type="text" id="nationality" name="nationality" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td> <label for="city">City/Country</label></td>
                        <td>:</td>
                        <td><input type="text" id="city" name="city" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td> <label for="gender">Gender</label></td>
                        <td>:</td>
                        <td>
                            <input type="text" id="gender" name="gender" style="width:500px; height: 20px;">
                        </td>
                    </tr>
                    <tr>
                        <td><label for="email">Email</label></td>
                        <td>:</td>
                        <td><input type="text" id="email" name="email" style="width:500px; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td><label for="phone">Phone Number</label></td>
                        <td>:</td>
                        <td> <input type="text" id="phone" name="phone" style="width:500px; height: 20px;"></td>
                    </tr>
                </table>
                </div>
                <div class="table2">
                    <div class="section-title1">Type of Membership<br>
                        <span style="color: black; font-size: 11px">*Choose your type of membership</span>
                    </div>
                    <table cellpadding="10px">
                        <tr>
                            <td width='35%'>Regular(3 month)&ensp;<input type="checkbox" name="membershipch[]" value="regular"></td>
                            <td>Gold(6 month)&ensp;<input type="checkbox" name="membershipch[]" value="gold"></td>
                            <td>Platinum(12 month)&ensp;<input type="checkbox" name="membershipch[]" value="platinum"></td>
                        </tr> 
                        
                        <tr>
                            <td class="section-title2">
                                <span style="font-weight:bold;"> Term & Condition<br></span>
                                <span style="color: black; font-size: 15px;"> 
                                    This membership is valid.<br>
                                    Membership Includes the facilities available.<br>
                                    Membership is not automatic.
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="button">
                                <button type="submit" name="membership" style="height: 30px; width: 20%; background-color: blue; color: white; font-size: 15px;">
                                    Submit</button>
                            </td>
                        </tr>
                    </table>
                </div>
            </form>
        </div>
    </body>
</html>
