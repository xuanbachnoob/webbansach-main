<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Mail\OrderPlaced;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:cod,bank_transfer',
        ]);

        DB::beginTransaction();
        
        try {
            // Tạo đơn hàng
            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'note' => $request->note,
                'total_amount' => $request->total_amount,
                'status' => 'pending'
            ]);

            // Thêm chi tiết đơn hàng
            foreach (session('cart', []) as $id => $details) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'book_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);
            }

            // Xóa giỏ hàng
            session()->forget('cart');

            DB::commit();

            // Gửi email xác nhận
            try {
                Mail::to($order->customer_email)->send(new OrderPlaced($order));
                Log::info('Order confirmation email sent to: ' . $order->customer_email);
            } catch (\Exception $e) {
                Log::error('Failed to send order email: ' . $e->getMessage());
                // Không throw exception để không ảnh hưởng đến việc tạo đơn hàng
            }

            return redirect()->route('order.success')
                           ->with('success', 'Đặt hàng thành công! Vui lòng kiểm tra email để xem chi tiết đơn hàng.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            
            return back()->with('error', 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.')
                        ->withInput();
        }
    }
}