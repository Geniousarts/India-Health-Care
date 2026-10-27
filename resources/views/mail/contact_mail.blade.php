@php
    $template = App\Models\SiteSetting::find(1);
    $name = $contact['name'] ?? '';
    $email = $contact['email'] ?? '';
    $userSubject = $contact['user_subject'] ?? '';
    $message = $contact['message'] ?? '';
@endphp

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>New Website Message — {{ $template->site_title }}</title>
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
                                                        Website Contact
                                                    </p>
                                                    <h1
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #ffffff; font-size: 30px; font-weight: 400; line-height: 1.2; margin: 0 0 20px;">
                                                        A new message for the team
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
                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 36px 40px 4px;">

                                    {{-- SENDER --}}
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; background-color: #f1f6f2; border-left: 4px solid #fbbf24; border-radius: 8px; margin: 0 0 28px; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 18px 20px;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #008751; font-size: 11px; font-weight: 700; letter-spacing: 0.24em; margin: 0 0 6px; text-transform: uppercase;">
                                                        From Contact Us
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 20px; line-height: 1.3; margin: 0 0 12px;">
                                                        {{ $name }}
                                                    </p>
                                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                                        style="box-sizing: border-box; margin: 0; padding: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td width="72" valign="top"
                                                                    style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.16em; padding: 3px 0; text-transform: uppercase;">
                                                                    Email
                                                                </td>
                                                                <td
                                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; color: #0f172a; font-size: 14px; padding: 3px 0;">
                                                                    <a href="mailto:{{ $email }}" target="_blank" rel="noopener noreferrer"
                                                                        style="box-sizing: border-box; color: #008751; text-decoration: underline;">{{ $email }}</a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td valign="top"
                                                                    style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.16em; padding: 3px 0; text-transform: uppercase;">
                                                                    Subject
                                                                </td>
                                                                <td
                                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; color: #0f172a; font-size: 14px; padding: 3px 0;">
                                                                    {{ $userSubject }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- MESSAGE --}}
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; margin: 0 0 24px; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 0;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; margin: 0 0 10px; text-transform: uppercase;">
                                                        Message
                                                    </p>
                                                    <p
                                                        style="box-sizing: border-box; font-family: Georgia, 'Times New Roman', serif; color: #0f172a; font-size: 18px; line-height: 1.55; margin: 0;">
                                                        {!! nl2br(e($message)) !!}
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    {{-- REPLY HINT --}}
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation"
                                        style="box-sizing: border-box; border-top: 1px solid #e5ede7; margin: 0; padding: 0;">
                                        <tbody>
                                            <tr>
                                                <td
                                                    style="box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol'; padding: 18px 0 4px;">
                                                    <p
                                                        style="box-sizing: border-box; font-family: 'Courier New', Courier, monospace; color: #94a3b8; font-size: 12px; line-height: 1.6; margin: 0;">
                                                        Reply to <a href="mailto:{{ $email }}" target="_blank" rel="noopener noreferrer"
                                                            style="box-sizing: border-box; color: #008751; text-decoration: underline;">{{ $email }}</a>
                                                        to reach {{ $name }}.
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
