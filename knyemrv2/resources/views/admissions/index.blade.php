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
                <h1 class="mr-2">Historiques d'admission</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                <div class="card mb-4">

                        <div class="card-header bg-transparent">
                            <div class="row" style="align-items: center;">
                                <div class="col-md-6">

                                </div>
                                <div class="text-right col-md-6">
                                    @if ($admissions->isEmpty())
                                        <button type="button"  class="btn btn-danger" 
                                            data-toggle="modal"
                                            data-pid="{{$patient_id}}" 
                                            id="newadmissionButton"
                                            data-target="#admitpatientModal" >
                                                Hospitaliser le patient
                                        </button>
                                    @else
                                        @php
                                            $mostRecentStatus = $admissions->first()->status;
                                        @endphp

                                        @if ($mostRecentStatus == 'admitted')
                                            <p style="color:blue;">Status: Déja Hospitalisé</p>
                                        @else
                                            <button type="button"  class="btn btn-danger" 
                                                data-toggle="modal"
                                                data-pid="{{$patient_id}}" 
                                                id="newadmissionButton"
                                                data-target="#admitpatientModal" >
                                                    Hospitaliser le patient
                                            </button>
                                        @endif
                                    @endif

                                </div>
                            </div>
                        </div>

                        <div class="card-body p-6">

							<div class="table-responsive">
                                <table class="table tableadmissions table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Note Hospitalisation</th>
                                            <th scope="col">Jours approximatif</th>
                                            <th scope="col">Hospitaliser Par</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Date de sortie</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($admissions as $key => $admission)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $admission->admission_note }}</th>
                                                <th>{{ $admission->admission_days }}</th>
                                                <th>{{ $admission->ad_by }}</th>
                                                <td>{{ $admission->created_at }}</td>
                                                <td>{{ $admission->discharge_date }}</td>
                                                <td>
                                                    @if ($admission->status == 'admitted')    
                                                        <button type="button"  class="btn btn-danger" 
                                                            data-toggle="modal"
                                                            data-pid="{{$admission->id}}" 
                                                            id="dischargeButton"
                                                            data-target="#dischargepatientModal" >
                                                                Liberer
                                                        </button>
                                                    @else
                                                    <p style="color:blue;">Dechargé</p>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $admissions->links() !!}
                            </div>
							
                        </div>
                </div>
            </div>

            <!-- Admission  -->
            <div class="modal fade" id="admitpatientModal" tabindex="-1" role="dialog"   aria-labelledby="admitpatientModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="admitpatientModalLabel"><b>Hospitalisation</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("admissions.admission_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Admission End  -->

            <!-- discharge form  -->
            <div class="modal fade" id="dischargepatientModal" tabindex="-1" role="dialog"   aria-labelledby="dischargepatientModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="dischargepatientModalLabel"><b>Patient sortant</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("admissions.discharge_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
             <!-- discharge form End  -->          

@endsection