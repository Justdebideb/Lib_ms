<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Borrowing Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4f46e5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-top: none;
        }
        .footer {
            background-color: #f3f4f6;
            padding: 20px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-top: none;
            border-radius: 0 0 8px 8px;
            font-size: 12px;
            color: #6b7280;
        }
        .book-info {
            background-color: white;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #4f46e5;
        }
        .detail-row {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #374151;
        }
        .btn {
            display: inline-block;
            background-color: #4f46e5;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Book Borrowing Confirmation</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $borrowing->member->name }},</p>
        
        <p>Thank you for borrowing from our library! Here are the details of your borrowing:</p>
        
        <div class="book-info">
            <div class="detail-row">
                <span class="label">Book Title:</span> {{ $borrowing->book->title }}
            </div>
            <div class="detail-row">
                <span class="label">Author:</span> {{ $borrowing->book->author->name }}
            </div>
            <div class="detail-row">
                <span class="label">Borrowing Number:</span> {{ $borrowing->borrowing_number }}
            </div>
            <div class="detail-row">
                <span class="label">Borrowed Date:</span> {{ $borrowing->borrowed_date->format('F d, Y') }}
            </div>
            <div class="detail-row">
                <span class="label">Due Date:</span> {{ $borrowing->due_date->format('F d, Y') }}
            </div>
            <div class="detail-row">
                <span class="label">Status:</span> {{ ucfirst($borrowing->status) }}
            </div>
        </div>
        
        <p><strong>Important:</strong> Please return the book on or before the due date to avoid any late fees. Late fees are $1.00 per day.</p>
        
        <p>If you have any questions or need to extend your borrowing period, please contact our library staff.</p>
        
        <p>Happy reading! 📖</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message from the Library Management System.</p>
        <p>&copy; {{ date('Y') }} Library Management System. All rights reserved.</p>
    </div>
</body>
</html>
