@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }
            </style>

        <h1 style="text-align:center;">Utilisateur/Utilisatrice</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                                    <div class="card-header bg-transparent">
                                        <div class="row" style="align-items: center;">
                                            <div class="col-md-6">
                                                <div class="ul-card-widget__head-label">
                                                    <h5 class="text-18 font-weight-700 card-title">
                                                        
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="text-right col-md-6">
                                                <button type="button" id="add_a_userButton"  class="btn btn-outline-primary" data-toggle="modal" data-target="#adduserModal" >
                                                    Ajouter nouveau utilisateur
                                                </button></div>
                                        </div>
                                    </div>

                        <div class="card-body p-6">
                        
                            <div class="van-search input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Recherche</span>
                                </div>
                                <input type="text" name="seachpatient" id="seachpatient" class="form-control" aria-label="Default" aria-describedby="inputGroup-sizing-default" placeholder="écrivez ici..." >
                            </div>

							<div class="table-responsive">
                                <table class="table tableusers table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Prénom & Nom</th>
                                            <th scope="col">Nom d'utilisateur</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Fonction</th>
                                            <th scope="col">Spécialité</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $key => $u)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $u->name }}</th>
                                                <th>{{ $u->user_name }}</th>
                                                <th>{{ $u->email }}</th>
                                                <th>{{ $u->fonction }}</th>
                                                <th>{{ $u->speciality }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success edituserButton"
                                                        data-id="{{ $u->id }}"
                                                        data-toggle="modal" data-target="#userEdit">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <!-- <button type="button" id="deleteuserButton" 
                                                        data-id="{{ $u->id }}" class="btn btn-danger">
                                                            <i class="nav-icon i-Close-Window "></i>
                                                    </button> -->
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $users->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


            <!-- Ser Form -->
            <div class="modal fade" id="adduserModal" tabindex="-1" role="dialog" aria-labelledby="adduserModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><b>Créer un utilisateur</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("user.user_form")->render() !!}  
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ser Form End -->

            <!-- edit Form Cat  -->
            <div class="modal fade" id="userEdit" tabindex="-1" role="dialog" aria-labelledby="userEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="userEditLabel"><b>Modifier Utilisateur</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("user.edit_user_form")->render() !!}  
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
                $(document).on('click', '#deleteuserButton', function(e) {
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
                            let u_id = $(this).data('id');
                
                            $.ajax({
                                url: '{{ route('delete.auser') }}',
                                method: 'post',
                                data: {
                                    user_id: u_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tableusers').load(location.href+' .tableusers');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Utilisateur a été supprimé.',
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