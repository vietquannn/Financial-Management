@extends('layouts.app')

@section('title', 'Quản lý Danh mục')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Quản lý Danh mục</h1>

    <div class="row">
        <!-- Cột Thêm mới -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">Thêm Danh mục mới</h6>
                </div>
                <div class="card-body">
                    <form id="addCategoryForm">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên Danh mục</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Loại</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="expense">Chi</option>
                                <option value="income">Thu</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Thêm mới</button>
                        </div>
                    </form>
                </div>
            </div>
             <div class="alert alert-info mt-3">
                <strong>Lưu ý:</strong> Để sử dụng trang <strong>Báo cáo Tiết kiệm</strong>, bạn cần tạo một danh mục có tên chính xác là "<b>Tiết kiệm</b>" và loại "<b>Chi</b>".
            </div>
        </div>

        <!-- Cột Danh sách -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">Danh sách Danh mục</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="categoriesTable">
                            <thead>
                                <tr>
                                    <th>Tên Danh mục</th>
                                    <th>Loại</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                <tr id="category-{{ $category->id }}">
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        @if($category->type == 'income')
                                            <span class="badge bg-success">Thu</span>
                                        @else
                                            <span class="badge bg-danger">Chi</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm edit-btn" data-id="{{ $category->id }}">Sửa</button>
                                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $category->id }}">Xóa</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">Chưa có danh mục nào.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sửa -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chỉnh sửa Danh mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editCategoryForm">
                    <input type="hidden" id="edit-id" name="id">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="edit-name" class="form-label">Tên Danh mục</label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-type" class="form-label">Loại</label>
                        <select class="form-select" id="edit-type" name="type" required>
                            <option value="expense">Chi</option>
                            <option value="income">Thu</option>
                        </select>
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
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    const baseUrl = "{{ url('categories') }}";

    // Thêm mới
    $('#addCategoryForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert(response.success);
                location.reload();
            },
            error: function(xhr) {
                alert('Đã có lỗi xảy ra. Vui lòng thử lại.');
            }
        });
    });

    // Mở modal sửa
    $('#categoriesTable').on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        $.get(`${baseUrl}/${id}`, function(data) {
            $('#edit-id').val(data.id);
            $('#edit-name').val(data.name);
            $('#edit-type').val(data.type);
            $('#editCategoryModal').modal('show');
        });
    });

    // Cập nhật
    $('#updateBtn').on('click', function() {
        var id = $('#edit-id').val();
        $.ajax({
            url: `${baseUrl}/${id}`,
            method: 'POST', // Using POST with _method='PUT'
            data: $('#editCategoryForm').serialize(),
            success: function(response) {
                alert(response.success);
                location.reload();
            },
            error: function(xhr) {
                alert('Đã có lỗi xảy ra. Vui lòng thử lại.');
            }
        });
    });

    // Xóa
    $('#categoriesTable').on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        if (confirm('Bạn có chắc chắn muốn xóa danh mục này?')) {
            $.ajax({
                url: `${baseUrl}/${id}`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    alert(response.success);
                    location.reload();
                },
                error: function(xhr) {
                    alert('Đã có lỗi xảy ra. Vui lòng thử lại.');
                }
            });
        }
    });
});
</script>
@endsection
