<?php

namespace App\Http\Controllers;

use App\Models\MonthlyNote;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonthlyNoteController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string',
            'type' => 'required|in:expense,savings',
        ]);

        $userId = auth()->id();
        $currentPeriod = Carbon::now()->format('Y-m');
        $type = $request->input('type', 'expense');

        MonthlyNote::updateOrCreate(
            [
                'user_id' => $userId,
                'period' => $currentPeriod,
                'type' => $type,
            ],
            [
                'content' => $request->input('content', ''),
            ]
        );

        return response()->json(['success' => 'Đã lưu ghi chú!']);
    }
}