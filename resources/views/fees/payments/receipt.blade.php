<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $feePayment->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            color: #333;
        }

        .receipt {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #8B5CF6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            color: #8B5CF6;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
        }

        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .invoice-info div {
            width: 48%;
        }

        .invoice-info h3 {
            font-size: 14px;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 10px;
        }

        .invoice-number {
            font-size: 18px;
            font-weight: bold;
            color: #8B5CF6;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .table th {
            background: #f9f9f9;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            font-size: 12px;
        }

        .table td.amount {
            text-align: right;
            font-weight: 600;
        }

        .totals {
            margin-left: auto;
            width: 300px;
        }

        .totals .row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .totals .row.total {
            font-size: 18px;
            font-weight: bold;
            border-bottom: 2px solid #333;
            border-top: 2px solid #333;
            padding: 15px 0;
        }

        .totals .row.paid {
            color: #10B981;
        }

        .totals .row.balance {
            color: #EF4444;
        }

        .status {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
        }

        .status.paid {
            background: #D1FAE5;
            color: #059669;
        }

        .status.partial {
            background: #FEF3C7;
            color: #D97706;
        }

        .status.pending {
            background: #DBEAFE;
            color: #2563EB;
        }

        .status.overdue {
            background: #FEE2E2;
            color: #DC2626;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #8B5CF6;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-btn:hover {
            background: #7C3AED;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Print Receipt
    </button>

    <div class="receipt">
        <div class="header">
            <h1>LibraryPro</h1>
            <p>123 Library Street, Knowledge City</p>
            <p>Phone: +91 123 456 7890 | Email: info@librarypro.com</p>
        </div>

        <div class="invoice-info">
            <div>
                <h3>Invoice To</h3>
                <p style="font-weight: bold; font-size: 16px; margin-bottom: 5px;">{{ $feePayment->member->name }}</p>
                <p>{{ $feePayment->member->member_id }}</p>
                <p>{{ $feePayment->member->email }}</p>
                @if($feePayment->member->phone)
                    <p>{{ $feePayment->member->phone }}</p>
                @endif
            </div>
            <div style="text-align: right;">
                <h3>Invoice Details</h3>
                <p class="invoice-number">{{ $feePayment->invoice_number }}</p>
                <p>Date: {{ $feePayment->created_at->format('M d, Y') }}</p>
                <p>Due: {{ $feePayment->due_date->format('M d, Y') }}</p>
                <div style="margin-top: 10px;">
                    <span class="status {{ $feePayment->status }}">{{ ucfirst($feePayment->status) }}</span>
                </div>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Frequency</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $feePayment->feeType->name }}</strong>
                        @if($feePayment->feeType->description)
                            <br><small style="color: #666;">{{ $feePayment->feeType->description }}</small>
                        @endif
                    </td>
                    <td>{{ $feePayment->feeType->frequency_label }}</td>
                    <td class="amount">₹{{ number_format($feePayment->amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="totals">
            <div class="row">
                <span>Subtotal</span>
                <span>₹{{ number_format($feePayment->amount, 2) }}</span>
            </div>
            @if($feePayment->discount > 0)
                <div class="row">
                    <span>Discount</span>
                    <span>- ₹{{ number_format($feePayment->discount, 2) }}</span>
                </div>
            @endif
            <div class="row total">
                <span>Total</span>
                <span>₹{{ number_format($feePayment->net_amount, 2) }}</span>
            </div>
            <div class="row paid">
                <span>Paid</span>
                <span>₹{{ number_format($feePayment->paid_amount, 2) }}</span>
            </div>
            <div class="row balance">
                <span>Balance Due</span>
                <span>₹{{ number_format($feePayment->balance, 2) }}</span>
            </div>
        </div>

        @if($feePayment->payment_method)
            <div style="margin-top: 30px; padding: 15px; background: #f9f9f9; border-radius: 8px;">
                <strong>Payment Information</strong>
                <p style="margin-top: 5px;">Method: {{ ucfirst(str_replace('_', ' ', $feePayment->payment_method)) }}</p>
                @if($feePayment->transaction_id)
                    <p>Transaction ID: {{ $feePayment->transaction_id }}</p>
                @endif
                @if($feePayment->paid_date)
                    <p>Payment Date: {{ $feePayment->paid_date->format('M d, Y') }}</p>
                @endif
            </div>
        @endif

        @if($feePayment->remarks)
            <div style="margin-top: 20px;">
                <strong>Remarks:</strong>
                <p>{{ $feePayment->remarks }}</p>
            </div>
        @endif

        <div class="footer">
            <p>Thank you for your payment!</p>
            <p>This is a computer-generated receipt and does not require a signature.</p>
            <p style="margin-top: 10px;">Generated on {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>
</body>

</html>