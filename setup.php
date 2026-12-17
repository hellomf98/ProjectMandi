<?php
// ── ProjectMandi Database Setup ──
$host='localhost'; $user='root'; $pass='Niraj@2811'; $dbname='projectmandi';

$conn = mysqli_connect($host,$user,$pass);
if(!$conn) die("MySQL connection failed: ".mysqli_connect_error()."<br>Make sure XAMPP MySQL is running.");

// Create DB
mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn,$dbname);

$tables = [
// Users
"CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(180) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('buyer','seller') NOT NULL DEFAULT 'buyer',
  `college` VARCHAR(180),
  `avatar` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB",

// Projects
"CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `seller_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `category` VARCHAR(80),
  `tech_stack` VARCHAR(255),
  `price` DECIMAL(8,2) NOT NULL,
  `original_price` DECIMAL(8,2),
  `file_path` VARCHAR(255),
  `preview_image` VARCHAR(255),
  `youtube_link` VARCHAR(255),
  `downloads` INT DEFAULT 0,
  `status` ENUM('pending','active','rejected') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`seller_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB",

// Purchases
"CREATE TABLE IF NOT EXISTS `purchases` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `buyer_id` INT NOT NULL,
  `project_id` INT NOT NULL,
  `amount` DECIMAL(8,2) NOT NULL,
  `txn_id` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB",

// Reviews
"CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `buyer_id` INT NOT NULL,
  `project_id` INT NOT NULL,
  `rating` TINYINT NOT NULL CHECK(rating BETWEEN 1 AND 5),
  `review` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `one_review` (`buyer_id`,`project_id`),
  FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB",

// Wishlist
"CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `buyer_id` INT NOT NULL,
  `project_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_wish` (`buyer_id`,`project_id`),
  FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB",
];

foreach ($tables as $sql) {
    if (!mysqli_query($conn,$sql)) echo "❌ Table error: ".mysqli_error($conn)."<br>";
}

// ── Seed Demo Users ──
$demoUsers = [
    ['Rohan Sharma','rohan@iitb.ac.in','seller','IIT Bombay'],
    ['Priya Kulkarni','priya@nitk.ac.in','seller','NIT Trichy'],
    ['Dev Patel','dev@bits.ac.in','seller','BITS Pilani'],
    ['Sneha Mehta','sneha@coep.ac.in','buyer','COEP Pune'],
    ['Aman Kumar','aman@vit.ac.in','buyer','VIT Pune'],
];
$pass = password_hash('demo1234',$password_hash_ALGO = PASSWORD_DEFAULT);

mysqli_query($conn,"DELETE FROM `users`");
foreach ($demoUsers as $u) {
    $n=mysqli_real_escape_string($conn,$u[0]);
    $e=mysqli_real_escape_string($conn,$u[1]);
    $r=$u[2]; $c=mysqli_real_escape_string($conn,$u[3]);
    mysqli_query($conn,"INSERT IGNORE INTO `users` (name,email,password,role,college) VALUES ('$n','$e','$pass','$r','$c')");
}

// ── Seed Demo Projects ──
$demoProjects = [
    [1,'E-commerce Full Stack App','Complete MERN stack e-commerce with cart, payment, and admin panel.','Web Development','React, Node.js, MongoDB',349,499,'🛒'],
    [2,'Disease Prediction using ML','ML model to predict diseases from symptoms with Flask web UI.','AI/ML','Python, scikit-learn, Flask',299,399,'🏥'],
    [1,'Student Management System','Java GUI app for student records, attendance, and grades.','Java','Java, MySQL, Swing',199,299,'📚'],
    [3,'ChatGPT Clone with React','Streaming ChatGPT clone with conversation history and dark UI.','Web Development','React, OpenAI API, TailwindCSS',449,599,'💬'],
    [2,'Face Recognition Attendance','Automated attendance with real-time face recognition.','AI/ML','Python, OpenCV, DeepFace',399,549,'📷'],
    [1,'Twitter Sentiment Analysis','NLP-based Twitter sentiment tool with visualizations.','Python','Python, NLTK, Pandas',249,349,'📊'],
    [3,'Hospital DB Management','Hospital management DB with stored procedures and ER diagrams.','DBMS','SQL, PL/SQL, Oracle',179,249,'🏨'],
    [2,'Blockchain Voting System','Decentralized voting on Ethereum with MetaMask integration.','Blockchain','Solidity, Web3.js, React',549,749,'🗳️'],
    [3,'Stock Price Predictor','LSTM model for stock price prediction with live data.','Python','Python, LSTM, Keras',329,449,'📈'],
    [1,'Android Expense Tracker','Beautiful expense tracking app with charts and cloud backup.','Android','Kotlin, Room DB, MPChart',299,399,'📱'],
];

mysqli_query($conn,"DELETE FROM `projects`");
foreach ($demoProjects as $p) {
    [$sid,$title,$desc,$cat,$tech,$price,$origPrice,$icon] = $p;
    $t=mysqli_real_escape_string($conn,$title);
    $d=mysqli_real_escape_string($conn,$desc);
    $c=mysqli_real_escape_string($conn,$cat);
    $tc=mysqli_real_escape_string($conn,$tech);
    $ico=mysqli_real_escape_string($conn,$icon);
    $dl=rand(80,500);
    mysqli_query($conn,"INSERT INTO `projects` (seller_id,title,description,category,tech_stack,price,original_price,preview_image,downloads)
        VALUES ($sid,'$t','$d','$c','$tc',$price,$origPrice,'$ico',$dl)");
}

// ── Seed Demo Reviews ──
mysqli_query($conn,"DELETE FROM `reviews`");
$reviewTexts = [
    'Excellent project! Code is clean and well-documented.',
    'Learned a lot from this. Worth every rupee!',
    'Great reference material. Impressive architecture.',
    'Very detailed implementation. Highly recommended.',
    'Perfect for my semester project reference.',
];
$projectIds = array_column(mysqli_fetch_all(mysqli_query($conn,"SELECT id FROM projects"),$m=MYSQLI_ASSOC),'id');
foreach ($projectIds as $i=>$pid) {
    $bid = ($i%2==0) ? 4 : 5;
    $rating = rand(4,5);
    $rev = mysqli_real_escape_string($conn,$reviewTexts[$i%count($reviewTexts)]);
    mysqli_query($conn,"INSERT IGNORE INTO `reviews` (buyer_id,project_id,rating,review) VALUES ($bid,$pid,$rating,'$rev')");
}

// ── Seed Purchases ──
mysqli_query($conn,"DELETE FROM `purchases`");
foreach (array_slice($projectIds,0,5) as $pid) {
    $bid=4; $amt=rand(149,549);
    mysqli_query($conn,"INSERT INTO `purchases` (buyer_id,project_id,amount,txn_id) VALUES ($bid,$pid,$amt,'TXN".rand(100000,999999)."')");
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ProjectMandi – Setup</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;background:#f0f9ff;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px}
.card{background:#fff;border-radius:20px;padding:48px 40px;max-width:480px;width:100%;box-shadow:0 20px 60px rgba(37,99,235,.15);text-align:center}
.icon{font-size:3.5rem;margin-bottom:16px}
h1{font-size:1.6rem;color:#0f172a;margin-bottom:8px}
p{color:#64748b;margin-bottom:24px;line-height:1.6}
.info{background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:16px;margin-bottom:24px;text-align:left}
.info h3{color:#1e40af;font-size:.9rem;margin-bottom:8px}
.info ul{list-style:none;padding:0}
.info li{color:#1e40af;font-size:.85rem;padding:3px 0}
.info li::before{content:'✓  ';color:#059669}
.cred{background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:14px;margin-bottom:24px;text-align:left}
.cred h3{color:#92400e;font-size:.85rem;margin-bottom:8px}
.cred p{color:#92400e;font-size:.83rem;margin:0;line-height:1.8}
.btn{display:inline-block;padding:13px 32px;border-radius:50px;text-decoration:none;font-weight:700;font-size:.95rem;transition:.2s}
.btn-blue{background:#2563eb;color:#fff;box-shadow:0 4px 16px rgba(37,99,235,.35)}
.btn-blue:hover{background:#1d4ed8}
</style>
</head>
<body>
<div class="card">
  <div class="icon">✅</div>
  <h1>Database Ready!</h1>
  <p>ProjectMandi database has been created and seeded with demo data.</p>
  <div class="info">
    <h3>What was created:</h3>
    <ul>
      <li>Database: <strong>projectmandi</strong></li>
      <li>Tables: users, projects, purchases, reviews, wishlist</li>
      <li>5 demo users (3 sellers + 2 buyers)</li>
      <li>10 sample projects with data</li>
      <li>Sample reviews and purchases</li>
    </ul>
  </div>
  <div class="cred">
    <h3>🔑 Demo Login Credentials (all use password: <strong>demo1234</strong>)</h3>
    <p>
      <strong>Seller:</strong> rohan@iitb.ac.in<br>
      <strong>Seller:</strong> priya@nitk.ac.in<br>
      <strong>Seller:</strong> dev@bits.ac.in<br>
      <strong>Buyer:</strong> sneha@coep.ac.in<br>
      <strong>Buyer:</strong> aman@vit.ac.in
    </p>
  </div>
  <a href="index.php" class="btn btn-blue">Go to ProjectMandi →</a>
</div>
</body>
</html>
