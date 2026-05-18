<?php 
// Google reCAPTCHA API key configuration 
$siteKey     = '6LfXurkkAAAAAHvMoccFEQttTtqR8visEXTvGvyZ'; 
$secretKey     = '6LfXurkkAAAAANvV5rnSbpGTAA9cSttebkBozA2o'; 
 
// Email configuration 
// $toEmail = 'bhuvaneshmishra185@gmail.com'; "yoshitakaushik@hamsterspirits.com"; //admin@2025
// $fromName = 'Hamster Spirits Pvt. Ltd'; 
// $formEmail = 'info@hamsterspirits.com'; 
 
$postData = $statusMsg = $valErr = ''; 
$status = 'error'; 

function submitContactUs(){ 
    try{
        if(isset($_POST['submit'])){ 
            // Get the submitted form data 
            $postData = $_POST; 
            $name = trim($_POST['name']); 
            $email = trim($_POST['email']); 
            $subject = trim($_POST['subject']); 
            $message = trim($_POST['message']); 
             
            // Validate form fields 
            if(empty($name)){ 
                $valErr .= 'Please enter your name.<br/>'; 
            } 
            if(empty($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false){ 
                $valErr .= 'Please enter a valid email.<br/>'; 
            } 
            if(empty($subject)){ 
                $valErr .= 'Please enter subject.<br/>'; 
            } 
            if(empty($message)){ 
                $valErr .= 'Please enter your message.<br/>'; 
            } 
             
            if(empty($valErr)){ 
                 
                // Validate reCAPTCHA box 
              //  if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
         
                    // Verify the reCAPTCHA response 
                //    $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secretKey.'&response='.$_POST['g-recaptcha-response']); 
                     
                    // Decode json data 
                  //  $responseData = json_decode($verifyResponse); 
                     
                    // If reCAPTCHA response is valid 
                    //if($responseData->success){ 
         
                        // Send email notification to the site admin 
                        $subject = 'New contact request submitted'; 
                        $htmlContent = " 
                            <h2>Contact Request Details</h2> 
                            <p><b>Name: </b>".$name."</p> 
                            <p><b>Email: </b>".$email."</p> 
                            <p><b>Subject: </b>".$subject."</p> 
                            <p><b>Message: </b>".$message."</p> 
                            <p><b>Timestamp: </b>".date('Y-m-d H:i:s')."</p> 
                        "; 
                      
                        // JSON data
                        $mailData = [
                            "referenceId" => "ref123456",
                            "to" => "hamsterspiritisinfo@gmail.com",
                            "subject" => $subject,
                            "body" => $htmlContent,
                            "isHtml" => 1,
                            "fromEmailUserName" => "info@hamsterspirits.com",
                            "ccEmailIds" => ""
                        ];
                       $success = sendMail($mailData);
                           $mailData = [
                            "referenceId" => "ref123456",
                            "to" => $email,
                            "subject" =>$subject,
                            "body" =>"<b>Thank you for your request</b>. Our team will connect with you shortly.",
                            "isHtml" => 1,
                            "fromEmailUserName" => "info@hamsterspirits.com",
                            "ccEmailIds" => ""
                        ];
                        // sendMail($mailData);
                         
                        if($success){ 
                          $status = 'success'; 
                            $statusMsg = 'Thank you! Your contact request has submitted successfully, we will get back to you soon.'; 
                         } else { 
                            $statusMsg = 'Email sending failed. Please try again.'; 
                        } 
                         
                        
                        $postData = ''; 
                    //}else{ 
                      //  $statusMsg = 'Robot verification failed, please try again.'; 
                    //} 
                //}else{ 
                  //  $statusMsg = 'Please check on the reCAPTCHA box.'; 
               // } 
            }else{ 
                $statusMsg = '<p>Please fill all the mandatory fields:</p>'.trim($valErr, '<br/>'); 
            } 
        }
    
        // Display status message 
        // echo $statusMsg;
              header("Location: https://hamsterspirits.com/contact-us.php?successMsg=".$statusMsg);
                     
        exit();
    } catch (Exception $e){
        echo '<pre>'; print_r($e); 
    }
}
function sendMail($mailData){ 
    $to = $mailData['to'];
    $subject = "Contact us query" ;
    $message =  $mailData['body'];
    
    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    
    // More headers
    $headers .= 'From: Hamster Spirits <info@hamsterspirits.com>'."\r\n";
    $headers .= 'Cc: yoshitakaushik@hamsterspirits.com' . "\r\n";
    
    $x = mail($to,$subject,$message,$headers);
    return $x;
    // echo 'Mail sent successfully!'.$x.'.'; die;
}
submitContactUs();
 