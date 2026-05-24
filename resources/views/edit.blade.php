<!DOCTYPE html>
<html>

<head>
    <title>Edit Incident</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>Edit Incident</h1>

    <form action="/update/{{ $incident->id }}" method="POST">

        @csrf

        <div class="mb-3">

            <label>Title</label>

            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ $incident->title }}"
            >

        </div>

        <div class="mb-3">

            <label>Description</label>

            <textarea
                name="description"
                class="form-control"
            >{{ $incident->description }}</textarea>

        </div>

        <div class="mb-3">

            <label>Severity</label>

            <select
                name="severity"
                class="form-control"
            >

                <option
                    {{ $incident->severity == 'High' ? 'selected' : '' }}
                >
                    High
                </option>

                <option
                    {{ $incident->severity == 'Medium' ? 'selected' : '' }}
                >
                    Medium
                </option>

                <option
                    {{ $incident->severity == 'Low' ? 'selected' : '' }}
                >
                    Low
                </option>

            </select>

        </div>

        <div class="mb-3">

            <label>Status</label>

            <select
                name="status"
                class="form-control"
            >

                <option
                    {{ $incident->status == 'Open' ? 'selected' : '' }}
                >
                    Open
                </option>

                <option
                    {{ $incident->status == 'On Progress' ? 'selected' : '' }}
                >
                    On Progress
                </option>

                <option
                    {{ $incident->status == 'Resolved' ? 'selected' : '' }}
                >
                    Resolved
                </option>

            </select>

        </div>

        <button class="btn btn-primary">
            Update Incident
        </button>

    </form>

</div>

</body>

</html>