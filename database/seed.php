<?php
require_once __DIR__ . '/../config/database.php';

$pdo = db();
$count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($count > 0) { echo "Users already exist. Skipping seed."; exit; }

$departments = array(
  array('Computer Science and Engineering', 'CSE'),
  array('Information Technology', 'IT'),
  array('Electronics and Communication', 'ECE'),
  array('Mechanical Engineering', 'MECH'),
);

$pdo->beginTransaction();
$dstmt = $pdo->prepare("INSERT INTO departments (department_name, department_code) VALUES (?,?)");
$dids = array();
foreach ($departments as $d) {
  $dstmt->execute($d);
  $dids[$d[1]] = (int)$pdo->lastInsertId();
}

// username, password, role, full_name, roll, dept_code|null, year, class, email, phone
$users = array(
  // Students
  array('student1','student123','student','Arjun Kumar','CSE2021001','CSE',3,'A','arjun@example.com','9876543210'),
  array('student2','student123','student','Priya Sharma','CSE2021002','CSE',3,'B','priya@example.com','9876543211'),
  array('student3','student123','student','Karthik R','IT2022001','IT',2,'A','karthik@example.com','9876543212'),
  // Staff
  array('staff1','staff123','staff','Ravi Menon',NULL,'CSE',NULL,NULL,'ravi@example.com','9876543220'),
  array('staff2','staff123','staff','Meena Pillai',NULL,'IT',NULL,NULL,'meena@example.com','9876543221'),
  // HODs
  array('hod1','hod123','hod','Dr. Sunita Rao',NULL,'CSE',NULL,NULL,'sunita@example.com','9876543230'),
  array('hod2','hod123','hod','Dr. Anil Varma',NULL,'IT',NULL,NULL,'anil@example.com','9876543231'),
  array('hod3','hod123','hod','Dr. Kavita Singh',NULL,'ECE',NULL,NULL,'kavita@example.com','9876543232'),
  array('hod4','hod123','hod','Dr. Sanjay Gupta',NULL,'MECH',NULL,NULL,'sanjay@example.com','9876543233'),
  // Principal
  array('principal','principal123','principal','Dr. Ramesh Iyer',NULL,NULL,NULL,NULL,'principal@example.com','9876543240'),
);

$ustmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name, roll_number, department_id, year, class_section, email, phone, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,1,NOW())");
foreach ($users as $u) {
  $deptId = $u[5] ? $dids[$u[5]] : null;
  $ustmt->execute(array(
    $u[0], password_hash($u[1], PASSWORD_DEFAULT), $u[2], $u[3], $u[4],
    $deptId, $u[6], $u[7], $u[8], $u[9]
  ));
}
$pdo->commit();
echo "Seed complete. Demo accounts ready.";