@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>📊 Market Dashboard</h2>
    <small>Welcome to Malawi Stock Exchange Trading System</small>
</div>

<!-- MARKET SUMMARY -->
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-bottom:20px;">

    <div class="card">
        <h3>📈 Total Market Cap</h3>
        <p>MK 12.5B</p>
    </div>

    <div class="card">
        <h3>💼 Active Brokers</h3>
        <p>24 Registered</p>
    </div>

    <div class="card">
        <h3>📊 Daily Volume</h3>
        <p>1.2M Shares</p>
    </div>

    <div class="card">
        <h3>⚡ Market Status</h3>
        <p style="color:green;">OPEN</p>
    </div>

</div>

<!-- BUY SHARES PANEL -->
<div class="card">
    <h3>🧾 Buy Shares (Broker Trading Panel)</h3>

    <form>
        <label>Company</label>
        <select style="width:100%; padding:10px; margin-bottom:10px;">
            <option>FDH Bank</option>
            <option>NBS Bank</option>
            <option>Standard Bank</option>
            <option>TNM Malawi</option>
        </select>

        <label>Number of Shares</label>
        <input type="number" placeholder="Enter shares" style="width:100%; padding:10px; margin-bottom:10px;">

        <label>Broker</label>
        <select style="width:100%; padding:10px; margin-bottom:10px;">
            <option>Capital Markets Ltd</option>
            <option>Nico Asset Managers</option>
            <option>Standard Bank Brokerage</option>
        </select>

        <button type="button" style="background:#22c55e; color:white; padding:10px 20px; border:none; border-radius:6px;">
            Submit Buy Order
        </button>
    </form>
</div>

<!-- QUICK STOCK VIEW -->
<div class="card">
    <h3>📈 Live Stock Snapshot</h3>
    <table>
        <tr>
            <th>Company</th>
            <th>Price</th>
            <th>Change</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>FDH Bank</td>
            <td>1,200 MK</td>
            <td style="color:green;">+2%</td>
            <td>Rising</td>
        </tr>

        <tr>
            <td>NBS Bank</td>
            <td>950 MK</td>
            <td style="color:red;">-1%</td>
            <td>Falling</td>
        </tr>

        <tr>
            <td>TNM</td>
            <td>780 MK</td>
            <td style="color:green;">+0.5%</td>
            <td>Stable</td>
        </tr>
    </table>
</div>

<!-- RECENT ORDERS -->
<div class="card">
    <h3>📜 Recent Buy Orders</h3>

    <table>
        <tr>
            <th>Investor</th>
            <th>Company</th>
            <th>Shares</th>
            <th>Broker</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>John M.</td>
            <td>FDH Bank</td>
            <td>100</td>
            <td>Nico Asset</td>
            <td style="color:green;">Completed</td>
        </tr>

        <tr>
            <td>Mary K.</td>
            <td>TNM</td>
            <td>250</td>
            <td>Capital Markets</td>
            <td style="color:orange;">Pending</td>
        </tr>
    </table>
</div>

@endsection