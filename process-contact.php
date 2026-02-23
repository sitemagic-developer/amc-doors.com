<?php
// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data and sanitize inputs
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $subject_option = filter_var($_POST['subject'], FILTER_SANITIZE_STRING);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    $consent = isset($_POST['consent']) ? "Yes" : "No";
    
    // Map subject option to readable text
    $subject_texts = [
        'quote' => 'Request a Quote',
        'installation' => 'Installation Services',
        'maintenance' => 'Maintenance Services',
        'repair' => 'Repair Services',
        'other' => 'Other Inquiry'
    ];
    
    $subject_text = isset($subject_texts[$subject_option]) ? $subject_texts[$subject_option] : 'Contact Form Submission';
    
    // Email setup
    $to = "m.sales@amc-doors.com";
    $from = "no-reply@amc-doors.com";
    $subject = "AWJAH Contact Form: $subject_text";
    
    // Email headers
    $headers = "From: AWJAH Automatic Doors <$from>\r\n";
    $headers .= "Reply-To: $name <$email>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // Build the email content
    $email_content = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #1e3a8a; color: white; padding: 15px; text-align: center; }
            .content { padding: 20px; border: 1px solid #ddd; }
            .footer { font-size: 12px; text-align: center; margin-top: 20px; color: #777; }
            h1 { margin: 0; font-size: 24px; }
            table { width: 100%; border-collapse: collapse; }
            td { padding: 8px; border-bottom: 1px solid #ddd; }
            td:first-child { font-weight: bold; width: 30%; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Contact Form Submission</h1>
            </div>
            <div class='content'>
                <p>You have received a new message from the AWJAH Automatic Doors website contact form.</p>
                
                <table>
                    <tr>
                        <td>Name:</td>
                        <td>$name</td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td>$email</td>
                    </tr>
                    <tr>
                        <td>Phone:</td>
                        <td>$phone</td>
                    </tr>
                    <tr>
                        <td>Inquiry Type:</td>
                        <td>$subject_text</td>
                    </tr>
                    <tr>
                        <td>Message:</td>
                        <td>$message</td>
                    </tr>
                    <tr>
                        <td>Privacy Consent:</td>
                        <td>$consent</td>
                    </tr>
                    <tr>
                        <td>Date Submitted:</td>
                        <td>" . date('F j, Y, g:i a') . "</td>
                    </tr>
                </table>
            </div>
            <div class='footer'>
                <p>This email was sent automatically from the AWJAH Automatic Doors website.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send the email
    $mail_sent = mail($to, $subject, $email_content, $headers);
    
    // Redirect based on success or failure
    if ($mail_sent) {
        // Success - redirect to thank you page or show success message
        header("Location: thank-you.php");
        exit;
    } else {
        // Failed - redirect back to contact page with error
        header("Location: contact.php?status=error");
        exit;
    }
} else {
    // If someone tries to access this page directly, redirect to contact page
    header("Location: contact.php");
    exit;
}
?>