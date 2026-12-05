<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel - BreakdownHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid px-3 px-md-4">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🛡️ BreakdownHelp Admin</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">
                Logged in as: <strong>{{ $user->full_name }}</strong>
                <span class="badge bg-info text-dark ms-1">Administrator</span>
            </span>
            <a href="{{ route('home') }}" class="btn btn-outline-info btn-sm fw-semibold">🏠 Home</a>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-fluid px-3 px-md-4 mt-4 mb-5">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. SYSTEM KPI SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm border-start border-4 border-primary h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-bold">Total Users</small>
                    <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_users'] }}</h2>
                    <small class="text-muted">{{ $stats['total_drivers'] }} Drivers registered</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm border-start border-4 border-info h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-bold">Service Providers</small>
                    <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_mechanics'] + $stats['total_tow'] }}</h2>
                    <small class="text-muted">{{ $stats['total_mechanics'] }} Mechanics | {{ $stats['total_tow'] }} Tow</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm border-start border-4 border-warning h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-bold">Total Requests</small>
                    <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_requests'] }}</h2>
                    <small class="text-warning-emphasis fw-semibold">{{ $stats['pending_jobs'] }} Pending now</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm border-start border-4 border-success h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-bold">Completed Jobs</small>
                    <h2 class="fw-bold mb-0 mt-1 text-success">{{ $stats['completed_jobs'] }}</h2>
                    <small class="text-muted">Successfully resolved</small>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVIGATION TABS FOR ADMIN MODULES -->
    <ul class="nav nav-tabs mb-4 fw-semibold" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#providersTab" type="button">
                🔧 Provider Verification ({{ count($mechanics) + count($towServices) }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#requestsTab" type="button">
                🚨 All Breakdown Requests ({{ count($allRequests) }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#usersTab" type="button">
                👥 Registered Users ({{ count($allUsers) }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviewsTab" type="button">
                ⭐ Customer Reviews ({{ count($allReviews) }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#guidesTab" type="button">
                📚 Troubleshoot Guides ({{ count($allGuides) }})
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- TAB 1: PROVIDER VERIFICATION (MECHANICS & TOW SERVICES) -->
        <div class="tab-pane fade show active" id="providersTab">
            <!-- Mechanics Table -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="fw-bold mb-0">🔧 Registered Mechanics Verification</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Workshop / Name</th>
                                <th>Phone</th>
                                <th>Area & GPS</th>
                                <th>Specializations</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mechanics as $mech)
                                <tr>
                                    <td>#{{ $mech->mechanic_id }}</td>
                                    <td class="fw-bold">{{ $mech->name }}</td>
                                    <td>{{ $mech->user->phone ?? 'N/A' }}</td>
                                    <td class="small">
                                        {{ $mech->location ?? 'Not set' }}<br>
                                        <span class="text-muted">{{ $mech->latitude ? $mech->latitude . ', ' . $mech->longitude : 'No GPS' }}</span>
                                    </td>
                                    <td class="small">{{ $mech->specialization ?? 'General' }}</td>
                                    <td>⭐ {{ number_format($mech->rating, 1) }}</td>
                                    <td>
                                        @if ($mech->is_verified)
                                            <span class="badge bg-success">✅ Verified</span>
                                        @else
                                            <span class="badge bg-warning text-dark">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.mechanics.verify', $mech->mechanic_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $mech->is_verified ? 'btn-outline-secondary' : 'btn-success fw-bold' }}">
                                                {{ $mech->is_verified ? 'Revoke' : 'Approve ✓' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted py-3">No mechanics registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tow Services Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="fw-bold mb-0">🚛 Registered Tow Services Verification</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Company Name</th>
                                <th>Phone</th>
                                <th>Area & GPS</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($towServices as $tow)
                                <tr>
                                    <td>#{{ $tow->tow_id }}</td>
                                    <td class="fw-bold">{{ $tow->company_name }}</td>
                                    <td>{{ $tow->user->phone ?? 'N/A' }}</td>
                                    <td class="small">
                                        {{ $tow->location ?? 'Not set' }}<br>
                                        <span class="text-muted">{{ $tow->latitude ? $tow->latitude . ', ' . $tow->longitude : 'No GPS' }}</span>
                                    </td>
                                    <td>⭐ {{ number_format($tow->rating, 1) }}</td>
                                    <td>
                                        @if ($tow->is_verified)
                                            <span class="badge bg-success">✅ Verified</span>
                                        @else
                                            <span class="badge bg-warning text-dark">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.tow.verify', $tow->tow_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $tow->is_verified ? 'btn-outline-secondary' : 'btn-success fw-bold' }}">
                                                {{ $tow->is_verified ? 'Revoke' : 'Approve ✓' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">No tow services registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: ALL BREAKDOWN REQUESTS -->
        <div class="tab-pane fade" id="requestsTab">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">🚨 System-Wide Breakdown Service Requests</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Req #</th>
                                <th>Driver</th>
                                <th>Vehicle & Issue</th>
                                <th>Type</th>
                                <th>Assigned Provider</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allRequests as $req)
                                <tr>
                                    <td class="fw-bold">#{{ $req->request_id }}</td>
                                    <td>{{ $req->driver->full_name ?? 'N/A' }}<br><small class="text-muted">{{ $req->driver->phone ?? '' }}</small></td>
                                    <td class="small">
                                        <strong>{{ $req->vehicle_type }}</strong> ({{ $req->vehicle_brand_model }})<br>
                                        <span class="text-danger">{{ $req->issue_type }}</span>
                                    </td>
                                    <td class="text-capitalize small">{{ str_replace('_', ' ', $req->service_type) }}</td>
                                    <td class="small">
                                        @if ($req->provider)
                                            {{ $req->mechanic ? $req->mechanic->name : ($req->towService ? $req->towService->company_name : $req->provider->full_name) }}
                                        @else
                                            <span class="text-muted">Unassigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $req->status === 'completed' ? 'bg-success' : ($req->status === 'accepted' ? 'bg-primary' : ($req->status === 'cancelled' ? 'bg-danger' : 'bg-warning text-dark')) }} text-uppercase">
                                            {{ $req->status }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $req->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">No service requests found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: REGISTERED USERS MANAGEMENT -->
        <div class="tab-pane fade" id="usersTab">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">👥 All Registered Platform Users</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Joined Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allUsers as $u)
                                <tr>
                                    <td>#{{ $u->user_id }}</td>
                                    <td class="fw-bold">{{ $u->full_name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ $u->phone }}</td>
                                    <td>
                                        <span class="badge {{ $u->user_type === 'admin' ? 'bg-info text-dark' : ($u->user_type === 'mechanic' ? 'bg-primary' : ($u->user_type === 'tow_service' ? 'bg-warning text-dark' : 'bg-secondary')) }} text-uppercase">
                                            {{ str_replace('_', ' ', $u->user_type) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $u->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if ($u->user_type !== 'admin')
                                            <form action="{{ route('admin.users.delete', $u->user_id) }}" method="POST" onsubmit="return confirm('Delete user {{ $u->full_name }} permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">Protected</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 4: CUSTOMER REVIEWS MODERATION -->
        <div class="tab-pane fade" id="reviewsTab">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">⭐ Customer Ratings & Reviews Moderation</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Review ID</th>
                                <th>Request #</th>
                                <th>Driver</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allReviews as $rev)
                                <tr>
                                    <td>#{{ $rev->review_id }}</td>
                                    <td>#{{ $rev->request_id }}</td>
                                    <td>{{ $rev->reviewer->full_name ?? 'N/A' }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ str_repeat('⭐', $rev->rating) }} ({{ $rev->rating }}/5)</span></td>
                                    <td class="small">{{ $rev->comment ?? '—' }}</td>
                                    <td class="small text-muted">{{ $rev->created_at->format('d M Y') }}</td>
                                    <td>
                                        <form action="{{ route('admin.reviews.delete', $rev->review_id) }}" method="POST" onsubmit="return confirm('Remove this review?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-3">No customer reviews submitted yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: MANAGE TROUBLESHOOT GUIDES -->
        <div class="tab-pane fade" id="guidesTab">
            <div class="row g-4">
                <!-- Left: Add New Guide Form -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-danger text-white py-3">
                            <h5 class="fw-bold mb-0">➕ Add New Troubleshoot Guide</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.troubleshoot.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Vehicle Category *</label>
                                        <select name="vehicle_category" class="form-select form-select-sm" required>
                                            <option value="Bike">Bike</option>
                                            <option value="Three-Wheeler">Three-Wheeler</option>
                                            <option value="Car">Car / Van</option>
                                            <option value="Lorry">Lorry</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Difficulty & Time *</label>
                                        <input type="text" name="difficulty" class="form-control form-control-sm" value="Easy (5-10 mins)" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Problem Title *</label>
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. Flat Tire / Puncture Replacement" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Symptoms (What driver notices) *</label>
                                    <textarea name="symptoms" rows="2" class="form-control form-control-sm" placeholder="e.g. Vehicle pulling to one side, low tire pressure..." required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Step-by-Step Self-Fix Instructions *</label>
                                    <textarea name="steps" rows="4" class="form-control form-control-sm" placeholder="1. Park safely and apply handbrake.
2. Loosen lug nuts before jacking up..." required></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Tools Needed (Optional)</label>
                                    <input type="text" name="tools_needed" class="form-control form-control-sm" placeholder="e.g. Jack, Lug wrench, Spare wheel">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">YouTube Video Link (Optional)</label>
                                    <input type="url" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=...">
                                    <small class="text-muted" style="font-size: 0.75rem;">Paste any standard YouTube URL — it converts automatically.</small>
                                </div>

                                <button type="submit" class="btn btn-danger w-100 fw-bold">Publish Guide</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Existing Published Guides List -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="fw-bold mb-0">📋 Published Self-Fix Guides</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Issue Title</th>
                                        <th>Difficulty</th>
                                        <th>Video</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($allGuides as $g)
                                        <tr>
                                            <td><span class="badge bg-danger">{{ $g->vehicle_category }}</span></td>
                                            <td class="fw-semibold small">{{ $g->title }}</td>
                                            <td class="small text-muted">{{ $g->difficulty }}</td>
                                            <td>
                                                @if ($g->video_url)
                                                    <span class="badge bg-success">Yes</span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.troubleshoot.delete', $g->guide_id) }}" method="POST" onsubmit="return confirm('Delete this guide?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-3">No troubleshoot guides added yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>