# Task Manager - Aplicação PHP Simples

Uma aplicação web simples para gerenciamento de tarefas, desenvolvida em PHP puro seguindo princípios de arquitetura limpa e boas práticas de segurança.

## 🚀 Características

- **CRUD Completo**: Criar, listar, editar e excluir tarefas
- **Interface Responsiva**: Design moderno e adaptável a diferentes dispositivos
- **Banco SQLite**: Sem necessidade de configuração externa
- **Validação de Dados**: Sanitização e validação de entrada
- **Arquitetura MVC**: Código organizado e fácil de manter
- **Segurança**: Proteção contra XSS e SQL Injection

## 📁 Estrutura do Projeto

```
teste-tecnico/
├── config/
│   ├── bootstrap.php      # Configuração inicial e autoloader
│   └── database.php       # Configuração do banco de dados
├── src/
│   ├── Controllers/
│   │   └── TaskController.php
│   ├── Models/
│   │   └── Task.php
│   └── Views/
│       ├── layout.php
│       └── tasks/
│           ├── index.php
│           ├── create.php
│           └── edit.php
├── public/
│   └── index.php          # Ponto de entrada da aplicação
├── database/              # Banco SQLite (criado automaticamente)
├── .env.example          # Exemplo de variáveis de ambiente
├── .env                  # Variáveis de ambiente (não versionado)
└── .gitignore
```

## 🛠️ Instalação e Execução

### Pré-requisitos

- PHP 7.4 ou superior
- Extensão PDO SQLite habilitada

### Passos para Execução

1. **Clone ou baixe o projeto**
   ```bash
   git clone <url-do-repositorio>
   cd teste-tecnico
   ```

2. **Configure as variáveis de ambiente**
   ```bash
   cp .env.example .env
   ```
   
3. **Inicie o servidor PHP**
   ```bash
   php -S localhost:8000 -t public
   ```

4. **Acesse a aplicação**
   Abra seu navegador e vá para: `http://localhost:8000`

## 🎯 Funcionalidades

### Gerenciamento de Tarefas

- **Listar Tarefas**: Visualize todas as tarefas com status e datas
- **Criar Tarefa**: Adicione novas tarefas com título, descrição e status
- **Editar Tarefa**: Modifique tarefas existentes
- **Excluir Tarefa**: Remova tarefas desnecessárias
- **Status**: Pendente, Em Progresso, Concluída

### Interface

- Design responsivo e moderno
- Feedback visual para diferentes status
- Confirmação antes de excluir
- Validação de formulários
- Mensagens de erro claras

## 🔒 Segurança

- **Sanitização**: Todos os dados de entrada são sanitizados
- **Validação**: Validação rigorosa no backend
- **Prepared Statements**: Proteção contra SQL Injection
- **XSS Protection**: Escape de dados na saída
- **Variáveis de Ambiente**: Configurações sensíveis protegidas

## 🏗️ Arquitetura

### Padrão MVC

- **Model**: Gerencia dados e lógica de negócio
- **View**: Interface do usuário
- **Controller**: Coordena Model e View

### Princípios Aplicados

- **Single Responsibility**: Cada classe tem uma responsabilidade
- **Separation of Concerns**: Separação clara entre camadas
- **DRY**: Reutilização de código
- **Clean Code**: Código legível e bem estruturado

## 🧪 Testando a Aplicação

1. Acesse `http://localhost:8000`
2. Clique em "Nova Tarefa" para criar uma tarefa
3. Preencha o formulário e salve
4. Teste as funcionalidades de edição e exclusão
5. Experimente diferentes status de tarefas

## 🔧 Configuração

### Variáveis de Ambiente

Edite o arquivo `.env` para personalizar:

```env
APP_NAME=Task Manager
APP_ENV=development
APP_DEBUG=true
APP_SECRET=your-secret-key
SERVER_PORT=8000
```

### Banco de Dados

O banco SQLite é criado automaticamente em `database/tasks.db`. Não requer configuração adicional.

## 📝 API Endpoints

- `GET /` ou `GET /tasks` - Lista todas as tarefas
- `GET /tasks/create` - Formulário de criação
- `POST /tasks` - Cria nova tarefa
- `GET /tasks/{id}/edit` - Formulário de edição
- `POST /tasks/{id}` - Atualiza tarefa
- `DELETE /tasks/{id}` - Exclui tarefa

## 🚀 Próximos Passos

Para expandir a aplicação, considere:

- Adicionar autenticação de usuários
- Implementar categorias de tarefas
- Adicionar datas de vencimento
- Criar API REST
- Implementar testes automatizados
- Adicionar paginação
- Implementar busca e filtros

## 📄 Licença

Este projeto é de uso livre para fins educacionais e de demonstração.