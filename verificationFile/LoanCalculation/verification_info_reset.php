<?php
include '../../ajaxconfig.php';
?>

<table class="table custom-table" id="verification_info_table">
    <thead>
        <tr>
            <th width="50"> S.No </th>
            <th> Verification Person </th>
            <th> Communication </th>
            <th> Audio </th>
            <th> Verification Location </th>
            <th> Remarks </th>
            <th> ACTION </th>
        </tr>
    </thead>
    <tbody>

        <?php
            $req_id = $_POST['req_id'] ?? '';

            $sql = $connect->prepare("
                SELECT * FROM verification_info
                WHERE req_id = ?
                ORDER BY id DESC
            ");
            $sql->execute([$req_id]);

            $i = 1;

            $comm = ['0' => 'Phone', '1' => 'Direct'];
            $verificationLoc = ['0' => 'On Spot', '1' => 'Customer Spot'];

            while ($info = $sql->fetch(PDO::FETCH_ASSOC)) {

                $doc_upd_name = '';
                $doc = explode(',', $info['com_audio']);

                foreach ($doc as $docName) {
                    $docName = trim($docName);

                    if ($docName !== '') {
                        $doc_upd_name .= "<a href='uploads/verification/verifyInfo_audio/"
                            . rawurlencode($docName)
                            . "' target='_blank' style='color:#4ba39b;'>"
                            . htmlspecialchars($docName)
                            . "</a>, ";
                    }
                }

                $personIds = array_filter(
                    array_map('trim', explode(',', $info['verification_person']))
                );

                $personNames = [];

                if (!empty($personIds)) {

                    // Check customer IDs (Aadhaar numbers)
                    $placeholders = implode(',', array_fill(0, count($personIds), '?'));

                    $customerQuery = $connect->prepare("
                        SELECT cus_id, customer_name
                        FROM customer_register
                        WHERE cus_id IN ($placeholders)
                    ");
                    $customerQuery->execute($personIds);

                    $customerList = $customerQuery->fetchAll(PDO::FETCH_KEY_PAIR);

                   // Check family member IDs
                    $familyQuery = $connect->prepare("
                        SELECT id, famname, relationship
                        FROM verification_family_info
                        WHERE id IN ($placeholders)
                    ");
                    $familyQuery->execute($personIds);

                    // Store family details indexed by ID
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

                            $personNames[] = $customerList[$personId] . ' - Customer';

                        } elseif (isset($familyList[$personId])) {

                            $personNames[] = $familyList[$personId]['famname']
                                . ' - ' . $familyList[$personId]['relationship'];
                        }
                    }
                }

                $verificationPersonNames = implode(', ', $personNames);
            ?>

            <tr>
                <td><?php echo $i++; ?></td>

                <td><?php echo htmlspecialchars($verificationPersonNames); ?></td>

                <td><?php echo $comm[$info['communication']] ?? ''; ?></td>

                <td><?php echo rtrim($doc_upd_name, ', '); ?></td>

                <td><?php echo $verificationLoc[$info['verification_location']] ?? ''; ?></td>

                <td><?php echo htmlspecialchars($info['verify_remark']); ?></td>

                <td>
                    <a id="verification_info_edit" value="<?php echo $info['id']; ?>">
                        <span class="icon-border_color"></span>
                    </a>
                    &nbsp;
                    <a id="verification_info_delete" value="<?php echo $info['id']; ?>">
                        <span class="icon-trash-2"></span>
                    </a>
                </td>
            </tr>

        <?php } ?>
    </tbody>
</table>

<script type="text/javascript">
    $(function() {
        // Declare table variable to store the DataTable instance
        $('#verification_info_table').DataTable({
            'processing': true,
            'iDisplayLength': 5,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            columnDefs: commonColumnDefs,
            "createdRow": function(row, data, dataIndex) {
                $(row).find('td:first').html(dataIndex + 1);
            },
            "drawCallback": function(settings) {
                searchFunction('verification_info_table');
            },
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excel',
                    action: function(e, dt, button, config) {
                        var defaultAction = $.fn.dataTable.ext.buttons.excelHtml5.action;
                        var dynamic = curDateJs('Bank_info'); // or any base
                        config.title = dynamic; // for versions that use title as filename
                        config.filename = dynamic; // for html5 filename
                        defaultAction.call(this, e, dt, button, config);
                    }
                },
                {
                    extend: 'colvis',
                    collectionLayout: 'fixed four-column',
                }
            ],
        });
    });
</script>

<?php
// Close the database connection
$connect = null;
?>