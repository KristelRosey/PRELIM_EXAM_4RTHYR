<?php

session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: attendance_login.php'); exit;
}
require 'db.php';

$uid = (int)$_SESSION['user']['id'];
$action = $_POST['action'] ?? '';
$today = date('Y-m-d');
$timeNow = date('H:i:s');


$res = $conn->query("SELECT * FROM attendance WHERE user_id={$uid} AND attend_date='{$today}' LIMIT 1");
if ($res && $res->num_rows === 1) {
    $a = $res->fetch_assoc();
    if ($action === 'time_in') {
        if ($a['time_in']) {
            $_SESSION['flash'] = "You already timed in today at {$a['time_in']}.";
        } else {
            $stmt = $conn->prepare("UPDATE attendance SET time_in=?, status='Present' WHERE id=?");
            $stmt->bind_param("si", $timeNow, $a['id']);
            $stmt->execute();
            $_SESSION['flash'] = "Time in recorded at {$timeNow}.";
        }
    } elseif ($action === 'time_out') {
        if ($a['time_out']) {
            $_SESSION['flash'] = "You already timed out today at {$a['time_out']}.";
        } else {
            $stmt = $conn->prepare("UPDATE attendance SET time_out=? WHERE id=?");
            $stmt->bind_param("si", $timeNow, $a['id']);
            $stmt->execute();
            
            if (!$a['time_in']) {
                $conn->query("UPDATE attendance SET status='Present' WHERE id={$a['id']}");
            }
            $_SESSION['flash'] = "Time out recorded at {$timeNow}.";
        }
    }
} else {
  
    if ($action === 'time_in') {
        $stmt = $conn->prepare("INSERT INTO attendance (user_id, attend_date, time_in, status) VALUES (?, ?, ?, 'Present')");
        $stmt->bind_param("iss", $uid, $today, $timeNow);
        $stmt->execute();
        $_SESSION['flash'] = "Time in recorded at {$timeNow}.";
    } elseif ($action === 'time_out') {
        $stmt = $conn->prepare("INSERT INTO attendance (user_id, attend_date, time_out, status) VALUES (?, ?, ?, 'Present')");
        $stmt->bind_param("iss", $uid, $today, $timeNow);
        $stmt->execute();
        $_SESSION['flash'] = "Time out recorded at {$timeNow}.";
    }
}

header('Location: student_dashboard.php');
exit;
