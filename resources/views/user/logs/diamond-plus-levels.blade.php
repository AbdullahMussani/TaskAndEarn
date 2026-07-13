@extends('layouts.user')
@section('title', 'Diamond Plus Levels')

@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="container-fluid px-3 px-md-4 py-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="te-page-title mb-0">Diamond Plus Level Unlocks</h5>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="stat-card h-100 p-3">
                        <small>Direct Sales</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-info">${{ number_format($directSales, 2) }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-card h-100 p-3">
                        <small>Highest Unlocked Level</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-success">
                                {{ $highestUnlockedLevel > 0 ? 'Level ' . $highestUnlockedLevel : 'None' }}
                            </h6>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-card h-100 p-3">
                        <small>Next Target</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-warning">
                                @if ($nextLevel)
                                    L{{ $nextLevel }}: ${{ number_format($nextTarget, 2) }}
                                @else
                                    All levels unlocked
                                @endif
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            @if ($nextLevel)
                <div class="alert alert-dark border border-secondary mb-4">
                    Remaining for Level {{ $nextLevel }}: <strong>${{ number_format($remainingForNextLevel, 2) }}</strong>
                </div>
            @endif

            <div class="te-panel">
                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Level</th>
                                    <th>Cumulative Target</th>
                                    <th>Status</th>
                                    <th>Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($levelRows as $row)
                                    <tr>
                                        <td>Level {{ $row['level'] }}</td>
                                        <td>${{ number_format($row['target'], 2) }}</td>
                                        <td>
                                            @if ($row['status'] === 'Unlocked')
                                                <span class="badge bg-success">{{ $row['status'] }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $row['status'] }}</span>
                                            @endif
                                        </td>
                                        <td>${{ number_format($row['remaining'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
