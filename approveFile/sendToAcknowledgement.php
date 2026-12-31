<?php
session_start();
include('../ajaxconfig.php');

$req_id = $_POST['req_id'] ?? '';
$userid = $_SESSION['userid'] ?? '';

try {
    // ✅ Start transaction
    $connect->beginTransaction();

    // Update request_creation
    $stmt = $connect->prepare(
        "UPDATE request_creation 
         SET cus_status = 3, updated_date = NOW(), update_login_id = ? 
         WHERE req_id = ?"
    );
    $stmt->execute([$userid, $req_id]);
    
    // Update customer_register
    $stmt = $connect->prepare(
        "UPDATE customer_register 
         SET cus_status = 3, updated_date = NOW() 
         WHERE req_ref_id = ?"
    );
    $stmt->execute([$req_id]);

    // Update in_verification
    $stmt = $connect->prepare(
        "UPDATE in_verification 
         SET cus_status = 3, updated_date = NOW(), update_login_id = ? 
         WHERE req_id = ?"
    );
    $stmt->execute([$userid, $req_id]);

    // Update in_approval
    $stmt = $connect->prepare(
        "UPDATE in_approval 
         SET cus_status = 3 
         WHERE req_id = ?"
    );
    $stmt->execute([$req_id]);

    // Insert into in_acknowledgement
    $stmt = $connect->prepare(
        "INSERT INTO in_acknowledgement 
        (req_id, cus_id, cus_status, status, insert_login_id, inserted_user, inserted_date)
        SELECT req_id, cus_id, cus_status, status, update_login_id, ?, CURRENT_TIMESTAMP
        FROM in_verification
        WHERE req_id = ?"
    );
    $stmt->execute([$userid, $req_id]);

    // Insert into acknowlegement_customer_profile
    $stmt = $connect->prepare(
        "INSERT INTO acknowlegement_customer_profile(id, req_id, cus_id, cus_name, gender, dob, age, blood_group, mobile1, mobile2, whatsapp, cus_pic, guarentor_name, guarentor_relation, guarentor_photo, cus_type, cus_exist_type, residential_type, residential_details, residential_address, residential_native_address, occupation_type, occupation_details, occupation_income, occupation_address, dow, abt_occ, area_confirm_type, area_confirm_state, area_confirm_district, area_confirm_taluk, area_confirm_area, area_confirm_subarea, latlong, area_group, area_line, how_to_know, loan_count, first_loan_date, travel_with_company, monthly_income, income_date, other_income, support_income, commitment, monthly_due_capacity, loan_limit, about_customer, cus_status, insert_login_id, update_login_id, created_date, updated_date) SELECT id, req_id, cus_id, cus_name, gender, dob, age, blood_group, mobile1, mobile2, whatsapp, cus_pic, guarentor_name, guarentor_relation, guarentor_photo, cus_type, cus_exist_type, residential_type, residential_details, residential_address, residential_native_address, occupation_type, occupation_details, occupation_income, occupation_address, dow, abt_occ, area_confirm_type, area_confirm_state, area_confirm_district, area_confirm_taluk, area_confirm_area, area_confirm_subarea, latlong, area_group, area_line, how_to_know, loan_count, first_loan_date, travel_with_company, monthly_income, income_date, other_income, support_income, commitment, monthly_due_capacity, loan_limit, about_customer, cus_status, insert_login_id, update_login_id, created_date, updated_date FROM customer_profile WHERE req_id = ?"
    );
    $stmt->execute([$req_id]);

    // Insert into acknowlegement_documentation
    $stmt = $connect->prepare(
        "INSERT INTO acknowlegement_documentation(id, req_id, cus_id_doc, customer_name, cus_profile_id, mortgage_process, Propertyholder_type, Propertyholder_name, Propertyholder_relationship_name, doc_property_relation, doc_property_type, doc_property_measurement, doc_property_location, doc_property_value, mortgage_name, mortgage_dsgn, mortgage_nuumber, reg_office, mortgage_value, mortgage_document, mortgage_document_upd, mortgage_document_pending, endorsement_process, owner_type, owner_name, ownername_relationship_name, en_relation, vehicle_type, vehicle_process, en_Company, en_Model, vehicle_reg_no, endorsement_name, en_RC, Rc_document_upd, Rc_document_pending, en_Key, document_name, document_details, document_type,  document_holder, docholder_name, docholder_relationship_name, doc_relation, cus_status, status, insert_login_id, update_login_id, delete_login_id, created_date, updated_date) SELECT id, req_id, cus_id_doc, customer_name, cus_profile_id, mortgage_process, Propertyholder_type, Propertyholder_name, Propertyholder_relationship_name, doc_property_relation, doc_property_type, doc_property_measurement, doc_property_location, doc_property_value, mortgage_name, mortgage_dsgn, mortgage_nuumber, reg_office, mortgage_value, mortgage_document, mortgage_document_upd, mortgage_document_pending, endorsement_process, owner_type, owner_name, ownername_relationship_name, en_relation, vehicle_type, vehicle_process, en_Company, en_Model, vehicle_reg_no, endorsement_name, en_RC, Rc_document_upd, Rc_document_pending, en_Key, document_name, document_details, document_type, document_holder, docholder_name, docholder_relationship_name, doc_relation, cus_status, status, insert_login_id, update_login_id, delete_login_id, created_date, updated_date FROM verification_documentation WHERE req_id = ?"
    );
    $stmt->execute([$req_id]);
    
    // Insert into acknowlegement_loan_calculation
    $stmt = $connect->prepare(
        "INSERT INTO acknowlegement_loan_calculation(loan_cal_id, req_id, cus_id_loan, cus_name_loan, cus_data_loan, mobile_loan, pic_loan, loan_category, sub_category, tot_value, ad_amt, loan_amt, profit_type, due_method_calc, due_type, profit_method, calc_method, due_method_scheme, profit_method_scheme, day_scheme, scheme_name, int_rate, due_period, doc_charge, proc_fee, loan_amt_cal, principal_amt_cal, int_amt_cal, tot_amt_cal, due_amt_cal, doc_charge_cal, proc_fee_cal, net_cash_cal, due_start_from, maturity_month, collection_method, cus_status, insert_login_id, update_login_id, create_date, update_date) SELECT loan_cal_id, req_id, cus_id_loan, cus_name_loan, cus_data_loan, mobile_loan, pic_loan, loan_category, sub_category, tot_value, ad_amt, loan_amt, profit_type, due_method_calc, due_type, profit_method, calc_method, due_method_scheme, profit_method_scheme, day_scheme, scheme_name, int_rate, due_period, doc_charge, proc_fee, loan_amt_cal, principal_amt_cal, int_amt_cal, tot_amt_cal, due_amt_cal, doc_charge_cal, proc_fee_cal, net_cash_cal, due_start_from, maturity_month, collection_method, cus_status, insert_login_id, update_login_id, create_date, update_date FROM verification_loan_calculation WHERE req_id = ?"
    );
    $stmt->execute([$req_id]);

    // Insert into acknowledgement_loan_cal_category
    $stmt = $connect->prepare(
        "INSERT INTO acknowledgement_loan_cal_category(req_id, loan_cal_id, category) SELECT req_id, loan_cal_id, category FROM verif_loan_cal_category WHERE req_id = ?"
    );
    $stmt->execute([$req_id]);

    // ✅ Commit ONLY if everything succeeds
    $connect->commit();

    echo json_encode("Verification Approved");

} catch (Exception $e) {

    // ✅ Rollback on ANY error
    if ($connect->inTransaction()) {
        $connect->rollBack();
    }

    echo json_encode("Transaction Failed: " . $e->getMessage());
}

// Close the database connection
$connect = null;
