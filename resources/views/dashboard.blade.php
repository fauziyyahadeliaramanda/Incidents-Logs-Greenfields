<!DOCTYPE html>
<html>

<head>
    <title>Incident Monitoring Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f5f7fb;
        }

        .card-box{
            border:none;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
        }

        .dashboard-title{
            font-weight:700;
        }

        .table{
            background:white;
            border-radius:15px;
            overflow:hidden;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="dashboard-title">
                Incident Monitoring Dashboard
            </h1>

            <p class="text-muted">
                Real-time operational incident monitoring system
            </p>
        </div>

        <a href="/create" class="btn btn-primary btn-lg">
            + Add Incident
        </a>

    </div>

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h5>Total Incident</h5>

                <h1>
                    {{ $incidents->count() }}
                </h1>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h5>High Severity</h5>

                <h1 class="text-danger">
                    {{ $incidents->where('severity','High')->count() }}
                </h1>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-box p-4">

                <h5>Resolved</h5>

                <h1 class="text-success">
                    {{ $incidents->where('status','Resolved')->count() }}
                </h1>

            </div>

        </div>

    </div>

    <div class="card card-box p-4">

        <table class="table align-middle">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            @foreach($incidents as $incident)

                <tr>

                    <td>
                        {{ $incident->id }}
                    </td>

                    <td>
                        {{ $incident->title }}
                    </td>

                    <td>
                        {{ $incident->description }}
                    </td>

                    <td>

                        @if($incident->severity == 'High')

                            <span class="badge bg-danger">
                                High
                            </span>

                        @elseif($incident->severity == 'Medium')

                            <span class="badge bg-warning text-dark">
                                Medium
                            </span>

                        @else

                            <span class="badge bg-success">
                                Low
                            </span>

                        @endif

                    </td>

                    <td>

                        @if($incident->status == 'Resolved')

                            <span class="badge bg-success">
                                Resolved
                            </span>

                        @elseif($incident->status == 'On Progress')

                            <span class="badge bg-warning text-dark">
                                On Progress
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Open
                            </span>

                        @endif

                    </td>

                    <td>

                        <a
                            href="/edit/{{ $incident->id }}"
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <a
                            href="/delete/{{ $incident->id }}"
                            class="btn btn-danger btn-sm"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>

</html>