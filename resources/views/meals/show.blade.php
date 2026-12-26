@extends('layouts.app')

@section('title', $meal['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $meal['name'] }}</h1>
            <p>الرقم: {{ $meal['id'] }}</p>
            <p>التصنيف: {{ ['main' => 'أطباق رئيسية', 'starter' => 'مقبلات', 'dessert' => 'حلويات'][$meal['category']] }}</p>
            <p>السعر: {{ $meal['price'] }} شيكل</p>
            <p>الوصف: {{ $meal['description'] }}</p>
            <a class="btn btn-secondary" href="{{ route('meals.index') }}">رجوع للقائمة</a>
        </div>
    </div>
@endsection
