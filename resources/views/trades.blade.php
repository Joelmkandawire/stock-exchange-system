@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>🔄 Trades History</h2>
</div>

<div class="card">
    <table>
        <tr>
            <th>Investor</th>
            <th>Company</th>
            <th>Shares</th>
            <th>Type</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>John Mwale</td>
            <td>FDH Bank</td>
            <td>100</td>
            <td>BUY</td>
            <td style="color:green;">Completed</td>
        </tr>

        <tr>
            <td>Mary Banda</td>
            <td>TNM</td>
            <td>50</td>
            <td>BUY</td>
            <td style="color:orange;">Pending</td>
        </tr>
    </table>
</div>

@endsection