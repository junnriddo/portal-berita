@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">👥 Manajemen User</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-striped table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th style="width: 250px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge d-flex align-items-center gap-1
                        @if($user->role == 'admin') bg-danger
                        @elseif($user->role == 'editor') bg-warning text-dark
                        @else bg-secondary
                        @endif">
                        @if($user->role == 'admin')
                            <i class="bi bi-shield-lock-fill"></i> Admin
                        @elseif($user->role == 'editor')
                            <i class="bi bi-pencil-square"></i> Editor
                        @else
                            <i class="bi bi-person-fill"></i> Member
                        @endif
                    </span>
                </td>
                <td class="d-flex gap-2">
                    @if($user->role === 'admin')
                        <span class="text-muted flex-grow-1">
                            <i class="bi bi-lock-fill"></i> Tidak bisa diubah
                        </span>
                    @else
                        <form action="{{ route('users.updateRole', $user->id) }}" 
                              method="POST" 
                              class="d-flex align-items-center gap-2">
                            @csrf
                            <select name="role" class="form-select form-select-sm w-auto">
                                <option value="member" {{ $user->role === 'member' ? 'selected' : '' }}>Member</option>
                                <option value="editor" {{ $user->role === 'editor' ? 'selected' : '' }}>Editor</option>
                            </select>
                            <button type="submit" class="btn btn-success btn-sm" title="Update">
                                <i class="bi bi-check-circle">update</i>
                            </button>
                        </form>
                    @endif

                    {{-- Tombol hapus untuk semua user kecuali admin aktif --}}
                    @if(auth()->user()->role === 'admin' && auth()->id() !== $user->id)
                        <form action="{{ route('users.destroy', $user->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Yakin mau hapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash-fill">delete</i>
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
