@extends('layouts.template')
@section('content')

        <style>
            .van-search {
                position: right!important;
                width: 30%;
            }
        </style>

        <h1 style="text-align:center;">Inventaire Du Magasin</h1><hr>
        <div class="separator-breadcrumb border-top"></div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-header bg-transparent">
                            <div class="row" style="align-items: center;">
                                <div class="col-md-6">

                                </div>
                                <div class="text-right col-md-6">
                                    <button type="button" id="addpharmaitem"  class="btn btn-success" data-toggle="modal" data-target="#addpharmaitemModal" >
                                        Ajouter Produit
                                    </button>
                                </div>
                            </div>
                        </div>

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
                                                <th class="table-info" >{{ $item->item_name }}</th>
                                                <th>{{ $item->price }}</th>
                                                <th>{{ $item->selling_price }}</th>
                                                
                                                <th>{{ $item->quantity }}</th>
                                                <th>{{ $item->item_location }}</th>
                                                <th>{{ $item->manufacture_name }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success editpharmaitemButton"
                                                        data-id="{{ $item->id }}"
                                                        data-toggle="modal" data-target="#pharmaitemEdit">
                                                        <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <button type="button" id="deletepharmaitemButton" 
                                                        data-id="{{ $item->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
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


                <!-- add pharma item -->
                <div class="modal fade" id="addpharmaitemModal" tabindex="-1" role="dialog" aria-labelledby="addpharmaitemModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><b>Ajouter Produit</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("pharmacy_inventory.add_item_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- add pharma item End -->

            <!-- edit pharma item  -->
            <div class="modal fade" id="pharmaitemEdit" tabindex="-1" role="dialog" aria-labelledby="pharmaitemEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pharmaitemEditLabel"><b>Modifier Produit</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("pharmacy_inventory.edit_item_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit pharma End -->


            <script>

                //Delete a category
                $(document).on('click', '#deletepharmaitemButton', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Etes-vous sûr',
                        text: "Vous ne pourrez pas revenir en arrière !",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let cat_id = $(this).data('id');
                            console.log("id: " + cat_id);
                
                            $.ajax({
                                url: '{{ route('delete-pharma-item-form') }}',
                                method: 'post',
                                data: {
                                    iid: cat_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tableiteminventory').load(location.href+' .tableiteminventory');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Produit a été supprimé.',
                                        'success'
                                        )                                  
                                    }
                                }
                            });
                        }
                    })  
                });

            </script>
@endsection