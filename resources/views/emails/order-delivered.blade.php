<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Delivered #{{ $order->order_number }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f6f3ec; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f6f3ec; padding: 28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e6dfd3;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #062112; padding: 28px 32px; text-align: center; border-bottom: 3px solid #c9931b;">
                            <div style="font-size: 24px; font-weight: 800; letter-spacing: 0.04em; color: #fae092;">{{ $storeName }}</div>
                            <div style="font-size: 12px; color: #d1fae5; margin-top: 6px; letter-spacing: 0.06em;">Jahan Se Sehat Mand Baalon Ka Aaghaz Hota Hai</div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 32px;">
                            <div style="display: inline-block; background-color: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 999px; padding: 6px 14px; font-size: 12px; font-weight: 700; margin-bottom: 16px;">
                                &#10004; Successfully Delivered
                            </div>

                            <h1 style="margin: 0 0 12px; font-size: 22px; color: #062112; line-height: 1.3;">
                                Assalam-o-Alaikum {{ $order->customer_name }},
                            </h1>

                            <p style="margin: 0 0 22px; font-size: 15px; line-height: 1.65; color: #4b5563;">
                                Mubarak ho! Aap ka order <strong>#{{ $order->order_number }}</strong> kamyabi se deliver ho chuka hai. {{ $storeName }} par bharosa karne ka bohot shukriya.
                            </p>

                            <!-- Delivery Summary -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #fbf9f4; border: 1px solid #e6dfd3; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280; width: 42%;">Order Number</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; font-weight: 700; color: #062112;">#{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Delivered Address</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; color: #1f2937;">{{ $order->shipping_address }}, {{ $order->city }}</td>
                                </tr>
                                @if(!empty($order->courier_service))
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Courier Service</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; color: #1f2937;">{{ $order->courier_service }}</td>
                                </tr>
                                @endif
                                @if(!empty($order->tracking_number))
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Tracking Number</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; color: #1f2937;">{{ $order->tracking_number }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 13px; color: #6b7280;">Total Paid (COD)</td>
                                    <td style="padding: 12px 16px; font-size: 16px; font-weight: 800; color: #8c5e03;">Rs. {{ number_format((float) $order->total) }}</td>
                                </tr>
                            </table>

                            <!-- Usage Tip Box -->
                            <div style="background-color: #ecfdf5; border-left: 4px solid #0f4423; border-radius: 8px; padding: 16px 18px; margin-bottom: 26px;">
                                <div style="font-size: 13px; font-weight: 700; color: #062112; margin-bottom: 6px;">Behtareen Nataij Ke Liye Istemaal Ka Tareeqa</div>
                                <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #065f46;">
                                    5-10 ml oil hatheliyon mein garam karke 5-10 minute jaron mein massage karein, 2-3 ghante ya poori raat laga rehne dein, aur mild shampoo se dho lein &mdash; hafte mein 3 baar istemaal karein.
                                </p>
                            </div>

                            <!-- Review CTA -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center" style="padding-bottom: 10px;">
                                        <p style="margin: 0 0 14px; font-size: 14px; color: #4b5563;">
                                            Agar aap ko hamara product pasand aaye to apna qeemti review zaroor share karein!
                                        </p>
                                        <a href="{{ url('/') }}" style="display: inline-block; background-color: #c9931b; color: #062112; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 999px;">
                                            Apna Review Share Karein
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #062112; padding: 20px 32px; text-align: center; color: #d1d5db; font-size: 12px; line-height: 1.6;">
                            @if(!empty($storePhone) || !empty($storeEmail))
                            <div style="margin-bottom: 8px; color: #fae092;">
                                @if(!empty($storePhone))
                                    <span>Helpline: {{ $storePhone }}</span>
                                @endif
                                @if(!empty($storePhone) && !empty($storeEmail))
                                    <span> &nbsp;&bull;&nbsp; </span>
                                @endif
                                @if(!empty($storeEmail))
                                    <span>Email: {{ $storeEmail }}</span>
                                @endif
                            </div>
                            @endif
                            <div>&copy; {{ date('Y') }} {{ $storeName }}. 15 Oils &amp; 20+ Jari Botiyan &mdash; Aap Ke Baal Behtareen Ke Haqdaar Hain.</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
