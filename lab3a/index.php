<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3A</title>

    <!-- Add the Bulma CSS here -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">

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

		.input {
		border-color: #A8C3A0;
		border-radius: 12px;
		background-color: #FFFFFF;
		color: #4F5148;
}
        .input::placeholder {
		color: #6F6965 !important;
		opacity: 1 !important;
		}

        .input:focus {
            border-color: #EFA8B5;
            box-shadow: 0 0 0 0.125em rgba(239, 168, 181, 0.25);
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
    <h1 class="title">🌹 User Registration</h1>

    <h2 class="subtitle">
        Welcome! Please enter your information to begin the quiz.
    </h2>

    <!-- Supply the correct HTTP method and target form handler resource -->
    <form method="POST" action="instructions.php">

        <div class="field">
            <label class="label">Name</label>
            <div class="control">
                <input
                    class="input"
                    type="text"
                    name="complete_name"
                    placeholder="Complete Name"
                    required>
            </div>
        </div>

        <div class="field">
            <label class="label">Email</label>
            <div class="control">
                <input
                    class="input"
                    name="email"
                    type="email"
                    placeholder="example@email.com"
                    required>
            </div>
        </div>

        <div class="field">
            <label class="label">Birthdate</label>
            <div class="control">
                <input
                    class="input"
                    name="birthdate"
                    type="date">
            </div>
        </div>

        <div class="field">
            <label class="label">Contact Number</label>
            <div class="control">
                <input
                    class="input"
                    name="contact_number"
                    type="number">
            </div>
        </div>

        <!-- Next button -->
        <button
            type="submit"
            id="next-button"
            class="button is-link"
            disabled>
            Proceed Next
        </button>
    </form>
</section>

<script>
    const nameInput = document.querySelector('input[name="complete_name"]');
    const emailInput = document.querySelector('input[name="email"]');
    const nextButton = document.querySelector('#next-button');

    function validateForm() {
        const nameValid = nameInput.value.trim() !== '';
        const emailValid = emailInput.checkValidity();

        nextButton.disabled = !(nameValid && emailValid);
    }

    nameInput.addEventListener('input', validateForm);
    emailInput.addEventListener('input', validateForm);
</script>

</body>
</html>