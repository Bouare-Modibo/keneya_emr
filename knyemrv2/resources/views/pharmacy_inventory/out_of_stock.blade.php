@extends('layouts.template')
@section('content')

        <style>
            .van-search {
                position: right!important;
                width: 30%;
            }
        </style>

        <h1 style="text-align:center;">Produits en rupture de stock</h1><hr>
        <div class="separator-breadcrumb border-top"></div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">


                        <div class="card-body p-6">
                        
                            <div class="van-search input-group mb-3">                                   
                                    <input type="text" name="search_value" class="form-control" placeholder="écrivez ici...">
                                    <div class="input-group-append">
                                        <button class="btn input-group-text" type="submit">Chercher</button>
                                    </div>                            
                            </div>

							<div class="table-responsive">
                                <table class="table tableiteminventory table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Catégorie</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Prix</th>
                                            <th scope="col">Prix de vente</th>
                                            
                                            <th scope="col">Quantité</th>
                                            <th scope="col">Emplacement</th>
                                            <th scope="col">Fabricant</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $key => $item)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $item->cat_name }}</th>
                                                <th class="table-danger" >{{ $item->item_name }}</th>
                                                <th>{{ $item->price }}</th>
                                                <th>{{ $item->selling_price }}</th>
                                               
                                                <th>{{ $item->quantity }}</th>
                                                <th>{{ $item->item_location }}</th>
                                                <th>{{ $item->manufacture_name }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success reapppharmaitemButton"
                                                        data-id="{{ $item->id }}"
                                                        data-toggle="modal" data-target="#pharmaitemReapp">
                                                        Réapprovisionner
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $items->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


            <!-- edit pharma item  -->
            <div class="modal fade" id="pharmaitemReapp" tabindex="-1" role="dialog" aria-labelledby="pharmaitemReappLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pharmaitemReappLabel"><b>Réapprovisionner le stock</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("pharmacy_inventory.restock_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit pharma End -->
@endsection