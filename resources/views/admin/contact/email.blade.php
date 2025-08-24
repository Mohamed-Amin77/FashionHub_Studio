<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Nieuw contactbericht</title>
</head>
<body style="margin:0; padding:24px; font-family:Arial, Helvetica, sans-serif; background:#f7f8fb; color:#111;">
  <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
    <tr>
      <td align="center">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="560" style="background:#ffffff; border-radius:12px; border:1px solid #e8eaf3;">
          <tr>
            <td style="padding:20px 22px; border-bottom:1px solid #eef0f6;">
              <h2 style="margin:0; font-size:20px; color:#2b2f42;">Nieuw bericht via contactformulier</h2>
              <p style="margin:6px 0 0; font-size:13px; color:#6b7085;">FashionHub Studio</p>
            </td>
          </tr>

          <tr>
            <td style="padding:18px 22px;">
              <p style="margin:0 0 10px; font-size:14px;"><strong>Naam:</strong> {{ $data['name'] ?? '' }}</p>
              <p style="margin:0 0 10px; font-size:14px;"><strong>E-mail:</strong> {{ $data['email'] ?? '' }}</p>
              <p style="margin:0 0 10px; font-size:14px;"><strong>Onderwerp:</strong> {{ $data['subject'] ?? '' }}</p>
              <p style="margin:14px 0 6px; font-size:14px;"><strong>Bericht:</strong></p>
              <div style="padding:12px; border:1px solid #eef0f6; border-radius:8px; background:#fafbfe; font-size:14px; line-height:1.5; white-space:pre-wrap;">
                {{ $data['message'] ?? '' }}
              </div>
            </td>
          </tr>

          <tr>
            <td style="padding:16px 22px; border-top:1px solid #eef0f6; color:#6b7085; font-size:12px;">
              © {{ date('Y') }} FashionHub Studio
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
