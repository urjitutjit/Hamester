

<?php
// echo"hello";
// die();
use PHPMailer\PHPMailer\PHPMailer;

require_once 'phpmailer/Exception.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);
$errors = [];
$errorMessage = '';

if (!empty($_POST)) {
    // echo"hello";
// die();
    
   $name = $_POST['name'];
   $company = $_POST['company'];
   $email = $_POST['email'];
   $mobile = $_POST['mobile'];
   $product = $_POST['product'];
   $message = $_POST['message'];

   if (empty($name)) {
       $errors[] = 'Name is empty';
   }

   if (empty($email)) {
       $errors[] = 'Email is empty';
   } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       $errors[] = 'Email is invalid';

   }


   if (empty($message)) {
       $errors[] = 'Message is empty';
   }

   if (!empty($errors)) {
       $allErrors = join('<br/>', $errors);
       $errorMessage = "<p style='color: red;'>{$allErrors}</p>";
   } else {
       $mail = new PHPMailer();

       // specify SMTP credentials

       $mail->isSMTP();
       $mail->Host = 'smtp.gmail.com';
       $mail->SMTPAuth = true;
       $mail->Username = 'speedgatz@gmail.com';
       $mail->Password = 'lfybjdpylmqwthaz';
       $mail->SMTPSecure = 'tls';
       $mail->Port = 587;
       $mail->setFrom($email, 'Speedgatz');
       $mail->addAddress('tejveersingh4056@gmail.com', 'Hemster');
       
        // $mail->addAddress('ellen@example.com');               //Name is optional
        // $mail->addReplyTo('info@example.com', 'Information');
        $mail->addCC('hi@brandwell.co.in');
        // $mail->addBCC('bcc@example.com');
        
       $mail->Subject = 'Hemrix Inquiry';

       // Enable HTML if needed
       $mail->isHTML(true);
       $bodyParagraphs = ["Name: {$name}", "Company: {$company}", "Email: {$email}", "Mobile: {$mobile}", "Product: {$product}", "Message:", ($message)];
       $body = join('<br />', $bodyParagraphs);
       $mail->Body = $body;
       //echo $body;

       if($mail->send()){
       } else {
           $errorMessage = 'Oops, something went wrong. Mailer Error: ' . $mail->ErrorInfo;
       }
   }
    //header('Location:thank-you.php'); // Redirect to 'thank you' page. Make sure you have it
    echo '<script>window.location="contact-us.php"; </script>';   
    // exit();

}

?>

      
      <!--@@@@@@@@@@@@@@@@@@@@@@@-->