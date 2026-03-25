<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Member Report - {{ $year }}</title>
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
        .stat-item .number {
            font-size: 18px;
            font-weight: bold;
            color: #2d3748;
        }
        .stat-item .label {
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
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Library Member Report</h1>
        <p>Year: {{ $year }}</p>
        <p>Generated on: {{ $generatedDate }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="number">{{ $totalMembers }}</div>
            <div class="label">Total Members</div>
        </div>
        <div class="stat-item">
            <div class="number">{{ $activeMembers }}</div>
            <div class="label">Active Members</div>
        </div>
        <div class="stat-item">
            <div class="number">{{ round(($activeMembers / $totalMembers) * 100, 1) }}%</div>
            <div class="label">Activity Rate</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Member Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Member Since</th>
                <th class="text-center">Total Borrowings</th>
                <th class="text-center">Current</th>
                <th class="text-center">Overdue</th>
                <th class="text-right">Total Fines</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $member)
                <tr>
                    <td>{{ $member['name'] }}</td>
                    <td>{{ $member['email'] }}</td>
                    <td>{{ $member['phone'] }}</td>
                    <td>{{ $member['address'] }}</td>
                    <td>{{ $member['membership_date'] }}</td>
                    <td class="text-center">{{ $member['total_borrowings'] }}</td>
                    <td class="text-center">{{ $member['current_borrowings'] }}</td>
                    <td class="text-center">{{ $member['overdue_borrowings'] }}</td>
                    <td class="text-right">{{ $member['total_fines'] }}</td>
                    <td class="text-center">{{ $member['status'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Library Management System - Member Report Generated on {{ $generatedDate }}</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
