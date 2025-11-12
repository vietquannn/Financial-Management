@extends('layouts.app')

@section('title', 'Dashboard Tài chính')

@section('content')
    <!-- TIÊU ĐỀ VÀ BỘ CHỌN THÁNG/NĂM -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard Tài chính</h1>
        <form action="{{ route('transactions.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="month" class="form-select" style="width: 120px;">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $selectedDate->month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                @endfor
            </select>
            <select name="year" class="form-select" style="width: 100px;">
                @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ $selectedDate->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-secondary">Xem</button>
        </form>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Thêm Giao dịch</button>
    </div>

    <!-- KHU VỰC TỔNG QUAN -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light"><h5 class="mb-0">Tổng quan - Tháng {{ $selectedDate->format('m/Y') }}</h5></div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col"><h6 class="text-uppercase text-muted">Số dư đầu tháng</h6><h4 class="fw-bold">{{ number_format($beginningBalance, 0, ',', '.') }} đ</h4></div>
                <div class="col"><h6 class="text-uppercase text-muted">Tổng Thu</h6><h4 class="fw-bold text-success">+ {{ number_format($totalIncome, 0, ',', '.') }} đ</h4></div>
                <div class="col"><h6 class="text-uppercase text-muted">Tổng Chi</h6><h4 class="fw-bold text-danger">- {{ number_format($totalExpense, 0, ',', '.') }} đ</h4></div>
                <div class="col"><h6 class="text-uppercase text-muted">Số dư cuối tháng</h6><h4 class="fw-bold text-primary">{{ number_format($endingBalance, 0, ',', '.') }} đ</h4></div>
            </div>
            <hr>
            <div class="row text-center pt-2">
                 <div class="col offset-md-3"><h6 class="text-uppercase text-muted">Tổng Dự thu</h6><h4 class="fw-bold text-info">{{ number_format($totalPlannedIncome, 0, ',', '.') }} đ</h4></div>
                 <div class="col"><h6 class="text-uppercase text-muted">Tổng Dự chi</h6><h4 class="fw-bold text-warning">{{ number_format($totalPlannedExpense, 0, ',', '.') }} đ</h4></div>
            </div>
        </div>
    </div>

    <!-- KHU VỰC CÁC TAB -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-tab-pane"
                type="button" role="tab">Lịch sử Giao dịch</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="planned-expense-tab" data-bs-toggle="tab"
                data-bs-target="#planned-expense-tab-pane" type="button" role="tab">Dự chi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="planned-income-tab" data-bs-toggle="tab" data-bs-target="#planned-income-tab-pane"
                type="button" role="tab">Dự thu</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes-tab-pane" type="button"
                role="tab">Ghi chú</button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <!-- NỘI DUNG TAB 1: LỊCH SỬ GIAO DỊCH -->
        <div class="tab-pane fade show active" id="history-tab-pane" role="tabpanel">
            <div class="card border-top-0">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Ngày</th>
                                <th>Loại</th>
                                <th>Số Tiền</th>
                                <th>Danh mục</th>
                                <th>Phương thức</th>
                                <th>Nội dung</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr id="row-{{ $transaction->id }}">
                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                                    </td>
                                    <td>@if ($transaction->type == 'income')<span class="badge bg-success">Thu</span>@else<span
                                    class="badge bg-danger">Chi</span>@endif</td>
                                    <td class="text-end fw-bold">{{ number_format($transaction->amount, 0, ',', '.') }}
                                        đ</td>
                                    <td>{{ $transaction->category->name ?? 'N/A' }}</td>
                                    <td>{{ $transaction->paymentMethod->name ?? 'N/A' }}</td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm edit-btn"
                                            data-id="{{ $transaction->id }}">Sửa</button>
                                        <button class="btn btn-danger btn-sm delete-btn"
                                            data-id="{{ $transaction->id }}">Xóa</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Chưa có giao dịch nào trong tháng này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- NỘI DUNG TAB 2: DỰ CHI -->
        <div class="tab-pane fade" id="planned-expense-tab-pane" role="tabpanel">
            <div class="card border-top-0">
                <div class="card-body">
                    <div class="text-end mb-3">
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#addPlannedModal"
                            data-type="expense">Thêm Dự chi</button>
                    </div>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nội dung</th>
                                <th>Danh mục</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-center" style="width: 220px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plannedExpenses as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td><span class="badge bg-secondary">{{ $item->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($item->amount, 0, ',', '.') }} đ</td>
                                    <td class="text-center">
                                        <button class="btn btn-success btn-sm pay-btn" data-id="{{ $item->id }}"
                                            data-type="expense">Trả tiền</button>
                                        <button class="btn btn-warning btn-sm edit-planned-btn"
                                            data-id="{{ $item->id }}">Sửa</button>
                                        <button class="btn btn-danger btn-sm delete-planned-btn"
                                            data-id="{{ $item->id }}">Xóa</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Không có khoản dự chi nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="2" class="text-end">TỔNG DỰ CHI:</th>
                                <th class="text-end text-danger fs-5">
                                    {{ number_format($totalPlannedExpense, 0, ',', '.') }} đ
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- NỘI DUNG TAB 3: DỰ THU (MỚI) -->
        <div class="tab-pane fade" id="planned-income-tab-pane" role="tabpanel">
            <div class="card border-top-0">
                <div class="card-body">
                    <div class="text-end mb-3">
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#addPlannedModal"
                            data-type="income">Thêm Dự thu</button>
                    </div>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nội dung</th>
                                <th>Danh mục</th>
                                <th class="text-end">Số tiền</th>
                                <th class="text-center" style="width: 220px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plannedIncomes as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td><span class="badge bg-secondary">{{ $item->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($item->amount, 0, ',', '.') }} đ</td>
                                    <td class="text-center">
                                        <button class="btn btn-success btn-sm pay-btn" data-id="{{ $item->id }}"
                                            data-type="income">Nhận tiền</button>
                                        <button class="btn btn-warning btn-sm edit-planned-btn"
                                            data-id="{{ $item->id }}">Sửa</button>
                                        <button class="btn btn-danger btn-sm delete-planned-btn"
                                            data-id="{{ $item->id }}">Xóa</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Không có khoản dự thu nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="2" class="text-end">TỔNG DỰ THU:</th>
                                <th class="text-end text-success fs-5">
                                    {{ number_format($totalPlannedIncome, 0, ',', '.') }} đ
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- NỘI DUNG TAB 4: GHI CHÚ (MỚI) -->
        <div class="tab-pane fade" id="notes-tab-pane" role="tabpanel">
            <div class="card border-top-0">
                <div class="card-body">
                    <form id="noteForm">
                        <input type="hidden" name="type" value="expense">
                        <div class="mb-3">
                            <label for="monthly-note-content" class="form-label fw-bold">Ghi chú cho tháng
                                này</label>
                            <textarea name="content" id="monthly-note-content" class="form-control" rows="8"
                                placeholder="Nhập các ghi chú, kế hoạch quan trọng...">{{ $monthlyNote->content ?? '' }}</textarea>
                        </div>
                        <div class="text-end">
                            <span id="note-save-status" class="text-success me-3" style="display: none;">Đã
                                lưu!</span>
                            <button type="button" class="btn btn-primary" id="saveNoteBtn">Lưu Ghi chú</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- ======================= CÁC MODALS ======================= -->
    <!-- Modal Thêm Giao dịch -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm Giao dịch mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="add-transaction_date" class="form-label">Ngày</label>
                                <input type="date" name="transaction_date" class="form-control" id="add-transaction_date"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="add-amount" class="form-label">Số tiền</label>
                                <input type="number" name="amount" class="form-control" id="add-amount" placeholder="0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="add-type" class="form-label">Loại giao dịch</label>
                                <select name="type" class="form-select" id="add-type">
                                    <option value="expense">Chi</option>
                                    <option value="income">Thu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="add-category_id" class="form-label">Danh mục</label>
                                <select name="category_id" class="form-select" id="add-category_id" disabled>
                                    <option value="">-- Vui lòng chọn Loại Giao dịch --</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="add-payment_method_id" class="form-label">Phương thức</label>
                            <select name="payment_method_id" class="form-select" id="add-payment_method_id">
                                @foreach ($payment_methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="add-description" class="form-label">Nội dung (Ghi chú)</label>
                            <textarea name="description" class="form-control" id="add-description" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" id="saveBtn">Lưu</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa Giao dịch</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-transaction_date" class="form-label">Ngày</label>
                                <input type="date" name="transaction_date" class="form-control" id="edit-transaction_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-amount" class="form-label">Số tiền</label>
                                <input type="number" name="amount" class="form-control" id="edit-amount">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-type" class="form-label">Loại giao dịch</label>
                                <select name="type" class="form-select" id="edit-type">
                                    <option value="expense">Chi</option>
                                    <option value="income">Thu</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-category_id" class="form-label">Danh mục</label>
                                <select name="category_id" class="form-select" id="edit-category_id"></select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit-payment_method_id" class="form-label">Phương thức</label>
                            <select name="payment_method_id" class="form-select" id="edit-payment_method_id">
                                @foreach ($payment_methods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-description" class="form-label">Nội dung (Ghi chú)</label>
                            <textarea name="description" class="form-control" id="edit-description" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" id="updateBtn">Cập nhật</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Dự kiến -->
    <div class="modal fade" id="addPlannedModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPlannedModalTitle">Thêm khoản dự kiến</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addPlannedForm">
                        <input type="hidden" name="type" id="planned-type">
                        <div class="mb-3"><label class="form-label">Nội dung</label><input type="text" name="description"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Số tiền</label><input type="number" name="amount"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Danh mục</label><select name="category_id"
                                class="form-select" id="planned-category_id" required></select></div>
                    </form>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Đóng</button><button type="button" class="btn btn-primary"
                        id="savePlannedBtn">Lưu</button></div>
            </div>
        </div>
    </div>

    <!-- Modal Sửa Dự kiến -->
    <div class="modal fade" id="editPlannedModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPlannedModalTitle">Sửa khoản dự kiến</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editPlannedForm">
                        <input type="hidden" id="edit-planned-id">
                        <div class="mb-3"><label class="form-label">Nội dung</label><input type="text" name="description"
                                id="edit-planned-description" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Số tiền</label><input type="number" name="amount"
                                id="edit-planned-amount" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Danh mục</label><select name="category_id"
                                class="form-select" id="edit-planned-category_id" required></select></div>
                    </form>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Đóng</button><button type="button" class="btn btn-primary"
                        id="updatePlannedBtn">Cập nhật</button></div>
            </div>
        </div>
    </div>

    <!-- Modal Trả tiền -->
    <div class="modal fade" id="payModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="payModalTitle">Xác nhận giao dịch</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Chọn phương thức để ghi nhận giao dịch này:</p>
                    <form id="payForm">
                        <div class="mb-3">
                            <label class="form-label">Phương thức</label>
                            <select name="payment_method_id" class="form-select" required>
                                @foreach($payment_methods as $method)<option value="{{ $method->id }}">
                                    {{ $method->name }}
                                </option>@endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Hủy</button><button type="button" class="btn btn-success"
                        id="confirmPayBtn">Xác nhận</button></div>
            </div>
        </div>
    </div>
@endsection
<!-- ======================= JAVASCRIPT ======================= -->
@section('scripts')
    <script>
        // --- CÁC HÀM VÀ BIẾN CHUNG ---
        const allCategories = @json($categories);
        function updateCategoryOptions(type, categorySelectElement, selectedCategoryId = null) {
            const filteredCategories = allCategories.filter(category => category.type === type);
            const $select = $(categorySelectElement);
            $select.empty();
            if (filteredCategories.length > 0) {
                $select.prop('disabled', false).append('<option value="">-- Chọn danh mục --</option>');
                filteredCategories.forEach(category => $select.append(`<option value="${category.id}">${category.name}</option>`));
                if (selectedCategoryId) $select.val(selectedCategoryId);
            } else {
                $select.prop('disabled', true).append('<option value="">-- Không có danh mục phù hợp --</option>');
            }
        }

        $(document).ready(function () {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            // --- CODE ĐỂ NHỚ TAB ---
            var hash = window.location.hash;
            if (hash) {
                var triggerEl = document.querySelector('.nav-tabs button[data-bs-target="' + hash + '"]');
                if (triggerEl) {
                    var tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
            $('.nav-tabs button').on('shown.bs.tab', function (event) {
                var hash = $(event.target).data('bs-target');
                history.pushState(null, null, hash);
            });

            // --- CÁC BIẾN URL ---
            var transactionBaseUrl = "{{ route('transactions.index') }}";
            var plannedTransactionBaseUrl = "{{ route('planned_transactions.store') }}";
            var noteSaveUrl = "{{ route('monthly_notes.store') }}";

            // ======================= CODE CHO GIAO DỊCH =======================
            // Mở modal Thêm
            $('#addModal').on('shown.bs.modal', function () {
                updateCategoryOptions($('#add-type').val(), '#add-category_id');
            });
            $('#add-type').on('change', function () {
                updateCategoryOptions($(this).val(), '#add-category_id');
            });

            // Lưu Giao dịch mới
            $('#saveBtn').on('click', function () {
                $.ajax({
                    url: transactionBaseUrl, type: 'POST', data: $('#addForm').serialize(),
                    success: function (response) { location.reload(); },
                    error: function (xhr) {
                        let errorMsg = 'Đã có lỗi xảy ra.\n';
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            errorMsg = 'Vui lòng kiểm tra lại thông tin:\n';
                            $.each(errors, function (key, value) { errorMsg += `- ${value[0]}\n`; });
                        }
                        alert(errorMsg);
                    }
                });
            });

            // Mở modal Sửa
            $('tbody').on('click', '.edit-btn', function () {
                var id = $(this).data('id');
                $.get(`${transactionBaseUrl}/${id}`, function (data) {
                    $('#edit-id').val(data.id);
                    $('#edit-transaction_date').val(data.transaction_date);
                    $('#edit-amount').val(data.amount);
                    $('#edit-type').val(data.type);
                    $('#edit-payment_method_id').val(data.payment_method_id);
                    $('#edit-description').val(data.description);
                    updateCategoryOptions(data.type, '#edit-category_id', data.category_id);
                    $('#editModal').modal('show');
                });
            });
            $('#edit-type').on('change', function () {
                updateCategoryOptions($(this).val(), '#edit-category_id');
            });

            // Cập nhật Giao dịch
            $('#updateBtn').on('click', function () {
                var id = $('#edit-id').val();
                $.ajax({
                    url: `${transactionBaseUrl}/${id}`, type: 'PUT', data: $('#editForm').serialize(),
                    success: function (response) { location.reload(); },
                    error: function (xhr) { alert('Lỗi: Không thể cập nhật giao dịch.'); }
                });
            });

            // Xóa Giao dịch
            $('tbody').on('click', '.delete-btn', function () {
                var id = $(this).data('id');
                if (confirm('Bạn có chắc chắn muốn xóa giao dịch này?')) {
                    $.ajax({ url: `${transactionBaseUrl}/${id}`, type: 'DELETE', success: function (response) { location.reload(); } });
                }
            });

            // ======================= CODE CHO DỰ KIẾN =======================
            var currentPayId = null;

            // Mở modal Thêm
            $('#addPlannedModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget), type = button.data('type'), modal = $(this);
                modal.find('#planned-type').val(type);
                modal.find('.modal-title').text(type === 'expense' ? 'Thêm Dự chi' : 'Thêm Dự thu');
                updateCategoryOptions(type, '#planned-category_id');
            });
            $('#savePlannedBtn').on('click', function () {
                $.ajax({ url: plannedTransactionBaseUrl, type: 'POST', data: $('#addPlannedForm').serialize(), success: () => location.reload(), error: () => alert('Vui lòng điền đủ thông tin.') });
            });

            // Mở modal Sửa
            $('tbody').on('click', '.edit-planned-btn', function () {
                var id = $(this).data('id');
                $.get(`${plannedTransactionBaseUrl}/${id}`, function (data) {
                    $('#edit-planned-id').val(data.id);
                    $('#edit-planned-description').val(data.description);
                    $('#edit-planned-amount').val(data.amount);
                    updateCategoryOptions(data.type, '#edit-planned-category_id', data.category_id);
                    $('#editPlannedModal').modal('show');
                });
            });
            $('#updatePlannedBtn').on('click', function () {
                var id = $('#edit-planned-id').val();
                $.ajax({ url: `${plannedTransactionBaseUrl}/${id}`, type: 'PUT', data: $('#editPlannedForm').serialize(), success: () => location.reload(), error: () => alert('Lỗi: Không thể cập nhật.') });
            });

            // Xóa Dự kiến
            $('tbody').on('click', '.delete-planned-btn', function () {
                var id = $(this).data('id');
                if (confirm('Bạn có chắc muốn xóa khoản dự kiến này?')) {
                    $.ajax({ url: `${plannedTransactionBaseUrl}/${id}`, type: 'DELETE', success: () => location.reload(), error: () => alert('Lỗi: Không thể xóa.') });
                }
            });

            // Mở modal Trả tiền / Nhận tiền
            $('tbody').on('click', '.pay-btn', function () {
                currentPayId = $(this).data('id');
                var type = $(this).data('type');
                $('#payModalTitle').text(type === 'expense' ? 'Xác nhận Trả tiền' : 'Xác nhận Nhận tiền');
                $('#confirmPayBtn').text(type === 'expense' ? 'Xác nhận Trả' : 'Xác nhận Nhận');
                $('#payModal').modal('show');
            });
            $('#confirmPayBtn').on('click', function () {
                $.ajax({ url: `${plannedTransactionBaseUrl}/${currentPayId}/pay`, type: 'POST', data: $('#payForm').serialize(), success: () => location.reload(), error: () => alert('Lỗi! Không thể ghi nhận giao dịch.') });
            });

            // ======================= CODE CHO GHI CHÚ =======================
            var noteSaveStatus = $('#note-save-status');
            var noteSaveTimeout;
            $('#saveNoteBtn').on('click', function () {
                var btn = $(this);
                btn.prop('disabled', true).text('Đang lưu...');
                $.ajax({
                    url: noteSaveUrl,
                    type: 'POST',
                    data: $('#noteForm').serialize(),
                    success: function (response) {
                        clearTimeout(noteSaveTimeout);
                        noteSaveStatus.fadeIn();
                        noteSaveTimeout = setTimeout(() => noteSaveStatus.fadeOut(), 3000);
                    },
                    error: function () { alert('Lỗi: Không thể lưu ghi chú.'); },
                    complete: function () { btn.prop('disabled', false).text('Lưu Ghi chú'); }
                });
            });
        });
    </script>
@endsection