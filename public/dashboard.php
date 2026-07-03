<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/task.php';

checkSessionTimeout();
requireLogin();

$user = getCurrentUser();
$isAdminUser = isAdmin();

// Get tasks based on role
if ($isAdminUser) {
    $tasks = getTasks();
} else {
    $tasks = getTasks(['user_id' => $user['id']]);
}

$staffUsers = getStaffUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Staff Task Tracker</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }
        
        .user-info p {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .user-info strong {
            font-size: 14px;
        }
        
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-primary:hover {
            background: #f0f0f0;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .controls {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .filter-group label {
            font-size: 14px;
            font-weight: 500;
            color: #666;
        }
        
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        
        .tasks-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .tasks-table thead {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        
        .tasks-table thead th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            cursor: pointer;
            user-select: none;
            font-size: 13px;
            white-space: nowrap;
        }
        
        .tasks-table thead th:hover {
            background: #e9ecef;
        }
        
        .tasks-table thead th.sortable::after {
            content: ' ↕';
            opacity: 0.5;
        }
        
        .tasks-table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background 0.2s;
        }
        
        .tasks-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .tasks-table td {
            padding: 15px;
            font-size: 14px;
        }
        
        .status-select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
        }
        
        .no-tasks {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-pending {
            background: #e83e8c;
            color: white;
        }
        
        .badge-in_progress {
            background: #007bff;
            color: white;
        }
        
        .badge-done {
            background: #28a745;
            color: white;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .action-link {
            color: #667eea;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }
        
        .action-link:hover {
            text-decoration: underline;
        }
        
        .badge-priority-low {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-priority-medium {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-priority-high {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>📋 Staff Task Tracker</h1>
        </div>
        <div class="header-right">
            <div class="user-info">
                <p>Logged in as:</p>
                <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                <p><?php echo ucfirst($user['role']); ?></p>
            </div>
            <?php if ($isAdminUser): ?>
                <button class="btn btn-primary" onclick="window.location='/task-create.php'">+ New Task</button>
                <button class="btn btn-primary" onclick="exportPDF()">📄 Export PDF</button>
            <?php endif; ?>
            <a href="/logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div id="alert"></div>
        
        <?php if ($isAdminUser): ?>
            <div class="controls">
                <div class="filter-group">
                    <label for="status-filter">Status:</label>
                    <select id="status-filter" onchange="filterTasks()">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="staff-filter">Assigned To:</label>
                    <select id="staff-filter" onchange="filterTasks()">
                        <option value="">All Staff</option>
                        <?php foreach ($staffUsers as $staff): ?>
                            <option value="<?php echo $staff['id']; ?>"><?php echo htmlspecialchars($staff['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>
        
        <table class="tasks-table">
            <thead>
                <tr>
                    <th class="sortable" onclick="sortTasks('title')">Title</th>
                    <th>Description</th>
                    <?php if ($isAdminUser): ?>
                        <th>Assigned To</th>
                    <?php endif; ?>
                    <th class="sortable" onclick="sortTasks('status')">Status</th>
                    <th class="sortable" onclick="sortTasks('priority')">Priority</th>
                    <th class="sortable" onclick="sortTasks('due_date')">Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tasks-body">
                <?php if (empty($tasks)): ?>
                    <tr><td colspan="7" class="no-tasks">No tasks found</td></tr>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($task['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($task['description'] ?? '', 0, 50)); ?></td>
                            <?php if ($isAdminUser): ?>
                                <td><?php echo htmlspecialchars($task['assigned_name'] ?? 'Unassigned'); ?></td>
                            <?php endif; ?>
                            <td>
                                <?php if ($isAdminUser): ?>
                                    <select class="status-select" onchange="updateTaskStatus(<?php echo $task['id']; ?>, this.value)">
                                        <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="done" <?php echo $task['status'] === 'done' ? 'selected' : ''; ?>>Done</option>
                                    </select>
                                <?php else: ?>
                                    <span class="badge badge-<?php echo str_replace('_', '-', $task['status']); ?>"><?php echo str_replace('_', ' ', $task['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-priority-<?php echo $task['priority']; ?>"><?php echo ucfirst($task['priority']); ?></span></td>
                            <td><?php echo $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '-'; ?></td>
                            <td class="actions">
                                <a href="/task-view.php?id=<?php echo $task['id']; ?>" class="action-link">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <script>
        let currentSort = 'created_at';
        let currentOrder = 'DESC';
        
        function filterTasks() {
            const status = document.getElementById('status-filter').value;
            const assignedTo = document.getElementById('staff-filter').value;
            
            $.ajax({
                url: '/api/tasks.php',
                method: 'GET',
                data: {
                    action: 'filter',
                    status: status,
                    assigned_to: assignedTo
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateTasksTable(response.tasks);
                    }
                }
            });
        }
        
        function sortTasks(field) {
            if (currentSort === field) {
                currentOrder = currentOrder === 'ASC' ? 'DESC' : 'ASC';
            } else {
                currentSort = field;
                currentOrder = 'ASC';
            }
            
            $.ajax({
                url: '/api/tasks.php',
                method: 'GET',
                data: {
                    action: 'sort',
                    sort: currentSort,
                    order: currentOrder,
                    status: document.getElementById('status-filter').value,
                    assigned_to: document.getElementById('staff-filter').value
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateTasksTable(response.tasks);
                    }
                }
            });
        }
        
        function updateTaskStatus(taskId, status) {
            $.ajax({
                url: '/api/tasks.php',
                method: 'POST',
                data: {
                    action: 'update_status',
                    task_id: taskId,
                    status: status
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('Task updated successfully', 'success');
                    } else {
                        showAlert(response.message || 'Error updating task', 'error');
                    }
                }
            });
        }
        
        function updateTasksTable(tasks) {
            let html = '';
            if (tasks.length === 0) {
                html = '<tr><td colspan="7" class="no-tasks">No tasks found</td></tr>';
            } else {
                tasks.forEach(function(task) {
                    const isAdmin = <?php echo $isAdminUser ? 'true' : 'false'; ?>;
                    const statusClass = 'badge-' + task.status.replace('_', '-');
                    const priorityClass = 'badge-priority-' + task.priority;
                    const dueDate = task.due_date ? new Date(task.due_date).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'}) : '-';
                    
                    html += '<tr>';
                    html += '<td><strong>' + escapeHtml(task.title) + '</strong></td>';
                    html += '<td>' + escapeHtml((task.description || '').substring(0, 50)) + '</td>';
                    if (isAdmin) {
                        html += '<td>' + escapeHtml(task.assigned_name || 'Unassigned') + '</td>';
                    }
                    html += '<td>';
                    if (isAdmin) {
                        html += '<select class="status-select" onchange="updateTaskStatus(' + task.id + ', this.value)">';
                        html += '<option value="pending" ' + (task.status === 'pending' ? 'selected' : '') + '>Pending</option>';
                        html += '<option value="in_progress" ' + (task.status === 'in_progress' ? 'selected' : '') + '>In Progress</option>';
                        html += '<option value="done" ' + (task.status === 'done' ? 'selected' : '') + '>Done</option>';
                        html += '</select>';
                    } else {
                        html += '<span class="badge ' + statusClass + '">' + task.status.replace('_', ' ') + '</span>';
                    }
                    html += '</td>';
                    html += '<td><span class="badge ' + priorityClass + '">' + task.priority.charAt(0).toUpperCase() + task.priority.slice(1) + '</span></td>';
                    html += '<td>' + dueDate + '</td>';
                    html += '<td class="actions"><a href="/task-view.php?id=' + task.id + '" class="action-link">View</a></td>';
                    html += '</tr>';
                });
            }
            document.getElementById('tasks-body').innerHTML = html;
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
        
        function showAlert(message, type) {
            const alertDiv = document.getElementById('alert');
            alertDiv.innerHTML = '<div class="alert alert-' + type + '">' + escapeHtml(message) + '</div>';
            setTimeout(() => alertDiv.innerHTML = '', 5000);
        }
        
        function exportPDF() {
            window.location.href = '/api/export-pdf.php';
        }
    </script>
</body>
</html>
