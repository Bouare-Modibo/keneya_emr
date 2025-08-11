@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }
            </style>

        <h1 style="text-align:center;">Nos methodes de paiement</h1><hr>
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
                                <table class="table tableservices table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pp as $key => $p)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $p->name }}</th>
                                                <td>

                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $pp->links() !!}
                            </div>
                            
                        </div>
                    </div>
                </div>

            </div>         
@endsection