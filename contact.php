<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request"
    ]);
    exit;
}

function clean($data){
    return htmlspecialchars(trim($data));
}

$firstName = clean($_POST['firstName'] ?? '');
$lastName  = clean($_POST['lastName'] ?? '');
$company   = clean($_POST['company'] ?? '');
$email     = clean($_POST['email'] ?? '');
$phone     = clean($_POST['phone'] ?? '');
$city      = clean($_POST['city'] ?? '');
$country   = clean($_POST['country'] ?? '');
$subject   = clean($_POST['subject'] ?? '');
$comments  = clean($_POST['comments'] ?? '');

if(
    empty($firstName) ||
    empty($lastName) ||
    empty($company) ||
    empty($email) ||
    empty($city) ||
    empty($country)
){
    echo json_encode([
        "status"=>"error",
        "message"=>"Please fill all required fields."
    ]);
    exit;
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid Email"
    ]);
    exit;
}

$mail = new PHPMailer(true);

try{

    $mail->isSMTP();

$mail->Host       = "smtp.gmail.com";
$mail->SMTPAuth   = true;
$mail->Username   = 'priteshpatel2001@gmail.com';
$mail->Password   = 'orfl bnbs cknf cixb';

$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port       = 587;

$mail->setFrom(
    'priteshpatel2001@gmail.com',
    'Kavayah Cybersecurity'
);

$mail->addAddress(
    "priteshpatel2001@gmail.com"
);

$mail->isHTML(true);
$mail->Subject = "New Contact Form Submission";

    $mail->Body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>New Contact Form Submission</title>
</head>

<body style='margin:0; padding:0; background-color:#f4f7fb; font-family:Arial, Helvetica, sans-serif; color:#1f2937;'>

    <div style='width:100%; padding:40px 15px; box-sizing:border-box; background-color:#f4f7fb;'>

        <div style='max-width:650px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);'>

            <!-- HEADER -->
            <div style='background:#ffffff; padding:28px 35px; border-bottom:1px solid #e8edf3;'>

                <div style='font-size:28px; font-weight:700; color:#3478e5; letter-spacing:-1px;'>
                    Kavayah
                </div>

                <div style='font-size:12px; letter-spacing:2px; color:#333333; margin-top:4px;'>
                    CYBERSECURITY FIRST
                </div>

            </div>


            <!-- TITLE -->
            <div style='padding:35px 35px 20px 35px;'>

                <div style='font-size:12px; font-weight:700; letter-spacing:1.5px; color:#3478e5; text-transform:uppercase; margin-bottom:10px;'>
                    Website Enquiry
                </div>

                <h1 style='margin:0; font-size:28px; line-height:1.3; color:#1f2937;'>
                    New Contact Form Submission
                </h1>

                <p style='margin:12px 0 0 0; font-size:15px; line-height:1.6; color:#6b7280;'>
                    A new enquiry has been submitted through the Kavayah Cybersecurity website.
                </p>

            </div>


            <!-- CONTACT INFORMATION -->
            <div style='padding:10px 35px 25px 35px;'>

                <h2 style='font-size:17px; margin:0 0 18px 0; color:#1f2937;'>
                    Contact Information
                </h2>

                <div style='border-left:3px solid #3478e5; padding-left:18px;'>

                    <p style='margin:0 0 15px 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Full Name
                        </span>
                        <span style='display:block; margin-top:4px; font-size:15px; color:#1f2937;'>
                            {$firstName} {$lastName}
                        </span>
                    </p>

                    <p style='margin:0 0 15px 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Company / Organization
                        </span>
                        <span style='display:block; margin-top:4px; font-size:15px; color:#1f2937;'>
                            {$company}
                        </span>
                    </p>

                    <p style='margin:0 0 15px 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Email Address
                        </span>
                        <span style='display:block; margin-top:4px; font-size:15px;'>
                            <a href='mailto:{$email}' style='color:#3478e5; text-decoration:none;'>
                                {$email}
                            </a>
                        </span>
                    </p>

                    <p style='margin:0 0 15px 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Phone Number
                        </span>
                        <span style='display:block; margin-top:4px; font-size:15px; color:#1f2937;'>
                            {$phone}
                        </span>
                    </p>

                    <p style='margin:0 0 0 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Location
                        </span>
                        <span style='display:block; margin-top:4px; font-size:15px; color:#1f2937;'>
                            {$city}, {$country}
                        </span>
                    </p>

                </div>

            </div>


            <!-- ENQUIRY -->
            <div style='padding:10px 35px 35px 35px;'>

                <h2 style='font-size:17px; margin:0 0 18px 0; color:#1f2937;'>
                    Enquiry Details
                </h2>

                <div style='background:#f7f9fc; border-radius:8px; padding:20px;'>

                    <p style='margin:0 0 18px 0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Subject
                        </span>

                        <span style='display:block; margin-top:6px; font-size:16px; font-weight:600; color:#1f2937;'>
                            {$subject}
                        </span>
                    </p>

                    <p style='margin:0;'>
                        <span style='display:block; font-size:12px; font-weight:700; color:#8a94a6; text-transform:uppercase; letter-spacing:.6px;'>
                            Message
                        </span>

                        <span style='display:block; margin-top:6px; font-size:15px; line-height:1.7; color:#374151;'>
                            " . nl2br(htmlspecialchars($comments)) . "
                        </span>
                    </p>

                </div>

            </div>


            <!-- ACTION -->
            <div style='padding:0 35px 35px 35px;'>

                <a href='mailto:{$email}'
                   style='display:inline-block; background:#3478e5; color:#ffffff; text-decoration:none; font-size:14px; font-weight:600; padding:13px 22px; border-radius:7px;'>
                    Reply to {$firstName}
                </a>

            </div>


            <!-- FOOTER -->
            <div style='background:#f7f9fc; padding:24px 35px; border-top:1px solid #e8edf3;'>

                <p style='margin:0 0 8px 0; font-size:13px; font-weight:600; color:#374151;'>
                    Kavayah Cybersecurity
                </p>

                <p style='margin:0; font-size:12px; line-height:1.6; color:#8a94a6;'>
                    This is an automated notification from the Kavayah Cybersecurity website contact form.
                    Please review the enquiry and respond accordingly.
                </p>

            </div>

        </div>

    </div>

</body>
</html>
";

    $mail->send();

    echo json_encode([
        "status"=>"success",
        "message"=>"Message Sent Successfully"
    ]);

}catch(Exception $e){

    echo json_encode([
        "status"=>"error",
        "message"=>$mail->ErrorInfo
    ]);

}