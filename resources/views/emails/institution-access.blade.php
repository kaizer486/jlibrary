<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your {{ $institution->name }} Access</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f3f4f6; padding: 16px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb;">

        <div style="background: linear-gradient(135deg, #ea580c, #f59e0b); padding: 24px;">
            <h1 style="color: #ffffff; margin: 0; font-size: 20px;">
                @if($context === 'request_approved')
                    Your Institution is Approved!
                @else
                    You Are Now the Institution Owner
                @endif
            </h1>
            <p style="color: rgba(255,255,255,0.9); margin: 8px 0 0; font-size: 14px;">
                {{ $institution->name }}
            </p>
        </div>

        @php
            $nameParts = $user->loginNameParts();
            $firstName = $nameParts['first'] ?? '';
            $lastName  = $nameParts['last'] ?? '';
            $loginFormat = $institution->institution_code . '/' . $firstName . '/' . $lastName;
        @endphp

        <div style="padding: 24px; color: #374151; font-size: 14px; line-height: 1.6;">
            <p>Hi {{ $user->full_name }},</p>

            @if($context === 'request_approved')
                <p>Great news! Your institution request for <strong>{{ $institution->name }}</strong> has been approved.</p>
                <p>You are now the <strong>owner (Institution Admin)</strong> of <strong>{{ $institution->name }}</strong> on JLIBRARY.</p>
            @else
                <p>You have been appointed as the <strong>owner (Institution Admin)</strong> of <strong>{{ $institution->name }}</strong> on JLIBRARY.</p>
            @endif

            {{-- Prominent login format banner — smaller font, single line --}}
            <div style="margin: 24px 0; padding: 16px; background: #fef3c7; border: 2px solid #f59e0b; border-radius: 10px; text-align: center;">
                <p style="margin: 0 0 6px; color: #78350f; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; font-weight: 700;">Your Login Format</p>
                <p style="margin: 0; color: #1f2937; font-family: monospace; font-size: 14px; font-weight: 800; white-space: nowrap; overflow-wrap: normal; word-break: normal;">{{ $loginFormat }}</p>
            </div>

            <p style="margin: 24px 0 8px;"><strong>Your details:</strong></p>

            {{-- Details table — label 38%, value 62% --}}
            <table style="width:100%; background:#fff8f0; border:1px solid #fed7aa; border-radius:8px; border-collapse:collapse; table-layout:fixed;">
                <tr>
                    <td style="padding:12px 14px; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:0.05em; width:38%; vertical-align:top;">Institution Code</td>
                    <td style="padding:12px 14px; font-weight:700; color:#1f2937; font-family:monospace; font-size:15px; white-space:nowrap; overflow-wrap:normal;">{{ $institution->institution_code }}</td>
                </tr>
                <tr>
                    <td style="padding:12px 14px; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:0.05em; border-top:1px solid #fed7aa; vertical-align:top;">First Name</td>
                    <td style="padding:12px 14px; font-weight:700; color:#1f2937; font-family:monospace; font-size:15px; border-top:1px solid #fed7aa; white-space:nowrap; overflow-wrap:normal;">{{ $firstName }}</td>
                </tr>
                <tr>
                    <td style="padding:12px 14px; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:0.05em; border-top:1px solid #fed7aa; vertical-align:top;">Last Name</td>
                    <td style="padding:12px 14px; font-weight:700; color:#1f2937; font-family:monospace; font-size:15px; border-top:1px solid #fed7aa; white-space:nowrap; overflow-wrap:normal;">{{ $lastName }}</td>
                </tr>
                @if($temporaryPassword)
                <tr>
                    <td style="padding:12px 14px; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:0.05em; border-top:1px solid #fed7aa; vertical-align:top;">Temporary Password</td>
                    <td style="padding:12px 14px; font-weight:700; color:#1f2937; font-family:monospace; font-size:16px; border-top:1px solid #fed7aa; white-space:nowrap; overflow-wrap:normal;">{{ $temporaryPassword }}</td>
                </tr>
                @else
                <tr>
                    <td style="padding:12px 14px; color:#6b7280; font-size:11px; text-transform:uppercase; letter-spacing:0.05em; border-top:1px solid #fed7aa; vertical-align:top;">Password</td>
                    <td style="padding:12px 14px; font-weight:600; color:#1f2937; font-size:14px; border-top:1px solid #fed7aa;">Use your existing JLIBRARY password</td>
                </tr>
                @endif
            </table>

            @if($temporaryPassword)
            <div style="background:#fef3c7; border:1px solid #fcd34d; border-radius:8px; padding:12px 14px; margin-top:16px; font-size:13px; color:#78350f;">
                <strong>Important:</strong> You'll be asked to change this temporary password on your first login.
            </div>
            @endif

            <p style="margin-top:24px;"><strong>How to log in:</strong></p>
            <ol style="padding-left:20px; margin:8px 0 16px;">
                <li>Go to <a href="{{ $loginUrl }}" style="color:#ea580c;">{{ $loginUrl }}</a></li>
                <li>Click <strong>Institution Login</strong></li>
                <li>Enter your <strong>login format</strong>: <code style="background:#f3f4f6; padding:2px 6px; border-radius:4px; font-family:monospace; font-size:13px;">{{ $loginFormat }}</code></li>
                <li>Enter your {{ $temporaryPassword ? 'temporary' : 'existing' }} password</li>
                @if($temporaryPassword)
                <li>Change your password when prompted</li>
                @endif
            </ol>

            

            <p style="margin-top:24px;">After logging in, you'll have access to the <strong>Institution Panel</strong> where you can manage members, books, subscriptions, and reports.</p>

            <p style="margin-top:24px; color:#9ca3af; font-size:12px;">
                Questions? Contact <a href="mailto:info@jlibrary.co.tz" style="color:#ea580c;">info@jlibrary.co.tz</a>
            </p>
        </div>

        <div style="padding:16px 24px; background:#f9fafb; color:#9ca3af; font-size:12px; text-align:center; border-top:1px solid #e5e7eb;">
            JLIBRARY · www.jlibrary.co.tz
        </div>
    </div>
</body>
</html>