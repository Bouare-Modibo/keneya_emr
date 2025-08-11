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
                <h1 class="mr-2" style="color:#1e77ebfa;">Ordonnance prescrit aujourd'hui</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                <div class="card mb-4">

                        <div class="card-header bg-transparent">
                            <div class="row" style="align-items: center;">
                                <div class="col-md-6">

                                </div>
                                <div class="text-right col-md-6">
                                        <button type="button"  class="btn btn-success" 
                                            data-toggle="modal"
                                            data-pid="{{$patient_id}}" 
                                            id="newdrugorderButton"
                                            data-target="#newdrugorderModal" >
                                                Nouvelle Ordonnance
                                        </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-6">

							<div class="table-responsive tabledrugsorder">
                                <table class="table tableadmissions table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Commande</th>
                                            <th scope="col">Quantité</th>
                                            <th scope="col">Dosage</th>
                                            <th scope="col">Prescrit par</th>
                                            <th scope="col">Date</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documents as $key => $document)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $document->drug_name }}</th>
                                                <th>{{ $document->drug_quantity }}</th>
                                                <th>{{ $document->dosage }}</th>
                                                <th>{{ $document->doc_name }}</th>
                                                <th>{{ \Carbon\Carbon::parse($document->created_at)->format('d-m-Y H:i:s') }}</th>
                                                <td>  
                                                    <button type="button"  class="btn btn-danger" 
                                                        data-toggle="modal"
                                                        data-did="{{$document->drug_id}}"
                                                        id="deletedrugorderButton"
                                                        data-target="#" >
                                                            Supprimer
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <a href="/printing_drugs?date={{ $today }}&patient_id={{ $patient_id }}" class="btn btn-primary" target="_blank">Imprimer</a>

                                {!! $documents->links() !!}
                            </div>
							
                        </div>
                </div>
            </div>

            <!-- New drugs order  -->
            <div class="modal fade" id="newdrugorderModal" tabindex="-1" role="dialog"   aria-labelledby="newdrugorderModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="newdrugorderModalLabel"><b>COMMANDER DES MÉDICAMENTS</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                             {!! view("drugs_requests.new_drugs_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- New drugs order End  -->
            <script>

                //Delete a drug requested
                $(document).on('click', '#deletedrugorderButton', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Etes-vous sûr',
                        text: "Vous ne pourrez pas annuler cela!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let did = $(this).data('did');
                            console.log("id: " + did);

                            $.ajax({
                                url: '{{ route('deleteadrug') }}',
                                method: 'post',
                                data: {
                                    did: did,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tabledrugsorder').load(location.href+' .tabledrugsorder');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Ordonnance a été supprimé.',
                                        'success'
                                        )                                  
                                    }
                                }
                            });
                        }
                    })  
                });

            </script>

           
            

@endsection