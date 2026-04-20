@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>📊 System Reports</h2>
</div>

<div class="card">
    <h3>📈 Daily Summary</h3>
    <p>Total Trades Today: 120</p>
    <p>Total Volume: 1.5M Shares</p>
    <p>Market Status: OPEN</p>
</div>

<div class="card">
    <h3>💰 Revenue Report</h3>
    <p>Broker Fees Earned: MK 2,300,000</p>
    <p>Transaction Fees: MK 800,000</p>
</div>

<div class="card">
    <h3>⚠ Risk Analysis</h3>
    <p>Low volatility detected in Banking sector.</p>
</div>

@endsection