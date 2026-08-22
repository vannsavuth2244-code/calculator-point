<?php

$result = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get student name
    $name = $_POST["name"];

    // Get scores
    $khmer = $_POST["khmer"];
    $math = $_POST["math"];
    $history = $_POST["history"];
    $geography = $_POST["geography"];
    $earth = $_POST["earth"];
    $english = $_POST["english"];
    $morality = $_POST["morality"];

    // Maximum points
    $maximum = 525;

    // Calculate total
    $total = $khmer + $math + $history + $geography
           + $earth + $english + $morality;

    // Calculate percentage
    $percentage = ($total / $maximum) * 100;

    // Calculate grade
    if ($percentage >= 90) {
        $grade = "A";
    } elseif ($percentage >= 80) {
        $grade = "B";
    } elseif ($percentage >= 70) {
        $grade = "C";
    } elseif ($percentage >= 60) {
        $grade = "D";
    } elseif ($percentage >= 50) {
        $grade = "E";
    } else {
        $grade = "F";
    }

    // Pass or fail
    if ($grade == "F") {
        $status = "FAIL";
    } else {
        $status = "PASS";
    }

    $result = true;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Put your point Here</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #442cf8, rgb(207, 0, 254));
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .subject {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        .maximum {
            color: #777;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 16px;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #0056b3;
        }

        .result {
            margin-top: 30px;
            padding: 25px;
            background: #f1f8ff;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #007bff;
        }

        .result h2 {
            color: rgb(255, 0, 0);
        }

        .total {
            font-size: 22px;
            font-weight: bold;
        }

        .percentage {
            font-size: 22px;
            font-weight: bold;
        }

        .grade {
            font-size: 55px;
            font-weight: bold;
            color: #007bff;
            margin: 10px;
        }

        .pass {
            color: green;
            font-size: 22px;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-size: 22px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Student Point Calculator</h1>

    <form method="POST">

        <!-- Student Name -->
        <div class="subject">

            <label>Student Name</label>

            <input
                type="text"
                name="name"
                placeholder="Enter student name"
                required
            >

        </div>


        <!-- Khmer -->
        <div class="subject">

            <label>Khmer</label>

            <span class="maximum">
                Maximum: 125 points
            </span>

            <input
                type="number"
                name="khmer"
                min="0"
                max="125"
                step="0.01"
                required
            >

        </div>


        <!-- Math -->
        <div class="subject">

            <label>Math</label>

            <span class="maximum">
                Maximum: 75 points
            </span>

            <input
                type="number"
                name="math"
                min="0"
                max="75"
                step="0.01"
                required
            >

        </div>


        <!-- History -->
        <div class="subject">

            <label>History</label>

            <span class="maximum">
                Maximum: 75 points
            </span>

            <input
                type="number"
                name="history"
                min="0"
                max="75"
                step="0.01"
                required
            >

        </div>


        <!-- Geography -->
        <div class="subject">

            <label>Geography</label>

            <span class="maximum">
                Maximum: 75 points
            </span>

            <input
                type="number"
                name="geography"
                min="0"
                max="75"
                step="0.01"
                required
            >

        </div>


        <!-- Earth Science -->
        <div class="subject">

            <label>Earth Science</label>

            <span class="maximum">
                Maximum: 50 points
            </span>

            <input
                type="number"
                name="earth"
                min="0"
                max="50"
                step="0.01"
                required
            >

        </div>


        <!-- English -->
        <div class="subject">

            <label>English</label>

            <span class="maximum">
                Maximum: 50 points
            </span>

            <input
                type="number"
                name="english"
                min="0"
                max="50"
                step="0.01"
                required
            >

        </div>


        <!-- Morality -->
        <div class="subject">

            <label>Morality</label>

            <span class="maximum">
                Maximum: 75 points
            </span>

            <input
                type="number"
                name="morality"
                min="0"
                max="75"
                step="0.01"
                required
            >

        </div>


        <button type="submit">
            Calculate Result
        </button>

    </form>


    <?php if ($result): ?>

        <div class="result">

            <h2>Student Result</h2>

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($name); ?>
            </p>

            <p class="total">
                Total:
                <?php echo $total; ?> / 525
            </p>

            <p class="percentage">
                Percentage:
                <?php echo number_format($percentage, 2); ?>%
            </p>

            <p>Grade:</p>

            <div class="grade">
                <?php echo $grade; ?>
            </div>

            <?php if ($status == "PASS"): ?>

                <div class="pass">
                    PASS
                </div>

            <?php else: ?>

                <div class="fail">
                    FAIL
                </div>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>

</body>

</html>