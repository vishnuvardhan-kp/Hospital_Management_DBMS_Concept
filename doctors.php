<?php
include('db_config.php');

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = (int)$_POST['age'];
    $experience = (int)$_POST['experience'];
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);

    if ($age <= 0 || $age > 120) {
        $message = "Error: Please enter a valid age (1-120).";
        $msg_type = "error";
    } elseif ($experience < 0 || $experience >= $age) {
        $message = "Error: Invalid experience years.";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO doctors (name, age, experience, specialization) VALUES ('$name', $age, $experience, '$specialization')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Doctor successfully added!";
            $msg_type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - HMS</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <h2><i class="fa-solid fa-hospital-user"></i> HMS Pro</h2>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="doctors.php" class="active"><i class="fa-solid fa-user-doctor"></i> Doctors</a></li>
                <li><a href="patients.php"><i class="fa-solid fa-bed-pulse"></i> Patients</a></li>
                <li><a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Doctor Management</h1>
        </div>

        <?php if($message): 
            $bg_color = ($msg_type == 'error') ? '#fee2e2' : '#dcfce7';
            $text_color = ($msg_type == 'error') ? '#991b1b' : '#166534';
            $border_color = ($msg_type == 'error') ? '#ef4444' : '#10b981';
            $icon = ($msg_type == 'error') ? 'fa-circle-xmark' : 'fa-circle-check';
        ?>
            <div class="glass-card" style="background: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>; padding: 1rem; border-left: 4px solid <?php echo $border_color; ?>;">
                <i class="fa-solid <?php echo $icon; ?>"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="glass-card">
            <h2 class="section-title">Register New Doctor</h2>
            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="e.g. Dr. Jane Doe" required>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" placeholder="e.g. Cardiology" required>
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" required>
                    </div>
                    <div class="form-group">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" required>
                    </div>
                </div>
                <button type="submit" name="add_doctor"><i class="fa-solid fa-plus"></i> Add Doctor</button>
            </form>
        </div>

        <div class="glass-card">
            <h2 class="section-title">Doctor Directory</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>SPECIALIZATION</th>
                        <th>AGE</th>
                        <th>EXPERIENCE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM doctors ORDER BY id DESC");
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><strong>{$row['name']}</strong></td>
                                <td>{$row['specialization']}</td>
                                <td>{$row['age']}</td>
                                <td><span class='badge badge-in'>{$row['experience']} Years</span></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
