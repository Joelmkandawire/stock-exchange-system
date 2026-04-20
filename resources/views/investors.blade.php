@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>👤 Registered Investors</h2>
</div>

<div class="card">
    <table>
        <tr>
            <th>Name</th>
            <th>Investor ID</th>
            <th>Portfolio Value</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>John Mwale</td>
            <td>INV001</td>
            <td>MK 2,500,000</td>
            <td style="color:green;">Active</td>
        </tr>

        <tr>
            <td>Mary Banda</td>
            <td>INV002</td>
            <td>MK 1,200,000</td>
            <td style="color:green;">Active</td>
        </tr>
    </table>
</div>

@endsection