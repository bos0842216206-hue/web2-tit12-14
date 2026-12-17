@extends('layouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap');

    body {
        background-color: #0f172a;
        background-image: radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
                          radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.15) 0px, transparent 50%);
        color: #f8fafc;
        font-family: 'Prompt', sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 40px 15px;
    }

    .cool-form-card {
        max-width: 500px;
        margin: 0 auto;
        background: rgba(30, 41, 59, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 35px 30px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .cool-form-header {
        text-align: center;
        margin-bottom: 28px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .cool-form-header h2 {
        margin: 0;
        font-size: 26px;
        font-weight: 600;
        background: linear-gradient(90deg, #38bdf8, #a855f7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 0.5px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .cool-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #94a3b8;
        letter-spacing: 0.5px;
    }

    .cool-input {
        width: 100%;
        padding: 12px 16px;
        background: rgba(15, 23, 42, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: #f8fafc;
        font-family: 'Prompt', sans-serif;
        font-size: 14px;
        box-sizing: border-box;
        transition: all 0.25s ease;
    }

    .cool-input:focus {
        outline: none;
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        background: rgba(15, 23, 42, 0.95);
    }

    .cool-submit-btn {
        width: 100%;
        padding: 14px;
        margin-top: 10px;
        background: linear-gradient(90deg, #38bdf8, #818cf8);
        color: #0f172a;
        border: none;
        border-radius: 10px;
        font-family: 'Prompt', sans-serif;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        letter-spacing: 0.5px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(56, 189, 248, 0.35);
    }

    .cool-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(56, 189, 248, 0.5);
        filter: brightness(1.1);
    }

    .cool-submit-btn:active {
        transform: translateY(1px);
    }
</style>

<div class="cool-form-card">
    <div class="cool-form-header">
        <h2>⚡ แก้ไขสินค้า</h2>
    </div>

    <form action="{{ route('products.update', $products) }}" method="post">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="" class="cool-label">ชื่อสินค้า</label>
            <input type="text" name="name" class="cool-input" value="{{ $products->name }}">
        </div>

        <div class="form-group">
            <label for="" class="cool-label">ราคา</label>
            <input type="text" name="price" class="cool-input" value="{{ $products->price }}">
        </div>

        <div class="form-group">
            <label for="" class="cool-label">รายละเอียด</label>
            <input type="text" name="desc" class="cool-input" value="{{ $products->desc }}">
        </div>

        <div class="form-group">
            <label for="" class="cool-label">ลิงค์ภาพ</label>
            <input type="text" name="image" class="cool-input" value="{{ $products->image }}">
        </div>

        <button type="submit" class="cool-submit-btn">บันทึก</button>
    </form>
</div>

@endsection
