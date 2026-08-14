<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_FILES['image_file'])) {
    echo 'No image file was selected.';
    exit;
}

if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
    echo 'Upload error: ' . $_FILES['image_file']['error'];
    exit;
}

$upload_directory = __DIR__ . '/uploads/';

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

$file_name = basename($_FILES['image_file']['name']);
$uploaded_image_file = $upload_directory . $file_name;
$temporary_file = $_FILES['image_file']['tmp_name'];

if (move_uploaded_file($temporary_file, $uploaded_image_file)) {

    $image_url = 'uploads/' . rawurlencode($file_name);
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Uploaded Image</title>

        <link
            rel="stylesheet"
            href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css">
    </head>

    <body style="background-color: pink;">

        <div class="u-fixed-width">

            <h2>Image Uploaded Successfully! 🖼️</h2>

            <img
                src="<?php echo htmlspecialchars($image_url); ?>"
                alt="Uploaded Image"
                style="max-width: 800px; height: auto;">

            <br><br>

            <a href="index.php">
                Upload Another Image
            </a>

        </div>

    </body>
    </html>

    <?php

} else {

    echo 'Failed to upload image.';

}

?>