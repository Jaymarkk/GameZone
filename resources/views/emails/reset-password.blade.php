
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - GameZone</title>
</head>
<body style="margin:0; padding:0; background-color:#080b18; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color:#080b18; padding:40px 15px;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:600px; background-color:#11172a; border:1px solid #272f49; border-radius:12px; overflow:hidden;">

                    <!-- HEADER -->
                    <tr>
                        <td align="center" style="padding:35px 25px 20px;">

                            <h1 style="margin:0; font-size:30px; font-weight:900; letter-spacing:3px; color:#ffffff;">
                                GAME<span style="color:#a855f7;">ZONE</span>
                            </h1>

                            <p style="margin:10px 0 0; font-size:12px; letter-spacing:3px; color:#a855f7;">
                                PLAY • COMPETE • WIN
                            </p>

                        </td>
                    </tr>

                    <!-- DIVIDER -->
                    <tr>
                        <td style="padding:0 35px;">
                            <div style="height:1px; background-color:#29334d;"></div>
                        </td>
                    </tr>

                    <!-- CONTENT -->
                    <tr>
                        <td style="padding:35px 35px 25px;">

                            <h2 style="margin:0 0 20px; font-size:24px; color:#ffffff;">
                                Reset Your Password
                            </h2>

                            <p style="margin:0 0 15px; font-size:15px; line-height:1.8; color:#cbd5e1;">
                                Hello{{ isset($user->name) ? ' '.$user->name : '' }},
                            </p>

                            <p style="margin:0 0 20px; font-size:15px; line-height:1.8; color:#cbd5e1;">
                                We received a request to reset your GameZone account password.
                                Click the button below to create a new password and regain access to your account.
                            </p>

                            <!-- BUTTON -->
                            <table cellpadding="0" cellspacing="0" border="0" align="center"
                                style="margin:30px auto;">
                                <tr>
                                    <td align="center" bgcolor="#9333ea"
                                        style="border-radius:8px;">

                                        <a href="{{ $url }}"
                                            style="display:inline-block; padding:16px 35px; color:#ffffff; text-decoration:none; font-size:14px; font-weight:bold; letter-spacing:1px; border-radius:8px;">
                                            RESET PASSWORD
                                        </a>

                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 15px; font-size:14px; line-height:1.8; color:#94a3b8;">
                                This password reset link will expire in 60 minutes.
                                If you did not request a password reset, you can safely ignore this email.
                            </p>

                            <!-- FALLBACK LINK -->
                            <p style="margin:25px 0 10px; font-size:13px; color:#94a3b8;">
                                If the button doesn't work, copy and paste this link into your browser:
                            </p>

                            <p style="word-break:break-all; font-size:12px; line-height:1.7; color:#a855f7;">
                                <a href="{{ $url }}" style="color:#a855f7;">
                                    {{ $url }}
                                </a>
                            </p>

                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td align="center"
                            style="padding:25px 30px; background-color:#0c1120; border-top:1px solid #272f49;">

                            <p style="margin:0 0 8px; font-size:12px; color:#64748b;">
                                © {{ date('Y') }} GameZone. All rights reserved.
                            </p>

                            <p style="margin:0; font-size:11px; letter-spacing:1px; color:#475569;">
                                PLAY • COMPETE • WIN
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
