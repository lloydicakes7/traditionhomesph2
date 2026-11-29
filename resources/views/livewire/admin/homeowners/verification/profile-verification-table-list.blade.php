<div>
    {{-- =================================================================== --}}
    {{-- STATUS                                                              --}}
    {{-- =================================================================== --}}
    <div class="row">
        @foreach ($counts as $count)
            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <x-adminlte-small-box theme="{{ $count['theme'] }}" icon="{{ $count['icon'] }}"
                    text="{{ $count['label'] }}" title="{{ number_format($count['count']) }}" />
            </div>
        @endforeach
    </div>

    {{-- =================================================================== --}}
    {{-- SEARCH                                                              --}}
    {{-- =================================================================== --}}
    <x-adminlte-card>
        <div class="row align-items-center">
            <div class="col-12 col-sm-6 col-lg-4">
                <x-adminlte-input name="search" placeholder="{{ __('users.verification.search_placeholder') }}"
                    wire:model.debounce.500ms="search" igroup-size="sm" fgroup-class="mb-0">
                    <x-slot name="prependSlot">
                        <div class="input-group-text"><i class="fas fa-fw fa-search"></i></div>
                    </x-slot>
                </x-adminlte-input>
            </div>
        </div>
    </x-adminlte-card>

    {{-- =================================================================== --}}
    {{-- DESKTOP TABLE                                                       --}}
    {{-- =================================================================== --}}
    <div class="card d-none d-lg-block">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>{{ __('users.verification.account') }}</th>
                        <th>{{ __('users.verification.unit') }}</th>
                        <th>{{ __('users.verification.status') }}</th>
                        <th>{{ __('users.verification.submitted') }}</th>
                        <th class="text-right">{{ __('users.verification.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr wire:key="verification-{{ $account->id }}">
                            <td>
                                <span class="font-weight-bold d-block">{{ $account->name }}</span>
                                <small class="text-muted">{{ $account->email }}</small>
                            </td>
                            <td>
                                {{ $account->resident?->household?->property?->block_lot_label ?? 'No unit on record' }}
                            </td>
                            <td>
                                <span class="badge badge-{{ $account->profile_status->badgeTheme() }}">
                                    {{ $account->profile_status->label() }}
                                </span>
                            </td>
                            <td>
                                <small>{{ $account->profile_submitted_at?->format('M d, Y g:i A') ?? 'Not recorded' }}</small>
                            </td>
                            <td class="text-right">
                                <button type="button" class="btn btn-outline-primary btn-xs"
                                    data-toggle="modal" data-target="#profileVerificationViewModal"
                                    data-id="{{ $account->id }}">
                                    <i class="fas fa-fw fa-user-check mr-1"></i>{{ __('users.verification.review') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-fw fa-user-check fa-2x mb-2"></i>
                                <p class="mb-0">{{ __('users.verification.empty') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =================================================================== --}}
    {{-- MOBILE CARDS                                                        --}}
    {{-- =================================================================== --}}
    <div class="d-block d-lg-none">
        @forelse ($accounts as $account)
            <div class="card mb-2 shadow-sm" wire:key="verification-card-{{ $account->id }}">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="min-width-0">
                            <span class="font-weight-bold d-block">{{ $account->name }}</span>
                            <small class="text-muted text-break">{{ $account->email }}</small>
                        </div>
                        <span class="badge badge-{{ $account->profile_status->badgeTheme() }} flex-shrink-0 ml-2">
                            {{ $account->profile_status->label() }}
                        </span>
                    </div>

                    <div class="small mb-1">
                        <i class="fas fa-fw fa-home text-muted mr-1" style="width:14px;"></i>
                        {{ $account->resident?->household?->property?->block_lot_label ?? 'No unit on record' }}
                    </div>
                    <div class="small text-muted mb-2">
                        <i class="fas fa-fw fa-clock text-muted mr-1" style="width:14px;"></i>
                        Submitted: {{ $account->profile_submitted_at?->format('M d, Y g:i A') ?? 'Not recorded' }}
                    </div>

                    <div class="float-right">
                        <button type="button" class="btn btn-outline-primary btn-sm"
                            data-toggle="modal" data-target="#profileVerificationViewModal"
                            data-id="{{ $account->id }}">
                            <i class="fas fa-fw fa-user-check mr-1"></i>{{ __('users.verification.review') }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center text-muted py-4">
                    <i class="fas fa-fw fa-user-check fa-2x mb-2"></i>
                    <p class="mb-0">{{ __('users.verification.empty') }}</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- =================================================================== --}}
    {{-- PAGINATION                                                          --}}
    {{-- =================================================================== --}}
    @if ($accounts->hasPages())
        <div class="w-100 mt-3 mb-5">
            {{ $accounts->links() }}
        </div>
    @endif
</div>
