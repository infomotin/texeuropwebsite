<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirm Password Change</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; -webkit-text-size-adjust: none; -ms-text-size-adjust: none;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f7f6; padding: 40px 0;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #003849; padding: 40px 20px;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 26px; font-weight: 700; letter-spacing: 2px;">TEX<span style="color: #107eb6;">EUROP</span></h1>
                            <p style="color: #a0c4d6; margin: 5px 0 0 0; font-size: 12px; text-transform: uppercase; letter-spacing: 3px;">Global Security Center</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px; color: #2d3748;">
                            <h2 style="font-size: 20px; font-weight: 600; margin-top: 0; color: #003849;">Password Change Verification</h2>
                            <p style="font-size: 15px; line-height: 1.6; color: #4a5568;">Hello {{ $user->name }},</p>
                            <p style="font-size: 15px; line-height: 1.6; color: #4a5568;">We received a request to update a password within the administration portal. Please use the following 6-digit OTP code to verify and confirm this change:</p>
                            
                            <div style="text-align: center; margin: 30px 0;">
                                <span style="font-size: 32px; font-weight: 700; letter-spacing: 6px; color: #c8a951; background: #faf8f5; padding: 12px 30px; border-radius: 6px; border: 1px dashed #c8a951; display: inline-block;">{{ $otpCode }}</span>
                            </div>
                            
                            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 30px;">This security code will expire in <strong>10 minutes</strong>. Do not disclose this code to anyone.</p>
                            
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
                                <tr>
                                    <td>
                                        <p style="font-size: 13px; color: #718096; margin: 0;">If you did not request a password change, please contact your systems administrator immediately.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #f7fafc; padding: 20px; font-size: 12px; color: #a0aec0; border-top: 1px solid #edf2f7;">
                            <p style="margin: 0;">TexEurop Garments Ltd. | Plot 22-25, Adamjee EPZ, Narayanganj, Bangladesh</p>
                            <p style="margin: 5px 0 0 0;">info@texeurop.com | +880 2 7691234</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
