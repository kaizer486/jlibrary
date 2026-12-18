<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f7; font-family:Arial, Helvetica, sans-serif; color:#333333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f7; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:6px;">
                    <tr>
                        <td style="padding:24px 32px; border-bottom:1px solid #eeeeee;">
                            <h1 style="margin:0; font-size:20px; color:#222222;">JLIBRARY</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px; font-size:15px; line-height:1.6;">
                            <p style="margin:0 0 16px;">Hello {{ $name }},</p>

                            <p style="margin:0 0 16px;">
                                We received a request to reset the password for your JLIBRARY account.
                                Click the button below to choose a new password.
                            </p>

                            <p style="margin:24px 0; text-align:center;">
                                <a href="{{ $url }}"
                                   style="display:inline-block; padding:12px 24px; background-color:#2563eb; color:#ffffff; text-decoration:none; border-radius:4px; font-size:15px;">
                                    Reset Password
                                </a>
                            </p>

                            <p style="margin:0 0 16px;">
                                This link will expire in {{ $expire }} minutes.
                            </p>

                            <p style="margin:0 0 16px;">
                                If you did not request a password reset, no further action is required
                                and you can safely ignore this email.
                            </p>

                            <p style="margin:24px 0 0;">Regards,<br>JLIBRARY Team</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px; border-top:1px solid #eeeeee; font-size:12px; line-height:1.5; color:#777777;">
                            If the button above does not work, copy and paste this link into your browser:<br>
                            <a href="{{ $url }}" style="color:#2563eb; word-break:break-all;">{{ $url }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>