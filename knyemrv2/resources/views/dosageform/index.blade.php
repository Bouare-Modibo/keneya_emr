@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }
            </style>

        <h1 style="text-align:center;">Formes Posologiques Pharmaceutiques</h1><hr>
        <div class="separator-breadcrumb border-top"></div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-header bg-transparent">
                            <div class="row" style="align-items: center;">
                                <div class="col-md-6">

                                </div>
                                <div class="text-right col-md-6">
                                    <button type="button"  class="btn btn-success" data-toggle="modal" data-target="#dosageformaddModal" >
                                        Ajouter nouveau cat.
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
                                <table class="table tabledosageform table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $key => $cat)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $cat->name }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success editcatButton"
                                                    data-id="{{ $cat->id }}" 
                                                    data-name="{{ $cat->name }}"
                                                    data-toggle="modal" data-target="#catdosageformEdit">
                                                        <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <button type="button" id="deletedoseformButton" 
                                                    data-id="{{ $cat->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $categories->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


                <!-- Cat Form -->
                <div class="modal fade" id="dosageformaddModal" tabindex="-1" role="dialog" aria-labelledby="dosageformaddModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><b>Créer catégorie</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("dosageform.cat_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Cat Form End -->

            <!-- edit Form Cat  -->
            <div class="modal fade" id="catdosageformEdit" tabindex="-1" role="dialog" aria-labelledby="catdosageformEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientEditLabel"><b>Modifier Catégorie</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("dosageform.cat_edit")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit Form Cat End -->


            <script>

                //Delete a category
                $(document).on('click', '#deletedoseformButton', function(e) {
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
                                url: '{{ route('deletedosageform') }}',
                                method: 'post',
                                data: {
                                    cat_id: cat_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tabledosageform').load(location.href+' .tabledosageform');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Categorie a été supprimé.',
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