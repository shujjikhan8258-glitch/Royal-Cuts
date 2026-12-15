
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Cuts | Booking Slip</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101010;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            padding: 40px 15px;
        }

        .slip-container {
            max-width: 750px;
            margin: auto;
            background: #181818;
            border: 1px solid #d4af37;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.5);
        }

        .slip-header {
            text-align: center;
            padding: 35px 20px;
            border-bottom: 1px solid #d4af37;
            background: #080808;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            color: #d4af37;
            font-size: 35px;
            letter-spacing: 3px;
        }

        .tagline {
            color: #aaa;
            font-size: 12px;
            letter-spacing: 3px;
            margin-top: 8px;
        }

        .approved {
            display: inline-block;
            margin-top: 18px;
            padding: 7px 20px;
            background: #163c27;
            color: #70e49b;
            border: 1px solid #70e49b;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .slip-body {
            padding: 30px;
        }

        .slip-title {
            color: #d4af37;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            text-align: center;
            margin-bottom: 25px;
        }

        .serial {
            text-align: center;
            color: #aaa;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .serial strong {
            color: #d4af37;
        }

        /* QR CODE */
        .qr-section {
            text-align: center;
            margin: 0 auto 25px;
            padding: 18px;
            background: #fff;
            border-radius: 8px;
            width: fit-content;
        }

        .qr-section p {
            color: #222;
            font-size: 12px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        #qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 160px;
            min-height: 160px;
        }

        #qrcode img,
        #qrcode canvas {
            display: block;
            margin: auto;
        }

        .qr-error {
            color: #b00020;
            font-size: 12px;
            padding: 10px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-box {
            background: #222;
            border: 1px solid #333;
            border-radius: 7px;
            padding: 14px;
            min-width: 0;
        }

        .detail-label {
            display: block;
            color: #aaa;
            font-size: 11px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-value {
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .detail-value.gold {
            color: #d4af37;
        }

        .slip-footer {
            border-top: 1px solid #333;
            padding: 22px;
            text-align: center;
            color: #aaa;
            font-size: 12px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .print-btn, .home-btn {
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .print-btn {
            background: #d4af37;
            color: #080808;
        }

        .home-btn {
            background: #333;
            color: #fff;
        }

        @media(max-width: 550px) {
            .details-grid {
                grid-template-columns: 1fr;
            }

            .slip-body {
                padding: 20px;
            }

            .brand {
                font-size: 27px;
            }
        }

        @media print {
            body {
                background: #fff;
                color: #000;
                padding: 0;
            }

            .slip-container {
                max-width: 100%;
                box-shadow: none;
                border: 2px solid #b18b20;
                background: #fff;
            }

            .slip-header {
                background: #fff;
                border-bottom: 2px solid #b18b20;
            }

            .brand, .slip-title, .detail-value.gold {
                color: #9b7615;
            }

            .tagline, .serial, .detail-label, .slip-footer {
                color: #555;
            }

            .detail-box {
                background: #fff;
                border: 1px solid #ccc;
            }

            .detail-value {
                color: #111;
            }

            .approved {
                background: #fff;
                color: #176b37;
                border-color: #176b37;
            }

            .buttons {
                display: none;
            }

            .qr-section {
                border: 1px solid #ccc;
            }
        }
    </style>
</head>

<body>

<div class="slip-container">

    <div class="slip-header">
        <div class="brand">ROYAL CUTS.</div>
        <div class="tagline">PREMIUM BARBERSHOP</div>
        <div class="approved">✓ BOOKING APPROVED</div>
    </div>

    <div class="slip-body">

        <h2 class="slip-title">BOOKING CONFIRMATION</h2>

        <div class="serial">
            Serial Number:
            <strong>RC-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</strong>
        </div>

        <!-- QR CODE -->
        <div class="qr-section">
            <p>SCAN TO VERIFY BOOKING</p>
            <div id="qrcode"></div>
            <div id="qr-error" class="qr-error"></div>
        </div>

        <!-- BOOKING DETAILS -->
        <div class="details-grid">

            <div class="detail-box">
                <span class="detail-label">Customer Name</span>
                <div class="detail-value">{{ $booking->customer_name }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Phone Number</span>
                <div class="detail-value">{{ $booking->phone }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Service</span>
                <div class="detail-value gold">{{ $booking->service }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Barber Name</span>
                <div class="detail-value">{{ $booking->barber_name }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Seat Number</span>
                <div class="detail-value">{{ $booking->seat_number }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Branch Name</span>
                <div class="detail-value">{{ $booking->branch_name }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Booking Date</span>
                <div class="detail-value">{{ $booking->booking_date }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Booking Time</span>
                <div class="detail-value">{{ $booking->booking_time }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Payment Method</span>
                <div class="detail-value">{{ $booking->payment_method }}</div>
            </div>

            <div class="detail-box">
                <span class="detail-label">Booking Status</span>
                <div class="detail-value gold">{{ $booking->status }}</div>
            </div>

        </div>

        <div class="buttons">
            <button class="print-btn" onclick="window.print()">
                PRINT / SAVE AS PDF
            </button>

            <a href="{{ url('/') }}" class="home-btn">
                BACK TO HOME
            </a>
        </div>

    </div>

    <div class="slip-footer">
        Thank you for choosing Royal Cuts.<br>
        We look forward to serving you!
    </div>

</div>

<!-- QR CODE LIBRARY -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<!-- QR CODE GENERATOR -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const qrBox = document.getElementById("qrcode");
    const errorBox = document.getElementById("qr-error");

    if (typeof QRCode === "undefined") {
        errorBox.textContent = "QR library load nahi hui. Internet connection check karein.";
        return;
    }

    const bookingUrl = "http://192.168.1.100:8000/admin/verify-booking/{{ $booking->id }}";

    new QRCode(qrBox, {
        text: bookingUrl,
        width: 160,
        height: 160,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

});
</script>

</body>
</html>
