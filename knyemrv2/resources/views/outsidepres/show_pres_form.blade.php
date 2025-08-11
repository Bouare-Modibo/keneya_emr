        <style>
                .van-search {
                    position: right!important;
                    width: 30%;
                }

                .leftone_modibo{
                    text-align: left!important;
                }

                .section_section_modibo {
                    border: 1px solid #ccc;
                    padding: 10px;
                    margin-bottom: 20px;
                }

                .grid-container_modibo {
                    display: grid;
                    align-content: space-evenly;
                    grid-template-columns: auto auto auto;
                    gap: 10px;
                    background-color: #FFF;
                    }

                .grid-container_modibo > div {
                    background-color: rgba(255, 255, 255, 0.8);
                    text-align: left;
                    padding: 20px 1px;
                    font-size: 15px;
                }
        </style>
   
        <table class="table table-hover">
            <tbody>
                <h3 id="sv_p_name">Patient: </h3>
                <section class="section_section_modibo">
                    <header>
                        <div class="grid-container_modibo">

                            <div>
                                <b id="contentid"></b>
                            </div>
                        
                        </div>
                    </header>
                </section>
            </tbody>
        </table>


        <script>

            // show a out side pres
            $(document).on('click', '#showoutsidepres', function(e) {
                e.preventDefault();
                let pid = $(this).attr('presid');

                console.log("id value is bellow");
                console.log(pid);

                $.ajax({
                    url: '{{ route('outsidepres_show') }}',
                    method: 'get',
                    data: {
                        id: pid,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // console.log(response.prescription);
                        document.getElementById('contentid').innerText = response.prescription;
                        document.getElementById('sv_p_name').innerText = "Patient: " + response.patient_name;
                    }
                });
            })
        </script>