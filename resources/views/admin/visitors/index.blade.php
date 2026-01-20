@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Visitor Statistics</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.index') }}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
              
            </ul>
        </div>

        <div class="wg-box">
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total Visitors</h6>
                            <div class="d-flex align-items-center">
                                <span class="display-6 fw-bold">{{ $totalVisitors }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Unique Visitors</h6>
                            <div class="d-flex align-items-center">
                                <span class="display-6 fw-bold">{{ $uniqueVisitors }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Last Updated</h6>
                            <div class="d-flex align-items-center">
                                <span class="display-6 fw-bold">Recent data for the last 30 days</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="wg-table table-all-user">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>IP Address</th>
                                <th>User Agent</th>
                                <th>Visited At</th>
                            </tr>
                        </thead>
                    <tbody>
                     @foreach ($recentVisitors as $visitor)
                        <tr>
                            <td>{{ $visitor->ip_address }}</td>
                            <td> {{ $visitor->user_agent }}</td>
                            <td>{{ $visitor->visited_at }}</td>
                            
                            
                        </tr>
                        @endforeach
                    </tbody>
                    </table>
            </div>
            </div>
             <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Visitors by Date (Last 30 Days)</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach ($visitorsByDate as $data)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class=""><p>{{ $data->date }}</p></span>
                                <span class="badge bg-primary text-white" style="font-size:15px;">{{ $data->count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                   
            </div>
        </div>
    </div>
</div>
@endsection

