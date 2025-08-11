
@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }

                .leftone_modibo{
                    text-align: left!important;
                }

                .section_section_modibo {
                    border: 1px solid #ccc;
                    padding: 10px;
                    margin-bottom: 20px;
                }

                .grid-container_modibo {
                    display: grid;
                    align-content: space-evenly;
                    grid-template-columns: auto auto auto;
                    gap: 10px;
                    background-color: #FFF;
                    }

                .grid-container_modibo > div {
                    background-color: rgba(255, 255, 255, 0.8);
                    text-align: center;
                    padding: 20px 1px;
                    font-size: 15px;
                }
            </style>

            <h1 style="text-align:center;">Signes vitaux des patients</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
                            <div class="van-search input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Recherche</span>
                                </div>
                                <input type="text" name="seachpatient" id="seachpatient" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="écrivez ici..." >
                            </div>

							<div class="table-responsive">
                                <table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom du patients</th>
                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                            <th scope="col"></th>
                                            <th scope="col">Créer/Modifier Par</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($vitals as $key => $vital)

                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $vital->patient_no }}</th>
                                                <td class="btn-warning"><a href = "#" id="{{ $vital->patient_id }}" data-toggle="modal" data-target="#patientShow"><b style="color:#003473">{{ $vital->fname }}  {{ $vital->lname }} </b></a></td>
                                                <td>
                                                    <button type="button" class="btn btn-primary voirvsButton" id="voirvsButton" 
                                                        data-vid="{{ $vital->id }}"
                                                        data-vp="{{ $vital->pulse }}"
                                                        data-vtemp="{{ $vital->temperature }}"
                                                        data-vpoid="{{ $vital->weight }}"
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
                                                <td>
                                                    <button type="button" class="btn btn-success editvsButton" id="editvsButton"
                                                        data-vid="{{ $vital->id }}"
                                                        data-vp="{{ $vital->pulse }}"
                                                        data-vtemp="{{ $vital->temperature }}"
                                                        data-vrrate="{{ $vital->respiratory_rate }}"
                                                        data-vsat="{{ $vital->saturation }}"
                                                        data-vbp="{{ $vital->blood_pressure }}" 
                                                        data-vnurse="{{ $vital->nurse_name }}" 
                                                        data-vpoid="{{ $vital->weight }}"
                                                        data-complain="{{ $vital->complain }}" 
                                                        data-toggle="modal" data-target="#editsigne_v1Modal">
                                                        <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                </td>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary takevsButton" id="takevsButton" data-pid="{{ $vital->patient_id }}" data-toggle="modal" data-target="#signe_v1Modal" >
                                                       Attribuer à un docteur
                                                    </button>
                                                </td>
                                                <td>{{ $vital->nurse_name }}</td>
                                                <td>{{ $vital->created_at }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $vitals->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>
            </div>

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

            <!-- Edit Vitals -->
            <div class="modal fade" id="editsigne_v1Modal" tabindex="-1" role="dialog" aria-labelledby="editsigne_v1ModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="voirsigne_v1ModalLabel"><b>Modifier signes vitaux</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("assigned_patients.vital_signes_edit")->render() !!} 
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edit Vitals End -->



            <!-- View Vitals -->
            <script>
                $(document).on('click', '.voirvsButton', function(e) {
                    e.preventDefault();
                    let vp = $(this).data('vp');
                    let vtemp = $(this).data('vtemp');
                    let vrrate = $(this).data('vrrate');
                    let vsat = $(this).data('vsat');
                    let vbp = $(this).data('vbp');
                    let vpname = $(this).data('vpname');
                    let vvpoid = $(this).data('vpoid');
                    let complain = $(this).data('complain');

                    console.log("name:"+ vpname)

                    document.getElementById('pouls').innerText = "Pouls: " + vp;
                    document.getElementById('res').innerText = "Fréquence Respiratoire: " + vrrate;
                    document.getElementById('temp').innerText = "Température: " + vtemp;
                    document.getElementById('poid').innerText = "Poid: " + vvpoid;
                    document.getElementById('tension').innerText = "Tension artérielle: " + vbp;
                    document.getElementById('saturationx').innerText = "Saturation en oxygène: " + vsat;
                    document.getElementById('complain').innerText = "Commentaire: " + complain;
                    document.getElementById('sv_p_name').innerText = "Patient: " + vpname;
                });
            </script>
            <!-- View Vitals End -->


@endsection