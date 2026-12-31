<?php
include '../ajaxconfig.php';
include './getTrackDetails.php';

$req_id = $_POST['req_id'] ?? '';
$stage  = $_POST['stage'] ?? '';

$detail_arr  = [];
$heading_arr = [];

// Escape plain text for HTML output
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

if ($stage == 'lc') {

    // Loan Calculation - Verification Info
    $heading_arr = [
        'Verification Person',
        'Communication',
        'Audio',
        'Verification Location',
        'Remark'
    ];

    $sql = $connect->prepare("
        SELECT *
        FROM verification_info
        WHERE req_id = ?
        ORDER BY id DESC
    ");

    $sql->execute([$req_id]);

    $comm = [
        '0' => 'Phone',
        '1' => 'Direct'
    ];

    $verificationLoc = [
        '0' => 'On Spot',
        '1' => 'Customer Spot'
    ];

    while ($info = $sql->fetch(PDO::FETCH_ASSOC)) {

        // Audio files
        $audioLinks = [];

        $doc = explode(',', $info['com_audio'] ?? '');

        foreach ($doc as $docName) {

            $docName = trim($docName);

            if ($docName !== '') {

                $audioLinks[] =
                    "<a href='uploads/verification/verifyInfo_audio/"
                    . rawurlencode($docName)
                    . "' target='_blank' style='color:#4ba39b;'>"
                    . e($docName)
                    . "</a>";
            }
        }

        // Verification persons
        $personIds = array_values(array_filter(
            array_map('trim', explode(',', $info['verification_person'] ?? '')),
            function ($value) {
                return $value !== '';
            }
        ));

        $personNames = [];

        if (!empty($personIds)) {

            $placeholders = implode(
                ',',
                array_fill(0, count($personIds), '?')
            );

            // Get customer names
            $customerQuery = $connect->prepare("
                SELECT cus_id, customer_name
                FROM customer_register
                WHERE cus_id IN ($placeholders)
            ");

            $customerQuery->execute($personIds);

            $customerList = $customerQuery->fetchAll(
                PDO::FETCH_KEY_PAIR
            );

            // Get family member details
            $familyQuery = $connect->prepare("
                SELECT id, famname, relationship
                FROM verification_family_info
                WHERE id IN ($placeholders)
            ");

            $familyQuery->execute($personIds);

            $familyList = [];

            while ($family = $familyQuery->fetch(PDO::FETCH_ASSOC)) {

                $familyList[$family['id']] = [
                    'famname' => $family['famname'],
                    'relationship' => $family['relationship']
                ];
            }

            // Maintain original selection order
            foreach ($personIds as $personId) {

                if (isset($customerList[$personId])) {

                    $personNames[] =
                        $customerList[$personId] . ' - Customer';

                } elseif (isset($familyList[$personId])) {

                    $personNames[] =
                        $familyList[$personId]['famname']
                        . ' - '
                        . $familyList[$personId]['relationship'];
                }
            }
        }

        // Add one row for each verification record
        $detail_arr[] = [
            e(implode(', ', $personNames)),
            e($comm[$info['communication']] ?? ''),
            implode(', ', $audioLinks),
            e($verificationLoc[$info['verification_location']] ?? ''),
            e($info['verify_remark'] ?? '')
        ];
    }

} elseif ($stage == 'li') {

    // Loan Issue - Cash Acknowledgement
    $heading_arr = [
        'Issued To',
        'Relationship'
    ];

    $qry = $connect->prepare("
        SELECT cus_id,
               issued_to,
               cash_guarentor_name,
               agent_id
        FROM loan_issue
        WHERE req_id = ?
          AND cash_guarentor_name != ''
    ");

    $qry->execute([$req_id]);

    $row = $qry->fetch(PDO::FETCH_ASSOC);

    if ($row) {

        $issuedTo = '';
        $relationship = '';

        if (!empty($row['agent_id'])) {

            // Issued to Agent
            $ag_qry = $connect->prepare("
                SELECT ag_name
                FROM agent_creation
                WHERE ag_id = ?
            ");

            $ag_qry->execute([$row['agent_id']]);

            $ag_row = $ag_qry->fetch(PDO::FETCH_ASSOC);

            $issuedTo = $ag_row['ag_name'] ?? '';
            $relationship = 'Agent';

        } elseif ($row['cus_id'] == $row['cash_guarentor_name']) {

            // Issued to Customer
            $issuedTo = $row['issued_to'];
            $relationship = 'Customer';

        } else {

            // Issued to Family Member
            $fam_qry = $connect->prepare("
                SELECT famname, relationship
                FROM verification_family_info
                WHERE relation_aadhar = ?
            ");

            $fam_qry->execute([$row['cash_guarentor_name']]);

            $fam_row = $fam_qry->fetch(PDO::FETCH_ASSOC);

            $issuedTo = $fam_row['famname'] ?? '';
            $relationship = $fam_row['relationship'] ?? '';
        }

        $detail_arr[] = [
            e($issuedTo),
            e($relationship)
        ];
    }

} elseif ($stage == 'noc') {

    // NOC - Handover Information
    $heading_arr = [
        'Date of NOC',
        'Member',
        'Relationship'
    ];

    $qry = $connect->prepare("
        SELECT noc_handover_date,
               noc_member,
               mem_name
        FROM noc
        WHERE req_id = ?
    ");

    $qry->execute([$req_id]);

    $row = $qry->fetch(PDO::FETCH_ASSOC);

    if ($row) {

        $nocDate = !empty($row['noc_handover_date'])
            ? date('d-m-Y', strtotime($row['noc_handover_date']))
            : '';

        $member = '';
        $relationship = '';

        if ($row['noc_member'] == '1') {

            // Customer
            $member = $row['mem_name'];
            $relationship = 'Customer';

        } elseif ($row['noc_member'] == '2') {

            // Guarantor
            $member = $row['mem_name'];
            $relationship = 'Guarantor';

        } elseif ($row['noc_member'] == '3') {

            // Family Member
            $fam_qry = $connect->prepare("
                SELECT famname, relationship
                FROM verification_family_info
                WHERE id = ?
            ");

            $fam_qry->execute([$row['mem_name']]);

            $fam_row = $fam_qry->fetch(PDO::FETCH_ASSOC);

            $member = $fam_row['famname'] ?? '';
            $relationship = $fam_row['relationship'] ?? '';
        }

        $detail_arr[] = [
            e($nocDate),
            e($member),
            e($relationship)
        ];
    }
}
?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th width="10%">S.No</th>

            <?php foreach ($heading_arr as $heading) { ?>
                <th><?= e($heading) ?></th>
            <?php } ?>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($detail_arr)) { ?>

            <?php foreach ($detail_arr as $index => $row) { ?>

                <tr>
                    <td><?= $index + 1 ?></td>

                    <?php foreach ($row as $item) { ?>
                        <td><?= $item ?></td>
                    <?php } ?>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="<?= count($heading_arr) + 1 ?>"
                    class="text-center">
                    No records found
                </td>
            </tr>

        <?php } ?>
    </tbody>
</table>

<?php
$connect = null;
?>