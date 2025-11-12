<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod; // Sửa 1
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        // Thay thế dòng cũ bằng dòng này
        $payment_methods = PaymentMethod::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('payment_methods.index', compact('payment_methods'));
    }

    public function store(Request $request)
    {
        // Sửa 4: Chỉ cần validate 'name'
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validatedData['user_id'] = auth()->id();

        $paymentMethod = PaymentMethod::create($validatedData); // Sửa 5

        return response()->json([
            'success' => 'Tạo phương thức thành công!',
            'paymentMethod' => $paymentMethod // Sửa 6
        ]);
    }

    public function show(PaymentMethod $paymentMethod)
    {
        // Đảm bảo payment method thuộc về user hiện tại
        if ($paymentMethod->user_id !== auth()->id()) {
            return response()->json(['error' => 'Không tìm thấy phương thức'], 404);
        }
        return response()->json($paymentMethod);
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        // Đảm bảo payment method thuộc về user hiện tại
        if ($paymentMethod->user_id !== auth()->id()) {
            return response()->json(['error' => 'Không có quyền cập nhật'], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $paymentMethod->update($request->only('name'));

        return response()->json(['success' => 'Cập nhật phương thức thành công!']);
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        // Đảm bảo payment method thuộc về user hiện tại
        if ($paymentMethod->user_id !== auth()->id()) {
            return response()->json(['error' => 'Không có quyền xóa'], 403);
        }

        $paymentMethod->delete();

        return response()->json(['success' => 'Xóa phương thức thành công!']);
    }
}