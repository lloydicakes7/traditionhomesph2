<div>
    {{-- =================================================================== --}}
    {{-- HEADER: what the account still owes                                --}}
    {{-- =================================================================== --}}
    <x-adminlte-card>
        <div class="row align-items-center">
            <div class="col-12 col-sm-8 mb-2 mb-sm-0">
                <h5 class="mb-0 font-weight-bold">Statement of Account</h5>
                <small class="text-muted">
                    The bills still open on your account. Settle them in person at the HOA office, where the
                    officer records your payment.
                </small>
            </div>

            <div class="col-12 col-sm-4 text-sm-right">
                <div class="text-muted small">Outstanding Balance</div>
                <div class="font-weight-bold" style="font-size:1.35rem;">{{ \App\Utility\MoneyHelper::format($totalBalance) }}</div>
            </div>
        </div>
    </x-adminlte-card>

    @foreach ($groups as $group)
        @if ($group['bills']->isNotEmpty())
            {{-- =========================================================== --}}
            {{-- DESKTOP TABLE: one group of charges per card                --}}
            {{-- =========================================================== --}}
            <div class="card d-none d-lg-block mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold">{{ $group['label'] }}</span>
                        <span class="font-weight-bold">{{ $group['total_display'] }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="table-layout:fixed; width:100%;">
                            <thead>
                                <tr>
                                    <th style="width:26%;">Bill</th>
                                    <th style="width:18%;">Due Date</th>
                                    <th class="text-right" style="width:16%;">Amount</th>
                                    <th class="text-right" style="width:16%;">Balance</th>
                                    <th class="text-center" style="width:24%;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($group['bills'] as $bill)
                                    <tr wire:key="statement-bill-{{ $bill->id }}">
                                        <td class="align-middle text-truncate" style="max-width:0;">
                                            <div class="font-weight-medium text-truncate">{{ $bill->reference }}</div>
                                            <div class="text-muted small text-truncate">
                                                {{ $bill->type_label }}
                                                @if ($bill->billing_period)
                                                    &middot; {{ $bill->billing_period_display }}
                                                @endif
                                            </div>
                                        </td>
                                        <td class="align-middle">{{ $bill->due_date ? $bill->due_date->format('M j, Y') : 'Not set' }}</td>
                                        <td class="align-middle text-right">
                                            <div>{{ $bill->total_display }}</div>
                                            <div class="text-muted small">Paid {{ $bill->paid_display }}</div>
                                        </td>
                                        <td class="align-middle text-right font-weight-medium">{{ $bill->balance_display }}</td>
                                        <td class="align-middle text-center">
                                            <span class="badge badge-{{ $bill->status_badge }}">{{ $bill->status_label }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- =========================================================== --}}
            {{-- MOBILE / TABLET CARDS: the same group, stacked               --}}
            {{-- =========================================================== --}}
            <div class="d-block d-lg-none mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 font-weight-bold text-uppercase text-muted">{{ $group['label'] }}</h6>
                    <span class="font-weight-bold">{{ $group['total_display'] }}</span>
                </div>

                @foreach ($group['bills'] as $bill)
                    <div class="card shadow-sm mb-3" wire:key="statement-mobile-bill-{{ $bill->id }}">
                        <div class="card-header bg-white px-3 py-2">
                            <div class="d-flex align-items-start justify-content-between" style="gap:0.5rem;">
                                <div class="min-width-0">
                                    <div class="font-weight-bold text-truncate">{{ $bill->reference }}</div>
                                    <small class="text-muted text-truncate d-block">
                                        {{ $bill->type_label }}
                                        @if ($bill->billing_period)
                                            &middot; {{ $bill->billing_period_display }}
                                        @endif
                                    </small>
                                </div>
                                <span class="badge badge-{{ $bill->status_badge }} flex-shrink-0">{{ $bill->status_label }}</span>
                            </div>
                        </div>
                        <div class="card-body px-3 py-3">
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <div class="text-muted small" style="font-size:0.7rem;">AMOUNT</div>
                                    <div class="font-weight-medium">{{ $bill->total_display }}</div>
                                </div>
                                <div class="col-6 mb-2">
                                    <div class="text-muted small" style="font-size:0.7rem;">BALANCE</div>
                                    <div class="font-weight-medium">{{ $bill->balance_display }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small" style="font-size:0.7rem;">PAID</div>
                                    <div>{{ $bill->paid_display }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small" style="font-size:0.7rem;">DUE DATE</div>
                                    <div>{{ $bill->due_date ? $bill->due_date->format('M j, Y') : 'Not set' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach

    @if ($totalBalance <= 0)
        <div class="card shadow-sm">
            <div class="card-body text-center text-muted py-4">
                <i class="fas fa-fw fa-check-circle fa-2x mb-2"></i>
                <p class="mb-0">Nothing is owed. Your account has no open bills.</p>
            </div>
        </div>
    @endif
</div>
