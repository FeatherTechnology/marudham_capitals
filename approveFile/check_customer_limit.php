<?php
include "../ajaxconfig.php";

$cus_id = $_POST['cus_id'] ?? '';

// Get latest customer loan limit
$qry = $connect->prepare("SELECT loan_limit FROM customer_profile WHERE cus_id = ? ORDER BY id DESC LIMIT 1");
$qry->execute([$cus_id]);

$cus_loan_limit = $qry->fetchColumn();
$cus_loan_limit = ($cus_loan_limit !== false && $cus_loan_limit !== NULL) ? $cus_loan_limit : '';

// Get latest agent and loan category
$qry = $connect->prepare("SELECT iv.req_id, iv.agent_id, vlc.loan_category FROM in_verification iv LEFT JOIN verification_loan_calculation vlc ON iv.req_id = vlc.req_id WHERE iv.cus_id = ? ORDER BY iv.req_id DESC LIMIT 1");
$qry->execute([$cus_id]);

$row = $qry->fetch(PDO::FETCH_ASSOC);

$ag_id = $row['agent_id'] ?? '';
$loan_cat = $row['loan_category'] ?? '';

// Validate agent and loan category mismatch
$allowed_categories = [1, 2, 4];

$loanCat = '0';

if (($ag_id != '' && !in_array((int)$loan_cat, $allowed_categories)) || ($ag_id == '' && in_array((int)$loan_cat, $allowed_categories))) {
    $loanCat = '1';
}

// Send response
echo json_encode([
    'cus_limit' => $cus_loan_limit,
    'agent_id' => $ag_id,
    'loan_category' => $loan_cat,
    'loanCat' => $loanCat
]);

$connect = null;
