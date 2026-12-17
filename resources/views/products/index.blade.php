@extends('layouts.app')

@section('title', 'รายการสินค้า ')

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
        padding: 30px 15px;
    }

    .cool-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        background: rgba(30, 41, 59, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .cool-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .cool-header h2 {
        margin: 0;
        font-size: 26px;
        font-weight: 600;
        background: linear-gradient(90deg, #38bdf8, #a855f7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 0.5px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .cool-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        text-align: left;
    }

    .cool-table th {
        padding: 14px 18px;
        font-size: 13px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        border: none;
    }

    .cool-table tbody tr {
        background: rgba(15, 23, 42, 0.65);
        transition: all 0.25s ease;
    }

    .cool-table tbody tr:hover {
        transform: translateY(-3px);
        background: rgba(51, 65, 85, 0.85);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
    }

    .cool-table td {
        padding: 14px 18px;
        vertical-align: middle;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 14px;
        color: #e2e8f0;
    }

    .cool-table td:first-child {
        border-left: 1px solid rgba(255, 255, 255, 0.05);
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
        color: #38bdf8;
        font-weight: 600;
    }

    .cool-table td:last-child {
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
        white-space: nowrap;
    }

    .product-price {
        color: #4ade80;
        font-weight: 600;
    }

    .product-desc {
        color: #cbd5e1;
        max-width: 260px;
    }

    .product-img {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid rgba(56, 189, 248, 0.3);
        transition: transform 0.25s ease, border-color 0.25s ease;
    }

    .product-img:hover {
        transform: scale(1.1);
        border-color: #38bdf8;
    }

    .btn-action {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        margin-right: 6px;
    }

    .btn-edit {
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
        border: 1px solid rgba(56, 189, 248, 0.4);
    }

    .btn-edit:hover {
        background: #38bdf8;
        color: #0f172a;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.5);
    }

    .btn-delete {
        background: rgba(244, 63, 94, 0.15);
        color: #fb7185;
        border: 1px solid rgba(244, 63, 94, 0.4);
    }

    .btn-delete:hover {
        background: #f43f5e;
        color: #ffffff;
        box-shadow: 0 0 12px rgba(244, 63, 94, 0.5);
    }
</style>

<div class="cool-wrapper">
    <div class="cool-header">
        <h2>⚡ รายการสินค้า</h2>
    </div>

    <div class="table-responsive">
        <table class="cool-table">
            <thead>
                <tr>
                    <th>รหัส</th>
                    <th>ชื่อ</th>
                    <th>ราคา</th>
                    <th>รายละเอียด</th>
                    <th>ภาพ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td class="product-price">{{ $p->price }}</td>
                    <td class="product-desc">{{ $p->desc }}</td>
                    <td>
                        <img src="{{ $p->image }}" alt="{{ $p->name }}" class="product-img">
                    </td>
                    <td>
                        <a href="{{route('products.edit',$p) }}" class="btn-action btn-edit">แก้ไข</a>
                        <a href="{{route('products.delete',$p) }}" class="btn-action btn-delete">ลบ</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
