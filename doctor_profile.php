<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    echo "No doctor selected.";
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    echo "Doctor not found.";
    exit;
}

$degrees_list = explode("\n", $doctor['degrees']);
$expertise_list = explode("\n", $doctor['expertise']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($doctor['full_name']); ?> | Medicare Plus</title>
    <link rel="stylesheet" href="style.css" />
     <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        .doctor-profile {
            display: flex; align-items: flex-start; gap: 3rem; padding: 4rem 7%; background-color: #f9f9f9;
        }
        .doctor-profile img {
            width: 380px; max-width: 100%; border-radius: 10px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        .doctor-details { flex: 1; }
        .doctor-details h1 { font-size: 1.8rem; color: #333; margin-bottom: 0.4rem; }
       
        .doctor-details hr { margin-bottom: 1.5rem; }
        .doctor-details h4 { color: #444; margin-top: 1.5rem; margin-bottom: 0.5rem; }
        .doctor-details ul { list-style: disc; padding-left: 1.2rem; color: #333; }
        .book-btn {
            margin-top: 1.5rem; background-color: #2ec8a6; color: #fff; padding: 10px 20px;
            border-radius: 5px; text-decoration: none; display: inline-block; transition: 0.3s;
        }
        .book-btn:hover { background-color: #005f8d; }
        @media (max-width: 768px) {
            .doctor-profile { flex-direction: column; align-items: center; padding: 2rem 5%; }
            .doctor-details { text-align: center; }
            .doctor-details ul { display: inline-block; text-align: left; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="doctor-profile">
        <img src="<?php echo htmlspecialchars($doctor['image_path']); ?>" alt="<?php echo htmlspecialchars($doctor['full_name']); ?>">

        <div class="doctor-details">
            <h1><?php echo htmlspecialchars($doctor['full_name']); ?></h1>
           
            <hr>

            <h4>Speciality:</h4>
            <p><?php echo htmlspecialchars($doctor['specialty']); ?></p>

            <h4>Qualifications & Degrees:</h4>
            <ul>
                <?php foreach ($degrees_list as $degree): ?>
                    <?php if(trim($degree) != ''): ?>
                        <li><?php echo htmlspecialchars($degree); ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <h4>Areas of Expertise:</h4>
            <ul>
                <?php foreach ($expertise_list as $exp): ?>
                    <?php if(trim($exp) != ''): ?>
                        <li><?php echo htmlspecialchars($exp); ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <br><br>
            <a href="appointment.php?doctor=<?php echo urlencode($doctor['full_name']); ?>" class="book-btn">Book an Appointment</a>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>