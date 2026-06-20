<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Douane CM-CN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include 'layouts/sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <h2 class="mb-4">Vue d'ensemble</h2>
            <h3 class="mb-4">MON FAMEUX PROJET</h3>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card p-3 shadow">
                        <h6>Total Déclarations</h6>
                        <h3><?= $data['totalDeclarations'] ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow">
                        <h6>Expéditions en cours</h6>
                        <h3><?= $data['expeditionsInProgress'] ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow">
                        <h6>Valeur Totale (FCFA)</h6>
                        <h3><?= number_format($data['totalValue'], 0, ',', ' ') ?></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow">
                        <h6>Déclarations Validées</h6>
                        <h3><?= $data['validatedDeclarations'] ?></h3>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Déclarations par statut</h5>
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Activité récente</h5>
                        <ul class="list-group">
                            <?php foreach($data['recentActivities'] as $activity): ?>
                            <li class="list-group-item">
                                <?= $activity['description'] ?>
                                <br><small><?= $activity['created_at'] ?></small>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../public/js/dashboard.js"></script>
    <script>
    const statusData = {
        labels: <?= json_encode(array_column($data['declarationsByStatus'], 'statut')) ?>,
        datasets: [{
            label: 'Déclarations',
            data: <?= json_encode(array_column($data['declarationsByStatus'], 'total')) ?>,
            backgroundColor: ['#808080', '#ffcc00', '#8fc1a9', '#008751', '#ce1126']
        }]
    };

    new chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: statusData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    </script>
</body>

</html>
