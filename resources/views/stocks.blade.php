@extends('layouts.app')

@section('content')

<div class="topbar">
    <h2>Stocks</h2>
</div>

<div class="card">
    <table>
        <tr>
            <th>Company</th>
            <th>Price (MK)</th>
            <th>Change</th>
        </tr>

        <tr>
            <td>FDH Bank</td>
            <td>1,200</td>
            <td>+2%</td>
        </tr>

        <tr>
            <td>NBS Bank</td>
            <td>950</td>
            <td>-1%</td>
        </tr>

        <tr>
            <td>Standard Bank</td>
            <td>2,500</td>
            <td>+3%</td>
        </tr>
    </table>
</div>

@endsection