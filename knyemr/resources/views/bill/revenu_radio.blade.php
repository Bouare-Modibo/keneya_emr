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

            <h1 style="text-align:center;">Revenu total pour radiographie</h1><hr>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card text-left">
                            <div class="card-body">
                                <h4 class="card-title mb-3"><b>Plage de dates</b></h4><br>

                                 <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Du</th>
                                                <th scope="col">{{ $date1 }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">AU</th>
                                                <td>{{ $date2 }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                <a href="#" class="btn btn-md btn-success" target="_blank" >Imprimer</a>
                                                </th>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end of col-->
                    <div class="col-md-6 mb-3">
                        <div class="card text-left">
                            <div class="card-body">
                                <h4 class="card-title mb-3"><b>Statistique</b></h4>
                                 <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nombre de Facture(s):</th>
                                                <th scope="col">{{ str_replace(',', ' ', number_format($billCount)) }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">Coût(XOF) - Liquide:</th>
                                                <td>{{ str_replace(',', ' ', number_format($totalPrice)) }} CFA</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Coût(XOF) - Assurance:</th>
                                                <td>{{ str_replace(',', ' ', number_format($totalInsurance)) }} CFA</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Status</th>
                                                <td>Payé</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end of col-->
                </div>
                
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="card mb-5">
                            <div class="card-body">
                                <form action="{{route('revenu_radio')}}"  method="post">@csrf
                                    <div class="row row-xs">
                                            <div class="col-md-5">
                                                Date de debut
                                                <input type="date" name="date1" data-date-format="DD MMMM YYYY" class="form-control" >
                                            </div>
                                            <div class="col-md-5 mt-3 mt-md-0">
                                            Date de fin
                                            <input type="date" name="date2" data-date-format="DD MMMM YYYY" class="form-control" >
                                            </div>
                                            <div class="col-md-2 mt-3 mt-md-0"><br>
                                                <button class="btn btn-primary btn-block">Envoyer</button>
                                            </div>  
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

@endsection