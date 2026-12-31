<?php
include '../../ajaxconfig.php';

$id = $_POST['id'];

// we need to unlink old files
$qry = $connect->query("SELECT com_audio FROM `verification_info` where `id`='$id' ");
$old_pic = $qry->fetch()['com_audio'];
$files = array_filter(array_map('trim', explode(',', $old_pic)));

foreach ($files as $file) {
	$filePath = "../../uploads/verification/verifyInfo_audio/" . $file;

	if (file_exists($filePath)) {
		unlink($filePath);
	}
}

$delct = $connect->query("DELETE FROM `verification_info` WHERE id = '$id' ");

if ($delct) {
	$message = " Verification info Deleted Successfully";
}

echo json_encode($message);

// Close the database connection
$connect = null;