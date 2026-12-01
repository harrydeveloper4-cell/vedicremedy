<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Vedic Remedy Notification' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333333; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f3f4f6; padding: 30px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 620px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); border: 1px solid #e5e7eb;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1E0800 0%, #471E00 100%); padding: 30px 30px; text-align: center; border-bottom: 4px solid #bb831f;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 1px;">
                                <span style="color: #d4a853;">VEDIC</span> REMEDY
                            </h1>
                            <p style="color: #e5e7eb; margin: 6px 0 0 0; font-size: 13px; letter-spacing: 0.5px;">ADMIN NOTIFICATION SYSTEM</p>
                        </td>
                    </tr>

                    <!-- Notification Banner -->
                    <tr>
                        <td style="padding: 24px 30px 10px 30px;">
                            @if(!empty($badgeText))
                                <div style="display: inline-block; background-color: {{ $badgeBg ?? '#bb831f' }}; color: #ffffff; padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 12px;">
                                    {{ $badgeText }}
                                </div>
                            @endif
                            <h2 style="color: #111827; margin: 0 0 8px 0; font-size: 20px; font-weight: 700;">
                                {{ $heading ?? 'Notification Alert' }}
                            </h2>
                            <p style="color: #4b5563; font-size: 14px; line-height: 1.5; margin: 0;">
                                {{ $subheading ?? 'The following details have been received on Vedic Remedy.' }}
                            </p>
                        </td>
                    </tr>

                    <!-- Details Table -->
                    <tr>
                        <td style="padding: 15px 30px 25px 30px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #fafaf9; border-radius: 8px; border: 1px solid #e7e5e4; overflow: hidden;">
                                @if(!empty($details) && is_array($details))
                                    @foreach($details as $label => $value)
                                        @if(!empty($value) || $value === 0 || $value === '0')
                                            <tr>
                                                <td style="padding: 12px 18px; border-bottom: 1px solid #e7e5e4; font-size: 13px; font-weight: 600; color: #57534e; width: 38%; vertical-align: top;">
                                                    {{ $label }}
                                                </td>
                                                <td style="padding: 12px 18px; border-bottom: 1px solid #e7e5e4; font-size: 14px; color: #1c1917; font-weight: 500; vertical-align: top;">
                                                    {!! nl2br(e($value)) !!}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                            </table>

                            <!-- Items / Services breakdown if present -->
                            @if(!empty($items) && is_array($items))
                                <div style="margin-top: 20px;">
                                    <h3 style="font-size: 14px; font-weight: 700; color: #44403c; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Booked Services / Items
                                    </h3>
                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
                                        <thead>
                                            <tr style="background-color: #f3f4f6; text-align: left;">
                                                <th style="padding: 10px 14px; font-size: 12px; color: #374151; font-weight: 600; border-bottom: 1px solid #e5e7eb;">#</th>
                                                <th style="padding: 10px 14px; font-size: 12px; color: #374151; font-weight: 600; border-bottom: 1px solid #e5e7eb;">Service</th>
                                                <th style="padding: 10px 14px; font-size: 12px; color: #374151; font-weight: 600; border-bottom: 1px solid #e5e7eb;">Schedule</th>
                                                <th style="padding: 10px 14px; font-size: 12px; color: #374151; font-weight: 600; border-bottom: 1px solid #e5e7eb; text-align: right;">Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $idx => $item)
                                                <tr>
                                                    <td style="padding: 10px 14px; font-size: 13px; color: #6b7280; border-bottom: 1px solid #f3f4f6;">{{ $idx + 1 }}</td>
                                                    <td style="padding: 10px 14px; font-size: 13px; color: #111827; font-weight: 600; border-bottom: 1px solid #f3f4f6;">
                                                        {{ $item['service_name'] ?? 'N/A' }}
                                                        @if(!empty($item['service_type']) && $item['service_type'] !== 'Not Selected')
                                                            <div style="font-size: 11px; color: #6b7280; font-weight: normal;">Type: {{ $item['service_type'] }}</div>
                                                        @endif
                                                    </td>
                                                    <td style="padding: 10px 14px; font-size: 12px; color: #4b5563; border-bottom: 1px solid #f3f4f6;">
                                                        {{ $item['day'] ?? '' }} {{ $item['time_slot'] ?? '' }}
                                                    </td>
                                                    <td style="padding: 10px 14px; font-size: 13px; color: #111827; font-weight: 700; text-align: right; border-bottom: 1px solid #f3f4f6;">
                                                        ${{ number_format($item['price'] ?? 0, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <!-- Action Button -->
                            @if(!empty($actionUrl))
                                <div style="text-align: center; margin-top: 28px;">
                                    <a href="{{ $actionUrl }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #bb831f 0%, #d4a853 100%); color: #ffffff; text-decoration: none; padding: 13px 32px; border-radius: 6px; font-size: 14px; font-weight: 700; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(187, 131, 31, 0.35);">
                                        {{ $actionText ?? 'View in Admin Dashboard' }} &rarr;
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0; font-size: 12px; color: #6b7280; line-height: 1.5;">
                                This is an automated notification from <strong>Vedic Remedy</strong> sent directly to <a href="mailto:{{ config('mail.admin_address', 'vedicremedy4u@gmail.com') }}" style="color: #bb831f; text-decoration: none;">{{ config('mail.admin_address', 'vedicremedy4u@gmail.com') }}</a>.
                            </p>
                            <p style="margin: 6px 0 0 0; font-size: 11px; color: #9ca3af;">
                                Received on: {{ now()->timezone('UTC')->format('Y-m-d H:i:s T') }}
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
