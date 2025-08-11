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
                                <h4>Nom: <span style="font-weight: 300">{{$patient->fname}} {{$patient->lname}}</span></h4>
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
                <h1 class="mr-2">Documentation Cliniques</h1>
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
                                            id="newadmissionButton"
                                            data-target="#newcdocumentModal" >
                                                Créer Documentation
                                        </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-6">

							<div class="table-responsive">
                                <table class="table tableadmissions table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Créer Par</th>
                                            <th scope="col">Date</th>
                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documents as $key => $document)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $document->doc_name }}</th>
                                                <th>{{ $document->created_at }}</th>
                                                <td>  
                                                    <button type="button"  class="btn btn-danger" 
                                                        data-toggle="modal"
                                                        data-rid="{{$document->record_id}}" 
                                                        data-pname="{{$patient->fname}} {{$patient->lname}}" 
                                                        id="viewcdButton"
                                                        data-target="#cdocumentModal" >
                                                            Voir Document
                                                    </button>
                                                </td>
                                                <td>  
                                                    <a href="{{ route('printing-patient-document', ['id' => $document->record_id]) }}" class="btn btn-info" target="_blank">Imprimer</a>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-success" 
                                                        id="editcdocumentButton"  
                                                        data-toggle="modal" 
                                                        data-rid="{{$document->record_id}}" 
                                                        data-pname="{{$patient->fname}} {{$patient->lname}}"
                                                        data-target="#editcdocumentModal">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $documents->links() !!}
                            </div>
							
                        </div>
                </div>
            </div>

            <!-- New clinic document  -->
            <div class="modal fade" id="newcdocumentModal" tabindex="-1" role="dialog"   aria-labelledby="newcdocumentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="newcdocumentModalLabel"><b>Créer Documentation Clinique</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                             {!! view("clinic_document.new_clinic_document_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- New clinic document End  -->

            <!-- View clinic document  -->
            <div class="modal fade" id="cdocumentModal" tabindex="-1" role="dialog"   aria-labelledby="cdocumentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="cdocumentModalLabel"><b>Documentation clinique</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("clinic_document.show_clinic_document")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- View clinic document End  -->

            <!-- Edit clinic document  -->
            <div class="modal fade" id="editcdocumentModal" tabindex="-1" role="dialog"   aria-labelledby="editcdocumentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editcdocumentModalLabel"><b> Modifier Documentation clinique</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">  
                            {!! view("clinic_document.edit_clinic_document")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Edit clinic document End  -->      

@endsection