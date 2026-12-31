$(document).ready(function () {

    $('#cus_id').keyup(function () {
        var value = $(this).val();
        value = value.replace(/\D/g, "").split(/(?:([\d]{4}))/g).filter(s => s.length > 0).join(" ");
        $(this).val(value);
    });

    $('#search_cus').click(function (event) {

        let cus_id = $('#cus_id').val(); cus_id = cus_id.replace(/\s+/g, '');//removes spaces in adhar number
        let autogen_cus_id = $('#autogen_cus_id').val(); let cus_name = $('#cus_name').val(); let mobile = $('#mobile').val(); let loan_id = $('#loan_id').val();
        if (!validate()) {
            event.preventDefault();
            alert('Please fill any one field to search!')
        } else {
            $.ajax({
                url: 'searchModule/search_customer.php',
                type: 'POST',
                dataType: 'JSON',
                data: { cus_id, autogen_cus_id, cus_name, mobile, loan_id },
                success: function (data) {
                    console.log("🚀 ~ data:", data)
                    let appendData;
                    $('#custListTable tbody').empty()
                    if (Array.isArray(data.customer_data) && data.customer_data.length > 0) {
                        $.each(data.customer_data, function (key, val) {
                            appendData += `<tr><td>${val.sno}</td>
                                <td>${val.cus_id}</td>
                                <td>${val.autogen_cus_id}</td>
                                <td>${val.cus_name}</td>
                                <td>${val.area}</td>
                                <td>${val.sub_area}</td>
                                <td>${val.branch}</td>
                                <td>${val.line}</td>
                                <td>${val.group}</td>
                                <td>${val.mobile1}</td>
                                <td>${val.mobile2}</td>
                                <td>${val.action}</td>
                                </tr>`;
                        })
                    } else {
                        appendData = `<tr><td colspan='11'>No Records available</td></tr>`;
                    }
                    $('#customer_list tbody').html(appendData);
                }
            }).then(function () {
                viewCusOnClick();
            })
        }
    });

    $('#close_btn').click(function () {
        $('.loanlist_card, #close_btn').hide(); $('#loanTrackDiv table tbody').empty(); $('#loan_track_title').text('Loan Track'); $('#customer_list_card, #search_card').show();
    });
});

function validate() {
    let cus_id = $('#cus_id').val(); cus_id = cus_id.replace(/\s+/g, '');//removes spaces in adhar number
    let autogen_cus_id = $('#autogen_cus_id').val(); let cus_name = $('#cus_name').val(); let mobile = $('#mobile').val(); let loan_id = $('#loan_id').val();
    let response = true; let pattern = /\d{3,}$/; // '\d' matches any digit, '{3,}' matches at least 3 digits

    if (cus_id == '' && autogen_cus_id == '' && cus_name == '' && mobile == '' && loan_id == '') {
        response = false;
    } else if (cus_id != '' && cus_id.length != 12) {
        response = false;
    } else if (mobile != '' && mobile.length != 10) {
        response = false;
    } else if (loan_id != '' && !loan_id.match(pattern)) {
        response = false;
    }

    return response;
}

function viewCusOnClick() {
    $('.view_cust').off('click').click(function () {
        $('#loanListTableDiv').empty();
        let cus_id = $(this).data('cusid');
        $.post("loanTrackFile/getCustomerLoanList.php", { cus_id }, function (response) {
            $('#loanListTableDiv').html(response);
            $('.loanlist_card, #close_btn').show();
            $('#customer_list_card, #search_card').hide();
        });
    });
}

