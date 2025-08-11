<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');


/* <><><><><><><><><><><><><><><><><><><><><><><><><><>  Patients  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */

Route::get('/patients_index', 'App\Http\Controllers\PatientController@index')->name('patients_index');
Route::post('/add-patient', 'App\Http\Controllers\PatientController@addpatient')->name('add.patient');
Route::post('/delete-patient', 'App\Http\Controllers\PatientController@deletepatient')->name('delete.patient');
Route::get('/pagination/paginate-data', 'App\Http\Controllers\PatientController@pagination');
Route::get('/search-patient', 'App\Http\Controllers\PatientController@searchpatient')->name('search.patient');
Route::post('/patient_create', 'App\Http\Controllers\PatientController@patient_create')->name('patient_create');
Route::any('/patient_show', 'App\Http\Controllers\PatientController@patient_show')->name('patient_show');
Route::any('/patient_edit', 'App\Http\Controllers\PatientController@patient_edit')->name('patient_edit');
Route::any('/patient_update', 'App\Http\Controllers\PatientController@patient_update')->name('patient_update');
Route::any('/assign_patient_form', 'App\Http\Controllers\PatientController@assign_patient_form')->name('assign_patient_form');
Route::any('/assign_patient', 'App\Http\Controllers\PatientController@assign_patient')->name('assign_patient');

Route::any('/test', 'App\Http\Controllers\PatientController@test')->name('test');
Route::any('/testshow/{id}', 'App\Http\Controllers\PatientController@testshow')->name('testshow');
//Route::any('/run', 'App\Http\Controllers\PatientController@run')->name('run');
Route::any('/search_name', 'App\Http\Controllers\PatientController@index')->name('search_name');


/* <><><><><><><><><><><><><><><><><><><><><><><><><><>  Bills  <><><><><><><><><><><><><><><><><><><><><><><><><><> */
Route::get('/bills_index', 'App\Http\Controllers\BillController@index')->name('bills_index');
Route::get('/patient_bill_show', 'App\Http\Controllers\BillController@patient_bill_show')->name('patient_bill_show');
Route::any('/confirmation', 'App\Http\Controllers\BillController@confirm_paiement')->name('confirmation');
Route::any('/confirmation_pre', 'App\Http\Controllers\BillController@confirm_paiement2')->name('confirmation_pre');
Route::any('/previous_bills/{id}', 'App\Http\Controllers\BillController@previous_bills')->name('previous_bills');
Route::any('/print_single_receipt', 'App\Http\Controllers\BillController@print_single_receipt')->name('print_single_receipt');
Route::any('/print_full_receipt', 'App\Http\Controllers\BillController@print_full_receipt')->name('print_full_receipt');
Route::any('/print_full_receipt_today', 'App\Http\Controllers\BillController@print_full_receipt_today')->name('print_full_receipt_today');

Route::any('/bills_paid', 'App\Http\Controllers\BillController@bills_paid')->name('bills_paid');
Route::any('/bills_unpaid', 'App\Http\Controllers\BillController@bills_unpaid')->name('bills_unpaid');

Route::any('/revenu_lab', 'App\Http\Controllers\BillController@revenu_lab')->name('revenu_lab');
Route::any('/revenu_radio', 'App\Http\Controllers\BillController@revenu_radio')->name('revenu_radio');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><>  Service Categories  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::get('/sercive_categories', 'App\Http\Controllers\ServiceCategoryController@index')->name('sercive_categories');
Route::post('/add_catservice', 'App\Http\Controllers\ServiceCategoryController@addcatservice')->name('add.catservice');
Route::post('/update_catservice', 'App\Http\Controllers\ServiceCategoryController@updatecatservice')->name('update.catservice');
Route::post('/deleteservicecat', 'App\Http\Controllers\ServiceCategoryController@deleteservicecat')->name('deleteservicecat');
 
