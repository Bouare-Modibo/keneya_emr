@extends('layouts.template')
@section('content')

            <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }
            </style>

        <h1 style="text-align:center;">Nos Dépenses</h1><hr>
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
                                                    Ajouter depense
                                                </button></div>
                                        </div>
                                    </div>

                        <div class="card-body p-6">
                        
                            <form method="POST" action="{{ route('nos-depenses') }}">@csrf
                                <div class="van-search input-group mb-3">
                                    <input type="number" name="search_value" class="form-control" placeholder="écrivez ici le code...">
                                    <div class="input-group-append">
                                        <button class="btn input-group-text" type="submit">Chercher</button>
                                    </div>
                                </div>
                            </form>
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
                                            <th scope="col">Actions</th>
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
                                                <td>
                                                    <button type="button" class="btn btn-success editexpenseButton"
                                                        data-id="{{ $s->id }}" 
                                                        data-desc="{{ $s->description }}"
                                                        data-amount="{{ $s->amount }}"
                                                        data-toggle="modal" data-target="#expenseEdit">
                                                            <i class="nav-icon i-Pen-2 "></i>
                                                    </button>
                                                    <button type="button" id="deleteexpenseButton" 
                                                        data-id="{{ $s->id }}" class="btn btn-danger ">
                                                        <i class="nav-icon i-Close-Window "></i>
                                                    </button>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {!! $exps->links() !!}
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
                            {!! view("expenses.expense_form")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ser Form End -->

            <!-- edit Form Cat  -->
            <div class="modal fade" id="expenseEdit" tabindex="-1" role="dialog" aria-labelledby="expenseEditLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="expenseEditLabel"><b>Modifier dépense info</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("expenses.edit_expense_form")->render() !!}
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
                $(document).on('click', '#deleteexpenseButton', function(e) {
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
                            let ex_id = $(this).data('id');
                            console.log("dep");
                            console.log(ex_id);
                            $.ajax({
                                url: '{{ route('delete-depense') }}',
                                method: 'post',
                                data: {
                                    ex_id: ex_id,
                                    _token: '{{ csrf_token() }}'
                                },

                                success: function(response) {
                                    if (response.status == "success") {
                                        $('.tableexpenses').load(location.href + ' .tableexpenses');
                                        Swal.fire(
                                            'Supprimé!',
                                            'Dépense a été supprimée.',
                                            'success'
                                        );
                                    } else if (response.status == "unauthorized") {
                                        Swal.fire(
                                            'Non autorisé!',
                                            "Vous n'avez pas la permission de supprimer cette dépense.",
                                            'warning'
                                        );
                                    } else if (response.status == "failed") {
                                        Swal.fire(
                                            'Erreur!',
                                            'La dépense n’a pas été trouvée.',
                                            'error'
                                        );
                                    }
                                }
                            });
                        }
                    })  
                });

            </script>

            
@endsection