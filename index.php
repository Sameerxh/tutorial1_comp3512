<!DOCTYPE htlm>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
</head>

<body>

<form method="post" action="process.php">

    <label for="first_name">First Name:</label>
    <input type="text" id="first_name" name="first_name">

    <br><br>

    <label for="last_name">Last Name:</label>
    <input type="text" id="last_name" name="last_name">

    <br><br>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email">

    <br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password">

    <br><br>

    <label for="program">Program:</label>
    <select id="program" name="program">
        <option value="computer_science">Computer Science</option>
        <option value="information_systems">Information Systems</option>
        <option value="business">Business</option>
    </select>

    <br><br>

    <label>Study Mode:</label><br>

    <input type="radio" id="full_time" name="study_mode" value="full_time">
    <label for="full_time">Full Time</label>

    <br>

    <input type="radio" id="part_time" name="study_mode" value="part_time">
    <label for="part_time">Part Time</label>

    <br><br>

    <input type="submit" value="Register">

</form>

</body>
</html>