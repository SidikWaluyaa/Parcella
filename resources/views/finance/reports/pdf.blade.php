<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan - {{ $startDate->format('d M Y') }} sd {{ $endDate->format('d M Y') }}</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
            line-height: 1.5;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #C62828;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #C62828;
            margin: 0;
            text-transform: uppercase;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #C62828;
            text-transform: uppercase;
            margin-top: 25px;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-card {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 10px;
            text-align: center;
            width: 32%;
            display: inline-block;
            box-sizing: border-box;
        }
        .amount {
            font-size: 16px;
            font-weight: bold;
            margin-top: 5px;
            display: block;
        }
        .text-green { color: #059669; }
        .text-red { color: #DC2626; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            color: #4b5563;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #f3f4f6;
        }
        .text-right { text-align: right; }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Keuangan</h1>
        <p>Parcella Enterprise System</p>
        <p>Periode: {{ $startDate->format('d F Y') }} — {{ $endDate->format('d F Y') }}</p>
    </div>

    <!-- Summary -->
    <div class="summary-box">
        <div class="summary-card">
            <span style="font-size: 10px; text-transform: uppercase; color: #666;">Pendapatan</span>
            <span class="amount text-green">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
        </div>
        <div class="summary-card">
            <span style="font-size: 10px; text-transform: uppercase; color: #666;">Pengeluaran</span>
            <span class="amount text-red">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
        </div>
        <div class="summary-card">
            <span style="font-size: 10px; text-transform: uppercase; color: #666;">Profit Bersih</span>
            <span class="amount {{ $netProfit >= 0 ? 'text-green' : 'text-red' }}">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Expense Breakdown -->
    @if(count($expenseByCategory) > 0)
    <div class="section-title">Rincian Pengeluaran</div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th class="text-right">Jumlah</th>
                <th class="text-right">Proporsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenseByCategory as $category => $amount)
            <tr>
                <td>{{ $category }}</td>
                <td class="text-right text-red">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                <td class="text-right text-gray">{{ $totalExpense > 0 ? round(($amount / $totalExpense) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Transaction List -->
    <div class="section-title">Riwayat Transaksi</div>
    <table>
        <thead>
            <tr>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 20%">No. Referensi</th>
                <th style="width: 35%">Deskripsi</th>
                <th style="width: 15%">Tipe</th>
                <th style="width: 15%" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                <td>{{ $trx->transaction_number }}</td>
                <td>
                    {{ $trx->description }}
                    @if($trx->reference_id)
                    <br><small style="color: #999;">Ref: {{ class_basename($trx->reference_type) }} #{{ $trx->reference_id }}</small>
                    @endif
                </td>
                <td>
                    @if($trx->type->color() == 'green')
                        <span class="text-green">Pemasukan</span>
                    @else
                        <span class="text-red">Pengeluaran</span>
                    @endif
                </td>
                <td class="text-right {{ $trx->type->color() == 'green' ? 'text-green' : 'text-red' }}">
                    {{ $trx->type->color() == 'green' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d F Y H:i') }} oleh {{ auth()->user()->name }}
    </div>
</body>
</html>
