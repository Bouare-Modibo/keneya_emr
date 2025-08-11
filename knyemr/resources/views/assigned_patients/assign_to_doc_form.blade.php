
                <form action="{{ route('assign_patient_first_validate')}}"  method="post">@csrf    
                    <br/>          
                    <div class="form-group">
                        <label for="pay_type" class="control-label mb-1"><h5 id="p_name" style="color:#722F37">Choisissez un docteur pour</h5></label>
                        <select name="assign_to_doc" id="assign_to_docid" class="form-control form-control-lg" required>
                            
                        </select>
                    </div>
                    <input type="hidden" id="as_patient_id" name="patient_id">
                    <input type="hidden" id="as_record_id" name="record_id">
                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary">
                            Valider
                        </button>
                    </div>
                </form>

            
            <script>
                // assign a patient --form
                $(document).on('click', '#assigntodoc1Button', function(e) {
                    e.preventDefault();
                    let p_id = $(this).data('pid');
                    let record_id = $(this).data('recordid');
                    let p_name = $(this).data('pname');
                    
                    console.log("id value ");

                    $("#as_patient_id").val(p_id);
                    $("#as_record_id").val(record_id);
                    document.getElementById('p_name').innerText = "Choisissez un docteur pour " + p_name;

                    $.ajax({
                        url: '{{ route('assign_patient_doc_first') }}',
                        method: 'get',
                        success: function(response) {
                            console.log(response["doc_list"]);

                            $("#assign_to_docid").empty();
                            $("#assign_to_docid").append('<option hidden value=""> - Veuillez sélectionner un docteur - </option>');
                            response["doc_list"].forEach(function(doc) {
                                    $("#assign_to_docid").append('<option value="' + doc["id"] + '">' + doc["name"] + ' -- ' +  doc["speciality"] +'</option>');    
                            });

                        }
                    });

                })

            </script>