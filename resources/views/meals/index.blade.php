@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <h1 class="mb-3">قائمة الطعام</h1>

    <div class="mb-3">
        <a class="btn btn-sm btn-outline-success" href="{{ route('meals.index') }}">الكل</a>
        @foreach (['main' => 'أطباق رئيسية', 'starter' => 'مقبلات', 'dessert' => 'حلويات'] as $key => $label)
            <a class="btn btn-sm btn-outline-success" href="{{ route('meals.category', $key) }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr><th>#</th><th>الاسم</th><th>السعر</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($meals as $meal)
                    <tr class="{{ $loop->first ? 'table-warning' : '' }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $meal['name'] }}
                            @if ($meal['price'] < 50)
                                <span class="badge bg-danger">عرض خاص</span>
                            @endif
                        </td>
                        <td>{{ $meal['price'] }} شيكل</td>
                        <td><a class="btn btn-success btn-sm" href="{{ route('meals.show', $meal['id']) }}">التفاصيل</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">لا يوجد عناصر حالياً</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
