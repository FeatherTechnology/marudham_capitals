<?php
require '../../ajaxconfig.php';

$id = $_POST['id'];

$response = [];

$qry = $connect->prepare("SELECT * FROM `verification_info` WHERE id = ?");
$qry->execute([$id]);
$details = $qry->fetch();

$response['id'] = $details['id'];
$response['communication'] = $details['communication'];
$response['com_audio'] = $details['com_audio'];
$response['verification_person'] = $details['verification_person'];
$response['verification_location'] = $details['verification_location'];
$response['verify_remark'] = $details['verify_remark'];

echo json_encode($response);

// Close the database connection
$connect = null;