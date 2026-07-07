<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inquiry Received - TexEurop Group</title>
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
                            <p style="color: #a0c4d6; margin: 5px 0 0 0; font-size: 12px; text-transform: uppercase; letter-spacing: 3px;">Global Textile & Apparel Exporter</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px; color: #2d3748;">
                            <h2 style="font-size: 20px; font-weight: 600; margin-top: 0; color: #003849;">Dear {{ $submission->name }},</h2>
                            <p style="font-size: 15px; line-height: 1.6; color: #4a5568;">Thank you for reaching out to TexEurop Group. We have successfully received your inquiry regarding "<strong>{{ $submission->subject }}</strong>".</p>
                            
                            <p style="font-size: 15px; line-height: 1.6; color: #4a5568;">One of our business development or customer relationship representatives will review your message and get back to you within 24 to 48 business hours.</p>
                            
                            <table border="0" cellpadding="10" cellspacing="0" width="100%" style="background-color: #f8fafc; border-radius: 6px; margin: 25px 0; border: 1px solid #e2e8f0; font-size: 14px;">
                                <tr>
                                    <td width="30%" style="font-weight: 600; color: #718096; border-bottom: 1px solid #edf2f7;">Reference ID:</td>
                                    <td style="color: #2d3748; border-bottom: 1px solid #edf2f7;">#TE-SUB-{{ $submission->id }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; color: #718096; border-bottom: 1px solid #edf2f7;">Subject:</td>
                                    <td style="color: #2d3748; border-bottom: 1px solid #edf2f7;">{{ $submission->subject }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; color: #718096; vertical-align: top;">Your Message:</td>
                                    <td style="color: #4a5568; line-height: 1.5;">{{ Str::limit($submission->message, 300) }}</td>
                                </tr>
                            </table>
                            
                            <p style="font-size: 15px; line-height: 1.6; color: #4a5568; margin-bottom: 30px;">If your request is urgent, please do not hesitate to contact our headquarters in Dhaka directly at the telephone number listed below.</p>
                            
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
                                <tr>
                                    <td>
                                        <p style="font-size: 13px; color: #718096; margin: 0;">Sincerely,</p>
                                        <p style="font-weight: 600; color: #003849; margin: 5px 0 0 0;">TexEurop Sourcing & Sales Team</p>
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
