<?php

require "helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Supply the missing code
$complete_name = $_POST['complete_name'] ?? '';
$email = $_POST['email'] ?? '';
$birthdate = $_POST['birthdate'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';
$agree = $_POST['agree'] ?? '';
$answers = $_POST['answers'] ?? [];


// Use the compute_score() function from helpers.php
$score = compute_score($answers);
$correct_count = $score / 100;

// Get all questions and correct answers
$quiz_data = retrieve_questions();
$questions = $quiz_data['questions'];
$correct_answers = $quiz_data['answers'];

// Format the birthdate
$formatted_birthdate = '';

if (!empty($birthdate)) {
    $date = DateTime::createFromFormat('Y-m-d', $birthdate);

    if ($date) {
        $formatted_birthdate = $date->format('F d, Y');
    } else {
        $formatted_birthdate = $birthdate;
    }
}

// Determine the hero color based on the score
$hero_class = ($correct_count > 2) ? 'is-success' : 'is-danger';

// Only show confetti for a perfect score
$perfect_score = ($correct_count == MAX_QUESTION_NUMBER);
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/site/site.min.css">
    <script src="https://cdn.jsdelivr.net/npm/confetti-js@0.0.18/dist/index.min.js"></script>

    <style>
    body {
        background-color: #FFF9F4;
        color: #4F5148;
    }

    .hero {
        border-bottom: 4px solid #A8C3A0;
    }

    .hero.is-success {
        background-color: #A8C3A0;
    }

    .hero.is-danger {
        background-color: #EFA8B5;
    }

    .hero .title {
        color: #FFFFFF;
        font-weight: 700;
    }

    .hero .subtitle {
        color: #FFF9F4;
    }

    .section {
        max-width: 1000px;
        margin: auto;
    }

    .table-container {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(88, 112, 82, 0.08);
    }

    .table {
        background-color: #FFFFFF;
        color: #6B4F3A;
    }

    /* Questions and Answers heading */
    .section > .title {
        color: #8B6F5A;
        font-weight: 700;
    }

    /* Table header */
    .table thead th,
    .table tbody th {
        background-color: #A8C3A0;
        color: #FFFFFF;
        border-color: #A8C3A0;
    }

    /* Table text */
    .table td {
        color: #6B4F3A;
        border-color: #E8DDD8;
        vertical-align: middle;
    }

    /* Alternate row color */
    .table tbody tr:nth-child(even) {
        background-color: #FFF7F5;
    }

    /* Cute brown hover */
    .table.is-hoverable tbody tr:hover {
        background-color: #E8D3C5 !important;
        color: #6B4F3A !important;
    }

    .table.is-hoverable tbody tr:hover td {
        background-color: #E8D3C5 !important;
        color: #6B4F3A !important;
    }

    /* Correct answer */
    .correct-answer {
        color: #587052 !important;
        font-weight: 700;
    }

    /* Wrong answer */
    .wrong-answer {
        color: #D4778B !important;
        font-weight: 700;
    }

    .score-message,
	.section-heading {
    color: #8B6F5A;
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 20px;
}

    #confetti-canvas {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }
</style>
</head>

<body>

<section class="hero <?php echo $hero_class; ?>">
    <div class="hero-body">
        <p class="title">
            🌹 Your Score: <?php echo $correct_count; ?> / <?php echo MAX_QUESTION_NUMBER; ?>
        </p>

        <p class="subtitle">
            This is the IPT10 PHP Quiz Web Application Laboratory Activity.
        </p>
    </div>
</section>

<section class="section">

    <?php if ($perfect_score): ?>

        <p class="score-message">
            🎉 Perfect score, <?php echo htmlspecialchars(explode(' ', trim($complete_name))[0]); ?>!
            Amazing job!
        </p>

    <?php elseif ($correct_count > 2): ?>

        <p class="score-message">
            Great job! You passed the quiz!!
        </p> 

    <?php else: ?>

        <p class="score-message">
            🌹 Keep practicing and try again!
        </p>

    <?php endif; ?>

    <div class="table-container">
        <table class="table is-bordered is-fullwidth">
            <tbody>
                <tr>
                    <th>Input Field</th>
                    <th>Value</th>
                </tr>

                <tr>
                    <td>Complete Name</td>
                    <td><?php echo htmlspecialchars($complete_name); ?></td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>

                <tr>
                    <td>Birthdate</td>
                    <td><?php echo htmlspecialchars($formatted_birthdate); ?></td>
                </tr>

                <tr>
                    <td>Contact Number</td>
                    <td><?php echo htmlspecialchars($contact_number); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <h2 class="section-heading">
    Questions and Answers
	</h2>
   

    <div class="table-container">
        <table class="table is-bordered is-hoverable is-fullwidth">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Your Answer</th>
                    <th>Correct Answer</th>
                    <th>Result</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($questions as $index => $question): ?>

                    <?php
                        $user_answer_key = $answers[$index] ?? '';
                        $correct_answer_key = $correct_answers[$index] ?? '';

                        $user_answer = '';
                        $correct_answer = '';

                        foreach ($question['options'] as $option) {

                            if ($option['key'] === $user_answer_key) {
                                $user_answer = $option['value'];
                            }

                            if ($option['key'] === $correct_answer_key) {
                                $correct_answer = $option['value'];
                            }
                        }

                        $is_correct = ($user_answer_key === $correct_answer_key);
                    ?>

                    <tr>
                        <td><?php echo $index + 1; ?></td>

                        <td>
                            <?php echo htmlspecialchars($question['question']); ?>
                        </td>

                        <td class="<?php echo $is_correct ? 'correct-answer' : 'wrong-answer'; ?>">
                            <?php
                                echo $user_answer !== ''
                                    ? htmlspecialchars($user_answer)
                                    : 'No answer';
                            ?>
                        </td>

                        <td class="correct-answer">
                            <?php echo htmlspecialchars($correct_answer); ?>
                        </td>

                        <td>
                            <?php echo $is_correct ? '🌹 Correct' : '🥀 Incorrect'; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <?php if ($perfect_score): ?>

        <canvas id="confetti-canvas"></canvas>

        <script>
            var confettiSettings = {
                target: 'confetti-canvas'
            };

            var confetti = new ConfettiGenerator(confettiSettings);
            confetti.render();
        </script>

    <?php endif; ?>

</section>

</body>
</html>