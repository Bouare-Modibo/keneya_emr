@extends('layouts.template')
@section('content')

        <style>
            .van-search {
                position: right!important;
                width: 30%;
            }
        </style>

        <h1 style="text-align:center;">Nos Services</h1><hr>
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header bg-transparent">
                        <div class="row" style="align-items: center;">
                            <div class="col-md-6">
                                <div class="ul-card-widget__head-label">
                                    <h5 class="text-18 font-weight-700 card-title"></h5>
                                </div>
                            </div>
                            <div class="text-right col-md-6">
                                <a href="{{ route('adding_service_price') }}" class="btn btn-outline-primary">
                                    Ajouter service prix
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-6">
                        <div class="van-search input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="inputGroup-sizing-default">Recherche</span>
                            </div>
                            <input type="text" name="searchservice" id="searchservice" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="écrivez ici..." >
                        </div>
                        <div class="table-responsive">
                            <table class="table tableservices table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Prix (CFA)</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $key => $service)
                                        @foreach($service->paymentTypes as $paymentType)
                                            <tr>
                                                <th scope="row">{{ ($services->currentPage() - 1) * $services->perPage() + $key + 1 }}</th>
                                                <td>{{ $paymentType->name }}</td>
                                                <td>{{ $service->name }}</td>
                                                <td>{{ $paymentType->pivot->price }}</td>
                                                <td>
                                                    <!-- Add any action buttons or links here -->
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                            {!! $services->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ser price Form -->
        <div class="modal fade" id="cataddModal" tabindex="-1" role="dialog" aria-labelledby="cataddModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"><b>Créer un nouveau category</b></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {!! view("services.service_form")->render() !!}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ser price Form End -->

@endsection
