<?php
include('db_config.php');

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_patient'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = (int)$_POST['age'];
    $gender = $_POST['gender'];
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $type = $_POST['type'];

    if ($age <= 0 || $age > 120) {
        $message = "Error: Please enter a valid age (1-120).";
        $msg_type = "error";
    } else {
        $conn->begin_transaction();
        try {
            $sql = "INSERT INTO patients (name, age, gender, contact, type) VALUES ('$name', $age, '$gender', '$contact', '$type')";
            $conn->query($sql);
            $patient_id = $conn->insert_id;

            if ($type == 'In-patient') {
                $admission_date = $_POST['admission_date'];
                $ward_no = mysqli_real_escape_string($conn, $_POST['ward_no']);
                $sql_in = "INSERT INTO in_patients (patient_id, admission_date, ward_no) VALUES ($patient_id, '$admission_date', '$ward_no')";
                $conn->query($sql_in);
            }
            $conn->commit();
            $message = "Patient registered successfully!";
            $msg_type = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Error: " . $e->getMessage();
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
    <title>Manage Patients - HMS</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script>
        function toggleInPatientFields() {
            var type = document.getElementById('patient_type').value;
            var fields = document.getElementById('in_patient_fields');
            fields.style.display = (type === 'In-patient') ? 'grid' : 'none';
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fa-solid fa-hospital-user"></i> HMS Pro</h2>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="doctors.php"><i class="fa-solid fa-user-doctor"></i> Doctors</a></li>
                <li><a href="patients.php" class="active"><i class="fa-solid fa-bed-pulse"></i> Patients</a></li>
                <li><a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Patient Management</h1>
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
            <h2 class="section-title">New Patient Registration</h2>
            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" required>
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact" required>
                    </div>
                    <div class="form-group">
                        <label>Patient Type</label>
                        <select name="type" id="patient_type" onchange="toggleInPatientFields()">
                            <option value="Out-patient">Out-patient (OPD)</option>
                            <option value="In-patient">In-patient (Admission)</option>
                        </select>
                    </div>
                </div>

                <div id="in_patient_fields" style="display: none; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem;">
                    <div class="form-group">
                        <label>Admission Date</label>
                        <input type="date" name="admission_date">
                    </div>
                    <div class="form-group">
                        <label>Ward/Room No.</label>
                        <input type="text" name="ward_no">
                    </div>
                </div>

                <button type="submit" name="add_patient" style="margin-top: 1rem;"><i class="fa-solid fa-user-plus"></i> Register Patient</button>
            </form>
        </div>

        <div class="glass-card">
            <h2 class="section-title">All Patients</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>TYPE</th>
                        <th>GENDER/AGE</th>
                        <th>CONTACT</th>
                        <th>WARD INFO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, ip.admission_date, ip.ward_no 
                            FROM patients p 
                            LEFT JOIN in_patients ip ON p.id = ip.patient_id 
                            ORDER BY p.id DESC";
                    $result = $conn->query($sql);
                    while($row = $result->fetch_assoc()) {
                        $type_class = ($row['type'] == 'In-patient') ? 'badge-in' : 'badge-out';
                        $ward_info = ($row['type'] == 'In-patient') ? "<strong>{$row['ward_no']}</strong>" : "--";
                        echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><strong>{$row['name']}</strong></td>
                                <td><span class='badge {$type_class}'>{$row['type']}</span></td>
                                <td>{$row['gender']}, {$row['age']}</td>
                                <td>{$row['contact']}</td>
                                <td>{$ward_info}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
