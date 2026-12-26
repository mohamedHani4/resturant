<?php

namespace App\Http\Controllers;

class MealController extends Controller
{
    // البيانات من مصفوفة بدون قاعدة بيانات
    private function meals(): array
    {
        return [
            ['id' => 1, 'name' => 'شاورما دجاج', 'category' => 'main', 'price' => 25, 'description' => 'شاورما مع الثومية والمخلل'],
            ['id' => 2, 'name' => 'مقلوبة', 'category' => 'main', 'price' => 60, 'description' => 'أرز مع الدجاج والباذنجان'],
            ['id' => 3, 'name' => 'حمص', 'category' => 'starter', 'price' => 12, 'description' => 'حمص بالطحينة وزيت الزيتون'],
            ['id' => 4, 'name' => 'سلطة فتوش', 'category' => 'starter', 'price' => 15, 'description' => 'خضار طازجة مع خبز محمص'],
            ['id' => 5, 'name' => 'كنافة', 'category' => 'dessert', 'price' => 20, 'description' => 'كنافة نابلسية بالقطر'],
        ];
    }

    public function index()
    {
        return view('meals.index', ['meals' => $this->meals()]);
    }

    public function show(string $id)
    {
        $meal = collect($this->meals())->firstWhere('id', (int) $id);

        if (! $meal) {
            abort(404);
        }

        return view('meals.show', compact('meal'));
    }

    // المطلب الإضافي: الفلترة حسب التصنيف
    public function category(string $name)
    {
        $meals = collect($this->meals())->where('category', $name)->values()->all();

        return view('meals.index', compact('meals'));
    }
}
