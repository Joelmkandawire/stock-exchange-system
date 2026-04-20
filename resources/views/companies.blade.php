@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>🏢 Companies Listed</h2>
</div>

<div class="card">
    <table>
        <tr>
            <th>Company</th>
            <th>Sector</th>
            <th>Share Price</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>FDH Bank</td>
            <td>Banking</td>
            <td>1,200 MK</td>
            <td style="color:green;">Active</td>
        </tr>

        <tr>
            <td>TNM</td>
            <td>Telecom</td>
            <td>780 MK</td>
            <td style="color:green;">Active</td>
        </tr>

        <tr>
            <td>NBS Bank</td>
            <td>Banking</td>
            <td>950 MK</td>
            <td style="color:green;">Active</td>
        </tr>
    </table>
</div>

@endsection