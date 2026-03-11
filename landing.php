<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

$editUser = null;

if (isset($_GET['edit'])) {
    $patient_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
    $stmt->execute([$patient_id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hospital Management System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Hospital Management System</h2>

        <div class="main-container">
            <div class="form-box">
                <h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>
                    <form method="POST">

                    <?php if (!empty($editUser)): ?>
                    <input type="hidden" name="patient_id" value="<?= $editUser['patient_id'] ?>">
                    <?php endif; ?>

                    <label>Full Name:</label><br>
                    <input type="text" name="full_name" value="<?= $editUser['full_name'] ?? '' ?>" required><br>

                    <label>Age:</label><br>
                    <input type="text" name="age" value="<?= $editUser['age'] ?? '' ?>" required><br>

                        <label>Gender:</label><br>
                        <input type="text" name="gender" value="<?= $editUser['gender'] ?? '' ?>" required><br>

                        <label>Contact Number:</label><br>
                        <input type="text" name="contact_number" value="<?= $editUser['contact_number'] ?? '' ?>" required><br>

                        <label>Doctor Name:</label><br>
                        <input type="text" name="doctor_name" value="<?= $editUser['doctor_name'] ?? '' ?>" required><br>

                        <label>Consultation Date:</label><br>
                        <input type="text" name="consultation_date" value="<?= $editUser['consultation_date'] ?? '' ?>" required><br>

                        <label>Diagnosis:</label><br>
                        <input type="text" name="diagnosis" value="<?= $editUser['diagnosis'] ?? '' ?>" required><br>

                        <label>Treatment:</label><br>
                        <input type="text" name="treatment" value="<?= $editUser['treatment'] ?? '' ?>" required><br>

                        <?php if (!empty($editUser)): ?>
                        <button type="submit" name="update">Update</button>
                        <a href="landing.php">Cancel</a>
                        <?php else: ?>
                        <button type="submit" name="add">Add</button>
                        <?php endif; ?>
                    </form>
            </div>

        <div class="list-box">
                <h3>User List</h3>
                <table border="1" cellpadding="10">

                    <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Doctor Name</th>
                    <th>Consultation Date</th>
                    <th>Diagnosis</th>
                    <th>Treatment</th>
                    <th>Action</th>
                    </tr>

                    <?php foreach ($users as $user): ?>
                    <tr>
                    <td><?= $user['patient_id'] ?? '' ?></td>
                    <td><?= $user['full_name'] ?? '' ?></td>
                    <td><?= $user['doctor_name'] ?? '' ?></td>
                    <td><?= $user['consultation_date'] ?? '' ?></td>
                    <td><?= $user['diagnosis'] ?? '' ?></td>
                    <td><?= $user['treatment'] ?? '' ?></td>
                    <td>
                    <a href="?edit=<?= $user['patient_id'] ?>">Edit</a> |
                    <a href="?delete=<?= $user['patient_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
        </div>
    </div> 

</body>
</html>