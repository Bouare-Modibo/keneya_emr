@extends('layouts.folder_itself')
@section('content')

            <div class="van_center">
                @if (!empty($vitals))
                    <h1 class="mr-2">{{ $vitals->first()->fname }} {{ $vitals->first()->lname }}</h1>
                @elseif (!empty($patient))
                    <h1 class="mr-2">{{ $patient->fname }} {{ $patient->lname }}</h1>
                    <p>n'aucun signe vital enregistré.</p>
                @else
                    <p>Pas de réponse</p>
                @endif
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="col-md-12">
                    <div class="card mb-4">

                                    <div class="card-header bg-transparent">
                                        <div class="row" style="align-items: center;">
                                            <div class="col-md-6">
                                                <div class="ul-card-widget__head-label">
                                                    <h5 class="text-18 font-weight-700 card-title">
                                                        
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="text-right col-md-6">
                                                <button type="button"  class="btn btn-info takevsbutton4efol" id="takevsbutton4efol" data-pid="{{ $patient_id }}" data-toggle="modal" data-target="#signe_v12Modal" >
                                                    Nouveau Signes Vitaux
                                                </button></div>
                                        </div>
                                    </div>

                        <div class="card-body p-6">

							<div class="table-responsive">
                                <table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Température</th>
                                            <th scope="col">Poid</th>
                                            <th scope="col">Pouls</th>
                                            <th scope="col">Fréquence Respiratoire</th>
                                            <th scope="col">Tension Artérielle</th>
                                            <th scope="col">Saturation en oxygène</th>
                                            <th scope="col">Créer/Modifier Par</th>
                                            <th scope="col">Date/Heure</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($vitals as $key => $vital)

                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <td>{{ $vital->temperature }}</td>
                                                <td>{{ $vital->weight }}</td>
                                                <th>{{ $vital->pulse }}</th>
                                                <th>{{ $vital->respiratory_rate }}</th>
                                                <td>{{ $vital->blood_pressure }}</td>
                                                <th>{{ $vital->saturation }}</th>
                                                <th>{{ $vital->nurse_name }}</th>
                                                <th>{{ $vital->created_at }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success voirvsButton" id="voirvsButton" 
                                                        data-vid="{{ $vital->id }}"
                                                        data-vp="{{ $vital->pulse }}"
                                                        data-vpoid="{{ $vital->weight }}"
                                                        data-vtemp="{{ $vital->temperature }}"
                                                        data-vrrate="{{ $vital->respiratory_rate }}"
                                                        data-vsat="{{ $vital->saturation }}"
                                                        data-vbp="{{ $vital->blood_pressure }}" 
                                                        data-vnurse="{{ $vital->nurse_name }}" 
                                                        data-vpname="{{ $vital->fname }} {{ $vital->lname }}" 
                                                        data-complain="{{ $vital->complain }}" 
                                                        data-toggle="modal" data-target="#voirsigne_v1Modal" >
                                                       Voir S.V
                                                    </button>                               
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $vitals->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

                <!-- Take Vitals -->
                <div class="modal fade" id="signe_v12Modal" tabindex="-1" role="dialog" aria-labelledby="signe_v12ModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="signe_v12ModalLabel"><b>Fournir les signes vitaux</b></h5>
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

                <!-- View Vitals -->
                <div class="modal fade" id="voirsigne_v1Modal" tabindex="-1" role="dialog" aria-labelledby="voirsigne_v1ModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="voirsigne_v1ModalLabel"><b>Les signes vitaux</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("assigned_patients.vital_signes_show")->render() !!} 
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- View Vitals End -->


                <!-- View Vitals -->
                <script>
                    $(document).on('click', '.voirvsButton', function(e) {
                        e.preventDefault();
                        let vwpoid = $(this).data('vpoid');
                        let vp = $(this).data('vp');
                        let vtemp = $(this).data('vtemp');
                        let vrrate = $(this).data('vrrate');
                        let vsat = $(this).data('vsat');
                        let vbp = $(this).data('vbp');
                        let vpname = $(this).data('vpname');
                        let complain = $(this).data('complain');

                        console.log("name:"+ vpname)

                        document.getElementById('pouls').innerText = "Pouls: " + vp;
                        document.getElementById('res').innerText = "Fréquence Respiratoire: " + vrrate;
                        document.getElementById('temp').innerText = "Température: " + vtemp;
                        document.getElementById('poid').innerText = "Poid: " + vwpoid;
                        document.getElementById('tension').innerText = "Tension artérielle: " + vbp;
                        document.getElementById('saturationx').innerText = "Saturation en oxygène: " + vsat;
                        document.getElementById('complain').innerText = "Note: " + complain;
                        document.getElementById('sv_p_name').innerText = "Patient: " + vpname;
                    });
                </script>
                <!-- View Vitals End -->


            

@endsection