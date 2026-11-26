@extends('admin.template')

@section('title', 'Admin Web Profile - Dashboard')

@push('styles')
<style>
    .ringkasan { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .ringkasan a { text-decoration: none; color: inherit; }
    .ringkasan .angka { font-size: 34px; font-weight: 700; }
</style>
@endpush

@section('content')
    <div class="page-title"><h1>Dashboard</h1></div>

    <div class="ringkasan">
        <a class="card" href="{{ route('admin.index') }}">
            <div>Total Project</div>
            <div class="angka">{{ \App\Models\Perangkat::count() }}</div>
        </a>
        <a class="card" href="{{ route('admin.users.index') }}">
            <div>Total Users</div>
            <div class="angka">{{ \App\Models\User::count() }}</div>
        </a>
    </div>
@endsection
