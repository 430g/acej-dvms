<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receptionist Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Receptionist Dashboard</h2>
    <p>All registered and temporary visitors for today</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Visitor Name</th>
                <th>Type</th>
                <th>Date</th>
                <th>Approved By Parent</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- Example loop --}}
            @foreach($visitors ?? [] as $visitor)
                <tr>
                    <td>{{ $visitor->name }}</td>
                    <td>{{ $visitor->type }}</td>
                    <td>{{ $visitor->visit_date }}</td>
                    <td>{{ $visitor->parent_approved ? 'Yes' : 'No' }}</td>
                    <td>{{ $visitor->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
