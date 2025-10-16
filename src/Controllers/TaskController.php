<?php
namespace App\Controllers;

use App\Models\Task;

class TaskController
{
    private $taskModel;
    
    public function __construct()
    {
        $this->taskModel = new Task();
    }
    
    public function index()
    {
        $tasks = $this->taskModel->getAll();
        $this->render('tasks/index', ['tasks' => $tasks]);
    }
    
    public function create()
    {
        $this->render('tasks/create');
    }
    
    public function store()
    {
        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'pending'
        ];
        
        $errors = $this->taskModel->validate($data);
        
        if (empty($errors)) {
            if ($this->taskModel->create($data)) {
                $this->redirect('/tasks');
                return;
            } else {
                $errors[] = 'Erro ao criar a tarefa';
            }
        }
        
        $this->render('tasks/create', ['errors' => $errors, 'data' => $data]);
    }
    
    public function edit($id)
    {
        $task = $this->taskModel->getById($id);
        
        if (!$task) {
            http_response_code(404);
            echo "Tarefa não encontrada";
            return;
        }
        
        $this->render('tasks/edit', ['task' => $task]);
    }
    
    public function update($id)
    {
        $task = $this->taskModel->getById($id);
        
        if (!$task) {
            http_response_code(404);
            echo "Tarefa não encontrada";
            return;
        }
        
        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'pending'
        ];
        
        $errors = $this->taskModel->validate($data);
        
        if (empty($errors)) {
            if ($this->taskModel->update($id, $data)) {
                $this->redirect('/tasks');
                return;
            } else {
                $errors[] = 'Erro ao atualizar a tarefa';
            }
        }
        
        $this->render('tasks/edit', ['task' => $task, 'errors' => $errors, 'data' => $data]);
    }
    
    public function delete($id)
    {
        if ($this->taskModel->delete($id)) {
            $this->redirect('/tasks');
        } else {
            http_response_code(500);
            echo "Erro ao deletar a tarefa";
        }
    }
    
    private function render($view, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "View não encontrada: $view";
        }
    }
    
    private function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}