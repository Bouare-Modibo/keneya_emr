@extends('layouts.template')
@section('content')

            <style>

                .btn.disabled, .btn:disabled {
                    opacity: 1.65;
                }

                .badgevan {
                    display: inline-block;
                    /* padding: 1.1em 0.4em; */
                    padding:inherit !important;
                    font-weight: 700;
                    line-height: 1;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: baseline;
                    border-radius: 0.25rem;
                    height: 36px;
                    border: red;
                    background-color: #a57b00d1;
                    font-size:12px;
                    color:#003473;
                    width: -webkit-fill-available;
                    width: -moz-available;
                }

            </style>

            <h1 style="text-align:center;">Factures</h1>
            <div class="separator-breadcrumb border-top"></div><br>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-body p-6">
                            
							<div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Patient No</th>
                                            <th scope="col">Nom & Prénom</th>
                                            <th scope="col">Type de paiement</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bills as $key => $patient)

                                            <input type="hidden" id="p_id" name="p_id" value="{{ $patient->id }}" >
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <th>{{ $patient->patient_no }}</th>
                                                <td><a href = "#" id="{{ $patient->id }}" class="openBill badgevan" data-toggle="modal" data-target="#openBill">{{ $patient->fname }}  {{ $patient->lname }} </a></td>
                                                <td>{{ $patient->payment_method }}</td>
                                                <td>{{ $patient->created_at }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
							
                        </div>
                    </div>
                </div>

            </div>


            <!-- Patient Form -->
            <div class="modal fade" id="openBill" tabindex="-1" role="dialog" aria-labelledby="openBillLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content  modal-lg">
                        <div class="modal-header">
                            <h5 class="modal-title" id="openBillLabel"><b>Facture</b></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! view("bill.bill_show")->render() !!}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Patient Form End -->

            <script>
                $(document).on('click', '.openBill', function(e) {
                    e.preventDefault();
                    let id = $(this).attr('id');
                    let btn4 = "<a href=\"previous_bills/"+id+"\" class=\"btn btn-sm btn-danger\">Factures Précédentes</a>";
                   

                    console.log("id value is bellow");
                    console.log(id);
                    $.ajax({
                        url: '{{ route('patient_bill_show') }}',
                        method: 'get',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {

                            console.log(response.billss);
                            $('#billList tbody').empty();
                            $('#billList tbody').html('');
                            document.getElementById('totox').innerText = "";

                            let btn1 = '<a href="#" data-bill_id="" class="btn btn-info confirm_a_bill">Encours</a>';
                            let btn2 = "<a href='#' class='btn btn-success'>Imprimer</a>";
                            $.each(response.billss, function (key, value) {
                                $('#billList').append("<tr>\
                                    <td>" + value.name + "</td>\
                                    <td>" + value.quantity + "</td>\
                                    <td>" + value.bill_price + "</td>\
                                    <td>" + value.payment_method + "</td>\
                                    <td>" + value.created_at + "</td>\
                                    <td>" + "<span class=\" badge " + (value.pay_status ? "badge-success" : "badge-danger") + "\">" + (value.pay_status ? "Payé" : "Encours") + "</td>\
                                    <td>" + "<a href=\"#\" data-bill_id=\"" + value.bill_id + "\" class=\"btn " + (value.pay_status ? " disabled" : "btn-info") + " confirm_a_bill\">" + (value.pay_status ? "" : "Payé") + "</a>" + "</td>\
                                    <td>" + "<a href='print_single_receipt?bill_id=" + value.bill_id + "&patient_id=" + value.pid + "' class='btn btn-light'  target='_blank'>Imprimer</a>" + "</td>\
                                    </tr>");
						    })


                   
                            let btn3 = "<a href=\"{{ route('print_full_receipt_today', ['patient_id' => '']) }}" + id + "\" class=\"btn btn-sm btn-light\" target=\"_blank\">Imprimer Tout</a>";

                            document.getElementById('replace-patient-name').innerText = response.patientName["fname"] + " " + response.patientName["lname"];
                            document.getElementById('totox').innerText = "Total: " + response.patientTotal + " XOF";
                            document.getElementById('print_all').innerHTML = btn3;
                            document.getElementById('pre_bills').innerHTML = btn4;
                        }
                    });
                })
            </script>
@endsection