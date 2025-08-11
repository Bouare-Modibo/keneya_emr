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
                <h1 class="mr-2">Ordonnances Extérieure</h1>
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
                                            id="newoutsidepresButton"
                                            data-target="#newoutsidepresModal" >
                                                Nouvelle Ordonnance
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
                                                    <th>Prescrit par</th>
                                                    <th>Date</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($documents as $key => $d)
                                                    <tr>
                                                        <td>{{ $key+1 }}</td>
                                                        <td><b>{{ $d->doc_name }}</b></td>
                                                        <td>{{ $d->created_at }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-primary" id="showoutsidepres" presid="{{ $d->pres_id }}" data-toggle="modal" data-target="#showoutsideModal">
                                                                Voir
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-success" id="editoutsidepresButton" presid="{{ $d->pres_id }}" data-toggle="modal" data-target="#editoutsidepres">
                                                                <i class="nav-icon i-Pen-2 "></i>
                                                            </button>
                                                        </td>
                                                        <td>  
                                                            <a href="/printing_outsidepres?&presid={{ $d->pres_id }}" class="btn btn-dark" target="_blank">Imprimer</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                              
                            </div>
							
                        </div>
                </div>
            </div>

            <!-- New out side pres. order  -->
            <div class="modal fade" id="newoutsidepresModal" tabindex="-1" role="dialog"   aria-labelledby="newoutsidepresModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="newoutsidepresModalLabel"><b>Ecrire Ordonnance</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                             {!! view("outsidepres.new_pres_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- New out side pres. order End  -->

            <!-- edit out side pres. order  -->
            <div class="modal fade" id="editoutsidepres" tabindex="-1" role="dialog" aria-labelledby="editoutsidepresLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editoutsidepresLabel"><b>Modification</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("outsidepres.edit_pres_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit out side pres. order End -->

            <!-- show out side pres. order  -->
            <div class="modal fade" id="showoutsideModal" tabindex="-1" role="dialog" aria-labelledby="showoutsideModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="showoutsideModalLabel"><b>L'Ordonnace</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("outsidepres.show_pres_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- sow out side pres. order End -->

            <script>

                // edit a out side pres --form
                $(document).on('click', '#editoutsidepresButton', function(e) {
                    e.preventDefault();
                    let pid = $(this).attr('presid');

                    console.log("id value is bellow");
                    console.log(pid);

                    $.ajax({
                        url: '{{ route('outsidepres_edit') }}',
                        method: 'get',
                        data: {
                            id: pid,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $("#idcontent").val(response.content); 
                            $("#idpres").val(response.id);
                        }
                    });
                })

            </script>

            
@endsection