<?php
// Contact Us page content
?>

<section id="content">
    <div class="container content">
        <div class="row">
            <div class="col-lg-12">
                <h2>Contact Us</h2>
                <p>We'd love to hear from you! Get in touch with us for any inquiries, feedback, or support.</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <h3>Get in Touch</h3>
                <form action="process.php?action=contact" method="post">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            
            <div class="col-md-6">
                <h3>Contact Information</h3>
                <div class="contact-info">
                    <p><i class="fa fa-map-marker"></i> <strong>Address:</strong><br>
                    Baneshwor, Kathmandu<br>
                    Nepal</p>
                    
                    <p><i class="fa fa-phone"></i> <strong>Phone:</strong><br>
                    9860808018</p>
                    
                    <p><i class="fa fa-envelope"></i> <strong>Email:</strong><br>
                    jobhub@gmail.com</p>
                    
                    <p><i class="fa fa-clock-o"></i> <strong>Business Hours:</strong><br>
                    Monday - Friday: 9:00 AM - 6:00 PM<br>
                    Saturday: 10:00 AM - 4:00 PM<br>
                    Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</section>

