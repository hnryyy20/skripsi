<div class="row">
    <div class="col-12">
        <!-- Header dengan Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5><i class="bi bi-flag"></i> Timeline & Milestones</h5>
            @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMilestoneModal">
                <i class="bi bi-plus-circle"></i> Tambah Milestone
            </button>
            @endif
        </div>

        @if($kegiatan->milestones->count() > 0)
        <!-- Progress Overview -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="small text-muted">Total Milestones</div>
                        <h4>{{ $kegiatan->milestones->count() }}</h4>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted">Completed</div>
                        <h4 class="text-success">{{ $kegiatan->milestones->where('status', 'completed')->count() }}</h4>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted">In Progress</div>
                        <h4 class="text-primary">{{ $kegiatan->milestones->where('status', 'in_progress')->count() }}</h4>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted">Delayed</div>
                        <h4 class="text-danger">{{ $kegiatan->milestones->where('status', 'delayed')->count() }}</h4>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="small text-muted">Overall Milestone Progress</label>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: {{ $kegiatan->getMilestoneProgress() }}%">
                            {{ $kegiatan->getMilestoneProgress() }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Milestones List -->
        <div class="timeline">
            @foreach($kegiatan->milestones as $milestone)
            <div class="timeline-item mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <!-- Status Icon -->
                            <div class="col-auto">
                                <div class="milestone-icon milestone-{{ $milestone->status }}">
                                    <i class="bi {{ $milestone->statusIcon }}"></i>
                                </div>
                            </div>

                            <!-- Milestone Info -->
                            <div class="col">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <span class="badge bg-secondary me-2">#{{ $milestone->urutan }}</span>
                                            {{ $milestone->nama_milestone }}
                                        </h6>
                                        @if($milestone->deskripsi)
                                        <p class="text-muted small mb-2">{{ $milestone->deskripsi }}</p>
                                        @endif
                                        
                                        <div class="row g-2 small">
                                            <div class="col-auto">
                                                <i class="bi bi-calendar"></i>
                                                <strong>Target:</strong> {{ $milestone->target_date->format('d M Y') }}
                                            </div>
                                            @if($milestone->actual_date)
                                            <div class="col-auto">
                                                <i class="bi bi-check-circle"></i>
                                                <strong>Selesai:</strong> {{ $milestone->actual_date->format('d M Y') }}
                                            </div>
                                            @endif
                                            @if($milestone->daysRemaining != 0)
                                            <div class="col-auto">
                                                @if($milestone->daysRemaining > 0)
                                                <span class="text-success">
                                                    <i class="bi bi-clock"></i> Sisa {{ $milestone->daysRemaining }} hari
                                                </span>
                                                @else
                                                <span class="text-danger">
                                                    <i class="bi bi-exclamation-circle"></i> Terlambat {{ abs($milestone->daysRemaining) }} hari
                                                </span>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <span class="badge bg-{{ $milestone->statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $milestone->status)) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mt-2">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>Progress</span>
                                        <span>{{ $milestone->progress_pct }}%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-{{ $milestone->progressBarColor }}" 
                                             style="width: {{ $milestone->progress_pct }}%"></div>
                                    </div>
                                </div>

                                <!-- Budget Info (if any) -->
                                @if($milestone->alokasi_anggaran)
                                <div class="mt-2 small">
                                    <i class="bi bi-wallet2"></i>
                                    <strong>Budget:</strong> 
                                    Rp {{ number_format($milestone->realisasi_anggaran ?? 0, 0, ',', '.') }} / 
                                    Rp {{ number_format($milestone->alokasi_anggaran, 0, ',', '.') }}
                                </div>
                                @endif

                                <!-- Action Buttons (Admin/Kadis/Kabid only) -->
                                @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
                                <div class="mt-2">
                                    @if($milestone->status !== 'completed')
                                    <button type="button" class="btn btn-success btn-sm" 
                                            onclick="markComplete({{ $milestone->id }})">
                                        <i class="bi bi-check-circle"></i> Mark Complete
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="editMilestone({{ $milestone->id }})">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                            onclick="deleteMilestone({{ $milestone->id }})">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <!-- Empty State -->
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-flag fs-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Milestone</h5>
                <p class="text-muted">Tambahkan milestone untuk tracking progress yang lebih detail</p>
                @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMilestoneModal">
                    <i class="bi bi-plus-circle"></i> Tambah Milestone Pertama
                </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal: Add Milestone -->
<div class="modal fade" id="addMilestoneModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Milestone</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addMilestoneForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Milestone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_milestone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="target_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Progress (%) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="target_progress" min="0" max="100" value="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alokasi Anggaran (optional)</label>
                        <input type="number" class="form-control" name="alokasi_anggaran" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
.milestone-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.milestone-pending {
    background: #f8f9fa;
    color: #6c757d;
}

.milestone-in_progress {
    background: #cfe2ff;
    color: #0d6efd;
}

.milestone-completed {
    background: #d1e7dd;
    color: #198754;
}

.milestone-delayed {
    background: #f8d7da;
    color: #dc3545;
}
</style>
@endpush

@push('scripts')
<script>
// Add Milestone Form Submit
document.getElementById('addMilestoneForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("milestones.store", $kegiatan->id) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to add milestone'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add milestone');
    });
});

// Mark Complete
function markComplete(milestoneId) {
    if (!confirm('Tandai milestone ini sebagai selesai?')) return;
    
    fetch(`/milestones/${milestoneId}/complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

// Delete Milestone
function deleteMilestone(milestoneId) {
    if (!confirm('Hapus milestone ini?')) return;
    
    fetch(`/milestones/${milestoneId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
