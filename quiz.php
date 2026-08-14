<?php

require "helpers.php";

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
$agree = $_POST['agree'] ?? '';

$questions = retrieve_questions()['questions'];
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
            max-width: 800px;
            margin: auto;
        }

        .title {
            color: #587052;
            font-weight: 700;
        }

        .subtitle {
            color: #8B7B78;
        }

        .question-card {
            background-color: #FFFFFF;
            border: 2px solid #A8C3A0;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .question-number {
            color: #EFA8B5;
            font-weight: 700;
        }

        .radio {
            color: #587052;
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

        .timer {
            background-color: #F7C8D0;
            color: #587052;
            border-radius: 12px;
            padding: 10px 15px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<section class="section">

    <h1 class="title">🌹 Quiz Time!</h1>

    <h2 class="subtitle">
        Answer all the questions below. Good luck! 🌱
    </h2>

    <div class="timer">
        ⏰ Time Remaining: <span id="timer">60</span> seconds
    </div>

    <!-- Supply the correct HTTP method and target form handler resource -->

    <form method="POST" action="result.php" id="quiz-form">

        <input type="hidden"
               name="complete_name"
               value="<?php echo htmlspecialchars($complete_name); ?>" />

        <input type="hidden"
               name="email"
               value="<?php echo htmlspecialchars($email); ?>" />

        <input type="hidden"
               name="birthdate"
               value="<?php echo htmlspecialchars($birthdate); ?>" />

        <input type="hidden"
               name="contact_number"
               value="<?php echo htmlspecialchars($contact_number); ?>" />

        <input type="hidden"
               name="agree"
               value="<?php echo htmlspecialchars($agree); ?>" />

        <!-- Display the options -->

        <?php foreach ($questions as $index => $question): ?>

            <?php
                $options = get_options_for_question_number($index + 1);
            ?>

            <div class="question-card">

                <p class="question-number">
                    Question <?php echo $index + 1; ?> / <?php echo MAX_QUESTION_NUMBER; ?>
                </p>

                <h2 class="subtitle">
                    <?php echo htmlspecialchars($question['question']); ?>
                </h2>

                <?php foreach ($options as $option): ?>

                    <div class="field">
                        <div class="control">
                            <label class="radio">

                                <input
                                    type="radio"
                                    name="answers[<?php echo $index; ?>]"
                                    value="<?php echo htmlspecialchars($option['key']); ?>"
                                    required>

                                <?php echo htmlspecialchars($option['value']); ?>

                            </label>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endforeach; ?>

        <!-- Start Quiz button -->
        <button type="submit" class="button is-link">
            Submit Quiz
        </button>

    </form>

</section>

<script>
    let timeLeft = 60;
    const timer = document.querySelector('#timer');
    const quizForm = document.querySelector('#quiz-form');

    const countdown = setInterval(function () {

        timeLeft--;
        timer.textContent = timeLeft;

        if (timeLeft <= 0) {
            clearInterval(countdown);
            quizForm.submit();
        }

    }, 1000);
</script>

</body>
</html>