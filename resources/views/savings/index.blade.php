@extends('layouts.app')

@section('title', 'Báo cáo Tiết kiệm')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Báo cáo Tiết kiệm</h1>
    </div>

    @if(!$savingsCategoryExists)
        <div class="alert alert-warning text-center">
            Bạn cần tạo một Danh mục có tên chính xác là "<b>Tiết kiệm</b>" và loại "<b>Chi</b>" để sử dụng chức năng này.
        </div>
    @else
        <div class="row">
            <!-- Cột Tổng hợp -->
            <div class="col-md-5">
                <h5 class="mb-3">Tổng hợp Tiết kiệm</h5>
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5">TỔNG TIỀN ĐÃ TIẾT KIỆM</span>
                            <span class="fs-4 fw-bold text-success">{{ number_format($totalSavings, 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                </div>
                
                <h6 class="mt-4">Tổng hợp theo mục tiêu:</h6>
                @if($savingsByGoal->isEmpty())
                    <p class="text-muted">Chưa có mục tiêu nào. Hãy thêm giao dịch "Tiết kiệm" với nội dung (ghi chú) để tạo mục tiêu.</p>
                @else
                    <ul class="list-group">
                        @foreach($savingsByGoal as $goal)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $goal->description }}
                            <span class="badge bg-primary rounded-pill">{{ number_format($goal->total_amount, 0, ',', '.') }} đ</span>
                        </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Cột Lịch sử -->
            <div class="col-md-7">
                <h5 class="mb-3">Lịch sử Tiết kiệm</h5>
                <div style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm table-striped table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Ngày</th>
                                <th>Nội dung (Mục tiêu)</th>
                                <th class="text-end">Số tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($savingsHistory as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d/m/Y') }}</td>
                                <td>{{ $item->description ?: '(Không có mục tiêu)' }}</td>
                                <td class="text-end">{{ number_format($item->amount, 0, ',', '.') }} đ</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Chưa có giao dịch tiết kiệm nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Phần Ghi chú (Luôn hiển thị) -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ghi chú Tiết kiệm</h5>
                </div>
                <div class="card-body">
                    <form id="savingsNoteForm">
                        <div class="mb-3">
                            <label for="savings-note-content" class="form-label fw-bold">Ghi chú</label>
                            <textarea name="content" id="savings-note-content" class="form-control" rows="6"
                                placeholder="Nhập các ghi chú về tiết kiệm, mục tiêu, kế hoạch...">{{ $savingsNote->content ?? '' }}</textarea>
                        </div>
                        <div class="text-end">
                            <span id="savings-note-save-status" class="text-success me-3" style="display: none;">Đã lưu!</span>
                            <button type="button" class="btn btn-primary" id="saveSavingsNoteBtn">Lưu Ghi chú</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var noteSaveUrl = '{{ route("monthly_notes.store") }}';

            // Lưu ghi chú tiết kiệm
            $('#saveSavingsNoteBtn').on('click', function () {
                var content = $('#savings-note-content').val();
                
                $.ajax({
                    url: noteSaveUrl,
                    type: 'POST',
                    data: { 
                        content: content,
                        type: 'savings'
                    },
                    success: function (response) {
                        $('#savings-note-save-status').fadeIn().delay(2000).fadeOut();
                    },
                    error: function (xhr) {
                        alert('Lỗi khi lưu ghi chú. Vui lòng thử lại.');
                    }
                });
            });
        });
    </script>
@endsection