<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$teacher_id = $_SESSION['teacher_id'];
$success_message = '';
$error_message = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['resource_file'])) {
    $file = $_FILES['resource_file'];
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Validate file
    $allowed_types = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed_types)) {
        $error_message = "Invalid file type. Allowed: " . implode(', ', $allowed_types);
    } elseif ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        $error_message = "File size exceeds 5MB limit.";
    } else {
        // Create resources directory if it doesn't exist
        if (!is_dir('../resources')) {
            mkdir('../resources', 0755, true);
        }
        
        $file_name = time() . '_' . basename($file['name']);
        $upload_path = '../resources/' . $file_name;
        
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $sql = "INSERT INTO resources (teacher_id, subject, description, file_name, file_path, upload_date) VALUES ($teacher_id, '$subject', '$description', '" . mysqli_real_escape_string($conn, $file['name']) . "', '$file_name', NOW())";
            if (mysqli_query($conn, $sql)) {
                $success_message = "Resource uploaded successfully!";
            } else {
                $error_message = "Error saving resource to database.";
            }
        } else {
            $error_message = "Error uploading file.";
        }
    }
}

// Fetch uploaded resources
$resources = mysqli_query($conn, "SELECT * FROM resources WHERE teacher_id = $teacher_id ORDER BY upload_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Upload Resources</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .upload-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px;
        border-radius: 10px;
        color: white;
        margin-bottom: 30px;
    }
    .upload-section h2 {
        margin-top: 0;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }
    input[type="text"], input[type="file"], textarea {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
    }
    textarea {
        min-height: 80px;
        resize: vertical;
    }
    .upload-btn {
        background-color: #ff6b6b;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .upload-btn:hover {
        background-color: #ee5a6f;
    }
    .success {
        background-color: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
    .error {
        background-color: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
    .resources-section h2 {
        color: #333;
        margin-top: 30px;
        margin-bottom: 15px;
    }
    .resource-card {
        background-color: #f9f9f9;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 5px;
        border-left: 5px solid #667eea;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .resource-info h3 {
        margin: 0 0 5px 0;
        color: #333;
    }
    .resource-meta {
        font-size: 12px;
        color: #999;
        margin: 5px 0;
    }
    .download-btn {
        background-color: #667eea;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        font-size: 12px;
    }
    .download-btn:hover {
        background-color: #764ba2;
    }
    .no-resources {
        text-align: center;
        color: #999;
        padding: 30px 0;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="container">
    <h1>📚 Upload Learning Resources</h1>
    
    <?php if ($success_message) { ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php } ?>
    
    <?php if ($error_message) { ?>
        <div class="error"><?php echo $error_message; ?></div>
    <?php } ?>
    
    <div class="upload-section">
        <h2>Upload New Resource</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="subject">Subject/Topic:</label>
                <input type="text" id="subject" name="subject" placeholder="e.g., Mathematics - Chapter 5" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" placeholder="Describe the resource..." required></textarea>
            </div>
            
            <div class="form-group">
                <label for="resource_file">Select File (Max 5MB):</label>
                <input type="file" id="resource_file" name="resource_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip" required>
            </div>
            
            <button type="submit" class="upload-btn">Upload Resource</button>
        </form>
    </div>
    
    <div class="resources-section">
        <h2>Uploaded Resources</h2>
        <?php 
        if ($resources && mysqli_num_rows($resources) > 0) {
            while ($resource = mysqli_fetch_assoc($resources)) {
                echo "<div class='resource-card'>";
                echo "<div class='resource-info'>";
                echo "<h3>" . htmlspecialchars($resource['subject']) . "</h3>";
                echo "<div class='resource-meta'>" . htmlspecialchars($resource['description']) . "</div>";
                echo "<div class='resource-meta'>Uploaded: " . date('M d, Y h:i A', strtotime($resource['upload_date'])) . "</div>";
                echo "</div>";
                echo "<a href='download_resource.php?resource_id=" . $resource['resource_id'] . "' class='download-btn'>Download</a>";
                echo "</div>";
            }
        } else {
            echo "<div class='no-resources'>No resources uploaded yet</div>";
        }
        ?>
    </div>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
