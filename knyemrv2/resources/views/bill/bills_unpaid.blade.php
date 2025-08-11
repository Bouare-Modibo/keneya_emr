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

            <h1 style="text-align:center;">Tickets non payés</h1><hr>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">

                        <div class="card-body p-6">
                        
							<div class="table-responsive">

                                <table id="prebillList" class="table myTable billstable_pre">

                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Patient No</th>
                                                <th>Patient</th>
                                                <th>Service</th>
                                                <th>Quantité</th>
                                                <th>Montant(XOF)</th>
                                                <th>Paiement</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($bills as $key => $b)
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $b->patient_no }}</th>
                                                <th>{{ $b->fname }} {{ $b->lname }}</th>
                                                <th>{{ $b->name }}</th>
                                                <th>{{ $b->quantity }}</th>
                                                <th>{{ $b->billsp }}</th>
                                                <th>{{ $b->payment_method }}</th>
                                               
                                                <td><span class="badge badge-pill badge-{{$b->pay_status ? 'success' : 'danger'}}">{{$b->pay_status ? 'Payé' : 'Encours'}}</span></td>
                                                <th>{{ $b->created_at }}</th>

                                            </tr>
                                            @endforeach
                                        </tbody>
                                </table>
                                <br><br><br>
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