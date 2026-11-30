@extends('layouts.frontend.app')

@section('title', 'অর্ডার গ্রহণ করা হয়েছে')

@section('content')
    <section style="background:#fffaf0;border:1px solid #f0e5d1;border-radius:24px;margin:50px auto;max-width:760px;padding:clamp(28px,6vw,60px);text-align:center">
        <p style="color:#348253;font-size:2.5rem;margin:0" aria-hidden="true">✓</p>
        <h1 style="font-size:clamp(1.8rem,4vw,2.7rem);margin:14px 0">আপনার অর্ডারটি গ্রহণ করা হয়েছে</h1>
        <p>ধন্যবাদ, {{ $order->first_name }}। অর্ডার নম্বরটি সংরক্ষণ করুন। ডেলিভারির তথ্য নিশ্চিত করতে আমরা আপনার সঙ্গে ফোনে যোগাযোগ করব।</p>
        <p><strong>অর্ডার নম্বর:</strong> {{ $order->order_id }}</p>
        @foreach ($order->orderDetails as $item)
            <p>{{ $item->title }} — {{ $item->size }} × {{ $item->qty }}</p>
        @endforeach
        <p><strong>সর্বমোট:</strong> {{ setting('CURRENCY_CODE_MIN') ?: '৳' }} {{ number_format((float) $order->total) }}</p>
        <a href="{{ route('home') }}" style="background:#bd8b2f;border-radius:999px;color:#fff;display:inline-block;font-weight:700;margin-top:12px;padding:13px 25px;text-decoration:none">হোমপেজে ফিরে যান</a>
    </section>
@endsection
