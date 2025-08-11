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
                                                    <h5 class="text-18 font-weight-700 card-title">
                                                        
                                                    </h5>
                                                </div>
                                            </div>
                                            <div class="text-right col-md-6">
                                                <button type="button" id="add_a_serviceButton"  class="btn btn-outline-primary" data-toggle="modal" data-target="#cataddModal" >
                                                    Ajouter nouveau service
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
                                <table class="table tableservices table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Prix (XOF)</th>
                                            <th scope="col">Assurance (XOF)</th>
                                            <th scope="col">Entreprise (XOF)</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($services as $key => $s)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $s->cat_name }}</th>
                                                <th>{{ $s->name }}</th>
                                                <th>{{ $s->price }}</th>
                                                <th>{{ $s->insurance }}</th>
                                                <th>{{ $s->corporate }}</th>
                                                <td>
                                                    <button type="button" class="btn btn-success editserviceButton"
                                                        data-id="{{ $s->id }}" 
                                                        data-name="{{ $s->name }}"
                                                        data-catname="{{ $s->cat_name }}"
                                                        data-price="{{ $s->price }}"
                                                        data-insurance="{{ $s->insurance }}"
                                                        data-corporate="{{ $s->corporate }}"
                                                        data-toggle="modal" data-target="#catserviseEdit">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <button type="button" id="deleteserviceButton" 
                                                    data-id="{{ $s->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $services->links() !!}
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


                <!-- Ser Form -->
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
            <!-- Ser Form End -->

            <!-- edit Form Cat  -->
            <div class="modal fade" id="catserviseEdit" tabindex="-1" role="dialog" aria-labelledby="catEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="patientEditLabel"><b>Modifier Service Category</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("services.edit_service_form")->render() !!}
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
                $(document).on('click', '#deleteserviceButton', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Etes-vous sûr',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let ser_id = $(this).data('id');
                
                            $.ajax({
                                url: '{{ route('delete.aservice') }}',
                                method: 'post',
                                data: {
                                    ser_id: ser_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                success:function(response) {
                                    //console.log(response);
                                    if(response.status =="success"){
                                        $('.tableservices').load(location.href+' .tableservices');
                                        Swal.fire(
                                        'Supprimé!',
                                        'Service a été supprimé.',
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