<?php
/**
 * Database Backup
 */

require_once __DIR__ . '/../../app/bootstrap.php';

Auth::requireAdmin();

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'backup') {
    $config = require __DIR__ . '/../../config/database.php';
    $backupDir = __DIR__ . '/../../backups/';
    
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $backupFile = $backupDir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Simple backup using mysqldump if available, otherwise manual export
    $command = sprintf(
        'mysqldump -u%s -p%s %s > %s 2>&1',
        escapeshellarg($config['username']),
        escapeshellarg($config['password']),
        escapeshellarg($config['dbname']),
        escapeshellarg($backupFile)
    );
    
    exec($command, $output, $returnVar);
    
    if ($returnVar === 0 && file_exists($backupFile)) {
        $successMessage = 'Backup created successfully: ' . basename($backupFile);
    } else {
        $errorMessage = 'Backup failed. Make sure mysqldump is available, or use phpMyAdmin.';
    }
}

// List existing backups
$backupDir = __DIR__ . '/../../backups/';
$backups = [];
if (is_dir($backupDir)) {
    $files = glob($backupDir . 'backup_*.sql');
    rsort($files);
    foreach ($files as $file) {
        $backups[] = [
            'filename' => basename($file),
            'size' => filesize($file),
            'date' => date('Y-m-d H:i:s', filemtime($file))
        ];
    }
}

$pageTitle = 'Database Backup';
ob_start();
?>
<div class="container-fluid">
    <h1>Database Backup</h1>
    
    <div class="card mb-4">
        <div class="card-header"><h5>Create Backup</h5></div>
        <div class="card-body">
            <form method="POST">
                <?= csrfInput() ?>
                <input type="hidden" name="action" value="backup">
                <p>Click the button below to create a full database backup.</p>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-database"></i> Create Backup Now
                </button>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header"><h5>Existing Backups</h5></div>
        <div class="card-body">
            <?php if (empty($backups)): ?>
                <p class="text-muted">No backups found.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Filename</th>
                                <th>Size</th>
                                <th>Date Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td><?= e($backup['filename']) ?></td>
                                    <td><?= number_format($backup['size'] / 1024, 2) ?> KB</td>
                                    <td><?= $backup['date'] ?></td>
                                    <td>
                                        <a href="<?= baseUrl('admin/download_backup.php?file=' . urlencode($backup['filename'])) ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> Download
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="alert alert-info mt-4">
        <strong>Note:</strong> For production environments, consider setting up automated backups using cron jobs or scheduled tasks.
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../app/Views/layout.php';

