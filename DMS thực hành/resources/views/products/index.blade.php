@extends('layout')

@section('content')
<h2>Danh sách sản phẩm</h2>
<a class="button" href="{{ route('products.create') }}">+ Thêm sản phẩm</a>
<br><br>
<table>
    <tr>
        <th>ID</th>
        <th>Type</th>
        <th>Code</th>
        <th>Name</th>
        <th>Quantity</th>
        <th>Note</th>
        <th>Action</th>
    </tr>
    @foreach($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->ProductType }}</td>
        <td>{{ $p->ProductCode }}</td>
        <td>{{ $p->ProductName }}</td>
        <td>{{ $p->Quantity }}</td>
        <td>{{ $p->Note }}</td>
        <td><a href="{{ route('products.edit', $p->id) }}">Edit</a></td>
    </tr>
    @endforeach
</table>
@endsection
