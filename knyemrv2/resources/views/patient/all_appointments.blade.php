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
            </style>

            <h1 style="text-align:center;">Les rendez-vous</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
                            <div class="van-search input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Recherche</span>
                                </div>
                                <input type="text" name="seachpatient" id="seachpatient" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="écrivez ici..." >
                            </div>

							<div class="table-responsive">
                                <table class="table tableapptsrec table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom du patient</th>
                                            <th scope="col">Docteur</th>
                                            <th scope="col">Date/Heure RDV</th>
                                            <th scope="col">Note</th>
                                            @if(Auth::user()->role_id == '2' || Auth::user()->role_id == '5')
                                                <th scope="col"></th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($appts as $key => $patient)

                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td class="btn-warning"> <a href = "#" id="{{ $patient->pid }}" class="showPatient" data-toggle="modal" data-target="#patientShow" ><b style="color:#003473">{{ $patient->fname }}  {{ $patient->lname }} </b></a></td>
                                                <td>{{ $patient->doc_name }}</td>
                                                <td>{{ $patient->date }} <br> {{ $patient->app_time }} </td>
                                                <td>{{ $patient->description }}</td>
                                                @if(Auth::user()->role_id == '2' || Auth::user()->role_id == '5')
                                                    <td>
                                                        <button type="button" class="btn btn-success editapptButton" id="editapptButton" 
                                                                data-appt_id="{{ $patient->id }}" 
                                                                data-appt_desc="{{ $patient->description }}" 
                                                                data-appt_date="{{ $patient->date }}" 
                                                                data-appt_time="{{ $patient->app_time }}"
                                                                data-appt_name="{{ $patient->fname }}  {{ $patient->lname }}" 
                                                                data-toggle="modal" data-target="#editapptModal">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                        </button>

                                                        <button type="button" id="deleteButton" data-appt_id="{{ $patient->id }}"  class="btn btn-danger deleteapptButton">
                                                            <i class="nav-icon i-Close-Window "></i>
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $appts->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rendez-vous -->
            <div class="modal fade" id="editapptModal" tabindex="-1" role="dialog" aria-labelledby="editapptModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editapptModalLabel"><b>Modifier rendez-vous info.</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("patient.edit_appointment_rec_form")->render() !!} 
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Rendez-vous End -->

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


            <script>

                //Delete an appt
                $(document).on('click', '.deleteapptButton', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Etes-vous sûr',
                        text: "Vous ne pourrez pas revenir en arrière !",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let appt_id = $(this).data('appt_id');
                            
                            $.ajax({
                                url: '{{ route('delete_appointment') }}',
                                method: 'post',
                                data: {
                                    id: appt_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tableapptsrec').load(location.href+' .tableapptsrec');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Rendez-vous a été supprimé.',
                                        'success'
                                        )                                  
                                    }
                                }
                            });
                        }
                    })  
                });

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

            </script>


@endsection