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
     <h2 id="replace-patient-namelab">Patient</h2>
     <br/><br/>
    <table id="labsList" class="table myTable openlabstable">

            <thead>
                <tr>
                    <th>Service</th>
                    <th>Paiement</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            </tbody>

    </table>

    <p id='pre_labs' ></p>

    <script>
        $(document).on('click', '.openLabs', function(e) {
            e.preventDefault();
            let id = $(this).attr('id');
            let btn4 = "<a href=\"patient-labs-upload/"+id+"\" class=\"btn btn-sm btn-danger\">Charger ou Voir Resultats</a>";
            

            console.log("id value is bellow");
            console.log(id);
            $.ajax({
                url: '{{ route('patient_labs_show') }}',
                method: 'get',
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response.labs);
                    $('#labsList tbody').empty();
                    $('#labsList tbody').html('');

                    $.each(response.labs, function (key, value) {
                        $('#labsList').append("<tr>\
                            <td>" + value.name + "</td>\
                            <td>" + value.payment_method + "</td>\
                            <td>" + value.created_at + "</td>\
                            <td>" + "<span class=\" badge " + (value.upload_status ? "badge-success" : "badge-danger") + "\">" + (value.upload_status ? "Resultat Disponible" : "Encours") + "</td>\
                            </tr>");
                    })

                    document.getElementById('replace-patient-namelab').innerText = response.patientName["fname"] + " " + response.patientName["lname"];

                    document.getElementById('pre_labs').innerHTML = btn4;
                }   
                
            });
        })
    </script>