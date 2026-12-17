@extends('layouts.app')

@section ('title', 'เพิ่มสินค้าใหม่ ')

@section('content')

       <style>
    .custom-form-container {
        max-width: 450px;
        margin: 40px auto;
        padding: 25px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: sans-serif;
    }
    .custom-form-container label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #333;
    }
    .custom-form-container input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
    }
    .custom-form-container input[type="text"]:focus {
        border-color: #4a90e2;
        outline: none;
    }
    .custom-form-container button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
    }
    .custom-form-container button[type="submit"]:hover {
        background-color: #218838;
    }
</style>

<div class="custom-form-container">
    <form action="{{ route('products.store') }}" method="post">
        @csrf
        <label for="">ชื่อสินค้า</label>
        <input type="text" name="name">

        <label for="">ราคา</label>
        <input type="text" name="price">

        <label for="">รายละเอียด</label>
        <input type="text" name="desc">

        <label for="">ลิงค์ภาพ</label>
        <input type="text" name="image">

        <button type="submit">บันทึก</button>
    </form>
</div>


@endsection
