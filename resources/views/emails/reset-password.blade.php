<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>إعادة تعيين كلمة المرور</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; padding:20px; direction: rtl;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:8px;">
        
        <h2 style="color:#333;">إعادة تعيين كلمة المرور</h2>

        <p>مرحباً,</p>

        <p>لقد طلبت إعادة تعيين كلمة المرور الخاصة بك. انقر فوق الزر أدناه للمتابعة:</p>

        <div style="text-align:center; margin:30px 0;">
            <a href="{{ $resetUrl }}" 
               style="background:#4CAF50; color:#fff; padding:12px 20px; text-decoration:none; border-radius:5px;">
               إعادة تعيين كلمة المرور
            </a>
        </div>

        <p>إذا لم تطلب هذا، يرجى تجاهل هذا البريد الإلكتروني.</p>

        <p>هذا الرابط سينتهي في غضون 30 دقيقة.</p>

        <hr>

        <p style="font-size:12px; color:#777;">
            إذا لم يعمل الزر، انسخ والصق هذا الرابط:<br>
            {{ $resetUrl }}
        </p>

    </div>

</body>
</html>