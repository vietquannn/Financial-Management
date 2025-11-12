<?php

namespace App\Http\Controllers;

use App\Models\PlannedTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlannedTransactionController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);
        $validatedData['user_id'] = auth()->id();
        PlannedTransaction::create($validatedData);
        return response()->json(['success' => 'Tạo khoản dự kiến thành công!']);
    }

    // Thêm phương thức SHOW: Lấy dữ liệu cho form Sửa
    public function show(PlannedTransaction $plannedTransaction)
    {
        return response()->json($plannedTransaction);
    }

    // Thêm phương thức UPDATE: Cập nhật khoản dự kiến
    public function update(Request $request, PlannedTransaction $plannedTransaction)
    {
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        $plannedTransaction->update($validatedData);

        return response()->json(['success' => 'Cập nhật dự chi thành công!']);
    }

    // Thêm phương thức DESTROY: Xóa khoản dự kiến
    public function destroy(PlannedTransaction $plannedTransaction)
    {
        $plannedTransaction->delete();
        return response()->json(['success' => 'Xóa dự chi thành công!']);
    }
    
    public function pay(Request $request, PlannedTransaction $plannedTransaction)
    {
        $validatedData = $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id'
        ]);

        DB::transaction(function () use ($plannedTransaction, $validatedData) {
            Transaction::create([
                'user_id' => $plannedTransaction->user_id,
                'category_id' => $plannedTransaction->category_id,
                'payment_method_id' => $validatedData['payment_method_id'],
                'type' => $plannedTransaction->type,
                'amount' => $plannedTransaction->amount,
                'description' => $plannedTransaction->description,
                'transaction_date' => now(),
            ]);
            $plannedTransaction->update(['status' => 'completed']);
        });

        return response()->json(['success' => 'Đã ghi nhận giao dịch thành công!']);
    }
}