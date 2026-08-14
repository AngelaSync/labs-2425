<?php

$upload_directory = getcwd() . '/uploads/';
$relative_path = 'uploads/';

if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
    echo 'Failed to upload PDF file.';
    exit;
}

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

$uploaded_pdf_file = $upload_directory . basename($_FILES['pdf_file']['name']);
$temporary_file = $_FILES['pdf_file']['tmp_name'];

if (move_uploaded_file($temporary_file, $uploaded_pdf_file)) {
    $pdf_url = $relative_path . basename($_FILES['pdf_file']['name']);
    ?>

    <h2>PDF Uploaded Successfully!</h2>

    <iframe
        src="<?php echo htmlspecialchars($pdf_url); ?>"
        width="800"
        height="600">
    </iframe>

    <?php
} else {
    echo 'Failed to upload PDF file.';
}
?>