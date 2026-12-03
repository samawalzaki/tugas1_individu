@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Company Profile</h3>
            <p class="text-muted">Kelola informasi perusahaan Soope Food</p>
        </div>

        <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary">
            + Tambah Company Profile
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($profiles as $profile)
                            <tr>
                                <td>{{ $loop->iteration + ($profiles->currentPage() - 1) * $profiles->perPage() }}</td>
                                <td>{{ $profile->nama_perusahaan }}</td>
                                <td>{{ $profile->email }}</td>
                                <td>{{ $profile->telepon }}</td>
                                <td>{{ $profile->alamat }}</td>
                                <td>
                                    <a href="{{ route('admin.company-profile.edit', $profile->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.company-profile.destroy', $profile->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data Company Profile.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $profiles->links() }}
        </div>
    </div>
</div>
@endsection
