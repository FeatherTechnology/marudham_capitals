<?php 
session_start();
include('../../ajaxconfig.php');

if(isset($_SESSION['userid'])){
    $userid = $_SESSION['userid'];
}

$detailrecords = [];

$result=$connect->query("SELECT role, ag_id FROM user WHERE user_id = $userid ");
$row = $result->fetch();
$role = $row['role'];
$ag_id = $row['ag_id'];

if($role == '2'){

    $result=$connect->query("SELECT lcc.loan_category_creation_id, lcc.loan_category_creation_name, lct.status FROM agent_creation ac JOIN loan_category_creation lcc ON FIND_IN_SET(lcc.loan_category_creation_id, ac.loan_category) JOIN loan_category lc ON lcc.loan_category_creation_id = lc.loan_category_name WHERE ac.status = 0 and ac.ag_id = $ag_id ");
    $i=0;
    while( $row = $result->fetch()){
        $detailrecords[$i]['loan_category_id'] = $row['loan_category_creation_id'];
        $detailrecords[$i]['loan_category_name'] = $row['loan_category_creation_name'];
        $detailrecords[$i]['loan_category_status'] = $row['status'];
        $i++;
    }

}else{
    // below query will give the result of loan categories which are available in loan calculation or loan scheme. 
    // if any one of the tables having the loan category, then that one will be returned in this query
    // old - select * from loan_category_creation where status = 0
    $qry = $connect->query("SELECT lcc.loan_category_creation_id, lcc.loan_category_creation_name, lct.status
        FROM loan_category_creation lcc
        JOIN loan_category lct ON lcc.loan_category_creation_id = lct.loan_category_name
        INNER JOIN loan_calculation lc ON lc.loan_category = lcc.loan_category_creation_id
        LEFT OUTER JOIN loan_scheme ls ON ls.loan_category = lcc.loan_category_creation_id
        GROUP BY lc.loan_category  
        ORDER BY lcc.loan_category_creation_name ASC ");
    $i=0;
    while($row = $qry->fetch()){
        $detailrecords[$i]['loan_category_id'] = $row['loan_category_creation_id'];
        $detailrecords[$i]['loan_category_name'] = $row['loan_category_creation_name'];
        $detailrecords[$i]['loan_category_status'] = $row['status'];
        $i++;
    }
}

echo json_encode($detailrecords);

// Close the database connection
$connect = null;
?>