
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Cuts | Admin Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #101010;
            color: white;
        }

        .navbar {
            background: #080808;
            padding: 22px 5%;
            border-bottom: 1px solid #d4af37;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            color: #d4af37;
        }

        .logout-btn {
            background: #d4af37;
            color: #101010;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            padding: 40px 5%;
        }

        .heading {
            color: #d4af37;
            margin-bottom: 30px;
        }

        .success {
            background: #202020;
            color: #d4af37;
            padding: 15px;
            margin-bottom: 25px;
            border: 1px solid #d4af37;
            border-radius: 5px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: #202020;
            padding: 25px;
            border: 1px solid #444;
            border-radius: 8px;
        }

        .card h3 {
            color: #aaa;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card p {
            color: #d4af37;
            font-size: 32px;
            font-weight: bold;
        }

        .chart-box {
            background: #202020;
            padding: 25px;
            border: 1px solid #444;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .chart-box h2,
        .table-box h2 {
            color: #d4af37;
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 320px;
            width: 100%;
        }

        .table-box {
            background: #202020;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
        }

        .bookings-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .bookings-heading h2 {
            margin-bottom: 0;
        }

        .export-btn {
            background: #d4af37;
            color: #101010;
            padding: 12px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .search-form {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-input,
        .filter-input {
            padding: 12px;
            background: #101010;
            color: white;
            border: 1px solid #d4af37;
            border-radius: 5px;
        }

        .search-input {
            width: 300px;
            max-width: 100%;
        }

        .filter-input {
            min-width: 160px;
        }

        .search-btn {
            padding: 12px 20px;
            background: #d4af37;
            color: #101010;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .reset-btn {
            padding: 12px 15px;
            background: #444;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #444;
        }

        th {
            color: #d4af37;
        }

        .status {
            color: #d4af37;
            font-weight: bold;
        }

        .action-form {
            display: inline-block;
            margin: 3px;
        }

        .btn {
            padding: 9px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin: 3px;
        }

        .approve {
            background: #d4af37;
            color: #101010;
        }

        .reject {
            background: #a83232;
            color: white;
        }

        .delete {
            background: #b22222;
            color: white;
        }

        .details-btn {
            background: #2875a7;
            color: white;
        }

        .assign-btn {
            background: #168653;
            color: white;
        }

        .btn:hover,
        .logout-btn:hover,
        .search-btn:hover,
        .export-btn:hover {
            opacity: 0.8;
        }

        /* Popup Design */

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .modal-content {
            background: #202020;
            border: 1px solid #d4af37;
            border-radius: 10px;
            padding: 25px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid #444;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            color: #d4af37;
            font-size: 22px;
        }

        .close-btn {
            background: #a83232;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .detail-item {
            background: #101010;
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 12px;
            border-left: 3px solid #d4af37;
        }

        .detail-item strong {
            color: #d4af37;
            display: block;
            margin-bottom: 7px;
        }

        .detail-item span {
            color: white;
            overflow-wrap: anywhere;
        }

        .modal-status {
            color: #d4af37 !important;
            font-weight: bold;
        }

        /* Assign Details Form */

        .assign-form-group {
            margin-bottom: 15px;
        }

        .assign-form-group label {
            display: block;
            color: #d4af37;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .assign-form-group input,
        .assign-form-group select {
            width: 100%;
            padding: 12px;
            background: #101010;
            color: white;
            border: 1px solid #d4af37;
            border-radius: 5px;
        }

        .save-details-btn {
            width: 100%;
            padding: 13px;
            background: #d4af37;
            color: #101010;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Pagination */

        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav div:last-child {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination a,
        .pagination span[aria-current="page"] span,
        .pagination span[aria-disabled="true"] span {
            display: inline-block;
            padding: 10px 15px;
            background: #101010;
            color: #d4af37;
            border: 1px solid #d4af37;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination span[aria-current="page"] span {
            background: #d4af37;
            color: #101010;
        }

        .pagination a:hover {
            background: #d4af37;
            color: #101010;
        }

        @media(max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 25px 4%;
            }

            .navbar {
                padding: 18px 4%;
            }

            .navbar h2 {
                font-size: 18px;
            }

            .search-input,
            .filter-input {
                width: 100%;
            }

            .search-form button,
            .search-form a {
                text-align: center;
            }

            .chart-container {
                height: 250px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h2>ROYAL CUTS. | ADMIN</h2>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">LOGOUT</button>
        </form>
    </div>

    <div class="container">

        <h1 class="heading">Admin Dashboard</h1>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="success">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Booking Cards -->
        <div class="cards">

            <div class="card">
                <h3>Total Bookings</h3>
                <p>{{ $totalBookings }}</p>
            </div>

            <div class="card">
                <h3>Pending Bookings</h3>
                <p>{{ $pendingBookings }}</p>
            </div>

            <div class="card">
                <h3>Approved Bookings</h3>
                <p>{{ $approvedBookings }}</p>
            </div>

            <div class="card">
                <h3>Rejected Bookings</h3>
                <p>{{ $rejectedBookings }}</p>
            </div>

        </div>

        <!-- Daily Booking Statistics -->
        <div class="chart-box">

            <h2>Daily Booking Statistics (Last 7 Days)</h2>

            <div class="chart-container">
                <canvas id="bookingChart"></canvas>
            </div>

        </div>

        <!-- All Bookings -->
        <div class="table-box">

            <div class="bookings-heading">
                <h2>All Bookings</h2>

                <a href="{{ route('admin.bookings.export') }}"
                   class="export-btn">
                    Download Excel
                </a>
            </div>

            <!-- Search and Filter -->
            <form action="{{ route('admin.dashboard') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    class="search-input"
                    placeholder="Search name, phone or service..."
                    value="{{ request('search') }}"
                >

                <input
                    type="date"
                    name="date"
                    class="filter-input"
                    value="{{ request('date') }}"
                >

                <select name="status" class="filter-input">
                    <option value="">All Status</option>

                    <option value="Pending"
                        {{ request('status') == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="Approved"
                        {{ request('status') == 'Approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="Rejected"
                        {{ request('status') == 'Rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>
                </select>

                <button type="submit" class="search-btn">
                    Search / Filter
                </button>

                <a href="{{ route('admin.dashboard') }}" class="reset-btn">
                    Reset
                </a>

            </form>

            <!-- Bookings Table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($bookings as $booking)

                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->phone }}</td>
                            <td>{{ $booking->service }}</td>
                            <td>{{ $booking->booking_date }}</td>
                            <td>{{ $booking->booking_time }}</td>

                            <td class="status">
                                {{ $booking->status }}
                            </td>

                            <td>

                                <!-- View Details -->
                                <button
                                    type="button"
                                    class="btn details-btn"
                                    onclick="openModal('bookingModal{{ $booking->id }}')">
                                    View Details
                                </button>

                                <!-- Assign Details -->
                                <button
                                    type="button"
                                    class="btn assign-btn"
                                    onclick="openModal('assignModal{{ $booking->id }}')">
                                    Assign Details
                                </button>

                                <!-- Approve -->
                                <form
                                    action="{{ route('admin.booking.status', $booking->id) }}"
                                    method="POST"
                                    class="action-form">

                                    @csrf
                                    <input type="hidden" name="status" value="Approved">

                                    <button type="submit" class="btn approve">
                                        Approve
                                    </button>
                                </form>

                                <!-- Reject -->
                                <form
                                    action="{{ route('admin.booking.status', $booking->id) }}"
                                    method="POST"
                                    class="action-form">

                                    @csrf
                                    <input type="hidden" name="status" value="Rejected">

                                    <button type="submit" class="btn reject">
                                        Reject
                                    </button>
                                </form>

                                <!-- Delete -->
                                <form
                                    action="{{ route('admin.booking.delete', $booking->id) }}"
                                    method="POST"
                                    class="action-form"
                                    onsubmit="return confirm('Are you sure you want to delete this booking permanently?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn delete">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">No bookings found.</td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                {{ $bookings->appends(request()->query())->links() }}
            </div>

        </div>

        <!-- Booking and Assign Popups -->
        @foreach($bookings as $booking)

            <!-- View Booking Details Popup -->
            <div class="modal"
                 id="bookingModal{{ $booking->id }}"
                 onclick="closeModalOutside(event, this)">

                <div class="modal-content">

                    <div class="modal-header">
                        <h2>Booking Details</h2>

                        <button
                            type="button"
                            class="close-btn"
                            onclick="closeModal('bookingModal{{ $booking->id }}')">
                            X
                        </button>
                    </div>

                    <div class="detail-item">
                        <strong>Booking ID</strong>
                        <span>#{{ $booking->id }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Customer Name</strong>
                        <span>{{ $booking->customer_name }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Phone Number</strong>
                        <span>{{ $booking->phone }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Selected Service</strong>
                        <span>{{ $booking->service }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Booking Date</strong>
                        <span>{{ $booking->booking_date }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Booking Time</strong>
                        <span>{{ $booking->booking_time }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Payment Method</strong>
                        <span>{{ $booking->payment_method ?: 'Not selected' }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Branch Name</strong>
                        <span>{{ $booking->branch_name ?: 'Not assigned' }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Barber Name</strong>
                        <span>{{ $booking->barber_name ?: 'Not assigned yet' }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Seat Number</strong>
                        <span>{{ $booking->seat_number ?: 'Not assigned yet' }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Customer Message</strong>
                        <span>{{ $booking->message ?: 'No message provided.' }}</span>
                    </div>

                    <div class="detail-item">
                        <strong>Booking Status</strong>
                        <span class="modal-status">{{ $booking->status }}</span>
                    </div>

                </div>
            </div>

            <!-- Assign Details Popup -->
            <div class="modal"
                 id="assignModal{{ $booking->id }}"
                 onclick="closeModalOutside(event, this)">

                <div class="modal-content">

                    <div class="modal-header">
                        <h2>Assign Booking Details</h2>

                        <button
                            type="button"
                            class="close-btn"
                            onclick="closeModal('assignModal{{ $booking->id }}')">
                            X
                        </button>
                    </div>

                    <form
                        action="{{ route('admin.booking.details', $booking->id) }}"
                        method="POST">

                        @csrf

                        <div class="assign-form-group">
                            <label>Barber Name</label>

                            <input
                                type="text"
                                name="barber_name"
                                value="{{ $booking->barber_name }}"
                                placeholder="Enter barber name"
                                maxlength="100"
                                required>
                        </div>

                        <div class="assign-form-group">
                            <label>Seat Number</label>

                            <input
                                type="text"
                                name="seat_number"
                                value="{{ $booking->seat_number }}"
                                placeholder="Enter seat number"
                                maxlength="20"
                                required>
                        </div>

                        <div class="assign-form-group">
                            <label>Branch Name</label>

                            <select name="branch_name" required>

                                <option value="Landhi Branch"
                                    {{ $booking->branch_name == 'Landhi Branch' ? 'selected' : '' }}>
                                    Landhi
                                </option>

                                <option value="Korangi Branch"
                                    {{ $booking->branch_name == 'Korangi Branch' ? 'selected' : '' }}>
                                    Korangi
                                </option>

                                <option value="Shah Faisal Colony Branch"
                                    {{ $booking->branch_name == 'Shah Faisal Colony Branch' ? 'selected' : '' }}>
                                    Shah Faisal Colony
                                </option>

                                <option value="Malir Branch"
                                    {{ $booking->branch_name == 'Malir Branch' ? 'selected' : '' }}>
                                    Malir
                                </option>

                                <option value="Model Colony Branch"
                                    {{ $booking->branch_name == 'Model Colony Branch' ? 'selected' : '' }}>
                                    Model Colony
                                </option>

                                <option value="Gulshan-e-Iqbal Branch"
                                    {{ $booking->branch_name == 'Gulshan-e-Iqbal Branch' ? 'selected' : '' }}>
                                    Gulshan-e-Iqbal
                                </option>

                                <option value="Gulistan-e-Jauhar Branch"
                                    {{ $booking->branch_name == 'Gulistan-e-Jauhar Branch' ? 'selected' : '' }}>
                                    Gulistan-e-Jauhar
                                </option>

                                <option value="PECHS Branch"
                                    {{ $booking->branch_name == 'PECHS Branch' ? 'selected' : '' }}>
                                    PECHS
                                </option>

                                <option value="Bahadurabad Branch"
                                    {{ $booking->branch_name == 'Bahadurabad Branch' ? 'selected' : '' }}>
                                    Bahadurabad
                                </option>

                                <option value="Tariq Road Branch"
                                    {{ $booking->branch_name == 'Tariq Road Branch' ? 'selected' : '' }}>
                                    Tariq Road
                                </option>

                                <option value="Saddar Branch"
                                    {{ $booking->branch_name == 'Saddar Branch' ? 'selected' : '' }}>
                                    Saddar
                                </option>

                                <option value="Clifton Branch"
                                    {{ $booking->branch_name == 'Clifton Branch' ? 'selected' : '' }}>
                                    Clifton
                                </option>

                                <option value="DHA Phase 2 Branch"
                                    {{ $booking->branch_name == 'DHA Phase 2 Branch' ? 'selected' : '' }}>
                                    DHA Phase 2
                                </option>

                                <option value="North Nazimabad Branch"
                                    {{ $booking->branch_name == 'North Nazimabad Branch' ? 'selected' : '' }}>
                                    North Nazimabad
                                </option>

                                <option value="Federal B Area Branch"
                                    {{ $booking->branch_name == 'Federal B Area Branch' ? 'selected' : '' }}>
                                    Federal B Area
                                </option>

                            </select>
                        </div>

                        <button type="submit" class="save-details-btn">
                            SAVE BOOKING DETAILS
                        </button>

                    </form>

                </div>
            </div>

        @endforeach

    </div>

    <!-- Booking Chart JavaScript -->
    <script>
        const chartLabels = @json($chartLabels);
        const chartValues = @json($chartValues);

        const ctx = document.getElementById('bookingChart');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: chartLabels,

                datasets: [{
                    label: 'Total Bookings',
                    data: chartValues,
                    backgroundColor: '#d4af37',
                    borderColor: '#d4af37',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: 'white'
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: 'white'
                        },
                        grid: {
                            color: '#333'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'white',
                            precision: 0
                        },
                        grid: {
                            color: '#333'
                        }
                    }
                }
            }
        });
    </script>

    <!-- Popup JavaScript -->
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function closeModalOutside(event, modal) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(function(modal) {
                    modal.style.display = 'none';
                });
            }
        });
    </script>

</body>
</html>
