<?php
// form.php - Enhanced Dynamic Form Generator with Validation and Styling

// Initialize error messages and form values
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'password' => '',
    'mobile' => '',
    'gender' => ''
];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form values safely
    $values['name'] = trim($_POST['name'] ?? '');
    $values['email'] = trim($_POST['email'] ?? '');
    $values['password'] = $_POST['password'] ?? '';
    $values['mobile'] = trim($_POST['mobile'] ?? '');
    $values['gender'] = $_POST['gender'] ?? '';

    // Validation
    if (empty($values['name']) || !preg_match("/^[a-zA-Z ]+$/", $values['name'])) {
        $errors['name'] = "Please enter a valid name (letters and spaces only).";
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (strlen($values['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    if (!preg_match("/^[0-9]{10}$/", $values['mobile'])) {
        $errors['mobile'] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($values['gender'])) {
        $errors['gender'] = "Please select a gender.";
    }

    // If no errors, save data
    if (empty($errors)) {
        // Hash password before saving (optional but recommended)
        $hashedPassword = password_hash($values['password'], PASSWORD_DEFAULT);

        // Prepare data string (excluding raw password for security)
        $data = implode(" | ", [
            $values['name'],
            $values['email'],
            $hashedPassword,
            $values['mobile'],
            $values['gender']
        ]) . "\n";

        file_put_contents("responses.txt", $data, FILE_APPEND);

        $successMessage = "Form submitted successfully!";

        // Clear values except gender (optional)
        $values = ['name' => '', 'email' => '', 'password' => '', 'mobile' => '', 'gender' => ''];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enhanced Dynamic Form with Validation</title>
    <style>
        /* Reset some default styles */
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #555;
        }
        form input[type="text"],
        form input[type="email"],
        form input[type="password"],
        form input[type="tel"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 8px;
            border: 1.8px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        form input[type="text"]:focus,
        form input[type="email"]:focus,
        form input[type="password"]:focus,
        form input[type="tel"]:focus {
            border-color: #007BFF;
            outline: none;
        }
        .error {
            color: #d93025;
            font-size: 0.875rem;
            margin-bottom: 12px;
            min-height: 18px;
        }
        .gender-group {
            margin-bottom: 12px;
        }
        .gender-group label {
            font-weight: normal;
            margin-right: 15px;
            cursor: pointer;
            color: #444;
        }
        .gender-group input[type="radio"] {
            margin-right: 6px;
            cursor: pointer;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .submit-btn:hover {
            background: #0056b3;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1.5px solid #c3e6cb;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        @media (max-width: 500px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registration Form</h2>

        <?php if (!empty($successMessage)): ?>
            <div class="success-message"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>
            <label for="name">Name</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                placeholder="Enter your full name" 
                value="<?= htmlspecialchars($values['name']) ?>" 
                required 
                pattern="[A-Za-z ]+"
                title="Letters and spaces only"
            >
            <div class="error"><?= $errors['name'] ?? '' ?></div>

            <label for="email">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                placeholder="example@domain.com" 
                value="<?= htmlspecialchars($values['email']) ?>" 
                required
            >
            <div class="error"><?= $errors['email'] ?? '' ?></div>

            <label for="password">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="At least 6 characters" 
                value="" 
                required 
                minlength="6"
                autocomplete="new-password"
            >
            <div class="error"><?= $errors['password'] ?? '' ?></div>

            <label for="mobile">Mobile Number</label>
            <input 
                type="tel" 
                id="mobile" 
                name="mobile" 
                placeholder="10 digit mobile number" 
                value="<?= htmlspecialchars($values['mobile']) ?>" 
                required 
                pattern="\d{10}"
                title="Enter exactly 10 digits"
            >
            <div class="error"><?= $errors['mobile'] ?? '' ?></div>

            <div class="gender-group">
                <label>Gender</label>
                <label>
                    <input 
                        type="radio" 
                        name="gender" 
                        value="Male" 
                        <?= $values['gender'] === "Male" ? "checked" : "" ?>
                        required
                    > Male
                </label>
                <label>
                    <input 
                        type="radio" 
                        name="gender" 
                        value="Female" 
                        <?= $values['gender'] === "Female" ? "checked" : "" ?>
                    > Female
                </label>
            </div>
            <div class="error"><?= $errors['gender'] ?? '' ?></div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>
</body>
</html>
