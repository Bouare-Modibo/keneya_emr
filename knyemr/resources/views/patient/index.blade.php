@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }

                .van_f {
                    border: initial;
                    outline: initial !important;
                    background: #f8f9fa;
                    border: 1px solid #ced4da;
                    color: #0b192b;
                } 
                .van_f {
                    display: block;
                    width: 48%;
                    height: calc(1.9695rem + 2px);
                    padding: .375rem .75rem;
                    font-size: .813rem;
                    line-height: 1.5;
                    color: #17365c;
                    background-color: #fff;
                    background-clip: padding-box;
                    border-radius: .25rem;
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                }

                .van_fd{
                    display: flex!important;
                }

                .van_f1{
                    margin-right:4px;
                }

                .badge {
                    display: inline-block;
                    /* padding: 1.1em 0.4em; */
                    padding:inherit;
                    font-weight: 700;
                    line-height: 1;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: baseline;
                    border-radius: 0.25rem;
                    height: 36px;
                    border: red;
                    background-color: #a57b00d1;;
                    font-size:12px;
                    color:#003473;
                    width: -webkit-fill-available;
                    width: -moz-available;
                }
            </style>

            <h1 style="text-align:center;">Nos Patients</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                                    <div class="card-header bg-transparent">
                                        <div class="row" style="align-items: center;">
                                            <div class="col-md-6">
                                                <div class="ul-card-widget__head-label">
                                                    <h5 class="text-18 font-weight-700 card-title">
                                                        
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="text-right col-md-6">
                                                <button type="button"  class="btn btn-outline-primary" data-toggle="modal" data-target="#exampleModal" >
                                                    Ajouter Patient
                                                </button></div>
                                        </div>
                                    </div>

                        <div class="card-body p-6">
                            <form method="POST" action="{{ route('search_name') }}">@csrf
                                <div class="van-search input-group mb-3">
                                    
                                        <input type="text" name="search_value" class="form-control" placeholder="écrivez ici...">
                                        <div class="input-group-append">
                                            <button class="btn input-group-text" type="submit">Chercher</button>
                                        </div>
                                
                                </div>
                            </form>
							<div class="table-responsive">
                                <table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom du patient</th>
                                            <th scope="col">Numero</th>

                                            <th scope="col">Heure d'arrivée</th>
                                            <th scope="col"></th>
                                            <th scope="col" colspan="2">Actions</th>
                                            <th scope="col">Rendez-vous</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)

                                            <input type="hidden" id="p_id" name="p_id" value="{{ $patient->id }}" >
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td class=""><a href = "#" id="{{ $patient->id }}" class="showPatient badge" data-toggle="modal" data-target="#patientShow"><b style="color:#003473">{{ $patient->fname }}  {{ $patient->lname }} </b></a></td>
                                                <td>{{ $patient->number }}</td>
                                                <td>{{ $patient->created_at }}</td>
                                                <td>
                                                    @if($patient->assign_status == "1")
                                                        <button type="button" id="assignButton" iddd="{{ $patient->id }}" class="btn btn-success " data-toggle="modal" data-target="#patientAssign">
                                                            Re-Attribuer
                                                        </button>
                                                    @else
                                                        <button type="button" id="assignButton" iddd="{{ $patient->id }}" class="btn btn-info " data-toggle="modal" data-target="#patientAssign">
                                                            Attribuer
                                                        </button>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-success" id="editButton" idd="{{ $patient->id }}" data-toggle="modal" data-target="#patientEdit">
                                                        <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" id="deleteButton" data-id="{{ $patient->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-light newapptButton" id="newapptButton" data-patientid="{{ $patient->id }}" data-pname="{{ $patient->fname }}  {{ $patient->lname }}" data-toggle="modal" data-target="#booknewapptModal" >
                                                      Rendez-Vous
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $patients->appends(['search_value' => $search_value])->links() }}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


            <!-- Patient Form -->
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><b>Créer un nouveau patient</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.patient_form_ajax")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Patient Form End -->
    
            <!-- View Patient -->
            <div class="modal fade" id="patientShow" tabindex="-1" role="dialog" aria-labelledby="patientShowLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientShowLabel"><b>Les Details</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.patient_show")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- View End -->

            <!-- edit Form Patient  -->
            <div class="modal fade" id="patientEdit" tabindex="-1" role="dialog" aria-labelledby="patientEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientEditLabel"><b>Modifier les informations sur le patient</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.patient_edit")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit Form PatientEnd -->

            <!-- Appointment  -->
            <div class="modal fade" id="booknewapptModal" tabindex="-1" role="dialog" aria-labelledby="booknewapptModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="booknewapptModalLabel"><b>Fournir rendez-vous info.</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.add_appointment_rec_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Appointment End -->


            <!-- Update Form Patient  
            <div class="modal fade" id="patientUpdate" tabindex="-1" role="dialog" aria-labelledby="patientUpdateLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientUpdateLabel"><b>Modifier les informations sur le patient</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
             Update Form PatientEnd -->

            <!-- Assign Patient  -->
            <div class="modal fade" id="patientAssign" tabindex="-1" role="dialog" aria-labelledby="patientAssignLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientAssignLabel"><b>Attribuer un patient</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.patient_assign_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign Patient End -->


            <script>
                // show a patient
                $(document).on('click', '.showPatient', function(e) {
                    e.preventDefault();
                    let id = $(this).attr('id');

                    console.log("id value is bellow");
                    console.log(id);

                    $.ajax({
                        url: '{{ route('patient_show') }}',
                        method: 'get',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            //console.log(response);
                            document.getElementById('replace-a').innerText = response.fname;
                            document.getElementById('replace-b').innerText = response.lname;
                            document.getElementById('replace-c').innerText = response.gender;
                            document.getElementById('replace-d').innerText = response.number;
                            document.getElementById('replace-e').innerText = response.payment_method;
                            document.getElementById('replace-g').innerText = response.address;
                            document.getElementById('replace-h').innerText = response.urgent_name;
                            document.getElementById('replace-i').innerText = response.urgent_number;
                            document.getElementById('replace-f').innerText = response.email;
                            document.getElementById('replace-j').innerText = response.patient_no;
                        }
                    });
                });


                // edit a patient --form
                $(document).on('click', '#editButton', function(e) {
                    e.preventDefault();
                    let id = $(this).attr('idd');

                    console.log("id value is bellow");
                    console.log(id);

                    $.ajax({
                        url: '{{ route('patient_edit') }}',
                        method: 'get',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $("#fname").val(response.fname); 
                            $("#lname").val(response.lname); 
                            $("#gender").val(response.gender); 
                            $("#number").val(response.number); 
                            $("#pay_type").val(response.payment_method); 
                            $("#address").val(response.address); 
                            $("#email").val(response.email);    
                            $("#urgent_name").val(response.urgent_name);
                            $("#urgent_number").val(response.urgent_number);
                            $("#patient_id").val(response.id);
                        }
                    });
                })

                // assign a patient --form
                $(document).on('click', '#assignButton', function(e) {
                    e.preventDefault();
                    let id = $(this).attr('iddd');

                    console.log("id value is bellow");
                    console.log(id);
                    $.ajax({
                        url: '{{ route('assign_patient_form') }}',
                        method: 'get',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            $("#as_patient_id").val(response["patient_id"]);
                            $("#as_pay_type").val(response["p_pay_type"]);
                            document.getElementById('replace-pay_type').innerText = "Choisissez Consultation pour " + response["p_pay_type"];

                            $("#assign_patient_consultation").empty();
                            $("#assign_patient_consultation").append('<option value=""> - Veuillez sélectionner un service - </option>');
                            response["service_list"].forEach(function(service) {
                                if(response["p_pay_type"] == "Liquide"){
                                    $("#assign_patient_consultation").append('<option value="' + service["id"] + '">' + service["name"]  + " - " + service["price"] + " XOF " + '</option>');
                                }else if(response["p_pay_type"] == "Corporate" ){
                                    $("#assign_patient_consultation").append('<option value="' + service["id"] + '">' + service["name"] + " - " + service["corporate"] + " XOF " + '</option>');
                                }else{
                                    $("#assign_patient_consultation").append('<option value="' + service["id"] + '">' + service["name"] + " - " + service["insurance"] + " XOF " +'</option>');
                                }
                                
                            });
                        }
                    });
                })

            </script>


            <script>
                //Delete a patient
                $(document).on('click', '#deleteButton', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Etes-vous sûr',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let patient_idd = $(this).data('id');
                            //console.log("See that: " + patient_idd)
                
                            $.ajax({
                                url: '{{ route('delete.patient') }}',
                                method: 'post',
                                data: {
                                    patient_id: patient_idd,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tablepatients').load(location.href+' .tablepatients');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Le dossier a été supprimé.',
                                        'success'
                                        )                                  
                                    }
                                }
                            });
                        }
                    })  
                });

                /*/Paginate
                $(document).on('click', '.pagination a', function(e) {
                    e.preventDefault();
                    let page = $(this).attr('href').split('page=')[0]
                    patient(page);
                }); 

                function patient(page){
                    
                    $.ajax({                     
                        url: "/pagination/paginate-data?page="+page,

                        success:function(response) {
                            console.log(response);
                            if(response.status =="success"){   
                                $('.tablepatients').html(response);                              
                            }
                        }
                    });
                }
                
                //Search patient*
                $(document).on('keyup', function(e) {
                    e.preventDefault();
                    let search_string = $('#seachpatient').val();
                    console.log(search_string);

                    $.ajax({
                        url: '{{ route('search.patient') }}',
                        method: 'GET',
                        data: {
                            search_string: search_string,
                            _token: '{{ csrf_token() }}'
                        },
                        success:function(response) {
                            //console.log(response);
                            if(response.status =="success"){
                              $('.tablepatients').html(response);   
                            }
                        }
                    });

                }); */

            </script>

            <script>
                //$(document).ready(function () {
                //    $('#patients_list').DataTable();
               // });

                //$(document).ready(function(){
                    //alert();
                //});
            </script>

@endsection