function customerStatusOnClickEvents() {

    $('.cust-profile').off('click').click(function () {
        let req_id = $(this).data('reqid');
        // window.location.href = 'due_followup_info&upd='+req_id+'&pgeView=1';
        window.open('due_followup_info&upd=' + req_id + '&pgeView=1', '_blank');
    });

    //Documentaion
    $('.documentation').off('click').click(function () {
        let req_id = $(this).data('reqid');
        // window.location.href = 'due_followup_info&upd='+req_id+'&pgeView=2';
        window.open('due_followup_info&upd=' + req_id + '&pgeView=2', '_blank');
    });

    //Loan Calculation
    $('.loan-calc').off('click').click(function () {
        let req_id = $(this).data('reqid');
        window.open('due_followup_info&upd=' + req_id + '&pgeView=3', '_blank');
    });

    $('.due-chart').off('click').click(function () {
        let req_id = $(this).attr('value');
        let cus_id = $(this).data('cusid');
        dueChartList(req_id, cus_id, function () {
            $(document).off("click", ".print_due_coll");
            $(document).on("click", ".print_due_coll", function () {
                var id = $(this).attr('value');
                Swal.fire({
                    title: 'Print',
                    text: 'Do you want to print this collection?',
                    imageUrl: 'img/printer.png',
                    imageWidth: 300,
                    imageHeight: 210,
                    imageAlt: 'Custom image',
                    showCancelButton: true,
                    confirmButtonColor: '#009688',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'No',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'collectionFile/print_collection.php',
                            data: {
                                'coll_id': id
                            },
                            type: 'post',
                            cache: false,
                            success: function (html) {
                                $('#printcollection').html(html)
                            }
                        })
                    }
                })
            })
        })
    });

    $('.penalty-chart').off('click').click(function () {
        let req_id = $(this).attr('value');
        let cus_id = $(this).data('cusid');
        $.ajax({
            //to insert penalty by on click
            url: 'collectionFile/getLoanDetails.php',
            data: { req_id, cus_id },
            dataType: 'json',
            type: 'post',
            cache: false,
            success: function (response) {
                penaltyChartList(req_id, cus_id); //To show Penalty List.
            }
        })
    });

    $('.coll-charge-chart').off('click').click(function () {
        var req_id = $(this).attr('value');
        collectionChargeChartList(req_id) //To Show Fine Chart List
    });

    //Commitment chart
    $('.commitment-chart').off('click').click(function () {
        let req_id = $(this).data('reqid');
        let cus_id = $(this).data('cusid');
        $.post('followupFiles/dueFollowup/getCommitmentChart.php', { cus_id, req_id }, function (html) {
            $('#commChartDiv').empty().html(html);
        })
    });

    $('.track-btn').off('click').click(function () {
        let req_id = $(this).attr('data-req_id');
        let loan_id = $(this).attr('data-loan_id');
        $('#loan_track_title').text('Loan Track');
        $.post('loanTrackFile/getTrackDetails.php', { 'req_id': req_id }, function (response) {
            $('#loanTrackDiv').empty().html(response);
            $('#loan_track_title').append(' - Loan Id : ' + loan_id);

            $('.stage-detail').off('click').click(function () {
                let req_id = $(this).attr('data-req_id');
                let stage = $(this).attr('data-stage');
                $.post('loanTrackFile/getStageDetails.php', { 'req_id': req_id, 'stage': stage }, function (res) {
                    $('#stageDetailsDiv').empty().html(res);
                })
            });
        });
    });

}

//Due Chart List
function dueChartList(req_id, cus_id, callback) {
    $('#dueChartTableDiv').empty()
    $.ajax({
        url: 'collectionFile/getDueChartList.php',
        data: { 'req_id': req_id, 'cus_id': cus_id },
        type: 'post',
        cache: false,
        success: function (response) {
            $('#dueChartTableDiv').html(response)
        }
    }).then(function () {

        $.post('collectionFile/getDueMethodName.php', { req_id }, function (response) {
            $('#dueChartTitle').text(`Due Chart ( Aadhaar Number : ${response.cus_id} | Cus ID : ${response.autogen_cus_id}  | Cus Name : ${response.cus_name}  | Loan ID : ${response.loan_id}  | Loan Category : ${response.loan_category} )`);
        }, 'json');

        callback();
    })
}

//Penalty Chart List
function penaltyChartList(req_id, cus_id) {
    $.ajax({
        url: 'collectionFile/getPenaltyChartList.php',
        data: { 'req_id': req_id, 'cus_id': cus_id },
        type: 'post',
        cache: false,
        success: function (response) {
            $('#penaltyChartTableDiv').empty().html(response);
        }
    });//Ajax End.
}

//Fine Chart
function collectionChargeChartList(req_id) {
    $.ajax({
        url: 'collectionFile/getCollectionChargeList.php',
        data: { 'req_id': req_id },
        type: 'post',
        cache: false,
        success: function (response) {
            $('#collectionChargeDiv').empty().html(response);
        }
    });//Ajax End.
}