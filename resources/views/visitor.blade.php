<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Visitor Request Form</h2>
    <form method="POST" action="/visitor/request">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Visitor Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
        </div>
        <div class="mb-3">
            <label for="id_number" class="form-label">ID Number</label>
            <input type="text" class="form-control" name="id_number" id="id_number" required>
        </div>
        <div class="mb-3">
            <label for="student_name" class="form-label">Student Name</label>
            <input type="text" class="form-control" name="student_name" id="student_name" required>
        </div>
        <button type="submit" class="btn btn-primary">Request Visit</button>
    </form>
</div>
</body>
</html>
