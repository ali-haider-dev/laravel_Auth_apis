<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        /* CSS reset and optimization for emails */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        a { text-decoration: none; color: #1080ff; }
        
        /* Main container styling */
        .container {
            max-width: 600px;
            width: 100%;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
        <tr>
            <td align="center" style="padding: 30px 0;">
                
                <table border="0" cellpadding="0" cellspacing="0" class="container">
                    
                    <tr>
                        <td align="center" style="padding: 20px 40px; background-color: #1080ff; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                            <h1 style="margin: 0; font-size: 24px; color: #ffffff;">{{ config('app.name') }}</h1>
                        </td>
                    </tr>

                    <tr>
                        <td align="left" style="padding: 40px;">
                            <h2 style="margin: 0 0 20px; font-size: 20px; color: #333333;">Hello, {{ $user->name }}!</h2>
                            
                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #555555;">
                                Welcome to **{{ config('app.name') }}**! Hum bohot khush hain ki aap humari community ka hissa ban gaye hain.
                            </p>
                           

                            <p style="margin: 20px 0 0; font-size: 16px; line-height: 1.6; color: #555555;">
                                Agar aapko koi sawal hai, toh humari support team hamesha maujood hai.
                            </p>

                            <p style="margin: 30px 0 0; font-size: 16px; line-height: 1.6; color: #555555;">
                                Shukriya,<br>
                                **{{ config('app.name') }} Team**
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 20px 40px; border-top: 1px solid #eeeeee;">
                            <p style="margin: 0; font-size: 12px; color: #aaaaaa;">
                                You are receiving this email because you registered on {{ config('app.name') }}.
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
