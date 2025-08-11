@extends('layouts.folder_itself')
@section('content')

            <div class="van_center">
                <h1 class="mr-2">{{$patient->fname}} {{$patient->lname}}</h1>

            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row">
               
                    <div class="col-md-6">
                        <div class="card mb-3 van_grad1">
                            <div class="card-body van_center">
                                <div class="card-title"><h2 style="color:#fff!important;">Information Personnelle</h2></div>
                                <p><b>Nom: {{$patient->fname}} {{$patient->lname}}</b></p>
                                <p>No Patient: {{$patient->patient_no}}</p>
                                <p>Moyen De paiement: {{$patient->payment_method}}</p>
                                <p>Téléphone: {{$patient->number}}</p>
                                <p>Gender: {{$patient->gender}}</p>
                                <p>Addresse: {{$patient->address}}</p>
                                <p>Âge: {{$patient->age}}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card mb-3 van_grad2">
                            <div class="card-body van_center">
                            <div class="card-title"><h2 style="color:#fff!important;">Signes Vitaux</h2></div>
                                @if (empty($last_vitals))
                                    <p>Aucun signe vital enregistré pour ce patient.</p>
                                @else
                                    <p>Température: {{$last_vitals->temperature}}</p>
                                    <p>Poid: {{$last_vitals->weight}}</p>
                                    <p>Pouls: {{$last_vitals->pulse}}</p>
                                    <p>Fréquence Respiratoire: {{$last_vitals->respiratory_rate}}</p>                       
                                    <p>Tension artérielle: {{$last_vitals->blood_pressure}}</p>
                                    <p>Saturation en oxygène: {{$last_vitals->saturation}}</p>
                                    <p>Note: {{$last_vitals->complain}}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                
            </div>


            

@endsection