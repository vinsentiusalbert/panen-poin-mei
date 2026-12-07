@extends('layouts.app')

@section('title', 'Laporan Redeem V5')

@push('styles')
<style>
    /* Mobile & Tablet (< 992px): tetap ada scrollbar kanan-kiri agar kolom mudah dibaca */
    @media (max-width: 991.98px) {
        .redeem-wrapper {
            width: 100%;
            padding-left: 12px;
            padding-right: 12px;
        }
        .redeem-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        table.table.table-transparent.table-redeem-responsive {
            width: max-content;
            min-width: 100%;
            table-layout: auto;
            white-space: nowrap;
        }
    }

    /* Web / Desktop (>= 992px): muat penuh satu layar tanpa scrollbar kanan-kiri */
    @media (min-width: 992px) {
        .redeem-wrapper {
            width: 96vw !important;
            max-width: 96vw !important;
            margin-left: calc(50% - 48vw) !important;
            margin-right: calc(50% - 48vw) !important;
        }
        .redeem-wrapper .section-card,
        .redeem-table-wrap {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        table.table.table-transparent.table-redeem-responsive {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
            font-size: 11.5px !important;
        }
        table.table.table-transparent.table-redeem-responsive th,
        table.table.table-transparent.table-redeem-responsive td {
            padding: 7px 4px !important;
            vertical-align: middle !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
            white-space: normal !important;
            min-width: 0 !important;
        }
        table.table.table-transparent.table-redeem-responsive .badge,
        table.table.table-transparent.table-redeem-responsive .btn {
            white-space: normal !important;
            font-size: 11px !important;
            line-height: 1.2 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="redeem-wrapper my-5">
    <div class="section-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div>
                <h3 class="mb-1">Laporan Redeem Hadiah V5</h3>
                <small class="text-muted">Data akun, alamat, nomor telp, dan hadiah yang diredeem</small>
            </div>
            <a href="{{ route('admin.redeems.export') }}" class="btn btn-contact mt-3 mt-md-0">
                Download Excel
            </a>
        </div>
    </div>

    <div class="section-card">
        <div class="redeem-table-wrap">
            <table class="table table-transparent align-middle mb-0 table-redeem-responsive">
                <thead>
                    <tr>
                        <th style="width: 3%;">No</th>
                        <th style="width: 7%;">Nama Akun</th>
                        <th style="width: 14%;">Email</th>
                        <th style="width: 9%;">Nomor Telp</th>
                        <th style="width: 18%;">Alamat</th>
                        <th style="width: 9%;">Remark</th>
                        <th style="width: 10%;">Hadiah</th>
                        <th style="width: 7%;">Tanggal Redeem</th>
                        <th style="width: 7%;">Status</th>
                        <th style="width: 5%;">Bukti Kirim</th>
                        <th style="width: 5%;">Bukti Terima</th>
                        <th style="width: 6%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redeems as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $row->nama_akun }}</td>
                            <td>{{ $row->email_client }}</td>
                            <td>{{ $row->phone }}</td>
                            <td>{{ $row->address }}</td>
                            <td>{{ $row->remark }}</td>
                            <td>{{ $row->prize_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</td>
                            <td>
                                @if($row->shipped_at)
                                    <span class="badge bg-success">Terkirim</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Dikirim</span>
                                @endif
                            </td>
                            <td>
                                @if($row->shipping_proof_path)
                                    <a class="btn btn-outline-light btn-sm py-1 px-2" href="{{ asset('storage/'.$row->shipping_proof_path) }}" target="_blank">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                @if($row->proof_path)
                                    <a class="btn btn-outline-light btn-sm py-1 px-2" href="{{ asset('storage/'.$row->proof_path) }}" target="_blank">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                @if(!$row->shipped_at)
                                    <button
                                        type="button"
                                        class="btn btn-contact btn-sm py-1 px-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#shipModal{{ $row->id }}"
                                    >
                                        Input Bukti Kirim
                                    </button>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted">Belum ada data redeem</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($redeems as $row)
    @if(!$row->shipped_at)
        <div class="modal fade" id="shipModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.redeems.ship', $row->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Input Bukti Kirim</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <div class="small text-muted mb-2">
                                    {{ $row->nama_akun }} - {{ $row->prize_name }}
                                </div>
                                <label for="shipping_proof_{{ $row->id }}" class="form-label">Upload bukti kirim</label>
                                <input
                                    type="file"
                                    class="form-control"
                                    id="shipping_proof_{{ $row->id }}"
                                    name="shipping_proof"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                    required
                                >
                                <small class="text-muted">Format: JPG, JPEG, PNG, PDF. Maksimal 5 MB.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-contact">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
