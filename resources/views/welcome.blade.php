
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Cuts | Premium Barbershop</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #101010;
            color: white;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --gold: #d4af37;
            --black: #101010;
        }

        /* NAVBAR */
        nav {
            min-height: 85px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #080808;
            border-bottom: 1px solid #292929;
        }

        .logo {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: bold;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav ul a {
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: .3s;
        }

        nav ul a:hover {
            color: var(--gold);
        }

        .nav-btn, .gold-btn {
            display: inline-block;
            background: var(--gold);
            color: black;
            padding: 12px 22px;
            text-decoration: none;
            font-weight: 600;
            border-radius: 3px;
            transition: .3s;
        }

        .nav-btn:hover, .gold-btn:hover {
            background: white;
        }

        /* HERO */
        .hero {
            min-height: 620px;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            background:
                linear-gradient(90deg, #080808 15%, rgba(8,8,8,.85) 50%, rgba(8,8,8,.2)),
                url('https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1800&q=85');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-content small {
            color: var(--gold);
            letter-spacing: 4px;
            font-size: 13px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 75px);
            line-height: 1.15;
            margin: 20px 0;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero p {
            color: #ccc;
            line-height: 1.8;
            margin-bottom: 35px;
            max-width: 500px;
        }

        /* GENERAL SECTIONS */
        section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading small {
            color: var(--gold);
            letter-spacing: 3px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-top: 10px;
        }

        /* SERVICES */
        .services {
            background: #151515;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .service-card {
            background: #202020;
            padding: 35px 25px;
            border: 1px solid #333;
            text-align: center;
            transition: .3s;
        }

        .service-card:hover {
            border-color: var(--gold);
            transform: translateY(-7px);
        }

        .service-icon {
            font-size: 40px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            color: var(--gold);
            margin-bottom: 12px;
        }

        .service-card p {
            color: #aaa;
            font-size: 14px;
            line-height: 1.7;
        }

        .price {
            display: block;
            color: white;
            font-size: 21px;
            margin-top: 20px;
            font-weight: bold;
        }

        /* ABOUT */
        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .about h2 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: 40px;
            margin-bottom: 20px;
        }

        .about p {
            color: #bbb;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        /* BOOKING */
        .booking {
            text-align: center;
            background: linear-gradient(135deg, #1b1609, #111);
            border-top: 1px solid #3b321a;
            border-bottom: 1px solid #3b321a;
        }

        .booking h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-bottom: 15px;
        }

        .booking > p {
            color: #bbb;
            margin-bottom: 30px;
        }

        /* BOOKING FORM */
        .booking-form {
            max-width: 650px;
            margin: 35px auto 0;
            text-align: left;
            background: #202020;
            padding: 30px;
            border: 1px solid var(--gold);
            border-radius: 8px;
        }

        .booking-form label {
            display: block;
            margin: 15px 0 8px;
            color: var(--gold);
        }

        .booking-form input,
        .booking-form select,
        .booking-form textarea {
            width: 100%;
            padding: 13px;
            background: #101010;
            color: white;
            border: 1px solid #444;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }

        .booking-form input:focus,
        .booking-form select:focus,
        .booking-form textarea:focus {
            outline: 1px solid var(--gold);
        }

        .booking-form button {
            margin-top: 22px;
            width: 100%;
            padding: 14px;
            background: var(--gold);
            color: black;
            border: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        .booking-form button:hover {
            background: white;
        }

        .form-message {
            max-width: 650px;
            margin: 25px auto;
            padding: 15px;
            color: #d4af37;
            background: #202020;
            border: 1px solid #d4af37;
            border-radius: 5px;
            text-align: center;
        }

        .form-error {
            color: #ff7777;
            font-size: 13px;
            margin-top: 5px;
        }

        /* BOOKING STATUS CHECK */
        .status-check {
            width: 100%;
            max-width: 650px;
            margin: 35px auto 0;
            padding: 30px;
            background: #202020;
            border: 1px solid var(--gold);
            border-radius: 8px;
            text-align: left;
        }

        .status-check h3 {
            color: var(--gold);
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .status-check p {
            color: #bbb;
            text-align: center;
            margin-bottom: 20px;
        }

        .status-check form {
            display: block;
            width: 100%;
            margin: 0;
        }

        .status-check label {
            display: block;
            color: var(--gold);
            margin: 0 0 8px;
        }

        .status-check input {
            display: block;
            width: 100%;
            padding: 13px;
            background: #101010;
            color: white;
            border: 1px solid #444;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }

        .status-check input:focus {
            outline: 1px solid var(--gold);
        }

        .status-check button {
            display: block;
            width: 100%;
            margin-top: 18px;
            padding: 14px;
            background: var(--gold);
            color: #101010;
            border: none;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .status-check button:hover {
            background: white;
        }

        /* BOOKING STATUS POPUP */
        .status-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 0, .82);
        }

        .status-modal-content {
            width: 100%;
            max-width: 430px;
            padding: 30px 25px;
            text-align: center;
            background: #202020;
            border: 2px solid var(--gold);
            border-radius: 10px;
        }

        .status-modal-content h3 {
            margin-bottom: 12px;
            color: var(--gold);
            font-size: 25px;
        }

        .status-modal-content p {
            color: white;
            line-height: 1.7;
        }

        .status-modal.approved .status-modal-content {
            border-color: #28a745;
        }

        .status-modal.approved h3 {
            color: #5be083;
        }

        .status-modal.rejected .status-modal-content {
            border-color: #dc3545;
        }

        .status-modal.rejected h3 {
            color: #ff7777;
        }

        .status-close {
            margin-top: 22px;
            padding: 11px 28px;
            border: none;
            border-radius: 4px;
            background: var(--gold);
            color: #101010;
            font-weight: bold;
            cursor: pointer;
        }

        @media(max-width: 768px) {
            .status-check {
                padding: 20px;
            }
        }

        /* FOOTER */
        footer {
            background: #080808;
            text-align: center;
            padding: 35px 15px;
            color: #888;
        }

        footer h3 {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            margin-bottom: 12px;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            nav {
                padding: 20px 5%;
                flex-wrap: wrap;
                gap: 20px;
            }

            nav ul {
                width: 100%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-btn {
                display: none;
            }

            .hero {
                min-height: 520px;
                padding: 60px 6%;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .about {
                grid-template-columns: 1fr;
            }

            .about img {
                height: 300px;
            }

            section {
                padding: 65px 6%;
            }

            .booking-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">ROYAL CUTS.</div>

        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

        <a href="#contact" class="nav-btn">BOOK NOW</a>
    </nav>

    <!-- HERO -->
    <div class="hero" id="home">
        <div class="hero-content">
            <small>WELCOME TO ROYAL CUTS</small>

            <h1>LOOK SHARP.<br><span>FEEL ROYAL.</span></h1>

            <p>
                Experience premium grooming, professional haircuts
                and beard styling. Your style deserves the best.
            </p>

            <a href="#contact" class="gold-btn">BOOK AN APPOINTMENT</a>
        </div>
    </div>

    <!-- SERVICES -->
    <section class="services" id="services">

        <div class="section-heading">
            <small>WHAT WE OFFER</small>
            <h2>Our Services</h2>
        </div>

        <div class="service-grid">

            <div class="service-card">
                <div class="service-icon">✂️</div>
                <h3>Haircut</h3>
                <p>Professional haircut with modern styling.</p>
                <span class="price">Rs. 500</span>
            </div>

            <div class="service-card">
                <div class="service-icon">🧔</div>
                <h3>Beard Styling</h3>
                <p>Perfect beard trimming and professional shaping.</p>
                <span class="price">Rs. 300</span>
            </div>

            <div class="service-card">
                <div class="service-icon">💈</div>
                <h3>Hair & Beard</h3>
                <p>Complete grooming experience for your style.</p>
                <span class="price">Rs. 700</span>
            </div>

        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">

        <div>
            <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1000&q=85" alt="Professional barber">
        </div>

        <div>
            <h2>More Than Just A Haircut</h2>

            <p>
                At Royal Cuts, we believe grooming is an art.
                Our professional barbers provide quality service,
                modern styles and a comfortable experience.
            </p>

            <a href="#contact" class="gold-btn">VISIT US</a>
        </div>

    </section>

    <!-- BOOKING -->
    <section class="booking" id="contact">

        <h2>Book Your Appointment</h2>

        <p>Fill in your details to reserve your appointment.</p>

        @if(session('success'))
            <div class="form-message">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="form-message">
                <p class="form-error">Please correct the following errors:</p>
                @foreach($errors->all() as $error)
                    <p class="form-error">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="booking-form" action="{{ route('booking.store') }}" method="POST">

            @csrf

            <label>Your Name</label>
            <input
                type="text"
                name="customer_name"
                value="{{ old('customer_name') }}"
                placeholder="Enter your name"
                required
            >

            <label>Phone Number</label>
            <input
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Enter your phone number"
                required
            >

            <label>Select Service</label>
            <select name="service" required>
                <option value="">Choose a service</option>
                <option value="Haircut" {{ old('service') == 'Haircut' ? 'selected' : '' }}>Haircut - Rs. 500</option>
                <option value="Beard Styling" {{ old('service') == 'Beard Styling' ? 'selected' : '' }}>Beard Styling - Rs. 300</option>
                <option value="Hair & Beard" {{ old('service') == 'Hair & Beard' ? 'selected' : '' }}>Hair & Beard - Rs. 700</option>
            </select>

            <label>Booking Date</label>
            <input
                type="date"
                name="booking_date"
                min="{{ date('Y-m-d') }}"
                value="{{ old('booking_date') }}"
                required
            >

            <label>Booking Time</label>
            <input
                type="time"
                name="booking_time"
                value="{{ old('booking_time') }}"
                required
            >

<label>Payment Method</label>
<select name="payment_method" required>
    <option value="">Choose Payment Method</option>
    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
    <option value="Card" {{ old('payment_method') == 'Card' ? 'selected' : '' }}>Debit / Credit Card</option>
    <option value="JazzCash" {{ old('payment_method') == 'JazzCash' ? 'selected' : '' }}>JazzCash</option>
    <option value="EasyPaisa" {{ old('payment_method') == 'EasyPaisa' ? 'selected' : '' }}>EasyPaisa</option>
</select>

<label>Select Royal Cuts Branch</label>
<select name="branch_name" required>
    <option value="">Choose Your Branch</option>

    <option value="Landhi Branch" {{ old('branch_name') == 'Landhi Branch' ? 'selected' : '' }}>Landhi</option>
    <option value="Korangi Branch" {{ old('branch_name') == 'Korangi Branch' ? 'selected' : '' }}>Korangi</option>
    <option value="Shah Faisal Colony Branch" {{ old('branch_name') == 'Shah Faisal Colony Branch' ? 'selected' : '' }}>Shah Faisal Colony</option>
    <option value="Malir Branch" {{ old('branch_name') == 'Malir Branch' ? 'selected' : '' }}>Malir</option>
    <option value="Model Colony Branch" {{ old('branch_name') == 'Model Colony Branch' ? 'selected' : '' }}>Model Colony</option>
    <option value="Gulshan-e-Iqbal Branch" {{ old('branch_name') == 'Gulshan-e-Iqbal Branch' ? 'selected' : '' }}>Gulshan-e-Iqbal</option>
    <option value="Gulistan-e-Jauhar Branch" {{ old('branch_name') == 'Gulistan-e-Jauhar Branch' ? 'selected' : '' }}>Gulistan-e-Jauhar</option>
    <option value="PECHS Branch" {{ old('branch_name') == 'PECHS Branch' ? 'selected' : '' }}>PECHS</option>
    <option value="Bahadurabad Branch" {{ old('branch_name') == 'Bahadurabad Branch' ? 'selected' : '' }}>Bahadurabad</option>
    <option value="Tariq Road Branch" {{ old('branch_name') == 'Tariq Road Branch' ? 'selected' : '' }}>Tariq Road</option>
    <option value="Saddar Branch" {{ old('branch_name') == 'Saddar Branch' ? 'selected' : '' }}>Saddar</option>
    <option value="Clifton Branch" {{ old('branch_name') == 'Clifton Branch' ? 'selected' : '' }}>Clifton</option>
    <option value="DHA Phase 2 Branch" {{ old('branch_name') == 'DHA Phase 2 Branch' ? 'selected' : '' }}>DHA Phase 2</option>
    <option value="North Nazimabad Branch" {{ old('branch_name') == 'North Nazimabad Branch' ? 'selected' : '' }}>North Nazimabad</option>
    <option value="Federal B Area Branch" {{ old('branch_name') == 'Federal B Area Branch' ? 'selected' : '' }}>Federal B Area</option>
</select>

            <label>Message (Optional)</label>
            <textarea
                name="message"
                rows="4"
                placeholder="Any special request?"
            >{{ old('message') }}</textarea>

            <button type="submit">CONFIRM BOOKING</button>

        </form>

        <!-- CHECK BOOKING STATUS -->
        <div class="status-check">
            <h3>Check Your Booking Status</h3>
            <p>Enter the phone number you used when making your booking.</p>

            <form action="{{ route('booking.checkStatus') }}" method="POST">
                @csrf
                <label for="status_phone">Phone Number</label>
                <input
                    type="tel"
                    id="status_phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Enter your booking phone number"
                    required
                >
                <button type="submit">CHECK BOOKING STATUS</button>
            </form>
        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        <h3>ROYAL CUTS.</h3>
        <p>Premium Grooming | Professional Style</p>
        <p>© 2026 Royal Cuts. All Rights Reserved.</p>
    </footer>

@if(session('booking_status') || session('status_error'))
    @php
        $popupType = strtolower(session('booking_status_type', 'error'));
        if (!in_array($popupType, ['approved', 'rejected', 'pending'])) {
            $popupType = 'error';
        }
    @endphp

    <div class="status-modal {{ $popupType }}" id="bookingStatusModal">
        <div class="status-modal-content">
            @if(session('booking_status_type') === 'Approved')
                <h3>Booking Approved!</h3>
            @elseif(session('booking_status_type') === 'Rejected')
                <h3>Booking Rejected</h3>
            @elseif(session('booking_status_type') === 'Pending')
                <h3>Booking Pending</h3>
            @else
                <h3>Booking Not Found</h3>
            @endif

            <p>{{ session('booking_status') ?? session('status_error') }}</p>

            <button type="button" class="status-close" onclick="closeBookingStatusPopup()">
                OK
            </button>
        </div>
    </div>
@endif

<script>
    function closeBookingStatusPopup() {
        const popup = document.getElementById('bookingStatusModal');
        if (popup) {
            popup.remove();
        }
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let previousStatuses = {};

    function checkLiveBookingStatus() {

        fetch("{{ route('booking.liveStatus') }}")
            .then(response => response.json())
            .then(data => {

                if (!data.found) return;

                const bookingId = data.booking_id;
                const currentStatus = data.status;

                // First time: remember current status
                if (previousStatuses[bookingId] === undefined) {
                    previousStatuses[bookingId] = currentStatus;
                    return;
                }

                // Show popup only when status changes
                if (previousStatuses[bookingId] !== currentStatus) {

                    previousStatuses[bookingId] = currentStatus;

                    if (currentStatus === 'Approved') {
                        showLiveNotification(
                            'Booking Approved!',
                            'Your Royal Cuts booking has been approved.',
                            'approved'
                        );
                    }

                    else if (currentStatus === 'Rejected') {
                        showLiveNotification(
                            'Booking Rejected',
                            'Sorry, your Royal Cuts booking has been rejected.',
                            'rejected'
                        );
                    }
                }

            })
            .catch(error => console.log('Notification error:', error));
    }

    function showLiveNotification(title, message, type) {

        const oldPopup = document.getElementById('liveBookingPopup');

        if (oldPopup) oldPopup.remove();

        const popup = document.createElement('div');

        popup.id = 'liveBookingPopup';

        popup.style.cssText = `
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0,0,0,0.85);
        `;

        const headingColor = type === 'approved' ? '#5be083' : '#ff7777';
        const borderColor = type === 'approved' ? '#28a745' : '#dc3545';

        popup.innerHTML = `
            <div style="
                width: 100%;
                max-width: 430px;
                padding: 30px 25px;
                text-align: center;
                background: #202020;
                border: 2px solid ${borderColor};
                border-radius: 10px;
                color: white;
            ">
                <h3 style="color:${headingColor}; margin-bottom:15px;">
                    ${title}
                </h3>

                <p>${message}</p>

                <button id="closeLiveBookingPopup" style="
                    margin-top:22px;
                    padding:11px 28px;
                    background:#d4af37;
                    border:none;
                    cursor:pointer;
                    font-weight:bold;
                ">OK</button>
            </div>
        `;

        document.body.appendChild(popup);

        document.getElementById('closeLiveBookingPopup')
            .addEventListener('click', function () {
                popup.remove();
            });
    }

    // Check every 5 seconds
    checkLiveBookingStatus();
    setInterval(checkLiveBookingStatus, 5000);

});
</script>
</body>
</html>