/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Nos Services  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::get('/nos_sercives', 'App\Http\Controllers\ServiceController@index')->name('nos_sercives');
Route::get('/add_aservice_form', 'App\Http\Controllers\ServiceController@addaserviceform')->name('add.aserviceform');
Route::post('/add_aservice', 'App\Http\Controllers\ServiceController@addaservice')->name('add.aservice');
Route::post('/update_aservice', 'App\Http\Controllers\ServiceController@updateaservice')->name('update.aservice');
Route::post('/delete-servicecat', 'App\Http\Controllers\ServiceController@deleteaservice')->name('delete.aservice');
Route::any('/service_edit', 'App\Http\Controllers\ServiceController@service_edit')->name('service_edit');
Route::any('/service_update', 'App\Http\Controllers\ServiceController@service_update')->name('service_update');
Route::get('/nos_sercives_price', 'App\Http\Controllers\ServiceController@index_price')->name('nos_sercives_price');
Route::get('/adding_service_price', 'App\Http\Controllers\ServiceController@adding_service_price')->name('adding_service_price');
Route::any('/add_aservice_price', 'App\Http\Controllers\ServiceController@add_aservice_price')->name('add_aservice_price');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Roles  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::get('/users_roles', 'App\Http\Controllers\RoleController@index')->name('users_roles');
Route::post('/role_create', 'App\Http\Controllers\RoleController@role_create')->name('role_create');
Route::any('/role_update', 'App\Http\Controllers\RoleController@role_update')->name('role_update');
Route::post('/deleteuserrole', 'App\Http\Controllers\RoleController@deleteuserrole')->name('deleteuserrole');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Users  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::get('/users', 'App\Http\Controllers\UserController@index')->name('users');
Route::POST('/create_user', 'App\Http\Controllers\UserController@create')->name('create_user');
Route::get('/getuserrole', 'App\Http\Controllers\UserController@getuserrole')->name('getuserrole');
Route::post('/delete-auser', 'App\Http\Controllers\UserController@deleteauser')->name('delete.auser');
Route::any('/user_edit', 'App\Http\Controllers\UserController@user_edit')->name('user_edit');
Route::any('/user_update', 'App\Http\Controllers\UserController@user_update')->name('user_update');
Route::any('/my_profile', 'App\Http\Controllers\UserController@my_profile')->name('my_profile');
Route::any('/userprofile_update', 'App\Http\Controllers\UserController@userprofile_update')->name('userprofile_update');
Route::any('/change_passcode', 'App\Http\Controllers\UserController@change_passcode')->name('change_passcode');
Route::any('/doctor_list', 'App\Http\Controllers\UserController@doctor_list')->name('doctor_list');


