<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/task.php';

checkSessionTimeout();
requireAdmin();

$staffUsers = getStaffUsers();
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task - Staff Task Tracker</title>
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
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        
        .steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 15px;
            border-radius: 4px;
            background: #f0f0f0;
            font-weight: 600;
            color: #999;
            font-size: 13px;
        }
        
        .step.active {
            background: #667eea;
            color: white;
        }
        
        .step.completed {
            background: #28a745;
            color: white;
        }
        
        .step-content {
            display: none;
        }
        
        .step-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="date"],
        input[type="email"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        
        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="email"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-back {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-back:hover {
            background: #e0e0e0;
        }
        
        .btn-next {
            background: #667eea;
            color: white;
        }
        
        .btn-next:hover {
            background: #5a67d8;
        }
        
        .btn-submit {
            background: #28a745;
            color: white;
        }
        
        .btn-submit:hover {
            background: #218838;
        }
        
        .error-message {
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .file-input-label {
            display: block;
            padding: 20px;
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 4px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-input-label:hover {
            border-color: #667eea;
            background: #f0f3ff;
        }
        
        .file-input-label.has-file {
            border-color: #28a745;
            background: #f0fff4;
        }
        
        .file-name {
            margin-top: 10px;
            font-size: 13px;
            color: #666;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Create New Task</h1>
        <a href="/dashboard.php">← Back to Dashboard</a>
    </div>
    
    <div class="container">
        <div class="form-container">
            <div class="steps">
                <div class="step active" id="step1-indicator">Step 1: Details</div>
                <div class="step" id="step2-indicator">Step 2: Assign</div>
                <div class="step" id="step3-indicator">Step 3: Files</div>
            </div>
            
            <div id="error-container"></div>
            
            <!-- Step 1: Task Details -->
            <div class="step-content active" id="step1">
                <h2 style="margin-bottom: 20px; font-size: 18px;">Task Details</h2>
                
                <div class="form-group">
                    <label for="title">Task Title *</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Fix login bug" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Describe the task..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="priority">Priority *</label>
                    <select id="priority" name="priority" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="due-date">Due Date</label>
                    <input type="date" id="due-date" name="due_date">
                </div>
                
                <div class="buttons">
                    <button type="button" class="btn btn-next" onclick="goToStep(2)">Next →</button>
                </div>
            </div>
            
            <!-- Step 2: Assignment -->
            <div class="step-content" id="step2">
                <h2 style="margin-bottom: 20px; font-size: 18px;">Assign Staff</h2>
                
                <div class="form-group">
                    <label for="assigned-to">Assign to Staff Member *</label>
                    <select id="assigned-to" name="assigned_to" required>
                        <option value="">-- Select a staff member --</option>
                        <?php foreach ($staffUsers as $staff): ?>
                            <option value="<?php echo $staff['id']; ?>"><?php echo htmlspecialchars($staff['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="buttons">
                    <button type="button" class="btn btn-back" onclick="goToStep(1)">← Back</button>
                    <button type="button" class="btn btn-next" onclick="goToStep(3)">Next →</button>
                </div>
            </div>
            
            <!-- Step 3: File Upload -->
            <div class="step-content" id="step3">
                <h2 style="margin-bottom: 20px; font-size: 18px;">Attachments (Optional)</h2>
                
                <div class="form-group">
                    <label>Upload File (PDF, JPG, PNG - max 5MB)</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="file-input" accept=".pdf,.jpg,.jpeg,.png">
                        <label for="file-input" class="file-input-label">
                            <div>📁 Click to upload or drag and drop</div>
                            <div class="file-name" id="file-name"></div>
                        </label>
                    </div>
                </div>
                
                <div class="buttons">
                    <button type="button" class="btn btn-back" onclick="goToStep(2)">← Back</button>
                    <button type="button" class="btn btn-submit" onclick="submitForm()">✓ Create Task</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let currentStep = 1;
        let uploadedFile = null;
        
        function goToStep(step) {
            // Validate current step before moving
            if (step > currentStep) {
                if (!validateStep(currentStep)) {
                    return;
                }
            }
            
            // Hide all steps
            document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.step').forEach(el => {
                el.classList.remove('active', 'completed');
            });
            
            // Show current step
            document.getElementById('step' + step).classList.add('active');
            document.getElementById('step' + step + '-indicator').classList.add('active');
            
            // Mark completed steps
            for (let i = 1; i < step; i++) {
                document.getElementById('step' + i + '-indicator').classList.add('completed');
            }
            
            currentStep = step;
            clearErrors();
        }
        
        function validateStep(step) {
            clearErrors();
            
            if (step === 1) {
                const title = document.getElementById('title').value.trim();
                if (!title) {
                    showError('Task title is required');
                    return false;
                }
                
                const dueDate = document.getElementById('due-date').value;
                if (dueDate) {
                    const selectedDate = new Date(dueDate);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    if (selectedDate < today) {
                        showError('Due date cannot be in the past');
                        return false;
                    }
                }
                return true;
            }
            
            if (step === 2) {
                const assigned = document.getElementById('assigned-to').value;
                if (!assigned) {
                    showError('Please select a staff member to assign to');
                    return false;
                }
                return true;
            }
            
            return true;
        }
        
        function showError(message) {
            const container = document.getElementById('error-container');
            container.innerHTML = '<div class="error-message">' + escapeHtml(message) + '</div>';
        }
        
        function clearErrors() {
            document.getElementById('error-container').innerHTML = '';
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
        
        // File input handling
        document.getElementById('file-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                uploadedFile = file;
                document.getElementById('file-name').textContent = '✓ ' + escapeHtml(file.name) + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
                document.querySelector('.file-input-label').classList.add('has-file');
            }
        });
        
        // Drag and drop
        const fileLabel = document.querySelector('.file-input-label');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.borderColor = '#667eea';
                fileLabel.style.background = '#f0f3ff';
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.borderColor = '#ddd';
                fileLabel.style.background = '#f8f9fa';
            }, false);
        });
        
        fileLabel.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('file-input').files = files;
                const event = new Event('change');
                document.getElementById('file-input').dispatchEvent(event);
            }
        }, false);
        
        function submitForm() {
            if (!validateStep(2)) {
                goToStep(2);
                return;
            }
            
            // Prepare form data
            const formData = new FormData();
            formData.append('action', 'create');
            formData.append('csrf_token', '<?php echo $csrfToken; ?>');
            formData.append('title', document.getElementById('title').value);
            formData.append('description', document.getElementById('description').value);
            formData.append('priority', document.getElementById('priority').value);
            formData.append('due_date', document.getElementById('due-date').value);
            formData.append('assigned_to', document.getElementById('assigned-to').value);
            
            if (uploadedFile) {
                formData.append('file', uploadedFile);
            }
            
            $.ajax({
                url: '/api/tasks.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.href = '/dashboard.php?success=Task+created+successfully';
                    } else {
                        showError(response.message || 'Error creating task');
                    }
                },
                error: function() {
                    showError('Error creating task. Please try again.');
                }
            });
        }
    </script>
</body>
</html>
