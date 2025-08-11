@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }
            </style>

        <h1 style="text-align:center;">Roles</h1><hr>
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
                                                <button type="button"  class="btn btn-outline-primary" data-toggle="modal" data-target="#userroleaddModal" >
                                                    Créer nouveau role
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
                                <table class="table tableuserrole table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($roles as $key => $r)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $r->name }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success edituserroleButton"
                                                        data-id="{{ $r->id }}" 
                                                        data-name="{{ $r->name }}"
                                                        data-toggle="modal" data-target="#userroleEdit">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <button type="button" id="deleteuserroleButton" 
                                                        data-id="{{ $r->id }}" class="btn btn-danger ">
                                                            <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $roles->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


                <!-- Role Form -->
                <div class="modal fade" id="userroleaddModal" tabindex="-1" role="dialog" aria-labelledby="userroleaddModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><b>Créer un nouveau role</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                                {!! view("role.role_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Role Form End -->

            <!-- edit Form >Role  -->
            <div class="modal fade" id="userroleEdit" tabindex="-1" role="dialog" aria-labelledby="userroleEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="userroleEditLabel"><b>Modifier Role</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                                {!! view("role.edit_role_form")->render() !!}   
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- edit Form Role End -->


            <script>

                //Delete a role
                $(document).on('click', '#deleteuserroleButton', function(e) {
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
                            let r_id = $(this).data('id');
                
                            $.ajax({
                                url: '{{ route('deleteuserrole') }}',
                                method: 'post',
                                data: {
                                    role_id: r_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tableuserrole').load(location.href+' .tableuserrole');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Role a été supprimé.',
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