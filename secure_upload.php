<?php
session_start();
require_once 'db.php';

class SecureUpload {
    private $conn;
    private $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    private $uploadDir = 'uploads/';
    private $userId;
    private $fileType;

    public function __construct($conn, $userId) {
        $this->conn = $conn;
        $this->userId = $userId;
        
        // Create uploads directory if it doesn't exist
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function uploadFile($file, $documentType) {
        // Validate document type
        if (!in_array($documentType, ['aadhaar', 'pan'])) {
            throw new Exception('Invalid document type');
        }
        $this->fileType = $documentType;

        // Validate file
        $this->validateFile($file);

        // Generate secure filename
        $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = $this->generateFilename($fileExt);
        $targetPath = $this->uploadDir . $newFilename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new Exception('Failed to move uploaded file');
        }

        // Set secure file permissions
        chmod($targetPath, 0640);

        // Store file info in database
        return $this->saveToDatabase($newFilename);
    }

    private function validateFile($file) {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('File upload error: ' . $file['error']);
        }

        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            throw new Exception('File is too large. Maximum size is 5MB');
        }

        // Verify file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $this->allowedTypes)) {
            throw new Exception('Invalid file type. Only JPG, PNG, and PDF files are allowed');
        }

        // Additional security checks
        $this->checkForMalware($file['tmp_name']);
    }

    private function checkForMalware($filePath) {
        // Basic file content check
        $content = file_get_contents($filePath, false, null, 0, 50);
        if (preg_match('/<\?php|eval\(|base64_decode|system\(|shell_exec\(|passthru\(|exec\(/i', $content)) {
            unlink($filePath);
            throw new Exception('Suspicious file content detected');
        }
    }

    private function generateFilename($extension) {
        return sprintf('%s_%s_%s.%s', 
            $this->fileType, 
            $this->userId, 
            bin2hex(random_bytes(8)),
            $extension
        );
    }

    private function saveToDatabase($filename) {
        $stmt = $this->conn->prepare("INSERT INTO user_documents (user_id, document_type, filename, uploaded_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $this->userId, $this->fileType, $filename);
        
        if (!$stmt->execute()) {
            // If database insert fails, delete the uploaded file
            unlink($this->uploadDir . $filename);
            throw new Exception('Failed to save file information to database');
        }
        
        return $filename;
    }
}

// Example usage:
// try {
//     $uploader = new SecureUpload($conn, $_SESSION['user_id']);
//     $aadhaarFile = $uploader->uploadFile($_FILES['aadhaar'], 'aadhaar');
//     $panFile = $uploader->uploadFile($_FILES['pan'], 'pan');
//     echo "Files uploaded successfully";
// } catch (Exception $e) {
//     die("Error: " . $e->getMessage());
// }
?>
