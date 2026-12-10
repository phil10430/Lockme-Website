<?php
$title = 'Verify your email address';
$content = '
<p>Hello <strong>' . $username_safe . '</strong>,</p>
<p>Enter this code on LockMeBox to verify your email address:</p>
<p style="margin:24px 0;padding:16px;text-align:center;background:#f1f3f5;border-radius:8px;font-size:30px;font-weight:bold;letter-spacing:8px;color:#111;">'
    . $verification_code .
    '</p>
<p>This code expires in ' . EMAIL_VERIFICATION_EXPIRY_MINUTES . ' minutes. If you did not create an account, you can ignore this email.</p>';

include __DIR__ . '/email_base.php';
