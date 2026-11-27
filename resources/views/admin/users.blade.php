@extends('admin.template')

@section('title', 'Admin Web Profile - Data Users')

@section('content')
    <div class="page-title">
        <h1>Data Users</h1>
        <button type="button" class="btn btn-primary" id="tambah">Tambah User</button>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table id="tabelUsers" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal Bootstrap untuk tambah / edit -->
    <div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="formUser">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModal">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label w-100">Name <input name="name" class="form-control" required></label>
                    <label class="form-label w-100">Username (untuk login) <input name="username" class="form-control" autocomplete="off"></label>
                    <label class="form-label w-100">Email <input type="email" name="email" class="form-control" required></label>
                    <label class="form-label w-100">Phone <input name="phone" class="form-control"></label>
                    <label class="form-label w-100">Address <input name="address" class="form-control"></label>
                    <label class="form-label w-100">Role
                        <select name="role" class="form-select">
                            <option value="user">user</option>
                            <option value="admin">admin</option>
                        </select>
                    </label>
                    <label class="form-label w-100"><span id="labelPassword">Password</span>
                        <input type="password" name="password" class="form-control" autocomplete="new-password">
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    const urlDasar = @json(route('admin.users.store'));
    const modal = new bootstrap.Modal('#modalUser');
    const form = document.getElementById('formUser');
    let idEdit = null;

    // Kirim token CSRF di setiap request AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), 'Accept': 'application/json' }
    });

    // render.text() mencegah isi data dijalankan sebagai HTML
    const teks = $.fn.dataTable.render.text();

    const tabel = $('#tabelUsers').DataTable({
        ajax: { url: @json(route('admin.users.list')), cache: false },
        columns: [
            { data: null, render: (d, t, r, meta) => meta.row + 1 },
            { data: 'name', render: teks },
            { data: 'email', render: teks },
            { data: 'phone', defaultContent: '', render: teks },
            { data: 'address', defaultContent: '', render: teks },
            { data: 'role', defaultContent: '', render: teks },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-nowrap',
                render: () => '<button class="btn btn-warning btn-sm edit">Edit</button> ' +
                              '<button class="btn btn-danger btn-sm hapus">Delete</button>'
            }
        ]
    });

    // Notifikasi setelah data pertama kali masuk
    tabel.one('xhr', (e, settings, json) => { if (json) toastr.success(json.message); });

    function pesanGagal(xhr) {
        const j = xhr.responseJSON || {};
        const pesan = j.errors ? Object.values(j.errors).flat().join('<br>') : (j.message || 'Terjadi kesalahan.');
        toastr.error(pesan);
    }

    function buka(user) {
        form.reset();
        idEdit = user ? user.id : null;
        $('#judulModal').text(user ? 'Edit User' : 'Tambah User');
        $('#labelPassword').text(user ? 'Password (kosongkan jika tidak diganti)' : 'Password');
        form.elements.password.required = !user;
        if (user) {
            ['name', 'username', 'email', 'phone', 'address'].forEach(f => form.elements[f].value = user[f] ?? '');
            form.elements.role.value = user.role === 'admin' ? 'admin' : 'user';
        }
        modal.show();
    }

    $('#tambah').on('click', () => buka(null));
    $('#tabelUsers').on('click', '.edit', function () {
        buka(tabel.row($(this).closest('tr')).data());
    });

    $('#formUser').on('submit', function (e) {
        e.preventDefault();
        $('#simpan').prop('disabled', true);
        $.ajax({
            url: idEdit ? `${urlDasar}/${idEdit}` : urlDasar,
            method: 'POST',
            data: $(this).serialize() + (idEdit ? '&_method=PUT' : '')
        })
        .done(res => { modal.hide(); toastr.success(res.message); tabel.ajax.reload(null, false); })
        .fail(pesanGagal)
        .always(() => $('#simpan').prop('disabled', false));
    });

    $('#tabelUsers').on('click', '.hapus', function () {
        const user = tabel.row($(this).closest('tr')).data();
        if (!confirm(`Yakin hapus user "${user.name}"?`)) return;
        $.ajax({ url: `${urlDasar}/${user.id}`, method: 'POST', data: { _method: 'DELETE' } })
            .done(res => { toastr.success(res.message); tabel.ajax.reload(null, false); })
            .fail(pesanGagal);
    });
});
</script>
@endpush
