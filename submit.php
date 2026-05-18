<?php 
// Google reCAPTCHA API key configuration 
$siteKey     = '6LeVTn0gAAAAAPWXa9Sf0JO9hzxxSg7pNJKHiHEI'; 
$secretKey     = '6LeVTn0gAAAAAFL6AmAbQKf2OlRlU5hIjnFDBk7Z'; 
 
// Email configuration 
$toEmail = 'tejveersingh4056@gmail.com'; 
$fromName = 'Hamster'; 
$formEmail = 'fmdiagnostics2020@gmail.com'; 
 
$postData = $statusMsg = $valErr = ''; 
$status = 'error'; 
 
// If the form is submitted 
if(isset($_POST['submit'])){ 
    // Get the submitted form data 
    $postData = $_POST; 
    $name = trim($_POST['name']); 
    // $mobile = trim($_POST['mobile']); 
    $email = trim($_POST['email']); 
    //$subject = trim($_POST['subject']); 
    $subject = trim($_POST['subject']); 
    $message = trim($_POST['message']); 
     
    // Validate form fields 
    if(empty($name)){ 
        $valErr .= 'Please enter your name.<br/>'; 
    } 
    if(empty($mobile)){ 
        $valErr .= 'Please enter mobile.<br/>'; 
    } 
    if(empty($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false){ 
        $valErr .= 'Please enter a valid email.<br/>'; 
    } 
    if(empty($looking)){ 
        $valErr .= 'Please enter looking at.<br/>'; 
    } 
    if(empty($message)){ 
        $valErr .= 'Please enter your message.<br/>'; 
    } 
     
    if(empty($valErr)){ 
         
        // Validate reCAPTCHA box 
        if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
 
            // Verify the reCAPTCHA response 
            $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secretKey.'&response='.$_POST['g-recaptcha-response']); 
             
            // Decode json data 
            $responseData = json_decode($verifyResponse); 
             
            // If reCAPTCHA response is valid 
            if($responseData->success){ 
 
                // Send email notification to the site admin 
                $subject = 'Brandwell new query'; 
                $htmlContent = " 
                    <h2>Contact Request Details</h2> 
                    <p><b>Name: </b>".$name."</p> 
                    
                    <p><b>Email: </b>".$email."</p> 
                    <p><b>Subject : </b>".$subject."</p> 
                    <p><b>Message: </b>".$message."</p> 
                "; 
                 
                // Always set content-type when sending HTML email 
                $headers = "MIME-Version: 1.0" . "\r\n"; 
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
                // More headers 
                $headers .= 'From:'.$fromName.' <'.$formEmail.'>' . "\r\n"; 
                 
                // Send email 
                @mail($toEmail, $subject, $htmlContent, $headers); 
                 
                $status = 'success'; 
                $statusMsg = '<div class="cmsSuccessMessage">
               <h3 class="text-center" style="color: #fff;">
                    Thank you for your enquiry with us.
                    Our team shall get back to you shortly and help you with the needed information.
                </h3>
                </div>'; 
                $postData = ''; 
            }else{ 
                $statusMsg = '<div class="cmsVarificationMessage">Robot verification failed, please try again.</div>'; 
            } 
        }else{ 
            $statusMsg = '<div class="cmsCaptchsMessage">Please check on the reCAPTCHA box.</div>'; 
        } 
    }else{ 
        $statusMsg = '<div class="cmsMandatoryMessage"><p>Please fill all the mandatory fields:</p></div>'.trim($valErr, '<br/>'); 
    } 
}

// Display status message 
echo $statusMsg;

?>