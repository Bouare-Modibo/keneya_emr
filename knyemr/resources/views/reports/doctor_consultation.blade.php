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

            <h1 style="text-align:center;">Patients Attribué à <b>{{ $doc_self->name }}</b> </h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
                            <!-- <div class="van-search input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Recherche</span>
                                </div>
                                <input type="text" name="seachpatient" id="seachpatient" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="écrivez ici..." >
                            </div> -->

							<div class="table-responsive">
                                <table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom du patient</th>
                                            <th scope="col">Type Consultations</th>
                                            <th scope="col">Statut Consultation</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                
                                                <td class=""> <b>{{ $patient->fname }}  {{ $patient->lname }}</b></td>
                                                <td>{{ $patient->service_name }}</td>
                                                <td>{{ $patient->seen_status == '1' ? 'Déja Consulté' : 'En attente' }}</td>
                                                <td>{{ $patient->datee }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $patients->links() !!}
                            </div>
                            <br>
                            <a href="{{ url()->previous() }}" class="btn btn-danger">Retour</a>
                        </div>
                    </div>
                </div>
            </div>


@endsection