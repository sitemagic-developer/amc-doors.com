<?php
// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize personal information
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $company = filter_var($_POST['company'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    
    // Collect and sanitize project information
    $project_type = filter_var($_POST['project-type'], FILTER_SANITIZE_STRING);
    $property_type = filter_var($_POST['property-type'], FILTER_SANITIZE_STRING);
    $product_interest = filter_var($_POST['product-interest'], FILTER_SANITIZE_STRING);
    $timeline = filter_var($_POST['timeline'], FILTER_SANITIZE_STRING);
    $project_description = filter_var($_POST['project-description'], FILTER_SANITIZE_STRING);
    
    // Collect and sanitize budget information
    $budget_range = filter_var($_POST['budget-range'], FILTER_SANITIZE_STRING);
    
    // Collect and sanitize additional information
    $how_heard = filter_var($_POST['how-heard'], FILTER_SANITIZE_STRING);
    $additional_comments = filter_var($_POST['additional-comments'], FILTER_SANITIZE_STRING);
    $consent = isset($_POST['consent']) ? "Yes" : "No";
    
    // Map project type to readable text
    $project_types = [
        'new-installation' => 'New Installation',
        'replacement' => 'Replacement',
        'upgrade' => 'Upgrade Existing',
        'maintenance' => 'Maintenance Contract',
        'repair' => 'Repair Service',
        'other' => 'Other'
    ];
    
    // Map property type to readable text
    $property_types = [
        'commercial' => 'Commercial',
        'industrial' => 'Industrial',
        'residential' => 'Residential',
        'retail' => 'Retail',
        'institutional' => 'Institutional',
        'other' => 'Other'
    ];
    
    // Map product interest to readable text
    $product_interests = [
        'automatic-sliding' => 'Automatic Sliding Doors',
        'high-speed' => 'High Speed Doors',
        'security-gates' => 'Security Gates',
        'fire-rated' => 'Fire Rated Doors',
        'loading-tech' => 'Loading Technology',
        'manual-doors' => 'Manual Doors',
        'other' => 'Other'
    ];
    
    // Map timeline to readable text
    $timelines = [
        'immediate' => 'Immediate (Within 1 Week)',
        '1-month' => 'Within 1 Month',
        '3-months' => 'Within 3 Months',
        'future' => 'Future Project (3+ Months)'
    ];
    
    // Map budget range to readable text
    $budget_ranges = [
        'under-5000' => 'Under 5,000 SAR',
        '5000-10000' => '5,000 - 10,000 SAR',
        '10000-25000' => '10,000 - 25,000 SAR',
        '25000-50000' => '25,000 - 50,000 SAR',
        '50000-100000' => '50,000 - 100,000 SAR',
        'over-100000' => 'Over 100,000 SAR'
    ];
    
    // Map how heard to readable text
    $how_heards = [
        'search' => 'Internet Search',
        'referral' => 'Referral',
        'social-media' => 'Social Media',
        'advertisement' => 'Advertisement',
        'existing-customer' => 'Existing Customer',
        'other' => 'Other'
    ];
    
    // Convert to readable text
    $project_type_text = isset($project_types[$project_type]) ? $project_types[$project_type] : $project_type;
    $property_type_text = isset($property_types[$property_type]) ? $property_types[$property_type] : $property_type;
    $product_interest_text = isset($product_interests[$product_interest]) ? $product_interests[$product_interest] : $product_interest;
    $timeline_text = isset($timelines[$timeline]) ? $timelines[$timeline] : $timeline;
    $budget_range_text = isset($budget_ranges[$budget_range]) ? $budget_ranges[$budget_range] : $budget_range;
    $how_heard_text = isset($how_heards[$how_heard]) ? $how_heards[$how_heard] : $how_heard;
    
    // Email setup
    $to = "m.sales@amc-doors.com";
    $from = "no-reply@amc-doors.com";
    $subject = "AWJAH Quote Request: $product_interest_text";
    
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
            .section { margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
            .footer { font-size: 12px; text-align: center; margin-top: 20px; color: #777; }
            h1 { margin: 0; font-size: 24px; }
            h2 { font-size: 18px; color: #1e3a8a; margin-top: 0; }
            table { width: 100%; border-collapse: collapse; }
            td { padding: 8px; border-bottom: 1px solid #ddd; }
            td:first-child { font-weight: bold; width: 40%; }
            .highlight { background-color: #f8f9fa; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Quote Request</h1>
            </div>
            <div class='content'>
                <p>A new quote request has been submitted on the AWJAH Automatic Doors website.</p>
                
                <div class='section'>
                    <h2>Contact Information</h2>
                    <table>
                        <tr>
                            <td>Name:</td>
                            <td>$name</td>
                        </tr>
                        <tr>
                            <td>Company:</td>
                            <td>$company</td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td>$email</td>
                        </tr>
                        <tr>
                            <td>Phone:</td>
                            <td>$phone</td>
                        </tr>
                    </table>
                </div>
                
                <div class='section'>
                    <h2>Project Details</h2>
                    <table>
                        <tr>
                            <td>Project Type:</td>
                            <td>$project_type_text</td>
                        </tr>
                        <tr>
                            <td>Property Type:</td>
                            <td>$property_type_text</td>
                        </tr>
                        <tr>
                            <td>Product of Interest:</td>
                            <td class='highlight'><strong>$product_interest_text</strong></td>
                        </tr>
                        <tr>
                            <td>Timeline:</td>
                            <td>$timeline_text</td>
                        </tr>
                        <tr>
                            <td>Budget Range:</td>
                            <td>$budget_range_text</td>
                        </tr>
                    </table>
                </div>
                
                <div class='section'>
                    <h2>Project Description</h2>
                    <p>$project_description</p>
                </div>
                
                <div class='section'>
                    <h2>Additional Information</h2>
                    <table>
                        <tr>
                            <td>How did they hear about us:</td>
                            <td>$how_heard_text</td>
                        </tr>
                    </table>
                    <h3 style='font-size: 16px; margin-top: 15px;'>Additional Comments:</h3>
                    <p>$additional_comments</p>
                </div>
                
                <div class='section'>
                    <table>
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
        // Success - redirect to thank you page
        header("Location: quote-thank-you.php");
        exit;
    } else {
        // Failed - redirect back to quote page with error
        header("Location: quote.php?status=error");
        exit;
    }
} else {
    // If someone tries to access this page directly, redirect to quote page
    header("Location: quote.php");
    exit;
}
?>