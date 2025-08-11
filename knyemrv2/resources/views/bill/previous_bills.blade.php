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

            <h1 style="text-align:center;">Factures Précédentes ({{ $patient->fname }} {{ $patient->lname }})</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
							<div class="table-responsive">

                                <table id="prebillList" class="table myTable billstable_pre">

                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Service</th>
                                                <th>Quantité</th>
                                                <th>Montant(XOF)</th>
                                                <th>Paiement</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($bills as $key => $b)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $b->name }}</th>
                                                <th>{{ $b->quantity }}</th>
                                                <th>{{ $b->billsp }}</th>
                                                <th>{{ $b->payment_method }}</th>
                                                <th>{{ $b->created_at }}</th>
                                                <td><span class="badge badge-pill badge-{{$b->pay_status ? 'success' : 'danger'}}">{{$b->pay_status ? 'Payé' : 'Encours'}}</span></td>
                                                <td><a href="#" data-bill_id="{{ $b->bill_id }}" class="btn {{$b->pay_status ?  'disabled' : 'btn-info'}} preconfirm_a_bill">{{ $b->pay_status ? '' : 'Payé' }}</a></td>
                                                <th>
                                                    <a href="{{ route('print_single_receipt', ['bill_id' => $b->bill_id, 'patient_id' => $b->id]) }}" 
                                                    data-bill_id="{{ $b->bill_id }}" 
                                                    class="btn btn-light" 
                                                    target="_blank">
                                                    Imprimer
                                                    </a>
                                                </th>


                                            </tr>
                                            @endforeach
                                        </tbody>
                                </table>
                                {{ $bills->links() }}
                                <br><br><br>
                                <p>
                                <a href="{{ route('print_full_receipt', ['patient_id' => $b->id]) }}" class="btn btn-sm btn-light" target="_blank">Imprimer Tout</a>
                                </p>
                                <a href="{{ url()->previous() }}" class="btn btn-danger">Retour</a>
                                </div>
							
                            </div>
                        </div>
                    </div>
    
                </div>

                <script>
                    $(document).on('click', '.preconfirm_a_bill', function(e) {
                        e.preventDefault();

                        let bill_id = $(this).data('bill_id');
                        console.log("Bill id in previous bill page " + bill_id);

                        Swal.fire({
                            title: 'Etes-vous sûr?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Oui, je confirme!',
                            cancelButtonText: 'Non'
                            }).then((result) => {
                            if (result.isConfirmed) {

                                $.ajax({
                                    url: '{{ route('confirmation_pre') }}',
                                    method: 'post',
                                    data: {
                                        billid: bill_id,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success:function(response) {
                                        if(response.status == "success"){
                                            $('.billstable_pre').load(location.href+' .billstable_pre');
                                            Swal.fire({
                                                position: 'top-end',
                                                icon: 'success',
                                                title: 'Paiement confirmé avec success',
                                                showConfirmButton: false,
                                                timer: 1500
                                            })
                                        }
                                    }
                                });
                            }
                        })
                    });
                </script>

@endsection