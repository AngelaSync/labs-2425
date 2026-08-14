<?php

$upload_directory = getcwd() . '/uploads/';
$relative_path = 'uploads/';

if (!isset($_FILES['audio_file']) || $_FILES['audio_file']['error'] !== UPLOAD_ERR_OK) {
    echo 'Failed to upload audio file.';
    exit;
}

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

$file_name = basename($_FILES['audio_file']['name']);
$uploaded_audio_file = $upload_directory . $file_name;
$temporary_file = $_FILES['audio_file']['tmp_name'];

if (move_uploaded_file($temporary_file, $uploaded_audio_file)) {

    $audio_url = $relative_path . $file_name;
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Uploaded Audio</title>
    </head>

    <body>

        <h2>Audio Uploaded Successfully!</h2>

        <audio controls>
            <source
                src="<?php echo htmlspecialchars($audio_url); ?>"
                type="audio/mpeg">

            Your browser does not support the audio element.
        </audio>

    </body>
    </html>

    <?php

} else {
    echo 'Failed to upload audio file.';
}
?>