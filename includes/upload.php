<?php
// File upload functions

// Validate file upload
function validateFileUpload($file) {
    if (!isset($file['tmp_name']) || !isset($file['name'])) {
        return ['valid' => false, 'error' => 'No file provided'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'error' => 'File size exceeds 5MB limit'];
    }
    
    // Check file type by extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['valid' => false, 'error' => 'File type not allowed. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    
    // Check MIME type for images
    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $validMimes = ['image/jpeg', 'image/png'];
        if (!in_array($mime, $validMimes)) {
            return ['valid' => false, 'error' => 'Invalid image file'];
        }
    }
    
    // Check if PDF
    if ($ext === 'pdf') {
        $handle = fopen($file['tmp_name'], 'rb');
        $header = fread($handle, 4);
        fclose($handle);
        
        if ($header !== '%PDF') {
            return ['valid' => false, 'error' => 'Invalid PDF file'];
        }
    }
    
    return ['valid' => true];
}

// Process file upload
function handleFileUpload($file) {
    $validation = validateFileUpload($file);
    if (!$validation['valid']) {
        return ['success' => false, 'error' => $validation['error']];
    }
    
    // Ensure upload directory exists
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Generate random filename
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
    $uploadPath = UPLOAD_DIR . '/' . $randomName;
    
    try {
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => false, 'error' => 'Failed to upload file'];
        }
        
        return [
            'success' => true,
            'file_path' => $randomName,
            'file_name' => $file['name']
        ];
    } catch (Exception $e) {
        logError('File upload error: ' . $e->getMessage());
        return ['success' => false, 'error' => 'Upload error'];
    }
}

// Get file path
function getFilePath($fileName) {
    return UPLOAD_DIR . '/' . $fileName;
}

// Download file
function downloadFile($fileName) {
    $filePath = getFilePath($fileName);
    
    if (!file_exists($filePath) || !is_file($filePath)) {
        http_response_code(404);
        die('File not found');
    }
    
    // Prevent directory traversal
    $realPath = realpath($filePath);
    $realUploadDir = realpath(UPLOAD_DIR);
    if (strpos($realPath, $realUploadDir) !== 0) {
        http_response_code(403);
        die('Access denied');
    }
    
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

// Delete file
function deleteFile($fileName) {
    $filePath = getFilePath($fileName);
    
    if (!file_exists($filePath)) {
        return false;
    }
    
    // Prevent directory traversal
    $realPath = realpath($filePath);
    $realUploadDir = realpath(UPLOAD_DIR);
    if (strpos($realPath, $realUploadDir) !== 0) {
        return false;
    }
    
    return unlink($filePath);
}
