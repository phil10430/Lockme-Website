<?php
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$senderName = $contactName !== '' ? $contactName : 'Not provided';
$senderNameHtml = $escape($senderName);
$senderEmailHtml = $escape($contactEmail);
$messageHtml = nl2br($escape($contactMessage), false);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New LockMeBox support message</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f3f5;font-family:Arial,Helvetica,sans-serif;color:#202124;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f1f3f5;">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:600px;background-color:#ffffff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:24px;background-color:#17171b;">
                            <img src="cid:lockmebox-logo" width="190" alt="LockMeBox" style="display:block;width:190px;max-width:100%;height:auto;border:0;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 30px 12px;">
                            <p style="margin:0 0 8px;color:#7c3aed;font-size:12px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">Contact form</p>
                            <h1 style="margin:0;color:#17171b;font-size:22px;line-height:1.35;">New message from the website</h1>
                            <p style="margin:12px 0 0;color:#5f6368;font-size:14px;line-height:1.6;">You can reply directly to this email. The sender's address is set as the reply-to address.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 30px 8px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="font-size:14px;line-height:1.5;">
                                <tr>
                                    <td style="padding:8px 0;color:#6b7280;width:90px;vertical-align:top;">Name</td>
                                    <td style="padding:8px 0;color:#202124;vertical-align:top;"><?= $senderNameHtml ?></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#6b7280;vertical-align:top;">Email</td>
                                    <td style="padding:8px 0;vertical-align:top;"><a href="mailto:<?= $senderEmailHtml ?>" style="color:#6d28d9;text-decoration:underline;"><?= $senderEmailHtml ?></a></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:12px 30px 28px;">
                            <p style="margin:0 0 8px;color:#6b7280;font-size:13px;font-weight:bold;">Message</p>
                            <div style="padding:16px;border:1px solid #e5e7eb;border-radius:10px;background-color:#f8f9fa;color:#202124;font-size:14px;line-height:1.65;overflow-wrap:anywhere;"><?= $messageHtml ?></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 30px;border-top:1px solid #e5e7eb;color:#73777f;font-size:12px;line-height:1.5;">
                            Sent through the LockMeBox Contact form.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
