<?php
include '../config/config.php';

// Load PHPMailer files (adjust paths if needed)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form inputs safely
    $fields = [
        'firstName','lastName','email','phone','cinc','dob','gender','nationality',
        'address','city','state','zipCode','country','educationLevel','institution',
        'fieldOfStudy','annualIncome','householdSize','financialNeed','additionalInfo'
    ];
    foreach ($fields as $f) {
        $$f = mysqli_real_escape_string($conn, $_POST[$f] ?? '');
    }

    // Combine first + last name into single applicant_name
    $applicant_name = trim("$firstName $lastName");

    $program_id = intval($_POST['program_id']);

    // Find category & organization_id for selected program
    $pquery = mysqli_query($conn, "SELECT category, organization_id FROM programs WHERE id = $program_id");
    $pdata = mysqli_fetch_assoc($pquery);
    $category = $pdata['category'] ?? null;             // program_type
    $organization_id = $pdata['organization_id'] ?? null;

    // Handle file uploads
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $files = ['idDocument','incomeProof','academicRecords'];
    $filePaths = [];
    foreach ($files as $file) {
        if (!empty($_FILES[$file]['name'])) {
            $fileName = uniqid() . '_' . basename($_FILES[$file]['name']);
            $target = $uploadDir . $fileName;
            move_uploaded_file($_FILES[$file]['tmp_name'], $target);
            $filePaths[$file] = $fileName;
        } else {
            $filePaths[$file] = null;
        }
    }

    // Insert into applications (without specific_program)
    $sql = "
        INSERT INTO applications (
            applicant_name,email,contact,cinc,dob,gender,nationality,
            address,city,state,zip_code,country,education_level,institution,field_of_study,
            program_type,annual_income,household_size,financial_need,
            id_document,income_proof,academic_records,additional_info,
            program_id,organization_id,status,registration_date
        ) VALUES (
            '$applicant_name','$email','$phone','$cinc','$dob','$gender','$nationality',
            '$address','$city','$state','$zipCode','$country','$educationLevel','$institution','$fieldOfStudy',
            '$category','$annualIncome','$householdSize','$financialNeed',
            '".$filePaths['idDocument']."','".$filePaths['incomeProof']."','".$filePaths['academicRecords']."','$additionalInfo',
            '$program_id','$organization_id','pending',CURDATE()
        )
    ";

    if (mysqli_query($conn, $sql)) {
        // Send email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'raasta144@gmail.com';
            $mail->Password   = 'wcdedsztgdpxmoch';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('raasta144@gmail.com', 'Rasta Support');
            $mail->addAddress($email, $applicant_name);
            $mail->isHTML(true);
            $mail->Subject = 'Your Application Has Been Received';
            $mail->Body    = "
                <p>Dear $applicant_name,</p>
                <p>We have successfully received your application for support.</p>
                <p>Our team will review your details and contact you soon.</p>
                <br>
                <p>Best regards,<br><strong>Rasta Support Team</strong></p>
            ";

            $mail->send();
            echo "<script>alert('Application submitted successfully! Confirmation email sent.'); window.location='apply.php';</script>";

        } catch (Exception $e) {
            echo "<script>alert('Application submitted but email failed: {$mail->ErrorInfo}'); window.location='apply.php';</script>";
        }

    } else {
        echo "<script>alert('Database Error: " . mysqli_error($conn) . "'); window.location='apply.php';</script>";
    }
}
?>
