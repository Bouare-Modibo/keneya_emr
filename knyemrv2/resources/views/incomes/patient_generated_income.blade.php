@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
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

            <h1 style="text-align:center;">Revenu généré par ({{ $patient->fname }} {{ $patient->lname }})</h1><hr>
                <div class="row mb-4">
                    <div class="col-md-8 mb-3">
                        <div class="card text-left">
                            <div class="card-body">
                                <form action="{{ route('patient_generated_income', ['id' => $patient->id]) }}"  method="post">@csrf
                                    <div class="row row-xs">
                                        <div class="col-md-5">
                                            Du
                                            <input type="date" name="date1" data-date-format="DD MMMM YYYY" class="form-control" required>
                                        </div>
                                        <div class="col-md-5 mt-3 mt-md-0">
                                            Au
                                            <input type="date" name="date2" data-date-format="DD MMMM YYYY" class="form-control" required>
                                        </div>
                                        <div class="col-md-2 mt-3 mt-md-0"><br>
                                            <button class="btn btn-primary btn-block">Envoyer</button>
                                        </div>  
                                    </div>
                                </form>
                                <hr>

                                <div class="table-responsive">
                                    <table class="table">

                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>No</th>
                                                    <th>Service</th>
                                                    <th>Quantité</th>
                                                    <th>Montant(XOF)</th>
                                                    <th>Paiement</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($bills as $key => $b)
                                                    <tr>
                                                        <th scope="row">{{ ($key + 1) }}</th>
                                                        <th>{{ $b->patient_no }}</th>
                                                        <th>{{ $b->name }}</th>
                                                        <th>{{ $b->quantity }}</th>
                                                        <th>{{ $b->billsp }}</th>
                                                        <th>{{ $b->payment_method }}</th>
                                                        <th>{{ date('d/m/Y H:i', strtotime($b->created_at)) }}</th>
                                                        <td><span class="badge badge-pill badge-{{$b->pay_status ? 'success' : 'danger'}}">{{$b->pay_status ? 'Payé' : 'Encours'}}</span></td>
                                                    </tr>
                                                @endforeach

                                                @foreach($drugRecords as $index => $drug)
                                                    <tr>
                                                        <th scope="row">{{ ($bills->count() + $index + 1) }}</th>
                                                        <th>{{ $drug->patient_no }}</th>
                                                        <th>{{ $drug->drug_name }} ({{ $drug->dosage }})</th>
                                                        <th>{{ $drug->drug_quantity }}</th>
                                                        <th>{{ $drug->total_price }}</th>
                                                        <th>{{ $drug->payment_method }}</th>
                                                        <th>{{ date('d/m/Y H:i', strtotime($drug->created_at)) }}</th>
                                                        <td><span class="badge badge-pill badge-success">Payé</span></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end of col-->
                    <div class="col-md-4 mb-3">
                        <div class="card text-left">
                            <div class="card-body">
                                <h4 class="card-title mb-3"><b>Statistique</b></h4>
                                 <div class="table-responsive">
                                    @if($date1 != null && $date2 != null)
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Nombre de Facture(s):</th>
                                                    <th scope="col">{{ str_replace(',', ' ', number_format($billCount)) }}</th>
                                                </tr>
                                                <tr>
                                                    <th scope="col">Patient:</th>
                                                    <th scope="col">{{ $patient->fname }} {{ $patient->lname }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th scope="row">Du:</th>
                                                    <td>{{ date('d/m/Y H:i', strtotime($date1)) }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Au:</th>
                                                    <td>{{ date('d/m/Y H:i', strtotime($date2)) }}</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Montant(XOF) - Cash:</th>
                                                    <td>{{ str_replace(',', ' ', number_format($totalPrice)) }} CFA</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Montant(XOF) - Assurance:</th>
                                                    <td>{{ str_replace(',', ' ', number_format($totalInsurance)) }} CFA</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Montant(XOF) - Pharmacie:</th>
                                                    <td>{{ str_replace(',', ' ', number_format($totalDrugIncome)) }} CFA</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Total(XOF):</th>
                                                    <td>{{ str_replace(',', ' ', number_format($grandTotal)) }} CFA</td>
                                                </tr>
                                                <tr>
                                                    <th scope="row">Status:</th>
                                                    <td>Payé</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <form action="{{ route('patient_generated_income', ['id' => $patient->id]) }}"  method="post" target="_blank">@csrf
                                            <input type="hidden" name="date1" value="{{ $date1 }}" data-date-format="DD MMMM YYYY" class="form-control" required>
                                            <input type="hidden" name="date2" value="{{ $date2 }}" data-date-format="DD MMMM YYYY" class="form-control" required>

                                            <div class="col-md-2 mt-3 mt-md-0">
                                                <button class="btn btn-success">Imprimer</button>
                                            </div> 
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end of col-->
                </div>

@endsection