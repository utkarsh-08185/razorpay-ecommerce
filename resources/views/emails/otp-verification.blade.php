<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaGlam Verification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f7f6f0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; color: #171717; line-height: 1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f7f6f0; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e7e5dc; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                    <!-- Brand Header -->
                    <tr>
                        <td style="padding: 32px 32px 24px; text-align: center; border-bottom: 1px solid #f0ede4; background-color: #171717;">
                            <span style="font-family: 'Georgia', serif; font-size: 26px; font-weight: 700; letter-spacing: 0.15em; color: #ffffff; text-transform: uppercase;">NEXAGLAM</span>
                            <div style="font-size: 11px; letter-spacing: 0.25em; color: #c5a059; text-transform: uppercase; margin-top: 4px;">Cellular Skincare Atelier • Authentication</div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 32px;">
                            <h1 style="margin: 0 0 16px; font-size: 20px; font-weight: 600; color: #171717; letter-spacing: -0.01em;">
                                Account Verification Code
                            </h1>
                            <p style="margin: 0 0 24px; font-size: 14px; color: #525252; line-height: 1.6;">
                                Please use the single-use six-digit verification code below to verify your email address and authorize your NexaGlam account.
                            </p>

                            <!-- OTP Box -->
                            <div style="background-color: #f9f8f4; border: 1px solid #e5e2d6; border-radius: 8px; padding: 24px; text-align: center; margin-bottom: 24px;">
                                <div style="font-size: 11px; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: #737373; margin-bottom: 8px;">Verification Code</div>
                                <div style="font-family: 'Courier New', Courier, monospace; font-size: 36px; font-weight: 700; letter-spacing: 0.35em; color: #171717; margin: 4px 0;">
                                    {{ $otp }}
                                </div>
                                <div style="font-size: 12px; color: #b45309; font-weight: 500; margin-top: 8px;">
                                    Valid for exactly {{ $ttlMinutes }} minutes
                                </div>
                            </div>

                            <!-- Security Notes -->
                            <div style="background-color: #fffbeb; border-left: 3px solid #d97706; padding: 12px 16px; margin-bottom: 24px; border-radius: 4px;">
                                <p style="margin: 0; font-size: 12px; color: #92400e; line-height: 1.5;">
                                    <strong>Important Security Notice:</strong> Never share this code with anyone. NexaGlam concierge staff will never request your code via phone, email, or chat.
                                </p>
                            </div>

                            <p style="margin: 0; font-size: 13px; color: #737373; line-height: 1.5;">
                                If your code expires, you can safely request a new one after a 60-second cooldown period from the verification screen. If you did not initiate this request, no action is required; your account remains secure.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 24px 32px; background-color: #faf9f5; border-top: 1px solid #f0ede4; text-align: center; font-size: 11px; color: #a3a3a3;">
                            <p style="margin: 0 0 6px;">&copy; {{ date('Y') }} NexaGlam Luxury Skincare & Beauty. All rights reserved.</p>
                            <p style="margin: 0;">Secured with dual-channel cryptographic authentication.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
