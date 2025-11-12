<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\PlannedTransaction;
use App\Models\MonthlyNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Thư viện xử lý ngày tháng của Laravel

class TransactionController extends Controller
{
    public function index(Request $request) // Thêm Request $request vào đây
    {
        // 1. Lấy tháng và năm từ request, nếu không có thì lấy tháng/năm hiện tại
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);

        // 2. Tạo đối tượng Carbon cho ngày đã chọn để dễ dàng tính toán
        $selectedDate = Carbon::createFromDate($year, $month, 1);

        // 3. Cập nhật tất cả các truy vấn để dùng ngày đã chọn
        $userId = auth()->id();
        $startOfMonth = $selectedDate->clone()->startOfMonth();
        $endOfMonth = $selectedDate->clone()->endOfMonth();

        // Tính số dư đầu tháng (tính từ trước đến trước ngày đầu của tháng đã chọn)
        $beginningBalance = Transaction::where('user_id', $userId)
            ->where('transaction_date', '<', $startOfMonth)
            ->get()->sum(fn($tx) => $tx->type === 'income' ? $tx->amount : -$tx->amount);

        // Lấy giao dịch trong tháng đã chọn
        $transactions = Transaction::with('category', 'paymentMethod')
            ->where('user_id', $userId)
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->latest('transaction_date')->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $endingBalance = $beginningBalance + $totalIncome - $totalExpense;

        // Dự thu/Dự chi không đổi vì nó là các khoản đang chờ, không phụ thuộc tháng
        $plannedExpenses = PlannedTransaction::with('category')->where('user_id', $userId)->where('status', 'pending')->where('type', 'expense')->get();
        $plannedIncomes = PlannedTransaction::with('category')->where('user_id', $userId)->where('status', 'pending')->where('type', 'income')->get();
        $totalPlannedExpense = $plannedExpenses->sum('amount');
        $totalPlannedIncome = $plannedIncomes->sum('amount');

        // Lấy Ghi chú chi tiêu của tháng đã chọn
        $monthlyNote = MonthlyNote::where('user_id', $userId)
            ->where('period', $selectedDate->format('Y-m'))
            ->where('type', 'expense')
            ->first();

        $categories = Category::where('user_id', $userId)->get();
        $payment_methods = PaymentMethod::where('user_id', $userId)->get();

        // 4. Tạo link cho tháng trước và tháng sau
        $prevMonth = $selectedDate->clone()->subMonth();
        $nextMonth = $selectedDate->clone()->addMonth();

        $prevMonthLink = route('transactions.index', ['year' => $prevMonth->year, 'month' => $prevMonth->month]);
        $nextMonthLink = route('transactions.index', ['year' => $nextMonth->year, 'month' => $nextMonth->month]);

        // 5. Truyền tất cả các biến cần thiết sang view
        return view('transactions.index', compact(
            'transactions',
            'categories',
            'payment_methods',
            'monthlyNote',
            'beginningBalance',
            'totalIncome',
            'totalExpense',
            'endingBalance',
            'plannedExpenses',
            'plannedIncomes',
            'totalPlannedExpense',
            'totalPlannedIncome',
            'selectedDate'
        ));
    }
    public function savingsReport()
    {
        // Lấy ID người dùng đang đăng nhập
        $userId = auth()->id();

        // Lọc danh mục "Tiết kiệm" CỦA NGƯỜI DÙNG NÀY
        $savingsCategoryIds = Category::where('user_id', $userId)
            ->where('name', 'Tiết kiệm')
            ->pluck('id');

        $savingsHistory = collect();
        $totalSavings = 0;
        $savingsByGoal = collect();

        if ($savingsCategoryIds->isNotEmpty()) {
            // Lọc lịch sử tiết kiệm CỦA NGƯỜI DÙNG NÀY
            $savingsHistory = Transaction::with('category', 'paymentMethod')
                ->where('user_id', $userId)
                ->whereIn('category_id', $savingsCategoryIds)
                ->latest('transaction_date')->get();

            $totalSavings = $savingsHistory->sum('amount');

            $savingsByGoal = DB::table('transactions')
                ->select('description', DB::raw('SUM(amount) as total_amount'))
                ->where('user_id', $userId)
                // Sửa ở đây: Dùng whereIn
                ->whereIn('category_id', $savingsCategoryIds)
                ->whereNotNull('description')->where('description', '!=', '')
                ->groupBy('description')->orderBy('total_amount', 'desc')->get();
        }

        // Để view biết có nên hiển thị cảnh báo hay không
        $savingsCategoryExists = $savingsCategoryIds->isNotEmpty();

        // Lấy ghi chú tiết kiệm của tháng hiện tại
        $currentPeriod = Carbon::now()->format('Y-m');
        $savingsNote = MonthlyNote::where('user_id', $userId)
            ->where('period', $currentPeriod)
            ->where('type', 'savings')
            ->first();

        return view('savings.index', compact(
            'savingsCategoryExists',
            'savingsHistory',
            'totalSavings',
            'savingsByGoal',
            'savingsNote'
        ));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'transaction_date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validatedData['user_id'] = auth()->id();// Tạm thời

        Transaction::create($validatedData);

        return response()->json(['success' => 'Tạo giao dịch thành công!']);
    }

    public function show(Transaction $transaction)
    {
        // Trả về dữ liệu để đổ vào form sửa
        return response()->json($transaction);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validatedData = $request->validate([
            'transaction_date' => 'required|date',
            'type' => 'required|in:income,expense',
            'category_id' => 'required|exists:categories,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $transaction->update($validatedData);

        return response()->json(['success' => 'Cập nhật giao dịch thành công!']);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(['success' => 'Xóa giao dịch thành công!']);
    }
}