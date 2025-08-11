    <table class="table table-hover">
        <tbody>
                <tr>
                    <td style="background-color:rgba(110, 129, 149, 0.96);color:#fbfbff"><b>Note</b></td>
                    <td style="background-color:rgba(251, 251, 255, 0.96);color:#000000"><p id='dis-note'></p></td>
                </tr>
        </tbody>
    </table>

    <script>

                // show discharged note
                $(document).on('click', '#dischargenoteButton', function(e) {
                    e.preventDefault();
                    let rec_id = $(this).data('pid');

                    console.log("id value is bellow");
                    console.log(rec_id);

                    $.ajax({
                        url: '{{ route('get_dis_note') }}',
                        method: 'get',
                        data: {
                            id: rec_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            document.getElementById('dis-note').innerText = response;
                        }
                    });
                });

    </script>