<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_FILES['video_file'])) {
    echo 'No video file was selected.';
    exit;
}

if ($_FILES['video_file']['error'] !== UPLOAD_ERR_OK) {
    echo 'Upload error: ' . $_FILES['video_file']['error'];
    exit;
}

$upload_directory = __DIR__ . '/uploads/';

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

$file_name = basename($_FILES['video_file']['name']);
$uploaded_video_file = $upload_directory . $file_name;
$temporary_file = $_FILES['video_file']['tmp_name'];

if (move_uploaded_file($temporary_file, $uploaded_video_file)) {

    $video_url = 'uploads/' . rawurlencode($file_name);
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Uploaded Video</title>

        <link
            rel="stylesheet"
            href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css">
    </head>

    <body style="background-color: pink;">

        <div class="u-fixed-width">

            <h2>Video Uploaded Successfully! 🎥</h2>

            <video
                width="800"
                controls>

                <source
                    src="<?php echo htmlspecialchars($video_url); ?>"
                    type="video/mp4">

                Your browser does not support the video element.

            </video>

            <br><br>

            <a href="index.php">
                Upload Another Video
            </a>

        </div>

    </body>
    </html>

    <?php

} else {

    echo 'Failed to upload video.';

}

?>