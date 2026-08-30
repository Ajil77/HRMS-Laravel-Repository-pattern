
    <div class="card flex-fill">
        <div class="card-body">
            <div class="mb-3 text-center">
                <h6 class="fw-medium text-gray-5 mb-2">{{ Auth::user()->name }}</h6>
                {{-- Make sure your custom layout JS runs to fill this clock div --}}
                <div id="clock" class="fw-bold text-dark-5" wire:ignore></div>
            </div>
            
            <div class="attendance-circle-progress mx-auto mb-3" data-value='65'>
                <span class="progress-left">
                    <span class="progress-bar border-success"></span>
                </span>
                <span class="progress-right">
                    <span class="progress-bar border-success"></span>
                </span>
                <div class="avatar avatar-xxl avatar-rounded">
                  @foreach ($employees as $employee)
    <img src="{{ !empty($employee['profile']['avatar']) ? asset('storage/' . $employee['profile']['avatar']) : asset('assets/img/profiles/avatar-12.jpg') }}" alt="Img">
@endforeach

                </div>
            </div>

            <div class="text-center">
                <div class="badge badge-md badge-primary mb-3">Production Hours {{ $productionTime }}</div>
                
                {{-- Dynamic Punch In Time Display --}}
                @if($punchInTime)
                    <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                        <i class="ti ti-fingerprint text-success me-1"></i> 
                        Punch In at {{ $punchInTime }} 
                    </h6>
                @else
                    <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                        <i class="ti ti-fingerprint text-primary me-1"></i> Not Punched In
                    </h6>
                @endif

                {{-- Action System Container --}}
                <div id="attendanceContainer">
                    @if (session()->has('error'))
                        <div class="alert alert-danger py-1 small mb-2">{{ session('error') }}</div>
                    @endif

                    @if($isPunchedIn)
                        <button 
                            wire:click="punchOut" 
                            wire:loading.attr="disabled"
                            class="btn btn-danger w-100">
                            <span wire:loading wire:target="punchOut" class="spinner-border spinner-border-sm me-1"></span>
                            Punch Out
                        </button>
                    @else
                        <button 
                            wire:click="punchIn" 
                            wire:loading.attr="disabled"
                            class="btn btn-success w-100">
                            <span wire:loading wire:target="punchIn" class="spinner-border spinner-border-sm me-1"></span>
                            Punch In
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

