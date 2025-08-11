@extends('layouts.template')
@section('content')

            <style>

                .btn.disabled, .btn:disabled {
                    opacity: 1.65;
                }

                .badgevan {
                    display: inline-block;
                    /* padding: 1.1em 0.4em; */
                    padding:inherit !important;
                    font-weight: 700;
                    line-height: 1;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: baseline;
                    border-radius: 0.25rem;
                    height: 36px;
                    border: red;
                    background-color: #a57b00d1;
                    font-size:12px;
                    color:#003473;
                    width: -webkit-fill-available;
                    width: -moz-available;
                }

            </style>

            <h1 style="text-align:center;">Les demandes de laboratoire</h1>
            <div class="separator-breadcrumb border-top"></div><br>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-body p-6">
                            
							<div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom & Prénom</th>
                                            <th scope="col">Type de paiement</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($labs as $key => $patient)

                                            <input type="hidden" id="p_id" name="p_id" value="{{ $patient->id }}" >
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td><a href = "#" id="{{ $patient->id }}" class="openLabs badgevan" data-toggle="modal" data-target="#openlabrequests">{{ $patient->fname }}  {{ $patient->lname }} </a></td>
                                                <td>{{ $patient->payment_method }}</td>
                                                <td>{{ $patient->created_at }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
							
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- Show labs requested -->
            <div class="modal fade" id="openlabrequests" tabindex="-1" role="dialog" aria-labelledby="openlabrequestsLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content  modal-lg">
                        <div class="modal-header">
                            <h5 class="modal-title" id="openlabrequestsLabel"><b>Les demandes pour aujourd'hui</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("labrequests.labs_show")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Show labs requested End -->

@endsection