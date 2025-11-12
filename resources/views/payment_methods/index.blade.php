@extends('layouts.app')

@section('title', 'Quản lý Phương thức')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Quản lý Phương thức</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Thêm mới</button>
    </div>

    <div id="alert-zone"></div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" data-url="{{ route('payment_methods.index') }}">
            <thead class="table-dark">
                <tr>
                    <th width="100px">STT</th>
                    <th>Tên Phương thức</th>
                    <th width="180px">Hành động</th>
                </tr>
            </thead>
        <tbody>
            @foreach ($payment_methods as $method)
                <tr id="row-{{ $method->id }}">
                    <td>{{ $loop->iteration }}</td>
                    <td class="name">{{ $method->name }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $method->id }}">Sửa</button>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $method->id }}">Xóa</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
        </table>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm Phương thức mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addForm">
                        <div class="mb-3">
                            <label for="add-name" class="form-label">Tên Phương thức</label>
                            <input type="text" name="name" class="form-control" id="add-name" placeholder="Ví dụ: Tiền mặt">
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
    <!-- End Add Modal -->

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa Phương thức</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="mb-3">
                            <label for="edit-name" class="form-label">Tên Phương thức</label>
                            <input type="text" name="name" class="form-control" id="edit-name">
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
    <!-- End Edit Modal -->
@endsection
@section('scripts')
    <script>
        $(document).ready(function () {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            var baseUrl = $('table').data('url');
            var storeUrl = '{{ route("payment_methods.store") }}';

            $('#saveBtn').on('click', function () {
                $.ajax({
                    url: storeUrl, 
                    type: 'POST', 
                    data: $('#addForm').serialize(),
                    success: function (response) { 
                        $('#addModal').modal('hide');
                        $('#addForm')[0].reset();
                        location.reload(); 
                    },
                    error: function (xhr) { 
                        if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                            alert('Lỗi: ' + xhr.responseJSON.errors.name[0]); 
                        } else {
                            alert('Lỗi: Không thể thêm phương thức. Vui lòng thử lại.');
                        }
                    }
                });
            });

            $('tbody').on('click', '.edit-btn', function () {
                var id = $(this).data('id');
                $.get(baseUrl + '/' + id, function (data) {
                    $('#edit-id').val(data.id);
                    $('#edit-name').val(data.name);
                    $('#editModal').modal('show');
                });
            });

            $('#updateBtn').on('click', function () {
                var id = $('#edit-id').val();
                $.ajax({
                    url: baseUrl + '/' + id, 
                    type: 'PUT', 
                    data: $('#editForm').serialize(),
                    success: function (response) { 
                        $('#editModal').modal('hide');
                        location.reload(); 
                    },
                    error: function (xhr) { 
                        if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.name) {
                            alert('Lỗi: ' + xhr.responseJSON.errors.name[0]); 
                        } else {
                            alert('Lỗi khi cập nhật. Vui lòng thử lại.'); 
                        }
                    }
                });
            });

            $('tbody').on('click', '.delete-btn', function () {
                var id = $(this).data('id');
                if (confirm('Bạn có chắc chắn muốn xóa?')) {
                    $.ajax({
                        url: baseUrl + '/' + id, type: 'DELETE',
                        success: function (response) { location.reload(); }
                    });
                }
            });
        });
    </script>
@endsection