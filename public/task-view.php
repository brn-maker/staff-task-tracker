<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/task.php';

checkSessionTimeout();
requireLogin();

$user = getCurrentUser();
$taskId = $_GET['id'] ?? null;

if (!$taskId) {
    header('Location: /dashboard.php');
    exit;
}

$task = getTask($taskId);

if (!$task) {
    header('Location: /dashboard.php');
    exit;
}

// Check access: staff can only view their own tasks
if (!isAdmin() && $task['assigned_to'] != $user['id']) {
    http_response_code(403);
    die('Access denied');
}

$attachments = getTaskAttachments($taskId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($task['title']); ?> - Staff Task Tracker</title>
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
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .header a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 4px;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .task-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        
        .task-title {
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .task-meta {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .meta-item {
            display: flex;
            flex-direction: column;
        }
        
        .meta-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .meta-value {
            font-size: 16px;
            color: #333;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 13px;
            font-weight: 600;
            width: fit-content;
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
        
        .badge-low {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-medium {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-high {
            background: #f8d7da;
            color: #721c24;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        
        .description {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            line-height: 1.6;
            color: #555;
        }
        
        .attachments-list {
            list-style: none;
        }
        
        .attachment-item {
            background: #f8f9fa;
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .attachment-name {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .attachment-link {
            color: #667eea;
            text-decoration: none;
            margin-left: 15px;
            font-weight: 500;
        }
        
        .attachment-link:hover {
            text-decoration: underline;
        }
        
        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Task Details</h1>
        <a href="/dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <div class="task-card">
            <h2 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h2>
            
            <div class="task-meta">
                <div class="meta-item">
                    <span class="meta-label">Status</span>
                    <span class="badge badge-<?php echo str_replace('_', '_', $task['status']); ?>"><?php echo str_replace('_', ' ', ucfirst($task['status'])); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">Priority</span>
                    <span class="badge badge-<?php echo $task['priority']; ?>"><?php echo ucfirst($task['priority']); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">Assigned To</span>
                    <span class="meta-value"><?php echo htmlspecialchars($task['assigned_name'] ?? 'Unassigned'); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">Due Date</span>
                    <span class="meta-value"><?php echo $task['due_date'] ? date('F d, Y', strtotime($task['due_date'])) : 'No due date'; ?></span>
                </div>
            </div>
            
            <?php if ($task['description']): ?>
                <div class="section">
                    <h3 class="section-title">Description</h3>
                    <div class="description"><?php echo htmlspecialchars($task['description']); ?></div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($attachments)): ?>
                <div class="section">
                    <h3 class="section-title">Attachments</h3>
                    <ul class="attachments-list">
                        <?php foreach ($attachments as $attachment): ?>
                            <li class="attachment-item">
                                <span class="attachment-name">📎 <?php echo htmlspecialchars($attachment['file_name']); ?></span>
                                <a href="/api/download.php?file=<?php echo urlencode($attachment['file_path']); ?>" class="attachment-link">Download</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="section">
                <h3 class="section-title">Task Info</h3>
                <p style="font-size: 13px; color: #999;">
                    Created by <?php echo htmlspecialchars($task['creator_name']); ?> on <?php echo date('F d, Y \a\t g:i A', strtotime($task['created_at'])); ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
