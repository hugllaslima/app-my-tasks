<?php
ob_start();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Minhas Tarefas</h2>
        <a href="/tasks/create" class="btn">Nova Tarefa</a>
    </div>
    
    <?php if (empty($tasks)): ?>
        <p style="text-align: center; color: #666; padding: 40px;">
            Nenhuma tarefa encontrada. <a href="/tasks/create">Criar primeira tarefa</a>
        </p>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="task-item <?= $task['status'] ?>">
                <h3><?= htmlspecialchars($task['title']) ?></h3>
                
                <?php if (!empty($task['description'])): ?>
                    <p><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                <?php endif; ?>
                
                <div class="task-meta">
                    <span class="status-badge status-<?= $task['status'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                    </span>
                    
                    <span style="margin-left: 10px;">
                        Criado em: <?= date('d/m/Y H:i', strtotime($task['created_at'])) ?>
                    </span>
                    
                    <?php if ($task['updated_at'] !== $task['created_at']): ?>
                        <span style="margin-left: 10px;">
                            Atualizado em: <?= date('d/m/Y H:i', strtotime($task['updated_at'])) ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="task-actions">
                    <a href="/tasks/<?= $task['id'] ?>/edit" class="btn">Editar</a>
                    <button onclick="deleteTask(<?= $task['id'] ?>)" class="btn btn-danger">Excluir</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function deleteTask(id) {
    if (confirm('Tem certeza que deseja excluir esta tarefa?')) {
        fetch('/tasks/' + id, {
            method: 'DELETE'
        }).then(() => {
            location.reload();
        });
    }
}
</script>

<?php
$content = ob_get_clean();
$title = 'Lista de Tarefas - ' . APP_NAME;
include __DIR__ . '/../layout.php';
?>