    <style>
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
     <h2 id="replace-patient-name">Facture(s) du patient</h2>
     <br/><br/>
    <table id="billList" class="table myTable openbillstable">

            <thead>
                <tr>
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

            </tbody>

    </table>

    <h3 id="totox" style="text-align:right;color:red;">Total: XOF</h3>

    <br><br><br>
    <p id='print_all' ></p>
    <p id='pre_bills' ></p>
    <script>
        $(document).on('click', '.confirm_a_bill', function(e) {
            e.preventDefault();

            let bill_id = $(this).data('bill_id');
            console.log("Bill id " + bill_id);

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
                    console.log("before JS ");
                    $.ajax({
                        url: '{{ route('confirmation') }}',
                        method: 'post',
                        data: {
                            billid: bill_id,
                            _token: '{{ csrf_token() }}'
                        },
                        
                        success:function(response) {
                            console.log("inside success, response: ", response);               
                            if(response.status == "success"){
                                var bills = response.bills;
                                console.log("response " + bills)
                                $('#billList tbody').empty();
                                $('#billList tbody').html('');

                                $.each(bills, function (key, value) {
                                    
                                    $('#billList').append("<tr>\
                                        <td>" + value.name + "</td>\
                                        <td>" + value.quantity + "</td>\
                                        <td>" + value.billsp + "</td>\
                                        <td>" + value.payment_method + "</td>\
                                        <td>" + value.created_at + "</td>\
                                        <td>" + "<span class=\" badge badge-pill " + (value.pay_status ? "badge-success" : "badge-danger") + "\">" + (value.pay_status ? "Payé" : "Encours") + "</span></td>\
                                        <td>" + "<a href=\"#\" data-bill_id=\"" + value.bill_id + "\" class=\"btn " + (value.pay_status ? " disabled" : "btn-info") + " confirm_a_bill\">" + (value.pay_status ? "" : "Payé") + "</a>" + "</td>\
                                        <td>" + "<a href='print_single_receipt?bill_id=" + value.bill_id + "&patient_id=" + value.pid + "' class='btn btn-light' target='_blank'>Imprimer</a>" + "</td>\
                                        </tr>");
                                });


                                Swal.fire({
                                    position: 'center',
                                    icon: 'success',
                                    title: 'Paiment a été confirmé avec succes',
                                    showConfirmButton: false,
                                    timer: 2500
                                })

                            }
                        }
                    });

                }
            })
        });
    </script>