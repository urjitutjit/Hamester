<?php
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phone=$_POST['phone'];
        //$age=$_POST['age'];
                                    
        $to='infotech4056@gmail.com'; // Receiver Email ID, Replace with your email ID
        $subject='Form Submission';
        $message="Full Name :".$name."\n"."Phone Number :".$phone."\n"."Email Id :".$email;
        $headers="From: ".$email;
                                    
        if(mail($to, $subject, $message, $headers)){
            echo "<div class ='cmsMessage'><h4>Sent Successfully! Thank you</h4></div>";
        }
        else{
            echo "<div class ='cmsMessage'><h4>Something went wrong!</h4></div>";
        }
    }
?>


<form name="contactForm" id="contact_form" class="form-border" action="" method="post" name="form" class="form-box">
    <div class="col-md-4 field-set">
        <label for="">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
    </div>
    <div class="col-md-4 field-set">
        <label for="">Mobile number</label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Your Phone" required>
    </div>
    <div class="col-md-4 field-set">
        <label for="">Email id</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
    </div>
    <div id="submit" class="sbt">
        <input type="submit" name="submit" value="Submit" class="btn btn-custom">
    </div>
</form>

