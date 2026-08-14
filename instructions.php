<?php
# from the $_SERVER global variable, check if the HTTP method used is POST, if its not POST, redirect to the index.php page
# Reference: https://www.php.net/manual/en/reserved.variables.server.php

// Supply the missing code
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
	exit;
}

// Supply the missing code
$complete_name = $_POST['complete_name'];
$email = $_POST['email'];
$birthdate = $_POST['birthdate'];
$contact_number = $_POST['contact_number'];
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />

<style>
    body {
        background-color: #FFF9F4;
        color: #587052;
    }

    .section {
        max-width: 700px;
        margin: auto;
    }

    .title {
        color: #587052;
        font-weight: 700;
    }

    .subtitle {
        color: #8B7B78;
    }

    .label {
        color: #587052;
    }

    .textarea {
    border-color: #A8C3A0;
    border-radius: 12px;
    background-color: #FFFFFF;
    color: #4F5148;
	}

	.checkbox {
    color: #587052;
	}

	.checkbox a {
    color: #E08FA0;
	}

    .button.is-link {
        background-color: #A8C3A0;
        border-color: #A8C3A0;
        color: white;
        border-radius: 12px;
        font-weight: 600;
    }

    .button.is-link:hover {
        background-color: #8EAC86;
    }

    .button.is-link:disabled {
        background-color: #E8DDD8;
        border-color: #E8DDD8;
        color: #9A8E89;
    }
</style>
</head>
<body>
<section class="section">
    <h1 class="title">
    🌹 Hello <?php echo htmlspecialchars(explode(' ', trim($complete_name))[0]); ?>!
	</h1>

	<h2 class="subtitle">
    Please read the instructions first before starting the quiz.
	</h2>

    <!-- Supply the correct HTTP method and target form handler resource -->
    <form method="POST" action="quiz.php">
        <input type="hidden" name="complete_name" value="<?php echo htmlspecialchars($complete_name); ?>" />
		<input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
		<input type="hidden" name="birthdate" value="<?php echo htmlspecialchars($birthdate); ?>" />
		<input type="hidden" name="contact_number" value="<?php echo htmlspecialchars($contact_number); ?>" />

        <!-- Display the instruction -->
        <p>
			Please read each question carefully and select the best answer.
			The quiz contains 5 questions. You will have 60 seconds to complete
			the quiz. Make sure to review your answers before submitting.        
		</p>

        <div class="field">
            <label class="label">Terms and conditions</label>
            <div class="control">
                <textarea class="textarea" readonly>By starting the quiz, you agree to answer each question honestly.
You understand that the quiz has a time limit of 60 seconds and that
your answers will be submitted when the quiz is completed or when the
time limit expires.
				</textarea>
            </div>
        </div>

        <div class="field">
            <div class="control">
                <label class="checkbox">
                <input type="checkbox" id="agree" name="agree">
                I agree to the <a href="#">terms and conditions</a>
                </label>
            </div>
        </div>

        <!-- Start Quiz button -->
        <button type="submit" id="start-button" class="button is-link" disabled>Start Quiz</button>
    </form>
</section>
<script>
    const agreeCheckbox = document.querySelector('#agree');
    const startButton = document.querySelector('#start-button');

    agreeCheckbox.addEventListener('change', function () {
        startButton.disabled = !this.checked;
    });
</script>
</body>
</html>