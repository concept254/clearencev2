<!DOCTYPE html>
<html>
<body style="margin:0;background:#f4f8fb;font-family:Arial,Helvetica,sans-serif;color:#33404d;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0;"><tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;">
        <tr><td style="background:#156a94;padding:18px 28px;color:#ffffff;font-size:20px;font-weight:bold;">{{ \App\Models\Setting::get('site_name', 'Clearance Central') }}</td></tr>
        <tr><td style="padding:28px;font-size:15px;line-height:1.6;">{!! $body !!}</td></tr>
        <tr><td style="padding:18px 28px;background:#f4f8fb;font-size:12px;color:#6b7785;">
            {{ \App\Models\Setting::get('email') }} &middot; {{ \App\Models\Setting::get('phone_primary') }}
        </td></tr>
    </table>
</td></tr></table>
</body>
</html>
