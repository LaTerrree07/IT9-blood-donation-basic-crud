<!DOCTYPE html>
<html>
<head>
    <title>Blood Report PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        h1, h2, p {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Blood Donation Management System</h1>
    <h2>Blood Inventory Report</h2>
    <p><strong>Date Generated:</strong> {{ now()->format('F d, Y h:i A') }}</p>

    <h3>Dashboard Summary</h3>
    <table>
        <tr>
            <th>Total Donation Records</th>
            <th>Total Available Blood Bags</th>
            <th>Total Used Blood Bags</th>
            <th>Total Expired Blood Bags</th>
        </tr>
        <tr>
            <td>{{ $totalDonationRecords }}</td>
            <td>{{ $totalAvailableBloodBags }}</td>
            <td>{{ $totalUsedBloodBags }}</td>
            <td>{{ $totalExpiredBloodBags }}</td>
        </tr>
    </table>

    <h3>Blood Inventory Summary</h3>
    <table>
        <thead>
            <tr>
                <th>Blood Type</th>
                <th>Total Bags</th>
                <th>Available</th>
                <th>Used</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bloodSummary as $summary)
                <tr>
                    <td>{{ $summary->blood_type }}</td>
                    <td>{{ $summary->total_bags }}</td>
                    <td>{{ $summary->available_bags }}</td>
                    <td>{{ $summary->used_bags }}</td>
                    <td>{{ $summary->expired_bags }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Table of Records</h3>
    <table>
        <thead>
            <tr>
                <th>Donor Name</th>
                <th>Blood Type</th>
                <th>Bags</th>
                <th>Status</th>
                <th>Donation Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bloodDonations as $donation)
                <tr>
                    <td>{{ $donation->donor_name }}</td>
                    <td>{{ $donation->blood_type }}</td>
                    <td>{{ $donation->bags }}</td>
                    <td>{{ ucfirst($donation->status) }}</td>
                    <td>{{ $donation->donation_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>