/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Assigned  Patients  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/assigned-patients', 'App\Http\Controllers\AssignedPatientController@index')->name('assigned_patients');
Route::any('/assigned-patients-doc', 'App\Http\Controllers\AssignedPatientController@index_doc')->name('assigned_patients_doc');
Route::any('/nurse-create-sv', 'App\Http\Controllers\AssignedPatientController@create_sv')->name('nurse-create-sv');
Route::any('/nurse-update-sv', 'App\Http\Controllers\AssignedPatientController@update_sv')->name('nurse-update-sv');
Route::any('/nurse-signes-vitaux', 'App\Http\Controllers\AssignedPatientController@get_sv')->name('nurse-signes-vitaux');
Route::any('/assign_patient_doc1', 'App\Http\Controllers\AssignedPatientController@assign_patient_doc1')->name('assign_patient_doc_first');
Route::any('/assign_patient_doc1_validate', 'App\Http\Controllers\AssignedPatientController@assign_patient_doc1_validate')->name('assign_patient_first_validate');
Route::any('/change-seen-status/{id}', 'App\Http\Controllers\AssignedPatientController@change_seen_status')->name('change-seen-status');
Route::any('/book-appointment', 'App\Http\Controllers\AssignedPatientController@booking_appt')->name('book-appointment');
Route::any('/my-appointments', 'App\Http\Controllers\AssignedPatientController@my_appt')->name('my-appointments');
Route::any('/edit-appointment', 'App\Http\Controllers\AssignedPatientController@update_appt')->name('edit-appointment');
Route::any('/delete_appointment', 'App\Http\Controllers\AssignedPatientController@delete_appt')->name('delete_appointment');
Route::any('/doctor_consultation/{id}', 'App\Http\Controllers\AssignedPatientController@doctor_consultation')->name('doctor_consultation');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Appointments Patients  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/all-appointments-rec', 'App\Http\Controllers\AppointmentController@all_appt_rec')->name('all-appointments-rec');
Route::any('/edit-appointment-rec', 'App\Http\Controllers\AppointmentController@update_appt_rec')->name('edit-appointment-rec');
Route::any('/add-appointment', 'App\Http\Controllers\AppointmentController@add_appt')->name('add-appointment');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Electronic Folder  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/open-patient-folder', 'App\Http\Controllers\eFolderController@open_efolder')->name('open-patient-folder');
Route::any('/{id}/patient-vitals', 'App\Http\Controllers\eFolderController@get_patient_vitals')->name('patient-vitals');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Admission  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/{id}/admission', 'App\Http\Controllers\AdmissionController@index')->name('admission');
Route::any('/admitapatient', 'App\Http\Controllers\AdmissionController@create')->name('admitapatient');
Route::any('/dischargeapatient', 'App\Http\Controllers\AdmissionController@create_undo')->name('dischargeapatient');
Route::any('/dischargedpatients', 'App\Http\Controllers\AdmissionController@all_discharged')->name('dischargedpatients');
Route::any('/admissions', 'App\Http\Controllers\AdmissionController@all_admitted')->name('admissions');
Route::any('/get_dis_note', 'App\Http\Controllers\AdmissionController@get_dis_note')->name('get_dis_note');
Route::any('/get_ad_note', 'App\Http\Controllers\AdmissionController@get_ad_note')->name('get_ad_note');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Clinic Documents  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/{id}/clinic-documents', 'App\Http\Controllers\ClinicDocumentController@index')->name('clinic-documents');
Route::any('/new-clinic-document', 'App\Http\Controllers\ClinicDocumentController@create')->name('new-clinic-document');
Route::any('/edit-clinic-document', 'App\Http\Controllers\ClinicDocumentController@update')->name('edit-clinic-document');
Route::any('/get_cd', 'App\Http\Controllers\ClinicDocumentController@get_cd')->name('get_cd');
Route::any('/{id}/get-all-documents', 'App\Http\Controllers\ClinicDocumentController@get_all_cd')->name('get-all-documents');
Route::any('/{id}/printing-patient-document', 'App\Http\Controllers\ClinicDocumentController@printing_patient_document')->name('printing-patient-document');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><>  Dosage form Categories  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::get('/dosage-form', 'App\Http\Controllers\DosageFormController@index')->name('dosage-form');
Route::any('/add_dosageform', 'App\Http\Controllers\DosageFormController@adddosage')->name('add_dosageform');
Route::post('/update_dosageform', 'App\Http\Controllers\DosageFormController@updatedosageform')->name('update_dosageform');
Route::post('/deletedosageform', 'App\Http\Controllers\DosageFormController@deletedosageform')->name('deletedosageform');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><>  Pharmacy Item  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/all-items', 'App\Http\Controllers\PharmacyInventoryController@index')->name('all-items');
Route::any('/get_pharma_icat', 'App\Http\Controllers\PharmacyInventoryController@get_pharma_icat')->name('get_pharma_icat');
Route::any('/get_pharma_icatedit', 'App\Http\Controllers\PharmacyInventoryController@get_pharma_icatedit')->name('get_pharma_icatedit');
Route::any('/add-item-pharmacy', 'App\Http\Controllers\PharmacyInventoryController@create')->name('add-item-pharmacy');
Route::any('/edit-item-pharmacy', 'App\Http\Controllers\PharmacyInventoryController@edit')->name('edit-item-pharmacy');
Route::post('/delete-pharma-item-form', 'App\Http\Controllers\PharmacyInventoryController@deleteitem')->name('delete-pharma-item-form');
Route::any('/out-of-stock-items', 'App\Http\Controllers\PharmacyInventoryController@outofstock')->name('out-of-stock-items');
Route::any('/expiring-drugs', 'App\Http\Controllers\PharmacyInventoryController@expiring_drugs')->name('expiring-drugs');
Route::any('/expired-drugs', 'App\Http\Controllers\PharmacyInventoryController@expired_drugs')->name('expired-drugs');
Route::any('/low-stock', 'App\Http\Controllers\PharmacyInventoryController@low_stock')->name('low-stock');
Route::any('/restock-item-pharmacy', 'App\Http\Controllers\PharmacyInventoryController@restock')->name('restock-item-pharmacy');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Medications  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/{id}/patient-medications', 'App\Http\Controllers\DrugsRequestController@index')->name('patient-medications');
Route::any('/{id}/patient-medications-today', 'App\Http\Controllers\DrugsRequestController@index_today')->name('patient-medications-today');
Route::any('/validatedrugs', 'App\Http\Controllers\OrdonnanceDrugController@validatedrugs')->name('validatedrugs');
Route::post('/deleteadrug', 'App\Http\Controllers\DrugsRequestController@deleteadrug')->name('deleteadrug');
Route::any('/{id}/creating-ordonance', 'App\Http\Controllers\DrugsRequestController@creating_ordonance')->name('creating-ordonance');


