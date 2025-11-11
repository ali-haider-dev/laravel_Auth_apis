<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your One-Time Password (OTP)</title>
    <style>
        /* Basic Reset and mobile optimization */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        a { text-decoration: none; }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">

    <!-- Main Table Container -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                    
                    <!-- Header -->
                    <tr>
                        <td align="left" style="padding: 30px 40px 10px; border-bottom: 1px solid #eeeeee;">
                            <h1 style="margin: 0; font-size: 24px; color: #333333;">Verification Code</h1>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td align="left" style="padding: 40px;">
                            <p style="margin: 0 0 20px; font-size: 16px; color: #555555;">
                                Your verification code is provided below. Use this code to verify your identity.
                            </p>
                            
                            <!-- OTP Box (Uses Blade Variable) -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding: 20px; background-color: #f9f9f9; border-radius: 6px; border: 2px dashed #cccccc;">
                                        <div style="font-size: 36px; font-weight: bold; color: #007bff; letter-spacing: 10px;">
                                            {{ $otp }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 20px 0 0; font-size: 14px; color: #888888;">
                                <strong style="color: #333333;">Note:</strong> This code is only valid for the next 5 minutes. If you did not request this, please ignore this email.
                            </p>

                             <p style="margin: 30px 0 0; font-size: 16px; color: #555555;">
                                Thank you,<br>
                                {{ config('app.name') }} Team
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding: 20px 40px; border-top: 1px solid #eeeeee;">
                            <p style="margin: 0; font-size: 12px; color: #aaaaaa;">
                                This is an automatically generated email, please do not reply.
                            </p>
                            <p style="margin: 5px 0 0; font-size: 12px; color: #aaaaaa;">
                                &copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>