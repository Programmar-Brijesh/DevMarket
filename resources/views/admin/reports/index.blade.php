@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Financial & Sales Performance Analytics</h1>
            <p class="text-body-secondary small mb-0">Overview of revenue streams, average order values, and top-selling marketplace assets.</p>
        </div>
    </div>

    <!-- Financial KPI Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 text-primary">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">Gross Revenue</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">${{ number_format($grossRevenue, 2) }}</div>
                    </div>
                    <i class="bi bi-graph-up-arrow display-4 text-primary opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 bg-success bg-opacity-10 text-success">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">Completed Transactions</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">{{ $totalOrdersCount }}</div>
                    </div>
                    <i class="bi bi-check-circle-fill display-4 text-success opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 bg-info bg-opacity-10 text-info">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">Avg Order Value (AOV)</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">${{ number_format($averageOrderValue, 2) }}</div>
                    </div>
                    <i class="bi bi-calculator display-4 text-info opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Top Selling Projects Leaderboard -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-trophy text-warning me-2"></i>Top Selling Projects Leaderboard</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-body-tertiary">
                                <tr>
                                    <th class="ps-4">Rank</th>
                                    <th>Project Title</th>
                                    <th>Category</th>
                                    <th>Units Sold</th>
                                    <th class="pe-4 text-end">Total Revenue Generated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topSellingProjects as $index => $item)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge rounded-circle {{ $index === 0 ? 'bg-warning text-dark' : 'bg-body-tertiary text-body-emphasis' }} p-2" style="width: 32px; height: 32px;">
                                                #{{ $index + 1 }}
                                            </span>
                                        </td>
                                        <td class="fw-bold text-body-emphasis">
                                            <a href="{{ route('projects.show', $item->project?->slug ?? '#') }}" target="_blank" class="text-body-emphasis text-decoration-none hover-primary">
                                                {{ $item->project?->title ?? 'Deleted Project' }}
                                            </a>
                                        </td>
                                        <td><span class="badge bg-subtle text-primary border">{{ $item->project?->category?->name }}</span></td>
                                        <td class="fw-bold text-body-emphasis">{{ $item->sales_count }} Copies</td>
                                        <td class="pe-4 text-end fw-bold text-success">${{ number_format($item->total_earned, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-body-secondary">
                                            <i class="bi bi-bar-chart-line display-4 d-block mb-3 text-muted"></i>
                                            No sales leaderboard data recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Overview Column -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-folder2-open text-primary me-2"></i>Active Categories</h5>
                </div>
                <div class="card-body p-3">
                    <div class="list-group list-group-flush border-0">
                        @foreach($categorySales as $cat)
                            <div class="list-group-item border-0 rounded-3 d-flex justify-content-between align-items-center py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2"><i class="bi {{ $cat->icon ?? 'bi-folder' }}"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">{{ $cat->name }}</div>
                                        <div class="extra-small text-body-secondary">{{ $cat->projects_count }} Published Assets</div>
                                    </div>
                                </div>
                                <span class="badge bg-subtle text-primary border">Active</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
