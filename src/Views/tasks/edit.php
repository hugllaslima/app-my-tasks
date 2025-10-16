<?php
ob_start();
?>

<div class="card">
    <h2>Editar Tarefa</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/tasks/<?= $task['id'] ?>">
        <div class="form-group">
            <label for="title">Título *</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="<?= htmlspecialchars($data['title'] ?? $task['title']) ?>"
                required
                maxlength="255"
            >
        </div>
        
        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea 
                id="description" 
                name="description"
                placeholder="Descreva os detalhes da tarefa..."
            ><?= htmlspecialchars($data['description'] ?? $task['description']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php 
                $currentStatus = $data['status'] ?? $task['status'];
                $statuses = [
                    'pending' => 'Pendente',
                    'in_progress' => 'Em Progresso', 
                    'completed' => 'Concluída'
                ];
                ?>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $currentStatus === $value ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
            <a href="/tasks" class="btn" style="margin-left: 10px;">Cancelar</a>
        </div>
    </form>
    
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
        <small style="color: #666;">
            Criado em: <?= date('d/m/Y H:i', strtotime($task['created_at'])) ?>
            <?php if ($task['updated_at'] !== $task['created_at']): ?>
                | Última atualização: <?= date('d/m/Y H:i', strtotime($task['updated_at'])) ?>
            <?php endif; ?>
        </small>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Editar Tarefa - ' . APP_NAME;
include __DIR__ . '/../layout.php';
?>