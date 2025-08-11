@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }

                .van_f {
                    border: initial;
                    outline: initial !important;
                    background: #f8f9fa;
                    border: 1px solid #ced4da;
                    color: #0b192b;
                } 
                .van_f {
                    display: block;
                    width: 48%;
                    height: calc(1.9695rem + 2px);
                    padding: .375rem .75rem;
                    font-size: .813rem;
                    line-height: 1.5;
                    color: #17365c;
                    background-color: #fff;
                    background-clip: padding-box;
                    border-radius: .25rem;
                    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                }

                .van_fd{
                    display: flex!important;
                }

                .van_f1{
                    margin-right:4px;
                }

                .badge {
                    display: inline-block;
                    /* padding: 1.1em 0.4em; */
                    padding:inherit;
                    font-weight: 700;
                    line-height: 1;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: baseline;
                    border-radius: 0.25rem;
                    height: 36px;
                    border: red;
                    background-color: #a57b00d1;;
                    font-size:12px;
                    color:#003473;
                    width: -webkit-fill-available;
                    width: -moz-available;
                }
            </style>

            <h1 style="text-align:center;">Revenu Par Patients</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-body p-6">
                            <form method="POST" action="{{ route('patients_list_income') }}">@csrf
                                <div class="van-search input-group mb-3">
                                    
                                        <input type="text" name="search_value" class="form-control" placeholder="écrivez ici...">
                                        <div class="input-group-append">
                                            <button class="btn input-group-text" type="submit">Chercher</button>
                                        </div>
                                
                                </div>
                            </form>
							<div class="table-responsive">
                                <table class="table tablepatients table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom du patient</th>
                                            <th scope="col">Numero</th>

                                            <th scope="col">Heure d'arrivée</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($patients as $key => $patient)

                                            <input type="hidden" id="p_id" name="p_id" value="{{ $patient->id }}" >
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td class="">
                                                    <a href="{{ route('patient_generated_income', ['id' => $patient->id]) }}" class="badge">
                                                        <b style="color:#003473">
                                                            {{ $patient->fname }}  {{ $patient->lname }} 
                                                        </b>
                                                    </a>
                                                </td>
                                                <td>{{ $patient->number }}</td>
                                                <td>{{ $patient->created_at }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $patients->appends(['search_value' => $search_value])->links() }}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>
@endsection