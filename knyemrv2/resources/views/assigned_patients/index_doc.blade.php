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
                        
                            <form method="POST" action="{{ route('assigned_patients_doc') }}">@csrf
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
                                            <th scope="col">Type Consultations</th>
                                            <th scope="col">Âge</th>
                                            <th scope="col">Attribué Par</th>
                                            <th scope="col">Statut Consultation</th>
                                            <th scope="col">Date</th>
                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)
                                            <form method="POST" action="{{ route('open-patient-folder') }}">@csrf
                                                <tr>
                                                    <th scope="row">{{ ($key + 1) }}</th>
                                                    <th>{{ $patient->patient_no }}</th>
                                                    
                                                    <td class=""><button class="badge vanbutton" type="submit" > <input type="hidden" name="patient_id" value="{{ $patient->id }}">  {{ $patient->fname }}  {{ $patient->lname }} </button></td>
                                                    <td>{{ $patient->service_name }}</td>
                                                    <td>{{ $patient->age }}</td>
                                                    <td>{{ $patient->son_nurse }}</td>
                                                    <td>{{ $patient->seen_status == '1' ? 'Déja Consulté' : 'En attente' }}</td>
                                                    <td>{{ $patient->datee }}</td>

                                                    <td>
                                                        <button type="button" class="btn btn-secondary takeapptButton" id="takeapptButton" data-patientid="{{ $patient->id }}" data-docid="{{ $patient->doc_id }}" data-toggle="modal" data-target="#bookapptModal" >
                                                        Rendez-Vous
                                                        </button>
                                                    </td>
                                                    <td>@if($patient->seen_status == "1")
                                                            <a href="{{route('change-seen-status', $patient->drecord_id)}}" class="btn btn-success" href="">Non Consulter</a>
                                                        @else
                                                            <a href="{{route('change-seen-status', $patient->drecord_id)}}" class="btn btn-danger" href="">Consulter</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </form>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $patients->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rendez-vous -->
            <div class="modal fade" id="bookapptModal" tabindex="-1" role="dialog" aria-labelledby="bookapptModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="bookapptModalLabel"><b>Rendez-vous</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("assigned_patients.book_appointment_form")->render() !!} 
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Rendez-vous End -->


@endsection