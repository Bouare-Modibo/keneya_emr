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
                                            <th scope="col">Patient</th>
                                            <th scope="col">Service</th>
                                            <th scope="col">Type de paiement</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Charger Resultat</th>
                                            <th scope="col">Resultat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($labs as $key => $lab)
                                            <tr>
                                                <th scope="row">{{ $labs->firstItem() + $key }}</th>
                                                <td><b>{{ $lab->patient_no }}</b></td>
                                                <td><b>{{ $lab->fname }} {{ $lab->lname }}</b></td>
                                                <td>{{ $lab->name }}</td>
                                                <td>{{ $lab->payment_method }}</td>
                                                <td>{{ $lab->created_at }}</td> <!-- Format date for better readability -->
                                                <td>
                                                    @if ($lab->upload_status == 0)
                                                        <button type="button" id="uploadlabresult001" tabindex="-1" role="dialog" idlab="{{ $lab->lab_id }}" class="btn btn-info" data-toggle="modal" data-target="#uploadlabresult001target">
                                                            Charger Resultat
                                                        </button>
                                                    @else
                                                        <span class="badge badge-info">Déjà chargé</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($lab->upload_status == 0)
                                                        <span class="badge badge-danger">En cours</span>  
                                                    @else
                                                        @if ($lab->file_path)
                                                            <a href="{{ Storage::url($lab->file_path) }}" target="_blank" class="btn btn-primary">Voir</a>
                                                        @else
                                                            <span class="badge badge-warning">Pas de fichier</span>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $labs->links() }}
                            </div>						
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- Upload Lab result  -->
            <div class="modal fade" id="uploadlabresult001target" tabindex="-1" role="dialog" aria-labelledby="uploadlabresult001targetLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadlabresult001targetLabel"><b>Validation du resultat</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("labrequests.confirm_lab_result001_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Upload Lab result -->

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // When the modal is shown
                    $('#uploadlabresult001target').on('shown.bs.modal', function (event) {
                        document.querySelector('#as_myfile').value = "";

                    });
                });

                $(document).on('click', '#uploadlabresult001', function(e) {
                    e.preventDefault();
                    let lab_id = $(this).attr('idlab');
                    console.log("lab request id value is: " + lab_id);
                    $("#as_lab_request_id").val(lab_id);
                })
            </script>

@endsection