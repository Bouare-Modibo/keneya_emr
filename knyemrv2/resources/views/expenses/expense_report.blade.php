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

            <h1 style="text-align:center;">Nos Dépenses</h1><hr>
                <div class="row mb-4">
                    <div class="col-md-8 mb-3">
                        <div class="card text-left">
                            <div class="card-body">
                                <form action="{{route('rapport-depenses')}}"  method="post">@csrf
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
                                    <table class="table tableexpenses table-bordered">
                                        <thead>
                                            <tr>
                                                <th scope="col">Code</th>
                                                <th scope="col">Motif</th>
                                                <th scope="col">Responsable</th>
                                                <th scope="col">Montant</th>
                                                <th scope="col">Categorie</th>
                                                <th scope="col">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($exps as $key => $s)
                                                <tr>
                                                    <th scope="row">{{ $s->id }}</th>
                                                    <th>{{ $s->description }}</th>
                                                    <th>{{ $s->respon }}</th>
                                                    <th>{{ $s->amount }}</th>
                                                    <th>{{ $s->category }}</th>
                                                    <th>{{ date('d/m/Y H:i', strtotime($s->created_at)) }}</th>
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
                                                    <th scope="col">Nombre dépense:</th>
                                                    <th scope="col">{{ str_replace(',', ' ', number_format($totalCount)) }}</th>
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
                                                    <th scope="row">Total(XOF):</th>
                                                    <td>{{ str_replace(',', ' ', number_format($totalAmount)) }} CFA</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <form action="{{route('rapport-depenses-pdf')}}"  method="post" target="_blank">@csrf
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