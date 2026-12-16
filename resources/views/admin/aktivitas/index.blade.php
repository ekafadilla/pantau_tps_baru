@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas Admin')
@section('page-title', 'Riwayat Aktivitas Admin')

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="mb-4">
                <h5 class="fw-bold mb-1">Riwayat Aktivitas</h5>
                <p class="text-muted mb-0">
                    Daftar aktivitas yang dilakukan oleh Admin.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Admin</th>
                            <th>Aktivitas</th>
                            <th>Metode</th>
                            <th>Alamat IP</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($aktivitas as $item)
                            <tr>
                                <td>
                                    {{ $aktivitas->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->admin->name ?? 'Admin tidak tersedia' }}
                                </td>

                                <td>
                                    {{ $item->aktivitas }}
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $item->metode }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->ip_address ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada riwayat aktivitas Admin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $aktivitas->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
