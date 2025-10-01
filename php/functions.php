<?php
session_start();
include('db_con.php');
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';
require __DIR__ .'/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

function check_login($con){
    if(isset($_SESSION['ID'])){
        $sessionid = $_SESSION['ID'];
        //query data base
        $query = mysqli_query($con,"SELECT * FROM `users` WHERE `id`='$sessionid' LIMIT 1");
        if(mysqli_num_rows($query)>0){
            //data found
            //fetch data 
            $user_data = mysqli_fetch_assoc($query);
            return $user_data;
        }
    }
    //ridirect to login
    header("location:../index.html");
}

function random_num($length) {
    // Ensure the minimum length is 5
    $length = max(5, $length);
    $text = '';

    // Generate a random number string with the exact specified length
    for ($i = 0; $i < $length; $i++) { 
        $text .= rand(0, 9);
    }
    
    return $text;
}
function send_reset_password_link($email ,$con){
    //generate reset token
    $resetpasswordtoken = bin2hex(random_bytes(32));
    //save the token in database and add expiry date
    //$expiry = date("Y-m-d  H:i:s",strtotime("+1 hour"));
    $expiry = new DateTime("now", new DateTimeZone('Africa/Nairobi')); 
    $expiry->modify("+1 hour"); // Add 1 hour to current time
    $expiryFormatted = $expiry->format("Y-m-d H:i:s"); // Correct format for 24-hour time
    //update database
    $query = mysqli_query($con,"UPDATE `users` SET `passwordresettoken`='$resetpasswordtoken ',`passwordresettokenexpiry`='$expiryFormatted' WHERE `email`='$email'");
    if($query){
        //send email
        $mail = new PHPMailer(true);
        try{
            // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_email']; // SMTP username
        $mail->Password = $_ENV['SMTP_PASSWORD'];   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port = 587; // TCP port for connection

        // Sender and recipient settings
        $mail->setFrom($_ENV['SMTP_email'], 'house management system');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = ' Reset Your Password';
        $mail->Body = "
        <p>Hello,</p>
        <p>Please click the link below to reset your password:</p>
        <a href='http://localhost:8000/project/house%20management%20system/resetpasswordlink.php?token=$resetpasswordtoken' style='color: #007BFF; text-decoration: none;'>Reset Password</a>
        <p>This link will expire in 1 hour.</p>
        ";
        // Send email
        $mail->send();
        return "Reset link sent successfully.";
        }
        catch(Exception $e){
            return "failed to send email .mailer error :{$mail->ErrorInfo}";
        }
    }
}
function tenant_credentials($email ,$password){
    //generate reset token
   // $resetpasswordtoken = bin2hex(random_bytes(32));
    //save the token in database and add expiry date
    //$expiry = date("Y-m-d  H:i:s",strtotime("+1 hour"));
    $expiry = new DateTime("now", new DateTimeZone('Africa/Nairobi')); 
    $expiry->modify("+1 hour"); // Add 1 hour to current time
    $expiryFormatted = $expiry->format("Y-m-d H:i:s"); // Correct format for 24-hour time
    //update database
    
        //send email
        $mail = new PHPMailer(true);
        try{
            // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_email']; // SMTP username
        $mail->Password = $_ENV['SMTP_PASSWORD'];   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port = 587; // TCP port for connection

        // Sender and recipient settings
        $mail->setFrom($_ENV['SMTP_email'], 'house management system');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Account Credentials';
        $mail->Body = "
        <p>Thank you for choosing us.</p>
        <p>Below are your login credentials. Please keep them confidential and do not share them with anyone:</p>
        <p>email: $email</p>
        <p>password: $password</p>
        <p>For your security, we kindly recommend that you reset your password.</p>
        ";
        // Send email
        $mail->send();
        return "Reset link sent successfully.";
        }
        catch(Exception $e){
            return "failed to send email .mailer error :{$mail->ErrorInfo}";
        }
    
}
function staff_credentials($email ,$password){
    //generate reset token
   // $resetpasswordtoken = bin2hex(random_bytes(32));
    //save the token in database and add expiry date
    //$expiry = date("Y-m-d  H:i:s",strtotime("+1 hour"));
    $expiry = new DateTime("now", new DateTimeZone('Africa/Nairobi')); 
    $expiry->modify("+1 hour"); // Add 1 hour to current time
    $expiryFormatted = $expiry->format("Y-m-d H:i:s"); // Correct format for 24-hour time
    //update database
    
        //send email
        $mail = new PHPMailer(true);
        try{
            // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_email']; // SMTP username
        $mail->Password = $_ENV['SMTP_PASSWORD'];   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port = 587; // TCP port for connection

        // Sender and recipient settings
        $mail->setFrom($_ENV['SMTP_email'], 'house management system');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Account Credentials';
        $mail->Body = "
        <p>Thank you for choosing us.</p>
        <p>Below are your login credentials. Please keep them confidential and do not share them with anyone:</p>
        <p>email: $email</p>
        <p>password: $password</p>
        <p>For your security, we kindly recommend that you reset your password.</p>
        ";
        // Send email
        $mail->send();
        return "Reset link sent successfully.";
        }
        catch(Exception $e){
            return "failed to send email .mailer error :{$mail->ErrorInfo}";
        }
    
}
function delete_credentials($email){
    //generate reset token
   // $resetpasswordtoken = bin2hex(random_bytes(32));
    //save the token in database and add expiry date
    //$expiry = date("Y-m-d  H:i:s",strtotime("+1 hour"));
    $expiry = new DateTime("now", new DateTimeZone('Africa/Nairobi')); 
    $expiry->modify("+1 hour"); // Add 1 hour to current time
    $expiryFormatted = $expiry->format("Y-m-d H:i:s"); // Correct format for 24-hour time
    //update database
    
        //send email
        $mail = new PHPMailer(true);
        try{
            // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_email']; // SMTP username
        $mail->Password = $_ENV['SMTP_PASSWORD'];   // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port = 587; // TCP port for connection

        // Sender and recipient settings
        $mail->setFrom($_ENV['SMTP_email'], 'house management system');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Notice of Termination of Tenancy';
        $mail->Body = "
        <p>Hello,</p>

        <p>This is to notify you that you are no longer a tenant in Sam Properties Limited, as of [date].</p>

        <p>Should you have any questions or require further clarification, please do not hesitate to contact us.</p>

        <p>Thank you for your cooperation.</p>

        <p>Best regards,</p>
        <p>[Your Name]</p>
        <p>Sam Properties Limited</p>
        <p>[Your Contact Information]</p>
        ";
        // Send email
        $mail->send();
        return "Reset link sent successfully.";
        }
        catch(Exception $e){
            return "failed to send email .mailer error :{$mail->ErrorInfo}";
        }
    
}
?>