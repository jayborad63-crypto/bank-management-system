<?php
session_start();
require_once 'db.php';
require_once 'secure_upload.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Verify CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            throw new Exception('Invalid CSRF token');
        }

        $uploader = new SecureUpload($conn, $_SESSION['user_id']);
        
        // Process Aadhaar card upload
        if (isset($_FILES['aadhaar_card']) && $_FILES['aadhaar_card']['error'] !== UPLOAD_ERR_NO_FILE) {
            $aadhaarFile = $uploader->uploadFile($_FILES['aadhaar_card'], 'aadhaar');
            $success .= 'Aadhaar card uploaded successfully. ';
        }
        
        // Process PAN card upload
        if (isset($_FILES['pan_card']) && $_FILES['pan_card']['error'] !== UPLOAD_ERR_NO_FILE) {
            $panFile = $uploader->uploadFile($_FILES['pan_card'], 'pan');
            $success .= 'PAN card uploaded successfully.';
        }
        
        // If no files were uploaded
        if (empty($success)) {
            throw new Exception('Please select at least one file to upload');
        }
        
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Upload - Secure Banking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .document-upload {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .document-preview {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            min-height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .document-preview:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .document-preview img {
            max-width: 100%;
            max-height: 200px;
            display: none;
        }
        .file-input {
            display: none;
        }
        .upload-icon {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .security-note {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="document-upload">
            <h2 class="text-center mb-4">Upload Your Documents</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form action="" method="post" enctype="multipart/form-data" id="documentForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <!-- Aadhaar Card Upload -->
                <div class="mb-4">
                    <label for="aadhaar_card" class="form-label fw-bold">Aadhaar Card (Front & Back in single PDF or Image)</label>
                    <div class="document-preview" id="aadhaarPreview">
                        <div class="text-center">
                            <div class="upload-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-upload" viewBox="0 0 16 16">
                                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                    <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/>
                                </svg>
                            </div>
                            <p class="mb-0">Click to upload Aadhaar Card<br><small class="text-muted">(Max 5MB, JPG, PNG, or PDF)</small></p>
                        </div>
                        <img id="aadhaarPreviewImg" src="#" alt="Aadhaar Preview">
                    </div>
                    <input type="file" class="file-input" id="aadhaar_card" name="aadhaar_card" accept="image/jpeg,image/png,application/pdf">
                </div>
                
                <!-- PAN Card Upload -->
                <div class="mb-4">
                    <label for="pan_card" class="form-label fw-bold">PAN Card</label>
                    <div class="document-preview" id="panPreview">
                        <div class="text-center">
                            <div class="upload-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-upload" viewBox="0 0 16 16">
                                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                    <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/>
                                </svg>
                            </div>
                            <p class="mb-0">Click to upload PAN Card<br><small class="text-muted">(Max 5MB, JPG, PNG, or PDF)</small></p>
                        </div>
                        <img id="panPreviewImg" src="#" alt="PAN Preview">
                    </div>
                    <input type="file" class="file-input" id="pan_card" name="pan_card" accept="image/jpeg,image/png,application/pdf">
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Upload Documents</button>
                </div>
                
                <div class="security-note mt-4">
                    <h6><i class="bi bi-shield-lock"></i> Security & Privacy</h6>
                    <ul class="mb-0">
                        <li>All documents are encrypted both in transit and at rest</li>
                        <li>Your documents are only accessible to authorized personnel</li>
                        <li>We use bank-grade 256-bit SSL encryption for all data transfers</li>
                        <li>Your documents will be automatically deleted after verification is complete</li>
                    </ul>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Aadhaar card preview
        document.getElementById('aadhaarPreview').addEventListener('click', function() {
            document.getElementById('aadhaar_card').click();
        });
        
        document.getElementById('aadhaar_card').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const preview = document.getElementById('aadhaarPreview');
                const previewImg = document.getElementById('aadhaarPreviewImg');
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                        preview.querySelector('div').style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    previewImg.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0OCIgaGVpZ2h0PSI0OCIgZmlsbD0iIzZDN0I4QyIgdmlld0JveD0iMCAwIDE2IDE2Ij48cGF0aCBkPSJNMTQgNHYxMGEyIDIgMCAwIDEtMiAySDJhMiAyIDAgMCAxLTItMlY0aDJ2MTJoMTBWMTRoMlptLTItM2gtMlYzYTQgNCAwIDAgMC00LTRIMnYxYzAtLjU1LjQ1LTEgMS0xaDl2M2gydjFaIi8+PC9zdmc+';
                    previewImg.style.display = 'block';
                    preview.querySelector('div').style.display = 'none';
                }
            }
        });
        
        // PAN card preview
        document.getElementById('panPreview').addEventListener('click', function() {
            document.getElementById('pan_card').click();
        });
        
        document.getElementById('pan_card').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const preview = document.getElementById('panPreview');
                const previewImg = document.getElementById('panPreviewImg');
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                        preview.querySelector('div').style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    previewImg.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0OCIgaGVpZ2h0PSI0OCIgZmlsbD0iIzZDN0I4QyIgdmlld0JveD0iMCAwIDE2IDE2Ij48cGF0aCBkPSJNMTQgNHYxMGEyIDIgMCAwIDEtMiAySDJhMiAyIDAgMCAxLTItMlY0aDJ2MTJoMTBWMTRoMlptLTItM2gtMlYzYTQgNCAwIDAgMC00LTRIMnYxYzAtLjU1LjQ1LTEgMS0xaDl2M2gydjFaIi8+PC9zdmc+';
                    previewImg.style.display = 'block';
                    preview.querySelector('div').style.display = 'none';
                }
            }
        });
        
        // Form validation
        document.getElementById('documentForm').addEventListener('submit', function(e) {
            const aadhaarFile = document.getElementById('aadhaar_card').files[0];
            const panFile = document.getElementById('pan_card').files[0];
            
            if (!aadhaarFile && !panFile) {
                e.preventDefault();
                alert('Please select at least one document to upload');
                return false;
            }
            
            // File size validation (client-side)
            const maxSize = 5 * 1024 * 1024; // 5MB
            if ((aadhaarFile && aadhaarFile.size > maxSize) || (panFile && panFile.size > maxSize)) {
                e.preventDefault();
                alert('File size must be less than 5MB');
                return false;
            }
            
            // File type validation (client-side)
            const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if ((aadhaarFile && !allowedTypes.includes(aadhaarFile.type)) || 
                (panFile && !allowedTypes.includes(panFile.type))) {
                e.preventDefault();
                alert('Only JPG, PNG, and PDF files are allowed');
                return false;
            }
        });
    </script>
</body>
</html>
