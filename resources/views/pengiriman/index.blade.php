@extends('layouts.app')

@section('title', 'Pengiriman')
@section('page-title', 'Data Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-truck"></i> Data Pengiriman</span>
            <a href="{{ route('pengiriman.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> Tambah
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>No Invoice</th>
                            <th>Tanggal Kirim</th>
                            <th>Tanggal Tiba</th>
                            <th>Status</th>
                            <th>Kurir</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengiriman as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->no_invoice }}</td>
                                <td>{{ $item->tgl_kirim->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($item->tgl_tiba)
                                        {{ $item->tgl_tiba->format('d/m/Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($item->status_kirim == 'Tiba Di Tujuan')
                                        <span class="badge bg-success">{{ $item->status_kirim }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $item->status_kirim }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->nama_kurir }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pengiriman.show', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">Tidak ada data</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection