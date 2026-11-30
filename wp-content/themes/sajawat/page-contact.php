<?php
/*
Template Name: Contact Us
*/
get_header();

// Messages
$success = '';
$error   = '';

// Handle form submission
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['contact_nonce']) &&
    wp_verify_nonce($_POST['contact_nonce'], 'contact_form')
) {
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if ($name && $email && $subject && $message && is_email($email)) {

        $to = get_option('admin_email');

        $headers = [
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $name . ' <' . $email . '>',
        ];

        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        if (wp_mail($to, $subject, $body, $headers)) {
            $success = 'Thank you! Your message has been sent.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    } else {
        $error = 'Please fill in all fields correctly.';
    }
}
?>

<!-- Header Start -->
<div class="container-fluid bg-primary py-5 mb-5 page-header">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h1 class="display-3 text-white animated slideInDown">Contact</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item">
                            <a class="text-white" href="<?php echo home_url(); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item text-white active">Contact</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->


<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Contact Us</h6>
            <h1 class="mb-5">Contact For Any Query</h1>
        </div>

        <div class="row g-4">

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <h5>Get In Touch</h5>
                <p class="mb-4 lh-base">
                    Feel free to contact us for any product inquiry or support.
                </p>

                <div class="d-flex align-items-center mb-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                        <i class="fa fa-map-marker-alt text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-primary">Office</h5>
                        <p class="mb-0">Sanepa 2, Kiran Bhawan, Lalitpur, Nepal</p>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-primary">Mobile</h5>
                        <p class="mb-0">+977 9801989890</p>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary" style="width: 50px; height: 50px;">
                        <i class="fa fa-envelope-open text-white"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="text-primary">Email</h5>
                        <p class="mb-0">info@smartthingsnepal.com</p>
                    </div>
                </div>
            </div>

            <!-- Google Map -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <iframe
                    class="position-relative rounded w-100 h-100"
                    src="https://www.google.com/maps?q=Sanepa%2C%20Lalitpur%2C%20Nepal&output=embed"
                    style="min-height: 300px; border:0;"
                    allowfullscreen
                    loading="lazy">
                </iframe>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-delay="0.5s">

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo esc_html($success); ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo esc_html($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <?php wp_nonce_field('contact_form', 'contact_nonce'); ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                <label>Your Name</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                                <label>Your Email</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                                <label>Subject</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="message" class="form-control" style="height: 150px" required></textarea>
                                <label>Message</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">
                                Send Message
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<?php get_footer(); ?>
