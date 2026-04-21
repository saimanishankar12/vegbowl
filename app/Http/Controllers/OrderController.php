<?php

namespace App\Http\Controllers;

use App\Models\MealOrder;
use App\Models\MealOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'items' => 'required|array',
            'start_date' => 'required|date',
            'total_amount' => 'required|numeric'
        ]);

        DB::beginTransaction();

        try {


            $order = MealOrder::create([
                'user_id' => auth()->id() ?? 1, // temp
                'start_date' => $request->start_date,
                'total_days' => 30,
                'amount' => $request->total_amount,
                'taste_preference' => null,
            ]);

            // Create Order Items
            foreach ($request->items as $item) {
                MealOrderItem::create([
                    'meal_order_id' => $order->id,
                    'meal_item_id' => $item['meal_item_id'],
                    'meal_date' => $item['meal_date'],
                ]);
            }

            // DB::commit();

            // return redirect()->route('order.success', $order->id);

            DB::commit();

// Redirect to payment page
return redirect()->route('payment.page', $order->id);


        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function success($id)
    {
        $order = MealOrder::with('items')->findOrFail($id);
        return view('Vegbowl.order-success', compact('order'));
    }

    
}
