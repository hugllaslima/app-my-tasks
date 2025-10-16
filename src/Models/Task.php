<?php
namespace App\Models;

use PDO;

class Task
{
    private $pdo;
    
    public function __construct()
    {
        $this->pdo = $GLOBALS['pdo'];
    }
    
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data)
    {
        $sql = "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            $this->sanitize($data['title']),
            $this->sanitize($data['description'] ?? ''),
            $this->sanitize($data['status'] ?? 'pending')
        ]);
    }
    
    public function update($id, $data)
    {
        $sql = "UPDATE tasks SET title = ?, description = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            $this->sanitize($data['title']),
            $this->sanitize($data['description'] ?? ''),
            $this->sanitize($data['status'] ?? 'pending'),
            $id
        ]);
    }
    
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function validate($data)
    {
        $errors = [];
        
        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'O título é obrigatório';
        }
        
        if (strlen($data['title'] ?? '') > 255) {
            $errors[] = 'O título deve ter no máximo 255 caracteres';
        }
        
        $validStatuses = ['pending', 'in_progress', 'completed'];
        if (!empty($data['status']) && !in_array($data['status'], $validStatuses)) {
            $errors[] = 'Status inválido';
        }
        
        return $errors;
    }
    
    private function sanitize($value)
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }
}