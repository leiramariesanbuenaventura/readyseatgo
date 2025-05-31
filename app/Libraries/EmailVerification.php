<?php

namespace App\Libraries;

use Mailjet\Client;
use Mailjet\Resources;

class EmailVerification
{
    public function sendVerificationCode($email, $fullName)
    {
        // Step 1: Generate a 6-digit code
        $verificationCode = random_int(100000, 999999);

        // Step 2: Initialize Mailjet
        $mj = new Client('ed44926871e2faab4c2fe8c93a73e9d6', 'f1cffe9579a9076a797212e25aec54c7', true, ['version' => 'v3.1']);

        // Step 3: Compose the email body with the styled HTML content
        $body = [
            'Messages' => [[
                'From' => [
                    'Email' => "readyseatgo5@gmail.com",
                    'Name' => "Ready, Seat, Go"
                ],
                'To' => [[
                    'Email' => $email,
                    'Name' => $fullName
                ]],
                'Subject' => "Your Email Verification Code",
                'TextPart' => "Hello $fullName,\n\nThank you for using Ready, Seat, Go!\n\nTo complete your registration or verify your account, please enter the following verification code:\n\nVerification Code: $verificationCode\n\nThis code is valid for 5 minutes. Please do not share this code with anyone.\n\nIf you did not request this code, please ignore this email.\n\nBest regards,\nCrypcid\n\nNote: This is an automated email. Please do not reply.",
                'HTMLPart' => "
                    <div style='font-family: Arial, sans-serif; color: #333; line-height: 1.6;'>
                        <h2 style='color: #0056b3;'>Hello $fullName,</h2>
                        <p>Thank you for using <strong>Ready, Seat, Go!</strong></p>
                        <p>To complete your registration or verify your account, please enter the following verification code:</p>
                        <p style='font-size: 20px; font-weight: bold; color: #d6336c;'>Verification Code: $verificationCode</p>
                        <p>This code is valid for <strong>5 minutes</strong>. Please do not share this code with anyone.</p>
                        <p>If you did not request this code, please ignore this email.</p>
                        <br>
                        <p>Best regards,<br>Crypcid</p>
                        <p style='font-size: 12px; color: #777;'>Note: This is an automated email. Please do not reply.</p>
                    </div>"
            ]]
        ];

        $response = $mj->post(Resources::$Email, ['body' => $body]);

        if ($response->success()) {
            return $verificationCode;
        } else {
            return false;
        }
    }
}