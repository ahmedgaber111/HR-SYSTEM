<!DOCTYPE html>
<html>
<head>
    <title>Payslip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .container {
            width: 100%;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }
        .section {
            margin-bottom: 20px;
        }
        .section h2 {
            font-size: 16px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            font-weight: bold;
        }
        .net-pay {
            font-size: 18px;
            text-align: right;
            margin-top: 20px;
        }
    </style>
</head>
<body>

        <div class="section">
            <h2>Employee Details</h2>
            <table>
                <tr>
                    <th>
                        Name
                    </th>
                    <td>
                        {{ $salary->employee->name }}
                    </td>
                </tr>
                <tr>
                    <th>
                        ID
                        </th>
                    <td>
                        {{ $salary->employee->id }}
                    </td>
                </tr>
                <tr>
                    <th>
                        Address
                        </th>
                    <td>
                        {{ $salary->employee->address }}
                    </td>
                </tr>
            </table>
            </div>
            
        <div class="section">
            <h2>Earnings</h2>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td>${{ number_format($salary->gross_salary, 2) }}</td>
                    </tr>
                    <tr>
                        <td>{{ number_format($salary->breakdown->getNssfDeductions(), 2) }}</td>
                        
                    </tr>
                    <tr class="total">
                        <td>Gross Pay</td>
                        <td>${{ number_format($salary->breakdown->getShifDeductions() , 2) }} </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section">
            <h2>Deductions</h2>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>${{ number_format($salary->breakdown->getAhlAttribute() , 2) }} </td>
                    </tr>
                    <tr class="total">
                        <td>Total Deductions</td>
                        <td>${{ number_format($salary->breakdown->getPay() , 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="net-pay">
            <p>Net Pay: ${{ number_format($salary->breakdown->getDeduction(), 2) }}</p>
        </div>
    </div>
</body>
</html>