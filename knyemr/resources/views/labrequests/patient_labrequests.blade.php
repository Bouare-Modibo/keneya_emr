@extends('layouts.folder_itself')
@section('content')

        <style>
			.gencol2 {
				-webkit-box-flex: 0;
				-ms-flex: 0 0 50%;
				flex: 3 0 48%;
				max-width: 30%;
				margin-left: 3%;
				position: relative;
				width: 100%;
				margin-bottom: 5%;
			}

			#ov_col {
				/* border-radius: 10px; */
				border-radius: 0.75rem; 

				/* border: 14px solid #757517; */
				text-align: center;
				background-image: linear-gradient(
						to right top,
						rgb(226, 226, 226),
						rgb(230, 230, 230),
						rgb(236, 236, 236)
					) !important;
					
			}

			#spacee {
				margin-top: 40px;
				margin-bottom: 30px;
			}

            .badge {
                display: inline-block;
                padding: 0.25em 0.4em;
                font-size: 85%;
                font-weight: 700;
                line-height: 1,5;
                text-align: center;
                white-space: nowrap;
                vertical-align: baseline;
                border-radius: 0.25rem;
            }
		</style>

            <div class="row">
                    <div class="gencol2" id='ov_col'>
                        <h4 style="text-align: center; margin-top: 20px;">Information Personnelle</h4>
                        <div class="van_content">
                            <div id="spacee">
                                <h4>Nom: <b>{{$patient->fname}} {{$patient->lname}}</b></h4>
                                <h4>No Patient:<span style="font-weight: 300"> </h4>
                                <h4>Moyen De paiement: <span style="font-weight: 300"></span></h4>
                                <h4>Téléphone: <span style="font-weight: 300"></span></h4>
                                <h4>Gender: <span style="font-weight: 300"></span></h4>
                                <h4>Addresse: <span style="font-weight: 300"></span></h4>
                            </div>
                        </div>
                    </div>

                    <div class="gencol2" id='ov_col'>
                        <h4 style="text-align: center;margin-top: 20px;">Signes Vitaux</h4>
                        <div class="">
                            <div>
                                <div id="spacee">
                                    <h4>Pouls: <span style="font-weight: 300"></span></h4>
                                    <h4>Fréquence Respiratoire: <span style="font-weight: 300"> </span></h4>
                                    <h4>Température: <span style="font-weight: 300"></span></h4>
                                    <h4>Tension artérielle: <span style="font-weight: 300"></span></h4>
                                    <h4> Saturation en oxygène: <span style="font-weight: 300"></span></h4>
                                    <h4> Note: <span style="font-weight: 300"></span></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="gencol2"  id='ov_col'>
                        <h4 style="text-align: center; margin-top: 20px;">Signes Vitaux</h4>
                        <div class="">
                            <div>
                                <div id="spacee">
                                </div>
                            </div>
                        </div>
                    </div>
            </div>


            <div class="van_center">     
                <h1 class="mr-2">Les examens</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                <div class="card mb-4">

                        <div class="card-header bg-transparent">
                            <div class="row" style="align-items: center;">
                                <div class="col-md-6">

                                </div>
                                <div class="text-right col-md-6">
                                        <button type="button"  class="btn btn-danger" 
                                            data-toggle="modal"
                                            data-ppid="{{$patient_id}}" 
                                            id="newlabrequestbutton"
                                            data-target="#newlabrequestModal" >
                                                Nouveau Lab
                                        </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-6">
							<div class="table-responsive">                      
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Examen</th>
                                            <th>Demandé par</th>
                                            <th>Date</th>
                                            <th>Résultat</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($labs as $key => $lab)
                                            <tr>
                                                <td>{{ $labs->firstItem() + $key }}</td>
                                                <td><b>{{ $lab->name }}</b></td>
                                                <td>{{ $lab->doc_name }}</td>
                                                <td>{{ $lab->created_at }}</td>
                                                <td>
                                                    @if ($lab->upload_status == 0)
                                                        <span class="badge badge-danger">En cours</span>  
                                                    @else
                                                        @if ($lab->file_path)
                                                            <a href="{{ Storage::url($lab->file_path) }}" target="_blank" class="btn btn-primary">Voir</a>
                                                        @else
                                                            <span class="badge badge-warning">Fichier manquant</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($lab->status == 0)
                                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteLabModal" data-id="{{ $lab->lab_id }}">
                                                            Supprimer
                                                        </button>
                                                    @else
                                                        <!-- Optionally add other actions for completed uploads -->
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $labs->links() !!}                            
                            </div>
                        </div>
                </div>
            </div>

            <!-- Lab Request Form  -->
            <div class="modal fade" id="newlabrequestModal" tabindex="-1" role="dialog" aria-labelledby="newlabrequestModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="newlabrequestModalLabel"><b>Demandes de Laboratoire</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("labrequests.labrequest_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Lab Request Form End  -->

            <script>

                // request lab for a patient --form
                $(document).on('click', '#newlabrequestbutton', function(e) {
                    e.preventDefault();
                    let pid = $(this).data('ppid');

                    console.log("id value is bellow");
                    console.log(pid);
                    $.ajax({
                        url: '{{ route('getlabservices') }}',
                        method: 'get',
                        data: {
                            id: pid,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            $("#patientid").val(response["patient_id"]);
                            // $("#as_pay_type").val(response["p_pay_type"]);
                            document.getElementById('replace-pay_type').innerText = "Choisissez Lab pour " + response["p_pay_type"];

                            $("#requestlab_forp").empty();
                            $("#requestlab_forp").append('<option value="" disabled> - Veuillez sélectionner un service - </option>');
                            response["service_list"].forEach(function(service) {
                                if(response["p_pay_type"] == "Liquide"){
                                    $("#requestlab_forp").append('<option value="' + service["id"] + '">' + service["name"]  + " - " + service["price"] + " XOF " + '</option>');
                                }else if(response["p_pay_type"] == "Corporate" ){
                                    $("#requestlab_forp").append('<option value="' + service["id"] + '">' + service["name"] + " - " + service["corporate"] + " XOF " + '</option>');
                                }else{
                                    $("#requestlab_forp").append('<option value="' + service["id"] + '">' + service["name"] + " - " + service["insurance"] + " XOF " +'</option>');
                                }
                                
                            });
                        }
                    });
                })
                
            </script>
            
@endsection