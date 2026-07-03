<?php
// Task functions

// Get tasks with filtering and sorting
function getTasks($filters = [], $sort = 'created_at', $order = 'DESC') {
    $conn = getConnection();
    
    $query = 'SELECT t.*, u.name as assigned_name, creator.name as creator_name 
              FROM tasks t 
              LEFT JOIN users u ON t.assigned_to = u.id 
              LEFT JOIN users creator ON t.created_by = creator.id 
              WHERE 1=1';
    
    $params = [];
    
    // Apply filters
    if (!empty($filters['status'])) {
        $query .= ' AND t.status = :status';
        $params[':status'] = $filters['status'];
    }
    
    if (!empty($filters['assigned_to'])) {
        $query .= ' AND t.assigned_to = :assigned_to';
        $params[':assigned_to'] = $filters['assigned_to'];
    }
    
    if (!empty($filters['priority'])) {
        $query .= ' AND t.priority = :priority';
        $params[':priority'] = $filters['priority'];
    }
    
    if (!empty($filters['user_id'])) {
        $query .= ' AND t.assigned_to = :user_id';
        $params[':user_id'] = $filters['user_id'];
    }
    
    // Allowed sort columns
    $allowedSorts = ['created_at', 'due_date', 'priority', 'status', 'title'];
    if (!in_array($sort, $allowedSorts)) {
        $sort = 'created_at';
    }
    
    $allowedOrder = ['ASC', 'DESC'];
    if (!in_array($order, $allowedOrder)) {
        $order = 'DESC';
    }
    
    $query .= ' ORDER BY t.' . $sort . ' ' . $order;
    
    try {
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        logError('getTasks error: ' . $e->getMessage());
        return [];
    }
}

// Get single task
function getTask($taskId) {
    $conn = getConnection();
    
    try {
        $stmt = $conn->prepare('SELECT t.*, u.name as assigned_name, creator.name as creator_name 
                                FROM tasks t 
                                LEFT JOIN users u ON t.assigned_to = u.id 
                                LEFT JOIN users creator ON t.created_by = creator.id 
                                WHERE t.id = :id');
        $stmt->execute([':id' => $taskId]);
        return $stmt->fetch();
    } catch (Exception $e) {
        logError('getTask error: ' . $e->getMessage());
        return null;
    }
}

// Create task
function createTask($data) {
    $conn = getConnection();
    
    try {
        $stmt = $conn->prepare('INSERT INTO tasks (title, description, assigned_to, priority, due_date, created_by) 
                                VALUES (:title, :description, :assigned_to, :priority, :due_date, :created_by)');
        
        $result = $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'] ?? null,
            ':assigned_to' => $data['assigned_to'] ?? null,
            ':priority' => $data['priority'] ?? 'medium',
            ':due_date' => $data['due_date'] ?? null,
            ':created_by' => $data['created_by']
        ]);
        
        if ($result) {
            return $conn->lastInsertId();
        }
        return null;
    } catch (Exception $e) {
        logError('createTask error: ' . $e->getMessage());
        return null;
    }
}

// Update task
function updateTask($taskId, $data) {
    $conn = getConnection();
    
    try {
        $updates = [];
        $params = [':id' => $taskId];
        
        if (isset($data['status'])) {
            $updates[] = 'status = :status';
            $params[':status'] = $data['status'];
        }
        
        if (isset($data['priority'])) {
            $updates[] = 'priority = :priority';
            $params[':priority'] = $data['priority'];
        }
        
        if (isset($data['assigned_to'])) {
            $updates[] = 'assigned_to = :assigned_to';
            $params[':assigned_to'] = $data['assigned_to'];
        }
        
        if (isset($data['due_date'])) {
            $updates[] = 'due_date = :due_date';
            $params[':due_date'] = $data['due_date'];
        }
        
        if (isset($data['title'])) {
            $updates[] = 'title = :title';
            $params[':title'] = $data['title'];
        }
        
        if (isset($data['description'])) {
            $updates[] = 'description = :description';
            $params[':description'] = $data['description'];
        }
        
        if (empty($updates)) {
            return true;
        }
        
        $query = 'UPDATE tasks SET ' . implode(', ', $updates) . ', updated_at = NOW() WHERE id = :id';
        $stmt = $conn->prepare($query);
        return $stmt->execute($params);
    } catch (Exception $e) {
        logError('updateTask error: ' . $e->getMessage());
        return false;
    }
}

// Get task attachments
function getTaskAttachments($taskId) {
    $conn = getConnection();
    
    try {
        $stmt = $conn->prepare('SELECT * FROM task_attachments WHERE task_id = :task_id ORDER BY uploaded_at DESC');
        $stmt->execute([':task_id' => $taskId]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        logError('getTaskAttachments error: ' . $e->getMessage());
        return [];
    }
}

// Add task attachment
function addTaskAttachment($taskId, $filePath, $fileName) {
    $conn = getConnection();
    
    try {
        $stmt = $conn->prepare('INSERT INTO task_attachments (task_id, file_path, file_name) 
                                VALUES (:task_id, :file_path, :file_name)');
        return $stmt->execute([
            ':task_id' => $taskId,
            ':file_path' => $filePath,
            ':file_name' => $fileName
        ]);
    } catch (Exception $e) {
        logError('addTaskAttachment error: ' . $e->getMessage());
        return false;
    }
}

// Format task priority for display
function formatPriority($priority) {
    $colors = [
        'low' => '#28a745',
        'medium' => '#ffc107',
        'high' => '#dc3545'
    ];
    $color = $colors[$priority] ?? '#6c757d';
    return '<span style="background-color:' . $color . '; color:white; padding:2px 8px; border-radius:3px; font-size:12px;">' . ucfirst($priority) . '</span>';
}

// Format task status for display
function formatStatus($status) {
    $colors = [
        'pending' => '#e83e8c',
        'in_progress' => '#007bff',
        'done' => '#28a745'
    ];
    $color = $colors[$status] ?? '#6c757d';
    $display = str_replace('_', ' ', $status);
    return '<span style="background-color:' . $color . '; color:white; padding:2px 8px; border-radius:3px; font-size:12px;">' . ucfirst($display) . '</span>';
}
