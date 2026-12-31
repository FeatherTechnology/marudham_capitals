
<?php
require "../../ajaxconfig.php";
session_start();

$user_id = $_SESSION['userid'];

$req_id                 = $_POST['req_id'];
$cus_id                 = $_POST['cus_id'];
$Communitcation_to_cus  = $_POST['Communitcation_to_cus'];
$verification_audio_upd = $_POST['verification_audio_upd'] ?? '';
$verification_person    = $_POST['verification_person'];
$verification_location  = $_POST['verification_location'];
$verify_remark          = $_POST['verify_remark'];
$verificationInfoID     = $_POST['verificationInfoID'];

$uploadDir = "../../uploads/verification/verifyInfo_audio/";

$verification_audio_upload = $verification_audio_upd;

try {

    // Check whether new audio files are uploaded
    if (isset($_FILES['verification_audio']) && !empty($_FILES['verification_audio']['name'][0])) {

        $newUploadedFiles = [];

        $filesArr3 = $_FILES['verification_audio'];

        foreach ($filesArr3['name'] as $key => $val) {

            if ($filesArr3['error'][$key] !== UPLOAD_ERR_OK) {
                continue;
            }

            $fileType = strtolower(pathinfo($val, PATHINFO_EXTENSION));

            // Generate unique filename
            $uniqueFileName = uniqid() . '.' . $fileType;

            while (file_exists($uploadDir . $uniqueFileName)) {
                $uniqueFileName = uniqid() . '.' . $fileType;
            }

            // Upload new audio file
            if (move_uploaded_file($filesArr3['tmp_name'][$key],$uploadDir . $uniqueFileName)) {
                $newUploadedFiles[] = $uniqueFileName;
            }
        }

        // If new files uploaded successfully
        if (!empty($newUploadedFiles)) {

            // Delete old audio files during edit
            if ($verificationInfoID != '' && $verification_audio_upd != '') {

                $oldFiles = array_filter(array_map('trim', explode(',', $verification_audio_upd)));

                foreach ($oldFiles as $file) {

                    $filePath = $uploadDir . basename($file);

                    if (is_file($filePath)) {
                        unlink($filePath);
                    }
                }
            }

            // Store new filenames separated by comma
            $verification_audio_upload = implode(',', $newUploadedFiles);
        }
    }

    // Insert new verification information
    if ($verificationInfoID == '') {

        $qry = $connect->prepare("INSERT INTO verification_info (req_id, cus_id, communication, com_audio, verification_person, verification_location, verify_remark, insert_login_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $qry->execute([$req_id, $cus_id, $Communitcation_to_cus, $verification_audio_upload, $verification_person, $verification_location, $verify_remark, $user_id]);

        $result = "Verification Info Inserted Successfully.";

    } else {

        $updQry = $connect->prepare("UPDATE verification_info SET communication = ?, com_audio = ?, verification_person = ?, verification_location = ?, verify_remark = ? WHERE id = ?");

        $updQry->execute([$Communitcation_to_cus, $verification_audio_upload, $verification_person, $verification_location, $verify_remark, $verificationInfoID]);

        $result = "Verification Info Updated Successfully.";
    }

    echo json_encode($result);

} catch (PDOException $e) {

    echo json_encode("Error: " . $e->getMessage());

}

$connect = null;
