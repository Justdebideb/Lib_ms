<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Overdue Report - {{ $generatedDate }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1a202c;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #dc2626;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1a202c;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .overdue-row {
            background-color: #fef2f2 !important;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Library Overdue Report</h1>
        <p>{{ $generatedDate }}</p>
        <p>LibraryHub Management System</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $totalOverdue }}</div>
            <div class="stat-label">Overdue Items</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">₱{{ number_format($totalFines, 2) }}</div>
            <div class="stat-label">Total Fines</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Member Name</th>
                <th>Book Title</th>
                <th>Author</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Days Overdue</th>
                <th>Fine Amount</th>
                <th>Fine Paid</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $data)
                <tr class="overdue-row">
                    <td>{{ $data['member_name'] }}</td>
                    <td>{{ $data['book_title'] }}</td>
                    <td>{{ $data['author'] }}</td>
                    <td>{{ $data['borrowed_date'] }}</td>
                    <td>{{ $data['due_date'] }}</td>
                    <td>{{ $data['days_overdue'] }}</td>
                    <td>{{ $data['fine_amount'] }}</td>
                    <td>{{ $data['fine_paid'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($reportData) == 0)
        <p style="text-align: center; color: #666; margin: 40px 0;">
            No overdue items found. All books have been returned on time.
        </p>
    @endif

    <div class="footer">
        <p>Generated on {{ now()->format('F d, Y H:i:s') }} | LibraryHub Management System</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
