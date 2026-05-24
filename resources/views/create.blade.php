<!DOCTYPE html>
<html>

<head>
    <title>Add Incident</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color:#f5f7fb;
        }

        .form-card{
            border:none;
            border-radius:20px;
            box-shadow:0 4px 15px rgba(0,0,0,0.05);
        }

        .title{
            font-weight:700;
        }

        .form-control,
        .form-select{
            height:50px;
            border-radius:10px;
        }

        textarea.form-control{
            height:120px;
        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card form-card p-5">

                <div class="mb-4">

                    <h1 class="title">
                        Add New Incident
                    </h1>

                    <p class="text-muted">
                        Create and monitor operational incidents in real-time
                    </p>

                </div>

                <form action="/store" method="POST">

                    @csrf

                    <div class="mb-4">

                        <label class="form-label">
                            Incident Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Example: Server Down"
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Describe the incident..."
                        ></textarea>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Severity Level
                        </label>

                        <select
                            name="severity"
                            class="form-select"
                        >
                            <option>High</option>
                            <option>Medium</option>
                            <option>Low</option>
                        </select>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Incident Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                        >
                            <option>Open</option>
                            <option>On Progress</option>
                            <option>Resolved</option>
                        </select>

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="/" class="btn btn-secondary btn-lg">
                            Back
                        </a>

                        <button class="btn btn-primary btn-lg">
                            Save Incident
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

</body>

</html>