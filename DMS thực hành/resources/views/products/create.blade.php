@extends('layout')

@section('content')
<h2>Thêm sản phẩm</h2>

<form method="POST" action="{{ route('products.store') }}">
    @csrf
    <label>ProductType (max 3):</label><br>
    <input type="text" name="ProductType" value="{{ old('ProductType') }}"><br><br>

    <label>ProductCode (max 6):</label><br>
    <input type="text" name="ProductCode" value="{{ old('ProductCode') }}"><br><br>

    <label>ProductName:</label><br>
    <input type="text" name="ProductName" value="{{ old('ProductName') }}"><br><br>

    <label>Quantity:</label><br>
    <input type="number" step="0.01" name="Quantity" value="{{ old('Quantity', 0) }}"><br><br>

    <label>Note:</label><br>
    <input type="text" name="Note" value="{{ old('Note') }}"><br><br>

    <button type="submit">Save</button>
</form>
@endsection
