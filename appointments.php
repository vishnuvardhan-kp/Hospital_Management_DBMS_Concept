<?php
include('db_config.php');

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);

    // Validation: Check if doctor is already booked at this time
    $check_doctor = $conn->query("SELECT id FROM appointments WHERE doctor_id = $doctor_id AND appointment_date = '$appointment_date' AND status != 'Cancelled'");
    
    // Validation: Check if patient already has an appointment at this time
    $check_patient = $conn->query("SELECT id FROM appointments WHERE patient_id = $patient_id AND appointment_date = '$appointment_date' AND status != 'Cancelled'");

    if (strtotime($appointment_date) < time()) {
        $message = "Error: You cannot schedule an appointment in the past.";
        $msg_type = "error";
    } elseif ($check_doctor->num_rows > 0) {
        $message = "Error: This doctor already has an appointment at the selected time.";
        $msg_type = "error";
    } elseif ($check_patient->num_rows > 0) {
        $message = "Error: This patient already has another appointment at the selected time.";
        $msg_type = "error";
    } else {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date) VALUES ($patient_id, $doctor_id, '$appointment_date')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Appointment scheduled successfully!";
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
    <title>Appointments - HMS</title>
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
                <li><a href="doctors.php"><i class="fa-solid fa-user-doctor"></i> Doctors</a></li>
                <li><a href="patients.php"><i class="fa-solid fa-bed-pulse"></i> Patients</a></li>
                <li><a href="appointments.php" class="active"><i class="fa-solid fa-calendar-check"></i> Appointments</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Appointment Booking</h1>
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
            <h2 class="section-title">Schedule New Appointment</h2>
            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Select Patient</label>
                        <select name="patient_id" required>
                            <option value="">-- Choose Patient --</option>
                            <?php
                            $patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
                            while($p = $patients->fetch_assoc()) {
                                echo "<option value='{$p['id']}'>{$p['name']} (ID: {$p['id']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Select Doctor</label>
                        <select name="doctor_id" required>
                            <option value="">-- Choose Doctor --</option>
                            <?php
                            $doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name ASC");
                            while($d = $doctors->fetch_assoc()) {
                                echo "<option value='{$d['id']}'>{$d['name']} - {$d['specialization']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Appointment Date & Time</label>
                        <input type="datetime-local" name="appointment_date" required>
                    </div>
                </div>
                <button type="submit" name="book_appointment"><i class="fa-solid fa-calendar-plus"></i> Confirm Appointment</button>
            </form>
        </div>

        <div class="glass-card">
            <h2 class="section-title">Appointment Schedule</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PATIENT</th>
                        <th>DOCTOR</th>
                        <th>DATE & TIME</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT a.id, p.name as patient_name, d.name as doctor_name, a.appointment_date, a.status 
                            FROM appointments a 
                            JOIN patients p ON a.patient_id = p.id 
                            JOIN doctors d ON a.doctor_id = d.id 
                            ORDER BY a.appointment_date ASC";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><strong>{$row['patient_name']}</strong></td>
                                <td>{$row['doctor_name']}</td>
                                <td>" . date('M d, Y - h:i A', strtotime($row['appointment_date'])) . "</td>
                                <td><span class='badge badge-in'>{$row['status']}</span></td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
