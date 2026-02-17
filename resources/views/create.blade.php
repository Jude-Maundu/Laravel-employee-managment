<!-- <!-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
</head>
<body>
    <fieldset style="width: 50%; margin: auto; margin-top: 50px;">
        <legend style="text-align: center; font-size: 24px;">Add Employee</legend>
        <div style="margin-bottom: 15px; text-align: right;">
            <a href="{{ route('employees.index') }}" style="padding: 10px 15px; background-color: #007BFF; color: white; text-decoration: none; border-radius: 5px;">View All Employees</a>
        </div>
        @if (session('success'))
            <div style="color: green; text-align: center; margin-bottom: 15px;">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px;">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;"> 
                <label for="firstname">First Name:</label><br>
                <input type="text" id="firstname" name="firstname" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="secondname">Second Name:</label><br>
                <input type="text" id="secondname" name="secondname" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="idno">ID Number:</label><br>
                <input type="number" id="idno" name="idno" required style="width: 100%; padding: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 8px;">
            </div> 
            <div style="margin-bottom: 15px;">
                <label for="department">Department:</label><br>
                <select name="department" id="department" required style="width: 100%; padding: 8px;">
                    <option value="Human Resource">Human Resource</option>
                    <option value="ICT">ICT</option>
                    <option value="Accounts">Accounts</option>
                </select>
            </div>
            <button type="submit" style="width: 100%; padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer;" value="Add Employee">Create Employee</button>
        </form>

    </fieldset>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 25px;
            text-align: center;
            color: #343a40;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Create New Employee</h2>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Employee Form -->
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label for="department" class="form-label">Department</label>
            <input type="text" class="form-control" id="department" name="department" placeholder="Enter department" required>
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input type="number" class="form-control" id="salary" name="salary" placeholder="Enter salary" required>
        </div>

        <div class="mb-3">
            <label for="hired_date" class="form-label">Hired Date</label>
            <input type="date" class="form-control" id="hired_date" name="hired_date" required>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Add Employee</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
