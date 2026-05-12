<?php

$name = $_POST['name'];
$email = $_POST['email'];
$date = $_POST['date'];
$service = $_POST['service'];

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Appointment Confirmed</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<section class="appointment">

    <form>

        <h2 class="section-title">
            Appointment Confirmed
        </h2>

        <p style="margin-bottom:15px;">
            Thank you,
            <strong><?php echo $name; ?></strong>
        </p>

        <p style="margin-bottom:15px;">
            Your appointment for
            <strong><?php echo $service; ?></strong>
            has been successfully scheduled.
        </p>

        <p style="margin-bottom:25px;">
            Appointment Date:
            <strong><?php echo $date; ?></strong>
        </p>

        <a href="index.html" class="btn-primary">
            Back to Homepage
        </a>

    </form>

</section>

</body>
</html>