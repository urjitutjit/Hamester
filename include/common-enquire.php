
                                	<?php
                                    	if(isset($_POST['submit'])){
                                    		$name=$_POST['name'];
                                    		$email=$_POST['email'];
                                    		$phone=$_POST['phone'];
                                    		$age=$_POST['age'];
                                    
                                    		$to='infotech4056@gmail.com'; // Receiver Email ID, Replace with your email ID
                                    		$subject='Form Submission';
                                    		$message="Full Name :".$name."\n"."Phone Number :".$phone."\n"."Age :".$age;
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
                        		    <div class="field-set col-md-6">
                            			<input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                        			</div>
                        			<div class="field-set col-md-6">
                            			<input type="text" name="phone" id="phone" class="form-control" placeholder="Your Phone" required>
                        			</div>
                        			<div class="field-set col-md-6">
                            			<input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                        			</div>
                        			<div class="field-set col-md-6">
                            			<input type="text" name="age" id="age" class="form-control" placeholder="Your Age" required>
                        			</div>
                        			<div class="field-set col-md-12">
                        			    <input type="submit" name="submit" value="Send Enquiry" class="btn btn-custom">
                        			</div>
                        		</form>