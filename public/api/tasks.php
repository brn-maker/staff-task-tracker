<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/task.php';
require_once __DIR__ . '/../../includes/upload.php';

checkSessionTimeout();
requireLogin();

header('Content-Type: application/json; charset=utf-8');

$action = $_REQUEST['action'] ?? '';
$user = getCurrentUser();

try {
    switch ($action) {
        case 'filter':
            handleFilter();
            break;
        case 'sort':
            handleSort();
            break;
        case 'update_status':
            handleUpdateStatus();
            break;
        case 'create':
            handleCreate();
            break;
        default:
            jsonResponse(error('Invalid action'), 400);
    }
} catch (Exception $e) {
    logError('API error: ' . $e->getMessage());
    jsonResponse(error('An error occurred'), 500);
}

function handleFilter() {
    global $user;
    
    requireAdmin();
    
    $filters = [];
    
    if (!empty($_GET['status'])) {
        $filters['status'] = $_GET['status'];
    }
    
    if (!empty($_GET['assigned_to'])) {
        $filters['assigned_to'] = $_GET['assigned_to'];
    }
    
    $tasks = getTasks($filters);
    jsonResponse(success('Tasks filtered', ['tasks' => $tasks]));
}

function handleSort() {
    global $user;
    
    requireAdmin();
    
    $sort = $_GET['sort'] ?? 'created_at';
    $order = $_GET['order'] ?? 'DESC';
    
    $filters = [];
    if (!empty($_GET['status'])) {
        $filters['status'] = $_GET['status'];
    }
    if (!empty($_GET['assigned_to'])) {
        $filters['assigned_to'] = $_GET['assigned_to'];
    }
    
    $tasks = getTasks($filters, $sort, $order);
    jsonResponse(success('Tasks sorted', ['tasks' => $tasks]));
}

function handleUpdateStatus() {
    global $user;
    
    requireAdmin();
    
    $taskId = $_POST['task_id'] ?? null;
    $status = $_POST['status'] ?? null;
    
    if (!$taskId || !$status) {
        jsonResponse(error('Missing required fields'), 400);
    }
    
    $validStatuses = ['pending', 'in_progress', 'done'];
    if (!in_array($status, $validStatuses)) {
        jsonResponse(error('Invalid status'), 400);
    }
    
    $task = getTask($taskId);
    if (!$task) {
        jsonResponse(error('Task not found'), 404);
    }
    
    if (updateTask($taskId, ['status' => $status])) {
        jsonResponse(success('Task status updated'));
    } else {
        jsonResponse(error('Failed to update task'), 500);
    }
}

function handleCreate() {
    global $user;
    
    requireAdmin();
    
    // Verify CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        jsonResponse(error('Invalid CSRF token'), 403);
    }
    
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $priority = $_POST['priority'] ?? 'medium';
    $due_date = $_POST['due_date'] ?? null;
    $assigned_to = $_POST['assigned_to'] ?? null;
    
    // Validate
    if (empty($title)) {
        jsonResponse(error('Task title is required'), 400);
    }
    
    if (empty($assigned_to)) {
        jsonResponse(error('Must assign to a staff member'), 400);
    }
    
    // Create task
    $taskId = createTask([
        'title' => $title,
        'description' => $description,
        'priority' => $priority,
        'due_date' => $due_date ?: null,
        'assigned_to' => $assigned_to,
        'created_by' => $user['id']
    ]);
    
    if (!$taskId) {
        jsonResponse(error('Failed to create task'), 500);
    }
    
    // Handle file upload if present
    if (!empty($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = handleFileUpload($_FILES['file']);
        
        if ($uploadResult['success']) {
            addTaskAttachment(
                $taskId,
                $uploadResult['file_path'],
                $uploadResult['file_name']
            );
        } else {
            // Log but don't fail - task was created successfully
            logError('File upload failed for task ' . $taskId . ': ' . $uploadResult['error']);
        }
    }
    
    jsonResponse(success('Task created successfully', ['task_id' => $taskId]));
}
