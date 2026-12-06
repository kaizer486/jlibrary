<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your {{ $institution->name }} Account</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f3f4f6; padding: 24px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb;">

        <div style="background: linear-gradient(135deg, #ea580c, #f59e0b); padding: 24px;">
            <h1 style="color: #ffffff; margin: 0; font-size: 20px;">Welcome to {{ $institution->name }}</h1>
        </div>

        <div style="padding: 24px; color: #374151; font-size: 14px; line-height: 1.6;">
            <p>Hi {{ $user->full_name }},</p>

            <p>Your JLIBRARY account for <strong>{{ $institution->name }}</strong> is ready.</p>

            <p style="margin: 24px 0;">Your login details:</p>

            <table style="width: 100%; background: #fff8f0; border-radius: 8px; border: 1px solid #fed7aa;">
                <tr>
                    <td style="padding: 12px 16px; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em;">Institution Code</td>
                    <td style="padding: 12px 16px; font-weight: 600; color: #1f2937; font-family: monospace;">{{ $institution->institution_code }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; border-top: 1px solid #fed7aa;">Login Identity</td>
                    <td style="padding: 12px 16px; font-weight: 600; color: #1f2937; font-family: monospace;">{{ $user->loginIdentity() }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; border-top: 1px solid #fed7aa;">Temporary Password</td>
                    <td style="padding: 12px 16px; font-weight: 600; color: #1f2937; font-family: monospace; border-top: 1px solid #fed7aa;">{{ $temporaryPassword }}</td>
                </tr>
            </table>

            <p style="margin-top: 24px;">
                <strong>How to log in:</strong>
            </p>
            <ol style="padding-left: 20px;">
                <li>Go to <a href="{{ route('login') }}">JLIBRARY login</a></li>
                <li>Click <strong>Institution Login</strong></li>
                <li>Enter your institution code: <code>{{ $institution->institution_code }}</code></li>
                <li>Enter your first and last name</li>
                <li>Use the temporary password above</li>
                <li>Change your password when prompted</li>
            </ol>

            <p style="margin-top: 24px; color: #9ca3af; font-size: 12px;">
                Keep this email confidential. If you didn't expect this account, contact your institution administrator.
            </p>
        </div>

        <div style="padding: 16px 24px; background: #f9fafb; color: #9ca3af; font-size: 12px; text-align: center; border-top: 1px solid #e5e7eb;">
            JLIBRARY · {{ config('app.name') }}
        </div>
    </div>
</body>
</html>