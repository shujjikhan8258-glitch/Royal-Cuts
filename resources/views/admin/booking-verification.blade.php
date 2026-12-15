
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Cuts | Booking Verification</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101010;
            color: white;
            font-family: 'Poppins', sans-serif;
            padding: 35px 15px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: #181818;
            border: 1px solid #d4af37;
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            background: #080808;
            text-align: center;
            padding: 30px 15px;
            border-bottom: 1px solid #d4af37;
        }

        .brand {
            color: #d4af37;
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            letter-spacing: 3px;
        }

        .header p {
            color: #aaa;
            font-size: 12px;
            margin-top: 8px;
            letter-spacing: 2px;
        }

        .content {
            padding: 30px;
        }

        h2 {
            color: #d4af37;
            text-align: center;
            font-family: 'Playfair Display', serif;
            margin-bottom: 20px;
        }

        .verified {
            text-align: center;
            padding: 12px;
            background: #153b26;
            color: #70e49b;
            border: 1px solid #70e49b;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .item {
            padding: 14px;
            background: #222;
            border: 1px solid #333;
            border-radius: 7px;
            overflow-wrap: anywhere;
        }

        .label {
            color: #aaa;
            font-size: 11px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 6px;
        }

        .value {
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        .gold {
            color: #d4af37;
        }

        .status-pending {
            color: #f5c542;
        }

        .status-rejected {
            color: #ff7777;
        }

        .footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #333;
            color: #aaa;
            font-size: 12px;
        }

        .back-btn {
            display: block;
            width: fit-content;
            margin: 25px auto 0;
            background: #d4af37;
            color: #080808;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
        }

        @media(max-width: 550px) {
            .details {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px;
            }

            .brand {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="brand">ROYAL CUTS.</div>
        <p>ADMIN BOOKING VERIFICATION</p>
    </div>

    <div class="content">

        <h2>Booking Verification</h2>

        @if($booking->status == 'Approved')
            <div class="verified">
                ✓ VERIFIED - BOOKING APPROVED
            </div>
        @elseif($booking->status == 'Pending')
            <div class="verified status-pending">
                ! BOOKING IS STILL PENDING
            </div>
        @else
            <div class="verified status-rejected">
                ✕ BOOKING REJECTED
            </div>
        @endif

        <div class="details">

            <div class="item">
                <span class="label">Serial Number</span>
                <div class="value gold">
                    RC-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            <div class="item">
                <span class="label">Customer Name</span>
                <div class="value">{{ $booking->customer_name }}</div>
            </div>

            <div class="item">
                <span class="label">Phone Number</span>
                <div class="value">{{ $booking->phone }}</div>
            </div>

            <div class="item">
                <span class="label">Service</span>
                <div class="value">{{ $booking->service }}</div>
            </div>

            <div class="item">
                <span class="label">Barber Name</span>
                <div class="value">{{ $booking->barber_name ?: 'Not Assigned' }}</div>
            </div>

            <div class="item">
                <span class="label">Seat Number</span>
                <div class="value">{{ $booking->seat_number ?: 'Not Assigned' }}</div>
            </div>

            <div class="item">
                <span class="label">Branch</span>
                <div class="value">{{ $booking->branch_name }}</div>
            </div>

            <div class="item">
                <span class="label">Booking Date</span>
                <div class="value">{{ $booking->booking_date }}</div>
            </div>

            <div class="item">
                <span class="label">Booking Time</span>
                <div class="value">{{ $booking->booking_time }}</div>
            </div>

            <div class="item">
                <span class="label">Payment Method</span>
                <div class="value">{{ $booking->payment_method }}</div>
            </div>

            <div class="item">
                <span class="label">Booking Status</span>
                <div class="value gold">{{ $booking->status }}</div>
            </div>

        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            BACK TO DASHBOARD
        </a>

    </div>

    <div class="footer">
        Royal Cuts - Premium Barbershop
    </div>

</div>

</body>
</html>
