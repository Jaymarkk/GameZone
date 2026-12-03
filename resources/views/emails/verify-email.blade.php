
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameZone Email Verification</title>
</head>

<body style="margin:0; padding:0; background-color:#080d20; font-family:Arial,Helvetica,sans-serif;">

    <div style="padding:40px 15px; background-color:#080d20;">

        <div style="max-width:600px; margin:0 auto; background-color:#0d142b; border:1px solid #6544d9; border-radius:18px; overflow:hidden;">

            <!-- HEADER -->
            <div style="text-align:center; padding:35px 20px; background-color:#101a38; border-bottom:1px solid #342567;">

                <!-- GAMEZONE LOGO -->
                <img src="{{ asset('images/gamezone-logo.svg') }}"
                     alt="GameZone"
                     width="220"
                     style="width:220px; max-width:100%; height:auto; display:block; margin:0 auto 15px;">

                <div style="font-size:12px; letter-spacing:5px; color:#8ca8ff;">
                    PLAY &bull; COMPETE &bull; WIN
                </div>

            </div>

            <!-- CONTENT -->
            <div style="padding:40px 30px; text-align:center;">

                <div style="font-size:38px; margin-bottom:20px;">
                    &#9993;
                </div>

                <h1 style="color:#ffffff; font-size:27px; margin:0 0 20px;">
                    Verify Your Email Address
                </h1>

                <p style="color:#cbd5e1; font-size:16px; line-height:1.8; margin-bottom:10px;">
                    Welcome to <strong style="color:#8b7cff;">GameZone!</strong>
                </p>

                <p style="color:#cbd5e1; font-size:15px; line-height:1.8; margin-bottom:30px;">
                    Hi {{ $user->name }}, thank you for creating your account.
                    Please verify your email address to activate your account
                    and start your gaming journey.
                </p>

                <!-- VERIFICATION BUTTON -->
                <div style="margin:35px 0;">

                    <a href="{{ $url }}"
                       style="display:inline-block; padding:16px 32px; background-color:#635bff; background-image:linear-gradient(90deg,#635bff,#06b6d4); color:#ffffff; text-decoration:none; font-weight:bold; font-size:16px; border-radius:10px;">

                        Verify Email Address &rarr;

                    </a>

                </div>

                <!-- FALLBACK LINK -->
                <p style="color:#94a3b8; font-size:13px; line-height:1.7;">
                    If the button doesn't work, copy and paste this link into your browser:
                </p>

                <p style="word-break:break-all; font-size:12px; line-height:1.7;">

                    <a href="{{ $url }}" style="color:#8b7cff;">
                        {{ $url }}
                    </a>

                </p>

                <hr style="border:0; border-top:1px solid #263253; margin:35px 0;">

                <p style="color:#94a3b8; font-size:13px; line-height:1.7;">
                    If you did not create a GameZone account,
                    you can safely ignore this email.
                </p>

            </div>

            <!-- FOOTER -->
            <div style="text-align:center; padding:25px 15px; background-color:#080d20; border-top:1px solid #342567;">

                <div style="font-size:22px; font-weight:bold; letter-spacing:2px; color:#8b7cff;">
                    GAMEZONE
                </div>

                <div style="font-size:10px; letter-spacing:4px; color:#94a3b8; margin-top:8px;">
                    PLAY &bull; COMPETE &bull; WIN
                </div>

                <p style="color:#64748b; font-size:12px; margin-top:20px;">
                    &copy; {{ date('Y') }} GameZone. All rights reserved.
                </p>

            </div>

        </div>

    </div>

</body>
</html>
