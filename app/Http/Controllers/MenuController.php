<?php

namespace App\Http\Controllers;

use App\Models\MealCategory;
use App\Models\MealOrder;
use App\Models\MealOrderItem;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MenuController extends Controller
{
    /**
     * Show Menu Page
     */
    // public function index()
    // {
    //     $categories = MealCategory::with([
    //         'items' => fn ($q) => $q->where('is_active', 1)
    //     ])->orderBy('id')->get();

    //     return view('Vegbowl.menu', compact('categories'));
    // }
public function index()
 {
     $categories = MenuCategory::where('is_active', 1)
                    ->with(['items' => function($q){
                        $q->where('is_active',1)
                          ->orderBy('display_order');
                    }])
                    ->orderBy('display_order')
                    ->get();

    return view('Vegbowl.menu', compact('categories'));
//     $categories = MealCategory::with([
//         'items' => fn ($q) => $q->where('is_active', 1)
//     ])->orderBy('id')->get();

//     $prices = config('meal_prices'); //  ADD THIS

//     return view('Vegbowl.menu', compact('categories', 'prices'));
}

    /**
     * Store Menu Selection (MULTI WEEK + DAY WISE)
     * ONLY MON–FRI
     * DYNAMIC PRICE
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'plan'       => 'required|string',
            'selections' => 'required|array'
        ]);

        $selections = $request->selections;

        /* ================= PRICE CONFIG ================= */
        $priceConfig = config('meal_prices'); // config/meal_prices.php
        $perDayPrice = $priceConfig[$request->plan]['per_day'] ?? 0;

        /* ================= COUNT ONLY WEEKDAYS ================= */
        $totalDays = 0;

        foreach ($selections as $week) {
            foreach ($week as $day => $categories) {
                if (in_array($day, ['Mon','Tue','Wed','Thu','Fri'])) {
                    $totalDays++;
                }
            }
        }

        $totalAmount = $totalDays * $perDayPrice;

        /* ================= CREATE ORDER ================= */
        $order = MealOrder::create([
            'user_id'    => auth()->id(),
            'plan'       => $request->plan,
            'start_date' => $request->start_date,
            'total_days' => $totalDays,
            'amount'     => $totalAmount,
        ]);

        /* ================= SAVE ITEMS ================= */
        foreach ($selections as $weekName => $days) {

            foreach ($days as $dayName => $categories) {

                // ❌ Skip Sat & Sun completely
                if (!in_array($dayName, ['Mon','Tue','Wed','Thu','Fri'])) {
                    continue;
                }

                foreach ($categories as $categoryName => $items) {

                    $category = MealCategory::where('name', $categoryName)->first();
                    if (!$category) continue;

                    // ❗ Required category validation
                    if (!$category->is_optional && empty($items)) {
                        return back()->with(
                            'error',
                            "{$categoryName} is required for {$dayName} ({$weekName})"
                        );
                    }

                    // ❗ Max items validation
                    if (count($items) > $category->max_items) {
                        return back()->with(
                            'error',
                            "Only {$category->max_items} items allowed in {$categoryName}"
                        );
                    }

                    $offset = $this->dayOffset($weekName, $dayName);

                    foreach ($items as $itemId) {
                        MealOrderItem::create([
                            'meal_order_id' => $order->id,
                            'meal_item_id'  => $itemId,
                            'meal_date'     => Carbon::parse($request->start_date)
                                ->addDays($offset),
                        ]);
                    }
                }
            }
        }

        return redirect()->route('popup');
    }

    /**
     * Calculate date offset (Mon–Fri only logic still works)
     */
    private function dayOffset($week, $day)
    {
        $weekIndex = (int) filter_var($week, FILTER_SANITIZE_NUMBER_INT) - 1;

        $days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

        return ($weekIndex * 7) + array_search($day, $days);
    }

    /**
     * Store Plan & Items into Session (DYNAMIC PRICE)
     */
    public function storePlanSession(Request $request)
    {
        $request->validate([
            'plan_key'   => 'required|string',
            'plan_label' => 'required|string',
            'items'      => 'required|array',
            'amount'     => 'required|numeric',
            'total_days' => 'required|numeric',
        ]);

        session([
            'cart' => [
                'plan_key'   => $request->plan_key,
                'plan_label' => $request->plan_label,
                'price'      => $request->amount,     // ✅ dynamic
                'total_days' => $request->total_days, // ✅ dynamic
                'items'      => $request->items,
            ]
        ]);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Cart Page
     */
    public function cart()
    {
        $cart = session('cart');

        if (!$cart) {
            return redirect()->route('meals');
        }

        return view('Vegbowl.shopping', compact('cart'));
    }


}
