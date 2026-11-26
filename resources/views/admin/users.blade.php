@extends('admin.template')

@section('title', 'Admin Web Profile - Data Users')

@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
    .toolbar select, .toolbar input { padding: 6px 10px; border: 1px solid #ced4da; border-radius: 5px; font: inherit; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #e9ecef; padding: 9px 12px; text-align: left; }
    th { cursor: pointer; white-space: nowrap; user-select: none; }
    th::after { content: "\2195"; float: right; margin-left: 10px; color: #ced4da; }
    th[data-arah="naik"]::after { content: "\2191"; color: #495057; }
    th[data-arah="turun"]::after { content: "\2193"; color: #495057; }
    th.tanpa-urut { cursor: default; }
    th.tanpa-urut::after { content: ""; }
    .aksi { white-space: nowrap; }
    .aksi form { display: inline; }
    .bawah { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
    .halaman button { border: 1px solid #dee2e6; background: #fff; padding: 6px 12px; cursor: pointer; font: inherit; }
    .halaman button:disabled { color: #adb5bd; cursor: default; }
    .halaman button.aktif { background: #e9ecef; }

    dialog { border: 0; border-radius: 8px; padding: 22px; width: min(460px, 94vw); box-shadow: 0 15px 45px rgba(0,0,0,.3); }
    dialog::backdrop { background: rgba(0,0,0,.5); }
    dialog h2 { margin: 0 0 14px; font-size: 20px; font-weight: 500; }
    dialog label { display: block; margin-bottom: 10px; font-weight: 600; }
    dialog input, dialog select { display: block; width: 100%; margin-top: 4px; padding: 7px 10px; border: 1px solid #ced4da; border-radius: 4px; font: inherit; }
    .modal-aksi { display: flex; justify-content: flex-end; gap: 8px; margin-top: 14px; }
</style>
@endpush

@section('content')
    <div class="page-title">
        <h1>Data Users</h1>
        <button type="button" class="btn btn-primary" id="tambah">Tambah User</button>
    </div>

    <div class="card">
        <div class="toolbar">
            <label>
                <select id="perHalaman">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
                entries per page
            </label>
            <label>Search: <input type="search" id="cari"></label>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th data-arah="naik">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th class="tanpa-urut">Action</th>
                    </tr>
                </thead>
                <tbody id="isi">
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->address }}</td>
                            <td>{{ $user->role }}</td>
                            <td class="aksi">
                                <button type="button" class="btn btn-warning btn-sm edit"
                                        data-url="{{ route('admin.users.update', $user->id) }}"
                                        data-user="{{ $user->toJson() }}">Edit</button>
                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                      onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bawah">
            <div id="info"></div>
            <div class="halaman" id="halaman"></div>
        </div>
    </div>

    <dialog id="modal">
        <h2 id="judulModal">Tambah User</h2>

        @if ($errors->any())
            <div class="alert alert-danger" id="galat">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" id="formUser" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="hidden" name="_method" value="POST" id="metode">
            <input type="hidden" name="url_form" id="urlForm">
            <label>Name <input name="name" required></label>
            <label>Username (untuk login) <input name="username" autocomplete="off"></label>
            <label>Email <input type="email" name="email" required></label>
            <label>Phone <input name="phone"></label>
            <label>Address <input name="address"></label>
            <label>Role
                <select name="role">
                    <option value="user">user</option>
                    <option value="admin">admin</option>
                </select>
            </label>
            <label><span id="labelPassword">Password</span> <input type="password" name="password" autocomplete="new-password"></label>
            <div class="modal-aksi">
                <button type="button" class="btn btn-secondary" id="batal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    // ===== Tabel: cari, urutkan, jumlah per halaman =====
    const tbody = document.getElementById('isi');
    const semua = [...tbody.rows];
    const cari = document.getElementById('cari');
    const per = document.getElementById('perHalaman');
    let hal = 1, kolom = 0, naik = true;

    function tampilkan() {
        const kata = cari.value.toLowerCase().trim();
        const cocok = semua
            .filter(tr => [...tr.cells].slice(0, -1).some(td => td.textContent.toLowerCase().includes(kata)))
            .sort((a, b) => a.cells[kolom].textContent.trim()
                .localeCompare(b.cells[kolom].textContent.trim(), 'id', { numeric: true }) * (naik ? 1 : -1));
        const n = Number(per.value);
        const total = Math.max(1, Math.ceil(cocok.length / n));
        hal = Math.min(hal, total);
        const awal = (hal - 1) * n;

        tbody.replaceChildren(...cocok.slice(awal, awal + n));
        if (!cocok.length) tbody.innerHTML = '<tr><td colspan="7" style="text-align:center">Data tidak ditemukan.</td></tr>';

        document.getElementById('info').textContent =
            `Showing ${cocok.length ? awal + 1 : 0} to ${Math.min(awal + n, cocok.length)} of ${cocok.length} entries`;

        const wadah = document.getElementById('halaman');
        wadah.replaceChildren();
        const tombol = (teks, tujuan, mati, aktif) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = teks;
            b.disabled = mati;
            if (aktif) b.className = 'aktif';
            b.onclick = () => { hal = tujuan; tampilkan(); };
            wadah.append(b);
        };
        tombol('«', 1, hal === 1);
        tombol('‹', hal - 1, hal === 1);
        for (let i = 1; i <= total; i++) tombol(i, i, false, i === hal);
        tombol('›', hal + 1, hal === total);
        tombol('»', total, hal === total);
    }

    document.querySelectorAll('th:not(.tanpa-urut)').forEach(th => th.onclick = () => {
        naik = kolom === th.cellIndex ? !naik : true;
        kolom = th.cellIndex;
        document.querySelectorAll('th').forEach(x => delete x.dataset.arah);
        th.dataset.arah = naik ? 'naik' : 'turun';
        tampilkan();
    });
    cari.oninput = per.onchange = () => { hal = 1; tampilkan(); };
    tampilkan();

    // ===== Modal tambah / edit =====
    const modal = document.getElementById('modal');
    const form = document.getElementById('formUser');
    const urlTambah = form.getAttribute('action');

    function buka(url, data = {}) {
        const edit = url !== urlTambah;
        form.reset();
        form.setAttribute('action', url);
        document.getElementById('urlForm').value = url;
        document.getElementById('metode').value = edit ? 'PUT' : 'POST';
        document.getElementById('judulModal').textContent = edit ? 'Edit User' : 'Tambah User';
        document.getElementById('labelPassword').textContent = edit ? 'Password (kosongkan jika tidak diganti)' : 'Password';
        form.elements.password.required = !edit;
        ['name', 'username', 'email', 'phone', 'address'].forEach(f => form.elements[f].value = data[f] ?? '');
        form.elements.role.value = data.role === 'admin' ? 'admin' : 'user';
        modal.showModal();
    }

    function bersihkanGalat() { document.getElementById('galat')?.remove(); }

    document.getElementById('tambah').onclick = () => { bersihkanGalat(); buka(urlTambah); };
    document.getElementById('batal').onclick = () => modal.close();
    // Delegasi event supaya tombol Edit tetap jalan setelah tabel diurutkan / pindah halaman
    tbody.onclick = e => {
        const b = e.target.closest('.edit');
        if (b) { bersihkanGalat(); buka(b.dataset.url, JSON.parse(b.dataset.user)); }
    };

    // Kalau validasi gagal, buka lagi modal dengan isian sebelumnya
    @if ($errors->any())
        buka(@json(old('url_form', route('admin.users.store'))), @json(session()->getOldInput()));
    @endif
</script>
@endpush