Route::any('/printing_drugs', 'App\Http\Controllers\DrugsRequestController@printing_drugs')->name('printing_drugs');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> OutSide Prescription  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/{id}/patient-prescriptions', 'App\Http\Controllers\OutSidePresController@patient_prescriptions')->name('patient-prescriptions');
Route::any('/addoutsidepres', 'App\Http\Controllers\OutSidePresController@addoutsidepres')->name('addoutsidepres');
Route::any('/outsidepres_edit', 'App\Http\Controllers\OutSidePresController@outsidepres_edit')->name('outsidepres_edit');
Route::any('/outsidepres_update', 'App\Http\Controllers\OutSidePresController@outsidepres_update')->name('outsidepres_update');
Route::any('/outsidepres_show', 'App\Http\Controllers\OutSidePresController@outsidepres_show')->name('outsidepres_show');
Route::any('/printing_outsidepres', 'App\Http\Controllers\OutSidePresController@printing_outsidepres')->name('printing_outsidepres');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Laboratoire  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/{id}/patient-examens', 'App\Http\Controllers\LabRequestController@patient_labrequests')->name('patient-examens');
Route::any('/getlabservices', 'App\Http\Controllers\LabRequestController@getlabservices')->name('getlabservices');
Route::any('/insertlabs', 'App\Http\Controllers\LabRequestController@insertlabs')->name('insertlabs');
Route::get('/lab-requests', 'App\Http\Controllers\LabRequestController@index')->name('lab-requests');
Route::get('/patient_labs_show', 'App\Http\Controllers\LabRequestController@patient_labs_show')->name('patient_labs_show');
Route::get('/patient-labs-upload/{id}', 'App\Http\Controllers\LabRequestController@patient_labs_show_forapatient')->name('patient-labs-upload');
Route::get('/all-lab-requests', 'App\Http\Controllers\LabRequestController@all_lab_requests')->name('all-lab-requests');

// Files upload 
Route::post('/files', 'App\Http\Controllers\LabResultController@store')->name('files.store.labresult');
Route::get('/view-file/{file}', 'LabResultController@viewFile')->name('view-file');

/* <><><><><><><><><><><><><><><><><><><><><><><><><><> Paiement  <><><><><><><><><><><><><><><><><><><><><><><><><><>  */
Route::any('/payment-types', 'App\Http\Controllers\PaymentTypeController@index')->name('payment-types');

/* Revenus */
Route::any('/our_incomes', 'App\Http\Controllers\IncomeController@our_incomes')->name('our_incomes');
Route::any('/pharmacy_incomes', 'App\Http\Controllers\IncomeController@pharmacy_incomes')->name('pharmacy_incomes');
Route::any('/patients_list_income', 'App\Http\Controllers\IncomeController@patients_list_income')->name('patients_list_income');
Route::any('/patient_generated_income/{id}', 'App\Http\Controllers\IncomeController@patient_generated_income')->name('patient_generated_income');

/* Revenus Pdf */
Route::any('/our_incomes_pdf', 'App\Http\Controllers\IncomePdfController@our_incomes_pdf')->name('our_incomes_pdf');

/* Expenses */
Route::any('/nos-depenses', 'App\Http\Controllers\ExpenseController@index')->name('nos-depenses');
Route::any('/add-depense', 'App\Http\Controllers\ExpenseController@add_expense')->name('add-depense');
Route::any('/edit-depense', 'App\Http\Controllers\ExpenseController@edit_expense')->name('edit-depense');
Route::any('/delete-depense', 'App\Http\Controllers\ExpenseController@delete_expense')->name('delete-depense');
Route::any('/rapport-depenses', 'App\Http\Controllers\ExpenseController@expense_report')->name('rapport-depenses');
Route::any('/rapport-depenses-pdf', 'App\Http\Controllers\ExpenseController@expense_report_pdf')->name('rapport-depenses-pdf');

});