@extends('admin.template')
@section('title', 'Halaman Kelola User')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Halaman Kelola User</h5>
                <div class="d-flex g-2">
                    <button class="btn btn-primary" id="btnAdd">Tambah User</button>
                </div>

            </div>
            <div class="table-responsive">
                <table class="table table-bordered w-100" id="tb_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="userForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="userModalLabel">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#tb_user').DataTable({
                ajax: {
                    url: '{{ route('list-users') }}',
                    dataSrc: 'data',
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN
                    },
                    error: function(xhr, error, thrown) {
                        toastr.error('Gagal Memuat User');
                    }
                },
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + (meta.settings._iDisplayStart || 0) + 1;
                        }
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'address'
                    },
                    {
                        data: 'role'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return `
                                <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                                <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Delete</button>
                            `;
                        }
                    }
                ],
                initComplete: function(settings, json) {
                    if (json && json.message) {
                        toastr.success(json.message);
                    }
                },
                error: function(xhr, error, thrown) {
                    toastr.error('Gagal Memuat User');
                }
            });
            $('#btnAdd').on('click', function() {
                $('#userForm')[0].reset();
                $('#id').val('');
                $('#userModalLabel').text('Tambah User');
                $('#userModal').modal('show');
            });

            $('#userForm').on('submit', function(e) {
                e.preventDefault();
                const id = $('#id').val();
                const url = id ? `/api/users/${id}` : '/api/users';
                const method = id ? 'PUT' : 'POST';
                const formData = $(this).serialize();

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        $('#userModal').modal('hide');
                        $('#tb_user').DataTable().ajax.reload();
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || 'Gagal menyimpan data user';
                        toastr.error(msg);
                    }
                });
            });

            // Edit user
            $('#tb_user').on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        const user = response.data;
                        $('#id').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#phone').val(user.phone);
                        $('#address').val(user.address);
                        $('#role').val(user.role);
                        $('#userModalLabel').text('Edit User');
                        $('#userModal').modal('show');
                    },
                    error: function(xhr) {
                        toastr.error('Gagal memuat data user');
                    }
                });
            });

            // Delete user
            $('#tb_user').on('click', '.btn-delete', function() {
                const id = $(this).data('id');
                if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                    $.ajax({
                        url: `/api/users/${id}`,
                        method: 'DELETE',
                        headers: {
                            'Authorization': 'Bearer ' + API_TOKEN,
                            'Accept': 'application/json'
                        },
                        success: function(response) {
                            $('#tb_user').DataTable().ajax.reload();
                            toastr.success(response.message);
                        },
                        error: function(xhr) {
                            toastr.error('Gagal menghapus user');
                        }
                    });
                }
            });

        });
    </script>
@endpush
