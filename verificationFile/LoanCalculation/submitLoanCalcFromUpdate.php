<?php
include "../../ajaxconfig.php";

if (isset($_POST['loan_req_id'])) {
    $req_id = $_POST['loan_req_id'];
}

if (isset($_POST['category_info'])) {
    $category_info = $_POST['category_info'];
}

if (isset($_POST['loan_cal_id'])) { //To check Whether it is for update 
    $loan_cal_id = $_POST['loan_cal_id'];
}

try {

    if ($loan_cal_id > 0 and $loan_cal_id != '') {
        $connect->query("DELETE FROM acknowledgement_loan_cal_category WHERE req_id = '$req_id'");

        for ($i = 0; $i < sizeof($category_info); $i++) {
            $insertCategory = $connect->query("INSERT INTO acknowledgement_loan_cal_category(req_id, loan_cal_id, category) VALUES ('$req_id', '$loan_cal_id', '$category_info[$i]' )");
        }
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($insresult) {
    $response['info'] = 'Successfully Updated';
} else {
    $response['info'] = 'Error';
}

echo json_encode($response);

// Close the database connection
$connect = null;

?>