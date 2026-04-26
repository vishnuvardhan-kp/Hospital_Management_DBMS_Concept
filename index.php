<?php
include('db_config.php');

// Fetch statistics
$patient_count = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$doctor_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$appointment_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = CURDATE()")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <h2><i class="fa-solid fa-hospital-user"></i> HMS Pro</h2>
        <nav>
            <ul>
                <li><a href="index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="doctors.php"><i class="fa-solid fa-user-doctor"></i> Doctors</a></li>
                <li><a href="patients.php"><i class="fa-solid fa-bed-pulse"></i> Patients</a></li>
                <li><a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Hospital Dashboard</h1>
            <div class="user-profile">
                <span>Welcome, Admin <i class="fa-solid fa-circle-user"></i></span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>TOTAL PATIENTS</span>
                <h3><?php echo $patient_count; ?></h3>
            </div>
            <div class="stat-card">
                <span>ACTIVE DOCTORS</span>
                <h3><?php echo $doctor_count; ?></h3>
            </div>
            <div class="stat-card">
                <span>TODAY'S BOOKINGS</span>
                <h3><?php echo $appointment_count; ?></h3>
            </div>
        </div>

        <div class="glass-card">
            <h2 class="section-title">Upcoming Appointments</h2>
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
                            ORDER BY a.appointment_date DESC LIMIT 5";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>#{$row['id']}</td>
                                    <td><strong>{$row['patient_name']}</strong></td>
                                    <td>{$row['doctor_name']}</td>
                                    <td>" . date('M d, Y - h:i A', strtotime($row['appointment_date'])) . "</td>
                                    <td><span class='badge badge-in'>{$row['status']}</span></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>No appointments found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
