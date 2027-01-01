<?php
/**
 * Lightweight HTML Email & OTP Mailer for Majdoors.com
 */

declare(strict_types=1);

class Mailer
{
    public static function sendOtp(string $toEmail, string $otp, string $purpose = 'Verification'): bool
    {
        $fromEmail = get_setting('support_email', 'no-reply@majdoors.com');
        $subject = "Majdoors {$purpose} OTP: {$otp}";
        $body = '
        <div style="font-family:Arial,sans-serif;max-width:480px;margin:0 auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;">
          <h2 style="color:#0f172a;margin:0 0 8px;">Majdoors<span style="color:#ea580c;">.</span></h2>
          <p style="color:#475569;font-size:14px;">Your one-time password (OTP) for <strong>' . e($purpose) . '</strong> is:</p>
          <div style="font-size:32px;font-weight:800;letter-spacing:8px;color:#ea580c;background:#fff7ed;padding:16px;border-radius:8px;text-align:center;margin:18px 0;">
            ' . e($otp) . '
          </div>
          <p style="color:#64748b;font-size:12px;">This OTP is valid for 10 minutes. Do not share it with anyone.</p>
        </div>';

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: Majdoors <' . $fromEmail . '>',
            'Reply-To: ' . $fromEmail,
        ];

        $sent = @mail($toEmail, $subject, $body, implode("\r\n", $headers));
        if (!$sent) {
            error_log("MAIL_OTP_FALLBACK to={$toEmail} purpose={$purpose} otp={$otp}");
        }
        return true;
    }
}
