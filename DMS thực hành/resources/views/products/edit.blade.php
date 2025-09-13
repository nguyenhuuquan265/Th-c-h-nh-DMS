@extends('layout')

@section('content')
<h2>Sửa sản phẩm</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}">
    @csrf
    @method('PUT')

    <label>ProductType (max 3):</label><br>
    <input type="text" name="ProductType" value="{{ old('ProductType', $product->ProductType) }}"><br><br>

    <label>ProductCode (max 6):</label><br>
    <input type="text" name="ProductCode" value="{{ old('ProductCode', $product->ProductCode) }}"><br><br>

    <label>ProductName:</label><br>
    <input type="text" name="ProductName" value="{{ old('ProductName', $product->ProductName) }}"><br><br>

    <label>Quantity:</label><br>
    <input type="number" step="0.01" name="Quantity" value="{{ old('Quantity', $product->Quantity) }}"><br><br>

    <label>Note:</label><br>
    <input type="text" name="Note" value="{{ old('Note', $product->Note) }}"><br><br>

    <button type="submit">Update</button>
</form>
@endsection
