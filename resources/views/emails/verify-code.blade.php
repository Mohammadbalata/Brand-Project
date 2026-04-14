<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>رمز التحقق</title>
</head>

<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; padding:20px; direction: rtl;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:25px; border-radius:10px; text-align:center;">

        <h2 style="color:#333;">🔐 التحقق من البريد الإلكتروني</h2>

        <p>مرحباً،</p>

        <p>رمز التحقق الخاص بك هو:</p>

        <div style="margin:30px 0;">
            <span style="
                display:inline-block;
                background:#4CAF50;
                color:#fff;
                padding:15px 30px;
                font-size:28px;
                letter-spacing:5px;
                border-radius:8px;
                font-weight:bold;
            ">
                {{ $code }}
            </span>
        </div>

        <p>يرجى إدخال هذا الرمز في التطبيق لإكمال عملية التحقق.</p>

        <p style="color:#777;">هذا الرمز صالح لمدة 10 دقائق فقط.</p>

        <hr style="margin:30px 0;">

        <p style="font-size:12px; color:#999;">
            إذا لم تقم بطلب هذا الرمز، يمكنك تجاهل هذا البريد.
        </p>

    </div>

</body>

</html>