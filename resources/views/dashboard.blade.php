<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employee Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

/* ================= BASE ================= */

:root{
    --bg:#f8fafc;
    --card:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
    --border:#e2e8f0;
}

[data-theme="dark"]{
    --bg:#020617;
    --card:#020617;
    --text:#e5e7eb;
    --muted:#94a3b8;
    --border:#1e293b;
}

body{
    font-family:'Inter',sans-serif;
    background:var(--bg);
    color:var(--text);
}

/* ================= NAV ================= */

.navbar{
    background:#020617;
}

/* ================= LAYOUT ================= */

.main-card{
    background:var(--card);
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    border:1px solid var(--border);
}

/* ================= STATS ================= */

.stat{
    padding:15px;
    border-radius:14px;
    color:white;
}

.bg1{background:linear-gradient(135deg,#3b82f6,#2563eb);}
.bg2{background:linear-gradient(135deg,#10b981,#059669);}
.bg3{background:linear-gradient(135deg,#fb923c,#f97316);}
.bg4{background:linear-gradient(135deg,#8b5cf6,#7c3aed);}

/* ================= TABLE ================= */

.table{
    color:var(--text);
}

.table thead{
    background:var(--border);
}

.table td,.table th{
    border-color:var(--border);
}

/* ================= CARDS ================= */

.small-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:16px;
}

/* ================= PAGINATION ================= */

.pagination svg{display:none;}

.pagination .page-link{
    background:var(--border);
    color:var(--text);
    border:none;
    border-radius:8px;
}

.pagination .active .page-link{
    background:#2563eb;
}

/* ================= DARK TOGGLE ================= */

.theme-btn{
    border:none;
    background:transparent;
    color:white;
    font-size:20px;
}

</style>
</head>

<body>

<!-- NAV -->
<nav class="navbar navbar-dark py-3 mb-4">
<div class="container d-flex justify-content-between">

<span class="navbar-brand fw-bold fs-4">
<i class="bi bi-people-fill"></i> Employee Manager
</span>

<button id="themeToggle" class="theme-btn">
<i class="bi bi-moon-fill"></i>
</button>

</div>
</nav>


<div class="container mb-5">


<!-- MAIN SECTION -->
<div class="main-card p-4">


<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

<div>
<h3 class="fw-bold mb-0">Dashboard</h3>
<small class="text-muted">Employee Overview</small>
</div>

<a href="{{ route('employees.create') }}" class="btn btn-primary px-4">
<i class="bi bi-plus-circle"></i> Add Employee
</a>

</div>


<!-- STATS -->
<div class="row g-3 mb-4">

<div class="col-md-3">
<div class="stat bg1">
<small>Total Employees</small>
<h4>{{ $totalEmployees }}</h4>
</div>
</div>

<div class="col-md-3">
<div class="stat bg2">
<small>Total Salary</small>
<h5>KES {{ number_format($totalSalary) }}</h5>
</div>
</div>

<div class="col-md-3">
<div class="stat bg3">
<small>Highest Salary</small>
<h5>KES {{ number_format($highestSalary) }}</h5>
</div>
</div>

<div class="col-md-3">
<div class="stat bg4">
<small>Lowest Salary</small>
<h5>KES {{ number_format($lowestSalary) }}</h5>
</div>
</div>

</div>


<!-- FILTER -->
<form method="GET" class="mb-4">

<div class="row g-3">

<div class="col-md-3">
<input type="text" name="search" class="form-control"
placeholder="Search..."
value="{{ request('search') }}">
</div>

<div class="col-md-3">
<select name="department" class="form-select">
<option value="">All Departments</option>

@foreach($departments as $dept)
<option value="{{ $dept }}"
{{ request('department')==$dept?'selected':'' }}>
{{ $dept }}
</option>
@endforeach

</select>
</div>

<div class="col-md-3">
<select name="sort" class="form-select">
<option value="">Sort Salary</option>
<option value="high">High → Low</option>
<option value="low">Low → High</option>
</select>
</div>

<div class="col-md-3 text-end">
<button class="btn btn-dark px-4">Filter</button>
<a href="/dashboard" class="btn btn-outline-secondary px-4">Reset</a>
</div>

</div>

</form>


<!-- CONTENT GRID -->
<div class="row g-4">


<!-- EMPLOYEES -->
<div class="col-lg-9">

<div class="small-card p-3 h-100">

<h6 class="fw-bold mb-3">Employees</h6>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Dept</th>
<th>Email</th>
<th>Salary</th>
<th>Hired</th>
<th></th>
</tr>
</thead>

<tbody>

@foreach($employees as $emp)

<tr>

<td>{{ $emp->id }}</td>

<td class="fw-semibold">{{ $emp->name }}</td>

<td>
<span class="badge bg-primary-subtle text-primary">
{{ $emp->department }}
</span>
</td>

<td>{{ $emp->email }}</td>

<td>KES {{ number_format($emp->salary) }}</td>

<td>{{ $emp->hired_date }}</td>

<td>

<a href="{{ route('employees.edit',$emp->id) }}"
class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>

<form action="{{ route('employees.destroy',$emp->id) }}"
method="POST"
class="d-inline"
onsubmit="return confirm('Delete?')">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger">
<i class="bi bi-trash"></i>
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>


<div class="mt-3 d-flex justify-content-center">

{{ $employees->links('pagination::bootstrap-5') }}

</div>

</div>

</div>


<!-- TOP 5 -->
<div class="col-lg-3">

<div class="small-card p-3 h-100">

<h6 class="fw-bold mb-3">Top Earners</h6>

<ul class="list-group list-group-flush">

@foreach($topEmployees as $top)

<li class="list-group-item d-flex justify-content-between bg-transparent text-reset">

<span>{{ $top->name }}</span>

<span class="text-success fw-semibold">
{{ number_format($top->salary) }}
</span>

</li>

@endforeach

</ul>

</div>

</div>


</div><!-- GRID -->


</div><!-- MAIN -->


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* DARK MODE */

const toggle = document.getElementById('themeToggle');
const root = document.documentElement;

if(localStorage.getItem('theme') === 'dark'){
    root.setAttribute('data-theme','dark');
}

toggle.addEventListener('click',()=>{

if(root.getAttribute('data-theme') === 'dark'){
    root.removeAttribute('data-theme');
    localStorage.setItem('theme','light');
}else{
    root.setAttribute('data-theme','dark');
    localStorage.setItem('theme','dark');
}

});

</script>

</body>
</html>
