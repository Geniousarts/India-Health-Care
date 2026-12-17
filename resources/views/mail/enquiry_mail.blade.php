@php
    $template = App\Models\SiteSetting::find(1);
    $type = $contact['type'] ?? 0;
    $profileType = $contact['profile_type'] ?? 'Website';
    $profileName = $contact['profile_name'] ?? ($contact['hospital'] ?? '');
    $profileLink = $contact['profile_link'] ?? route('home');
    $patientName = $contact['patient_name'] ?? '';
@endphp

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>New Patient Enquiry — {{ $template->site_title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <style>
        @media only screen and (max-width: 620px) {
            .inner-body {
                width: 100% !important;
            }

            .footer {
                width: 100% !important;
            }

            .stack {
                display: block !important;
                width: 100% !important;
                padding-left: 0 !important;
            }

            .stack-gap {
                height: 20px !important;
            }

            .btn {
                width: 100% !important;
            }
        }
    </style>
</head>

<body
    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; -webkit-text-size-adjust: none; background-color: #f1f6f2; color: #475569; height: 100%; line-height: 1.5; margin: 0; padding: 0; width: 100% !important;">

    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation"
        style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; -premailer-cellpadding: 0; -premailer-cellspacing: 0; -premailer-width: 100%; background-color: #f1f6f2; margin: 0; padding: 0; width: 100%;">
        <tbody>
            <tr>
                <td align="center"
                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 32px 12px;">
                    <table class="inner-body" align="center" width="600" cellpadding="0" cellspacing="0" role="presentation"
                        style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; -premailer-cellpadding: 0; -premailer-cellspacing: 0; -premailer-width: 600px; background-color: #ffffff; border-radius: 12px; margin: 0 auto; overflow: hidden; padding: 0; width: 600px;">
                        <tbody>
                            {{-- ===== HEADER ===== --}}
                            <tr>
                                <td align="center"
                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; background-color: #06281a; padding: 36px 40px 30px;">
                                    <a target="_blank" rel="noopener noreferrer" href="{{ route('home') }}"
                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #ffffff; font-size: 14px; font-weight: 700; letter-spacing: 0.18em; text-decoration: none; text-transform: uppercase;">
                                        <span style="color: #fbbf24;">+</span> {{ $template->site_title }}
                                    </a>
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; margin: 22px 0 0; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td align="center">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #fbbf24; font-size: 12px; font-weight: 700; letter-spacing: 0.28em; margin: 0 0 8px; text-transform: uppercase;">
                                                        International Patient Enquiry
                                                    </p>
                                                    <h1
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #ffffff; font-size: 30px; font-weight: 400; line-height: 1.2; margin: 0 0 20px;">
                                                        New patient reached out
                                                    </h1>
                                                    <table width="64" cellpadding="0" cellspacing="0" role="presentation"
                                                        style="box-sizing: border-box; margin: 0 auto; padding: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td
                                                                    style="box-sizing: border-box; border-bottom: 3px solid #fbbf24; height: 3px; line-height: 0;">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            {{-- ===== BODY ===== --}}
                            <tr>
                                <td align="center" cellpadding="0" cellspacing="0"
                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 36px 40px 12px;">

                                    {{-- ROUTED VIA --}}
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; background-color: #f1f6f2; border-left: 4px solid #fbbf24; border-radius: 8px; margin: 0 0 32px; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 18px 20px;">

                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #008751; font-size: 11px; font-weight: 700; letter-spacing: 0.24em; margin: 0 0 6px; text-transform: uppercase;">
                                                        Routed via · {{ $profileType }}
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 20px; line-height: 1.3; margin: 0;">
                                                        {{ $profileName }}
                                                    </p>

                                                    @if ($type === 1 || $type === 2)
                                                        <table cellpadding="0" cellspacing="0" role="presentation"
                                                            style="box-sizing: border-box; margin: 14px 0 0; padding: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td align="center">
                                                                        <a target="_blank" rel="noopener noreferrer"
                                                                            href="{{ $profileLink }}"
                                                                            style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; background-color: #008751; border-radius: 8px; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 700; padding: 12px 24px; text-decoration: none;">
                                                                            Open {{ $profileType }} Profile &rarr;
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    @else
                                                        <p
                                                            style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; color: #475569; font-size: 13px; margin: 8px 0 0;">
                                                            Submitted from the website homepage.
                                                        </p>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- ENQUIRY DETAILS --}}
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; margin: 0 0 28px; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td class="stack" width="50%" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 0 16px 24px 0;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; margin: 0 0 5px; text-transform: uppercase;">
                                                        Patient
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 18px; line-height: 1.35; margin: 0;">
                                                        {{ $patientName }}
                                                    </p>
                                                </td>
                                                <td class="stack-gap" width="0" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; height: 1px; padding: 0; width: 0;">
                                                </td>
                                                <td class="stack" width="50%" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 0 0 24px 16px;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; margin: 0 0 5px; text-transform: uppercase;">
                                                        WhatsApp
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 18px; line-height: 1.35; margin: 0;">
                                                        {{ $contact['whatsapp_number'] }}
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="stack" width="50%" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; border-top: 1px solid #e5ede7; padding: 20px 16px 0 0;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; margin: 0 0 5px; text-transform: uppercase;">
                                                        Country
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 18px; line-height: 1.35; margin: 0;">
                                                        {{ $contact['country_name'] }}
                                                    </p>
                                                </td>
                                                <td class="stack-gap" width="0" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; height: 1px; padding: 0; width: 0;">
                                                </td>
                                                <td class="stack" width="50%" valign="top"
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; border-top: 1px solid #e5ede7; padding: 20px 0 0 16px;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; margin: 0 0 5px; text-transform: uppercase;">
                                                        Treatment History
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 16px; line-height: 1.45; margin: 0;">
                                                        {!! nl2br(e($contact['treatment_history'])) !!}
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; border-top: 1px solid #e5ede7; margin: 0; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 24px 0 4px;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 16px; margin: 0;">
                                                        Regards,<br>
                                                        {{ $template->site_title }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                            {{-- ===== FOOTER ===== --}}
                            <tr>
                                <td class="footer" align="center"
                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 8px 40px 36px;">
                                    <p
                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; letter-spacing: 0.08em; line-height: 1.5; margin: 0; text-align: center;">
                                        {{ date('Y') }} © {{ $template->site_title }} · Patient &amp; hospital
                                        outreach
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

</body>

</html>
