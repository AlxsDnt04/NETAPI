<?php
require_once 'config.php';
$token = getTokenFile();

// Configuración de la petición
$ch = curl_init($API_URL . "/Products");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);
$productos = $result['data'] ?? [];
?>

<div class="card shadow-sm mt-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-primary">Inventario de Productos</h5>
        <span class="badge bg-info text-dark">
            Total: <?php echo $result['totalCount'] ?? 0; ?> registros
        </span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" style="width: 80px;">ID</th>
                    <th>Producto</th>
                    <th>Descripción</th>
                    <th class="text-end">Precio</th>
                    <th class="text-center" style="width: 200px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($productos)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No hay productos disponibles.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td class="ps-3 text-secondary font-monospace">#<?php echo $p['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
                        <td>
                            <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                <?php echo htmlspecialchars($p['description']); ?>
                            </small>
                        </td>
                        <td class="text-end fw-bold text-dark">
                            $<?php echo number_format($p['price'], 2); ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="ver.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-info btn-sm" title="Ver detalle">👁️</a>
                                <a href="editar.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-warning btn-sm" title="Editar">✏️</a>
                                <a href="eliminar.php?id=<?php echo $p['id']; ?>" 
                                   class="btn btn-outline-danger btn-sm" 
                                   onclick="return confirm('¿Estás seguro de eliminar este producto?')" 
                                   title="Eliminar">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
    </ul>
</nav>