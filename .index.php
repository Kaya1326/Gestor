<?php
require_once 'config.php';
require_once 'database/conexion.php';

$tasks = $database->getTasks();
$categories = $database->getCategories();
$stats = $database->getTaskStats();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= env('SITE_NAME') ?> - Sistema de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .completed { text-decoration: line-through; opacity: 0.7; }
        .priority-baja { border-left: 4px solid #28a745; }
        .priority-media { border-left: 4px solid #ffc107; }
        .priority-alta { border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand mb-0 h1">📝 <?= env('SITE_NAME') ?></span>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h4><?= $stats['total'] ?? 0 ?></h4>
                        <p>Total Tareas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h4><?= $stats['completed'] ?? 0 ?></h4>
                        <p>Completadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h4><?= $stats['pending'] ?? 0 ?></h4>
                        <p>Pendientes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Tareas -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">📋 Lista de Tareas</h4>
            </div>
            <div class="card-body">
                <?php if (empty($tasks)): ?>
                    <p class="text-muted">No hay tareas registradas aún.</p>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <div class="card mb-2 priority-<?= strtolower($task['priority']) ?>">
                            <div class="card-body">
                                <h5 class="card-title <?= $task['is_completed'] ? 'completed' : '' ?>">
                                    <?= htmlspecialchars($task['title']) ?>
                                    <?php if ($task['is_completed']): ?>
                                        <span class="badge bg-success">Completada</span>
                                    <?php endif; ?>
                                </h5>
                                <p class="card-text"><?= htmlspecialchars($task['description']) ?></p>
                                <div class="d-flex justify-content-between">
                                    <span class="badge" style="background-color: <?= $task['color'] ?>">
                                        <?= $task['category_name'] ?>
                                    </span>
                                    <span class="badge bg-<?= $task['priority'] == 'Alta' ? 'danger' : ($task['priority'] == 'Media' ? 'warning' : 'success') ?>">
                                        Prioridad: <?= $task['priority'] ?>
                                    </span>
                                    <small class="text-muted">
                                        Vence: <?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : 'Sin fecha' ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Categorías -->
        <div class="card mt-4">
            <div class="card-header">
                <h4 class="mb-0">🏷️ Categorías</h4>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($categories as $category): ?>
                        <span class="badge p-2" style="background-color: <?= $category['color'] ?>; font-size: 1em;">
                            <?= htmlspecialchars($category['name']) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>