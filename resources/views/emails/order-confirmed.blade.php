<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed #{{ $order->order_number }}</title>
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
                                &#10004; Order Confirmed
                            </div>

                            <h1 style="margin: 0 0 12px; font-size: 22px; color: #062112; line-height: 1.3;">
                                Assalam-o-Alaikum {{ $order->customer_name }},
                            </h1>

                            <p style="margin: 0 0 22px; font-size: 15px; line-height: 1.65; color: #4b5563;">
                                Aap ka order <strong>#{{ $order->order_number }}</strong> kamyabi se receive aur confirm ho chuka hai. Hamari team aap ka 100% khalis herbal parcel tayar kar rahi hai aur jald dispatch kar diya jayega.
                            </p>

                            <!-- Order Details Table -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #fbf9f4; border: 1px solid #e6dfd3; border-radius: 12px; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280; width: 42%;">Order Number</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; font-weight: 700; color: #062112;">#{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Delivery Address</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; color: #1f2937;">{{ $order->shipping_address }}, {{ $order->city }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Phone Number</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; color: #1f2937;">{{ $order->customer_phone }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 13px; color: #6b7280;">Payment Method</td>
                                    <td style="padding: 12px 16px; border-bottom: 1px solid #ece6da; font-size: 14px; font-weight: 600; color: #065f46;">Cash on Delivery (COD)</td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 16px; font-size: 13px; color: #6b7280;">Estimated Delivery</td>
                                    <td style="padding: 12px 16px; font-size: 14px; color: #1f2937;">2 se 4 working days &mdash; Free Doorstep Delivery &amp; Open Parcel Allowed</td>
                                </tr>
                            </table>

                            <!-- Items Breakdown -->
                            <h2 style="margin: 0 0 12px; font-size: 15px; color: #062112; text-transform: uppercase; letter-spacing: 0.05em;">Order Items</h2>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border: 1px solid #e6dfd3; border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
                                <tr style="background-color: #f6f3ec;">
                                    <th align="left" style="padding: 10px 14px; font-size: 12px; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e6dfd3;">Product</th>
                                    <th align="center" style="padding: 10px 14px; font-size: 12px; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e6dfd3;">Qty</th>
                                    <th align="right" style="padding: 10px 14px; font-size: 12px; color: #6b7280; text-transform: uppercase; border-bottom: 1px solid #e6dfd3;">Total</th>
                                </tr>
                                @foreach(($order->items ?? []) as $item)
                                <tr>
                                    <td style="padding: 12px 14px; font-size: 14px; color: #1f2937; border-bottom: 1px solid #f1ece2;">{{ $item['title'] ?? "Amber's Roots Herbal Hair Oil" }}</td>
                                    <td align="center" style="padding: 12px 14px; font-size: 14px; color: #4b5563; border-bottom: 1px solid #f1ece2;">{{ $item['qty'] ?? 1 }}</td>
                                    <td align="right" style="padding: 12px 14px; font-size: 14px; font-weight: 600; color: #1f2937; border-bottom: 1px solid #f1ece2;">Rs. {{ number_format((float) ($item['total'] ?? 0)) }}</td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td colspan="2" align="right" style="padding: 12px 14px; font-size: 13px; color: #6b7280; border-bottom: 1px solid #f1ece2;">Shipping Delivery</td>
                                    <td align="right" style="padding: 12px 14px; font-size: 13px; font-weight: 700; color: #059669; border-bottom: 1px solid #f1ece2;">FREE</td>
                                </tr>
                                <tr style="background-color: #fbf9f4;">
                                    <td colspan="2" align="right" style="padding: 14px; font-size: 15px; font-weight: 700; color: #062112;">Total Payable (COD)</td>
                                    <td align="right" style="padding: 14px; font-size: 18px; font-weight: 800; color: #8c5e03;">Rs. {{ number_format((float) $order->total) }}</td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                Jab aap ka order deliver ho jayega to hum aap ko dobara confirmation email bhejein ge. Parcel milne par rider ke samne khol kar bottle check kar sakte hain.
                            </p>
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
