@extends('layouts.app')

@section('title', 'Laporan Redeem V5')

@push('styles')
<style>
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
        table.table.table-transparent.table-redeem-clean {
            min-width: 850px;
        }
    }

    @media (min-width: 992px) {
        .redeem-wrapper {
            width: 95vw !important;
            max-width: 1600px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        .redeem-wrapper .section-card,
        .redeem-table-wrap {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: visible !important;
        }
        table.table.table-transparent.table-redeem-clean {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
        }
    }

    table.table.table-transparent.table-redeem-clean thead th {
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 0.3px;
        padding: 14px 12px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
        color: #e6f4f1 !important;
        white-space: nowrap !important;
    }
    table.table.table-transparent.table-redeem-clean tbody td {
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        padding: 16px 12px !important;
        vertical-align: top !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    table.table.table-transparent.table-redeem-clean tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.04) !important;
    }
    .redeem-account-name {
        font-size: 14.5px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 3px;
    }
    .redeem-sub-info {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.78);
        line-height: 1.45;
    }
    .redeem-remark-box {
        margin-top: 8px;
        padding: 6px 10px;
        border-radius: 6px;
        background: rgba(244, 208, 111, 0.12);
        border-left: 3px solid #f4d06f;
        font-size: 12.5px;
        color: #fbe6a2;
        line-height: 1.4;
    }
    .redeem-prize-title {
        font-size: 14px;
        font-weight: 600;
        color: #ffffff;
    }
    .redeem-proof-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        font-size: 12px;
        margin-top: 6px;
        color: rgba(255, 255, 255, 0.75);
    }
    .redeem-btn-action {
        width: 100%;
        padding: 7px 10px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        white-space: nowrap !important;
        border-radius: 8px !important;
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

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="section-card">
        <div class="redeem-table-wrap">
            <table class="table table-transparent mb-0 table-redeem-clean">
                <thead>
                    <tr>
                        <th style="width: 4%;">No</th>
                        <th style="width: 19%;">Akun & Kontak</th>
                        <th style="width: 30%;">Alamat & Remark</th>
                        <th style="width: 16%;">Hadiah</th>
                        <th style="width: 10%;">Tanggal</th>
                        <th style="width: 12%;">Status & Bukti</th>
                        <th style="width: 9%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redeems as $index => $row)
                        <tr>
                            <td class="fw-semibold text-white-50">{{ $index + 1 }}</td>

                            <td>
                                <div class="redeem-account-name">{{ $row->nama_akun }}</div>
                                <div class="redeem-sub-info">{{ $row->email_client }}</div>
                                <div class="redeem-sub-info mt-1">Telp: {{ $row->phone ?: '-' }}</div>
                            </td>

                            <td>
                                <div class="text-white">{{ $row->address ?: '-' }}</div>
                                @if(!empty($row->remark))
                                    <div class="redeem-remark-box">
                                        <strong>Remark:</strong> {{ $row->remark }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="redeem-prize-title">{{ $row->prize_name }}</div>
                            </td>

                            <td>
                                <div class="text-white">{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</div>
                                <div class="redeem-sub-info">{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }}</div>
                            </td>

                            <td>
                                <div class="mb-2">
                                    @if($row->shipped_at)
                                        <span class="badge bg-success px-2 py-1">Terkirim</span>
                                    @else
                                        <span class="badge bg-warning text-dark px-2 py-1">Belum Dikirim</span>
                                    @endif
                                </div>

                                <div class="redeem-proof-row">
                                    <span>Kirim:</span>
                                    @if($row->shipping_proof_path)
                                        <a class="btn btn-outline-light btn-sm py-0 px-2" style="font-size: 11.5px;" href="{{ asset('storage/'.$row->shipping_proof_path) }}" target="_blank">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </div>

                                <div class="redeem-proof-row">
                                    <span>Terima:</span>
                                    @if($row->proof_path)
                                        <a class="btn btn-outline-light btn-sm py-0 px-2" style="font-size: 11.5px;" href="{{ asset('storage/'.$row->proof_path) }}" target="_blank">
                                            Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </div>
                            </td>

                            <td class="text-center">
                                @if(!$row->shipped_at)
                                    <button
                                        type="button"
                                        class="btn btn-contact redeem-btn-action"
                                        data-bs-toggle="modal"
                                        data-bs-target="#shipModal{{ $row->source_version ?? 'v5' }}_{{ $row->id }}"
                                    >
                                        Input Bukti
                                    </button>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data redeem</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($redeems as $row)
    @if(!$row->shipped_at)
        <div class="modal fade" id="shipModal{{ $row->source_version ?? 'v5' }}_{{ $row->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.redeems.ship', $row->id) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="source_version" value="{{ $row->source_version ?? 'v5' }}">
                        <div class="modal-header">
                            <h5 class="modal-title">Input Bukti Kirim</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <div class="small text-muted mb-2">
                                    {{ $row->nama_akun }} - {{ $row->prize_name }}
                                </div>
                                <label for="shipping_proof_{{ $row->source_version ?? 'v5' }}_{{ $row->id }}" class="form-label">Upload bukti kirim</label>
                                <input
                                    type="file"
                                    class="form-control"
                                    id="shipping_proof_{{ $row->source_version ?? 'v5' }}_{{ $row->id }}"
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

