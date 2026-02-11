<?php
$name = $email = $age = $gender = $course = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);
    $gender = isset($_POST["gender"]) ? $_POST["gender"] : "";
    $course = trim($_POST["course"]);

    if (empty($name) || empty($email) || empty($age) || empty($gender) || empty($course)) {
        $error = "All fields are required!";
    } else {
        $success = "Registration Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #eaf2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .main-container {
            width: 400px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .radio-group {
            display: flex;
            gap: 15px;
        }

        .radio-group div {
            display: flex;
            align-items: center;
        }

        .btn-group {
            text-align: center;
        }

        .btn-group button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-group button:hover {
            background-color: #45a049;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .success {
            color: green;
            margin-top: 10px;
        }

        .result {
            margin-top: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="main-container">

    <div class="title">
        <h2>Student Registration Form</h2>
    </div>

    <form method="POST">

        <!-- Full Name -->
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        </div>

        <!-- Email -->
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        </div>

        <!-- Age -->
        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" value="<?php echo htmlspecialchars($age); ?>">
        </div>

        <!-- Gender -->
        <div class="form-group">
            <label>Gender</label>
            <div class="radio-group">
                <div>
                    <input type="radio" name="gender" value="Male" <?php if($gender=="Male") echo "checked"; ?>>
                    <label>Male</label>
                </div>
                <div>
                    <input type="radio" name="gender" value="Female" <?php if($gender=="Female") echo "checked"; ?>>
                    <label>Female</label>
                </div>
            </div>
        </div>

        <!-- Course -->
        <div class="form-group">
            <label>Course</label>
            <select name="course">
                <option value="">-- Select Course --</option>
                <option value="BCA" <?php if($course=="BCA") echo "selected"; ?>>BCA</option>
                <option value="BIT" <?php if($course=="BIT") echo "selected"; ?>>BIT</option>
                <option value="BSc CSIT" <?php if($course=="BSc CSIT") echo "selected"; ?>>BSc CSIT</option>
                <option value="BBM" <?php if($course=="BBM") echo "selected"; ?>>BBM</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="btn-group">
            <button type="submit">Register</button>
        </div>

    </form>

    <!-- Error Message -->
    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if($success): ?>
        <div class="success"><?php echo $success; ?></div>

        <div class="result">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($age); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($course); ?></p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
