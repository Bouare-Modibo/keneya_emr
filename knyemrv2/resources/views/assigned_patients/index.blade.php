@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }

                .vanbutton {
                    border-radius:1!important;
                }

                .badge {
                    display: inline-block;
                    padding: 0.25em 0.4em;
                    font-weight: 700;
                    line-height: 1;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: baseline;
                    border-radius: 0.25rem;
                    height: 40px;
                    border: red;
                    background-color: #a57b00d1;;
                    font-size:12px;
                    color:#003473;
                    width: -webkit-fill-available;
                    width: -moz-available;
                }
            </style>

            <h1 style="text-align:center;">Patients Attribué</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
                            <form method="POST" action="{{ route('assigned_patients') }}">@csrf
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
                                            <th scope="col">Nom</th>
                                            <th scope="col">Type Consultations</th>

                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                            <th scope="col">Attribué à</th>
                                            <th scope="col">Type paiement</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)
                                            <form method="POST" action="{{ route('open-patient-folder') }}">@csrf
                                                <tr>
                                                    <th scope="row">{{ ($key + 1) }}</th>
                                                    <th>{{ $patient['c2'] }}</th>
                                                    <!-- <td class="btn-warning"><a href = "#" id="{{ $patient['c1'] }}" class="showPatient" data-toggle="modal" data-target="#patientShow"><b style="color:#003473">{{ $patient['c3'] }}</b></a></td> -->
                                                    <td>
                                                        <button class="badge vanbutton" type="submit" > 
                                                            <input type="hidden" name="patient_id" value="{{ $patient['c1'] }}"> 
                                                            {{ $patient['c3'] }} 
                                                        </button>
                                                    </td>
                                                    <td>{{ $patient['c4'] }}</td>
                                                    <td>@if($patient['yes_no'] == "no")
                                                            <button type="button" class="btn btn-primary takevsButton" id="takevsButton"  data-pid="{{ $patient['c1'] }}" data-toggle="modal" data-target="#signe_v1Modal" >
                                                                Prendre S.V
                                                            </button>
                                                        @else
                                                          <!--  <span class="badge-success" style="color:#FFF!important;">Assigned</span><br> -->
                                                            <button type="button" class="btn btn-danger assigntodoc1Button"  id="assigntodoc1Button" data-pid="{{ $patient['c1'] }}"  data-recordid="{{ $patient['c8'] }}"data-pname="{{ $patient['c3'] }}" data-toggle="modal" data-target="#assigntodoc1Modal" >
                                                                Attribué a un docteur
                                                            </button>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-succes ">
                                                        Procedures
                                                        </button>
                                                    </td>
                                                    <td>{{ $patient['c6'] }}</td>
                                                    <td>{{ $patient['c7'] }}</td>
                                                    <td>{{ $patient['c5'] }}</td>
                                                </tr>
                                            </form>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $patientss->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>
            </div>

            <!-- Take Vitals -->
            <div class="modal fade" id="signe_v1Modal" tabindex="-1" role="dialog" aria-labelledby="signe_v1ModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="signe_v1ModalLabel"><b>Fournir les signes vitaux</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("assigned_patients.vital_signes_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Take Vitals End -->

            <!-- Assign to Doc -->
            <div class="modal fade" id="assigntodoc1Modal" tabindex="-1" role="dialog" aria-labelledby="assigntodoc1ModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="assigntodoc1ModalLabel"><b>Attribuer le patient à un docteur</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("assigned_patients.assign_to_doc_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Assign to Doc End -->

@endsection