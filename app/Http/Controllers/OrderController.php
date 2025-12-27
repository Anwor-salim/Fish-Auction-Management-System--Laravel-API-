<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\FishPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // عرض كل الطلبات (للمسؤول)
    public function index()
    {
        try {
            $orders = Order::all();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not fetch orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // عرض الطلبات الخاصة بالمستخدم الحالي
    public function myOrders()
    {
        try {
            $orders = Order::where('buyer_id', Auth::id())->get();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not fetch your orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // إنشاء طلب جديد
    public function store(StoreOrderRequest $request)
    {
        try {
            $order = Order::find($request->validated()['fish_post_id']);

            if (!$order) {
                $data = $request->validated();
            if($request->validated()['fish_post_id'] != Auth::id()){
            $data['buyer_id'] = Auth::id();
            $data['status'] = 'pending';

            $order = Order::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);}
            return response()->json([
                'success' => false,
                'message' => 'لايمكنك طلب من اعلاناتك'
                
            ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'لقد تم الطلب  انتظر الرد من الصياد'
                
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // عرض طلب محدد
    public function show($id)
    {
        try {
            $order = Order::find($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // حماية: فقط صاحب الطلب أو المسؤول يمكنه المشاهدة
            if ($order->buyer_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $order
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not fetch order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // تحديث حالة الطلب (للمسؤول)
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        try {
            $order = Order::find($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $order->status = $request->validated()['status'];
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => $order
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not update order status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // حذف طلب
    public function destroy($id)
    {
        try {
            $order = Order::find($id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            // حماية: فقط صاحب الطلب يمكنه الحذف
            if ($order->buyer_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not delete order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
