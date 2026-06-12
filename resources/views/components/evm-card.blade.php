{{-- 
    Komponen EVM Card yang bisa dipanggil di mana saja:
    @include('components.evm-card', ['evm' => $evm, 'compact' => false])
    
    Parameter:
    - $evm     : array hasil EvmCalculator::calculate()
    - $compact : bool (default false) - tampilan ringkas untuk dashboard
--}}

@php $compact = $compact ?? false; @endphp

@if(!$evm['is_valid'])
<div class="alert alert-secondary py-2">
    <i class="bi bi-dash-circle me-2"></i>Data EVM tidak tersedia: {{ $evm['error'] }}
</div>
@else

{{-- ═══ PERFORMANCE BADGE ════════════════════════════════════════════════ --}}
<div class="d-flex align-items-center gap-2 mb-3">
    <span class="badge bg-{{ $evm['performance_color'] }} fs-6 px-3 py-2">
        Grade {{ $evm['performance_grade'] }} — {{ $evm['performance_category'] }}
    </span>
    <small class="text-muted">per {{ \Carbon\Carbon::parse($evm['evaluation_date'])->format('d/m/Y') }}</small>
</div>

{{-- ═══ METRIK UTAMA (4 cards) ═══════════════════════════════════════════ --}}
<div class="row g-3 mb-3">
    {{-- CPI --}}
    <div class="{{ $compact ? 'col-6' : 'col-md-3 col-6' }}">
        <div class="card border-0 h-100" style="background: rgba(var(--bs-{{ $evm['cost_status']['color'] }}-rgb), 0.08)">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">COST PERF. INDEX</p>
                        <h3 class="fw-bold mb-0 text-{{ $evm['cost_status']['color'] }}">{{ $evm['CPI'] }}</h3>
                    </div>
                    <i class="bi {{ $evm['cost_status']['icon'] }} text-{{ $evm['cost_status']['color'] }} fs-3 opacity-75"></i>
                </div>
                <span class="badge bg-{{ $evm['cost_status']['color'] }} bg-opacity-15 text-{{ $evm['cost_status']['color'] }} mt-2" style="font-size:10px">
                    {{ $evm['cost_status']['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- SPI --}}
    <div class="{{ $compact ? 'col-6' : 'col-md-3 col-6' }}">
        <div class="card border-0 h-100" style="background: rgba(var(--bs-{{ $evm['schedule_status']['color'] }}-rgb), 0.08)">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">SCHEDULE PERF. INDEX</p>
                        <h3 class="fw-bold mb-0 text-{{ $evm['schedule_status']['color'] }}">{{ $evm['SPI'] }}</h3>
                    </div>
                    <i class="bi {{ $evm['schedule_status']['icon'] }} text-{{ $evm['schedule_status']['color'] }} fs-3 opacity-75"></i>
                </div>
                <span class="badge bg-{{ $evm['schedule_status']['color'] }} bg-opacity-15 text-{{ $evm['schedule_status']['color'] }} mt-2" style="font-size:10px">
                    {{ $evm['schedule_status']['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- EAC --}}
    <div class="{{ $compact ? 'col-6' : 'col-md-3 col-6' }}">
        <div class="card border-0 h-100 bg-light">
            <div class="card-body p-3">
                <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">EST. AT COMPLETION</p>
                <h6 class="fw-bold mb-0 {{ $evm['EAC'] > $evm['bac'] ? 'text-danger' : 'text-success' }}">
                    Rp {{ number_format($evm['EAC'], 0, ',', '.') }}
                </h6>
                <small class="text-muted">Budget: Rp {{ number_format($evm['bac'], 0, ',', '.') }}</small>
            </div>
        </div>
    </div>

    {{-- VAC --}}
    <div class="{{ $compact ? 'col-6' : 'col-md-3 col-6' }}">
        <div class="card border-0 h-100 bg-light">
            <div class="card-body p-3">
                <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">VARIANCE AT COMPL.</p>
                <h6 class="fw-bold mb-0 {{ $evm['VAC'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $evm['VAC'] >= 0 ? '+' : '' }}Rp {{ number_format($evm['VAC'], 0, ',', '.') }}
                </h6>
                <small class="text-muted">TCPI: {{ $evm['TCPI'] }}</small>
            </div>
        </div>
    </div>
</div>

@if(!$compact)
{{-- ═══ TABEL DETAIL LENGKAP ══════════════════════════════════════════════ --}}
<div class="row g-3">
    {{-- Komponen Dasar --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="fw-bold text-primary mb-0">
                    <i class="bi bi-calculator me-2"></i>Komponen Dasar
                </h6>
            </div>
            <div class="card-body pt-2">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted small ps-0" width="40%">Planned Value (PV)</td>
                            <td class="fw-semibold small">Rp {{ number_format($evm['PV'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">Earned Value (EV)</td>
                            <td class="fw-semibold small">Rp {{ number_format($evm['EV'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">Actual Cost (AC)</td>
                            <td class="fw-semibold small">Rp {{ number_format($evm['AC'], 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted small ps-0">Cost Variance (CV)</td>
                            <td class="fw-semibold small {{ $evm['CV'] >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $evm['CV'] >= 0 ? '+' : '' }}Rp {{ number_format($evm['CV'], 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">Schedule Variance (SV)</td>
                            <td class="fw-semibold small {{ $evm['SV'] >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $evm['SV'] >= 0 ? '+' : '' }}Rp {{ number_format($evm['SV'], 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Prediksi --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pb-0">
                <h6 class="fw-bold text-warning mb-0">
                    <i class="bi bi-graph-up-arrow me-2"></i>Prediksi & Indeks
                </h6>
            </div>
            <div class="card-body pt-2">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted small ps-0" width="40%">CPI</td>
                            <td class="fw-semibold small {{ $evm['CPI'] >= 1 ? 'text-success' : 'text-danger' }}">{{ $evm['CPI'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">SPI</td>
                            <td class="fw-semibold small {{ $evm['SPI'] >= 1 ? 'text-success' : 'text-danger' }}">{{ $evm['SPI'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">EAC</td>
                            <td class="fw-semibold small">Rp {{ number_format($evm['EAC'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">ETC</td>
                            <td class="fw-semibold small">Rp {{ number_format($evm['ETC'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted small ps-0">TCPI</td>
                            <td class="fw-semibold small {{ $evm['TCPI'] <= 1 ? 'text-success' : 'text-danger' }}">{{ $evm['TCPI'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Progress Timeline bar --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span><i class="bi bi-calendar-event me-1"></i>Waktu Terpakai: {{ $evm['time_ratio'] }}%</span>
                    <span><i class="bi bi-bar-chart me-1"></i>Progress Fisik: {{ $evm['progress_percent'] }}%</span>
                    <span><i class="bi bi-cash me-1"></i>Serapan: {{ $evm['bac'] > 0 ? number_format($evm['AC']/$evm['bac']*100,1) : 0 }}%</span>
                </div>
                <div class="position-relative" style="height: 28px; background: #f0f0f0; border-radius: 8px; overflow: hidden;">
                    {{-- PV bar (waktu) --}}
                    <div style="position:absolute;top:0;left:0;height:100%;width:{{ $evm['time_ratio'] }}%;background:rgba(13,110,253,0.2);"></div>
                    {{-- EV bar (progress fisik) --}}
                    <div style="position:absolute;top:4px;left:0;height:50%;width:{{ $evm['progress_percent'] }}%;background:#198754;border-radius:4px;"></div>
                    {{-- AC bar (serapan anggaran) --}}
                    @php $serapan = $evm['bac'] > 0 ? min(($evm['AC']/$evm['bac'])*100, 100) : 0; @endphp
                    <div style="position:absolute;bottom:4px;left:0;height:50%;width:{{ $serapan }}%;background:{{ $evm['CPI'] >= 1 ? '#0dcaf0' : '#dc3545' }};border-radius:4px;"></div>
                </div>
                <div class="d-flex gap-3 mt-2" style="font-size:10px">
                    <span><span style="display:inline-block;width:10px;height:10px;background:rgba(13,110,253,0.3);border-radius:2px"></span> PV (Rencana)</span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#198754;border-radius:2px"></span> EV (Progress)</span>
                    <span><span style="display:inline-block;width:10px;height:10px;background:#0dcaf0;border-radius:2px"></span> AC (Realisasi)</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endif
