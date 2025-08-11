
                <form action="{{ route('service_update') }}"  method="post">@csrf 
                                            
                    <div class="form-group">
                        <label for="fname" class="control-label mb-1"><h5>Service (Nom)</h5></label>
                        <input type="text" id="fname" name="fname" class="form-control form-control-lg" required >
                            @if($errors->has('fname'))
                                <span class="text-danger">{{$errors->first('fname')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="price" class="control-label mb-1"><h5>Prix</h5></label>
                        <input type="text" id="price" name="price" class="form-control form-control-lg" required>
                            @if($errors->has('price'))
                                <span class="text-danger">{{$errors->first('price')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="insurance" class="control-label mb-1"><h5>Assurance</h5></label>
                        <input type="text" id="insurance" name="insurance" class="form-control form-control-lg" required>
                            @if($errors->has('insurance'))
                                <span class="text-danger">{{$errors->first('insurance')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="corp" class="control-label mb-1"><h5>Entreprise</h5></label>
                        <input type="text" id="corp" name="corp" class="form-control form-control-lg" required>
                            @if($errors->has('corp'))
                                <span class="text-danger">{{$errors->first('corp')}}</span>
                            @endif
                    </div>

                    <input type="hidden" id="service_id" name="service_id" required>


                    <div class="form-group">
                        <label for="gender" class="control-label mb-1"><h5>Type de Service</h5></label>
                        <select name="service_category_edit_ser" id="service_category_edit_ser" class="form-control form-control-lg" required>

                        </select>
                    </div>


                    <br/>
                    <div class="row justify-content-center">
                        <button id="add_new_service_btn" type="submit" class="btn btn-lg btn-primary">
                            Valider
                        </button>
                    </div>
                </form>


                <script>

                // edit a patient --form
                $(document).on('click', '.editserviceButton', function(e) {
                    e.preventDefault();
                    let s_id = $(this).data('id');
                    console.log(s_id);

                    $.ajax({
                        url: '{{ route('service_edit') }}',
                        method: 'get',
                        data: {
                            id: s_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            $("#fname").val(response["service"].name); 
                            $("#price").val(response["service"].price); 
                            $("#insurance").val(response["service"].insurance); 
                            $("#corp").val(response["service"].corporate); 
                            $("#service_id").val(response["service"].id);

                            $("#service_category_edit_ser").empty();
                            $("#service_category_edit_ser").append('<option value=""> - Veuillez sélectionner un type service - </option>');
                            response["cat_ser"].forEach(function(service) {
                                    $("#service_category_edit_ser").append('<option value="' + service["id"] + '">' + service["cat_name"]  + '</option>');
                            });
                        }
                    });
                })
            </script>