<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Laravel</title>

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background: #0d6efd;
            color: white;
            padding-top: 1rem;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: .75rem 1rem;
            border-radius: .5rem;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
        }
        .content {
            padding: 2rem;
        }
        .card {
            border: none;
            border-radius: 1rem;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar">
            <h4 class="px-3 mb-4">Mi Dashboard</h4>
            <a href="#"><i class="bi bi-speedometer2"></i> Inicio</a>
            <a href="#"><i class="bi bi-people"></i> Usuarios</a>
            <a href="#"><i class="bi bi-bar-chart"></i> Reportes</a>
            <a href="#"><i class="bi bi-gear"></i> Configuración</a>
        </nav>

        <!-- Contenido principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 content">
            <!-- Navbar superior -->
            <nav class="navbar navbar-light bg-white shadow-sm rounded mb-4 px-3">
                <span class="navbar-brand mb-0 h5">Panel de Control</span>
                <div>
                    <i class="bi bi-person-circle fs-4"></i>
                    <span class="ms-2">Admin</span>
                </div>
            </nav>

            <!-- Tarjetas -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm p-3">
                        <h6 class="text-muted">Usuarios</h6>
                        <h3>1,245</h3>
                        <small class="text-success"><i class="bi bi-arrow-up"></i> +4.5%</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3">
                        <h6 class="text-muted">Ventas</h6>
                        <h3>$32,500</h3>
                        <small class="text-success"><i class="bi bi-arrow-up"></i> +2.1%</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3">
                        <h6 class="text-muted">Pedidos</h6>
                        <h3>342</h3>
                        <small class="text-danger"><i class="bi bi-arrow-down"></i> -1.2%</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3">
                        <h6 class="text-muted">Visitas</h6>
                        <h3>12.4k</h3>
                        <small class="text-success"><i class="bi bi-arrow-up"></i> +8.3%</small>
                    </div>
                </div>
            </div>

            <!-- Gráfico -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Ventas Mensuales</h5>
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>

            <!-- Tabla -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Usuarios Recientes</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Ana López</td>
                                <td>ana@example.com</td>
                                <td>Admin</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Juan Pérez</td>
                                <td>juan@example.com</td>
                                <td>Editor</td>
                                <td><span class="badge bg-warning">Pendiente</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>María Díaz</td>
                                <td>maria@example.com</td>
                                <td>Usuario</td>
                                <td><span class="badge bg-danger">Inactivo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script>
    // Configuración del gráfico con Chart.js
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Ventas ($)',
                data: [12000, 15000, 18000, 13000, 20000, 25000, 27000],
                borderWidth: 3,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>
