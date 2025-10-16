<?php
ob_start();
?>

<div class="card">
    <h2>Nova Tarefa</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/tasks">
        <div class="form-group">
            <label for="title">Título *</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="<?= htmlspecialchars($data['title'] ?? '') ?>"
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
            ><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" <?= ($data['status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>
                    Pendente
                </option>
                <option value="in_progress" <?= ($data['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>
                    Em Progresso
                </option>
                <option value="completed" <?= ($data['status'] ?? '') === 'completed' ? 'selected' : '' ?>>
                    Concluída
                </option>
            </select>
        </div>
        
        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-success">Criar Tarefa</button>
            <a href="/tasks" class="btn" style="margin-left: 10px;">Cancelar</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$title = 'Nova Tarefa - ' . APP_NAME;
include __DIR__ . '/../layout.php';
?>