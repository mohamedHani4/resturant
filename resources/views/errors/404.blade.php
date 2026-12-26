@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-1">404</h1>
        <p>الصفحة غير موجودة</p>
        <a class="btn btn-success" href="{{ route('home') }}">العودة للرئيسية</a>
    </div>
@endsection
