@extends('layout')

@section('content')
<h2>Báo cáo tổng số lượng theo ProductType</h2>

<table>
    <tr>
        <th>Product Type</th>
        <th>Total Quantity</th>
    </tr>
    @foreach($report as $r)
    <tr>
        <td>{{ $r->ProductType }}</td>
        <td>{{ $r->total }}</td>
    </tr>
    @endforeach
</table>
@endsection
