<!-- <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
</head>
<body>
    <h2>OTP Verification</h2>

    <p>Your One-Time Password (OTP) is:</p>

    <h1 style="letter-spacing:5px;">
        {{ $otp }}
    </h1>

    <p>This OTP is valid for 10 minutes.</p>

    <p>Thanks,<br>Vegbowl Team</p>
</body>
</html> -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
</head>
<body style="margin:0; padding:0; background-color:#f6f1dc; font-family:Arial, Helvetica, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f6f1dc; padding:30px 0;">
        <tr>
            <td align="center">

                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#f2f0d9; padding:25px; text-align:center;">
                            <h1 style="margin:0; color:#2e7d32; font-size:28px;">
                                Enjoy Your Delicious Meal
                            </h1>
                            <p style="margin:10px 0 0; color:#555; font-size:14px;">
                                Secure access to your Vegbowl account
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; text-align:center;">

                            <h2 style="color:#2e7d32; margin-bottom:10px;">
                                OTP Verification
                            </h2>

                            <p style="color:#444; font-size:15px; margin-bottom:20px;">
                                Use the OTP below to verify your identity:
                            </p>

                            <!-- OTP Box -->
                            <div style="
                                display:inline-block;
                                background-color:#ffeb3b;
                                padding:15px 30px;
                                border-radius:8px;
                                font-size:32px;
                                letter-spacing:6px;
                                font-weight:bold;
                                color:#333;
                            ">
                                {{ $otp }}
                            </div>

                            <p style="color:#777; font-size:13px; margin-top:20px;">
                                This OTP is valid for <strong>10 minutes</strong>.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#2e7d32; padding:20px; text-align:center;">
                            <p style="margin:0; color:#ffffff; font-size:13px;">
                                Thanks,<br>
                                <strong>Vegbowl Team</strong>
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- End Container -->

            </td>
        </tr>
    </table>

</body>
</html>

