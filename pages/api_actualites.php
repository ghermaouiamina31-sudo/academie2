<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
require '../db.php';
$actualites = $pdo->query("SELECT * FROM actualites ORDER BY date_pub DESC")->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($actualites, JSON_UNESCAPED_UNICODE);