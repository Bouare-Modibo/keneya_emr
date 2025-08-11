
                <form action="{{ route('add.aservice') }}"  method="post">@csrf 
                                            
                    <div class="form-group">
                        <label for="fname" class="control-label mb-1"><h5>Service (Nom)</h5></label>
                        <input type="text" name="fname" class="form-control form-control-lg" required >
                            @if($errors->has('fname'))
                                <span class="text-danger">{{$errors->first('fname')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="price" class="control-label mb-1"><h5>Prix</h5></label>
                        <input type="text" name="price" class="form-control form-control-lg" required>
                            @if($errors->has('price'))
                                <span class="text-danger">{{$errors->first('price')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="insurance" class="control-label mb-1"><h5>Assurance</h5></label>
                        <input type="text" name="insurance" class="form-control form-control-lg" required>
                            @if($errors->has('insurance'))
                                <span class="text-danger">{{$errors->first('insurance')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="corp" class="control-label mb-1"><h5>Entreprise</h5></label>
                        <input type="text" name="corp" class="form-control form-control-lg" required>
                            @if($errors->has('corp'))
                                <span class="text-danger">{{$errors->first('corp')}}</span>
                            @endif
                    </div>


                    <div class="form-group">
                        <label for="gender" class="control-label mb-1"><h5>Type de Service</h5></label>
                        <select name="service_category_add_ser" id="service_category_add_ser" class="form-control form-control-lg" required>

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

                // create  a service --form
                $(document).on('click', '#add_a_serviceButton', function(e) {
                    e.preventDefault();
                    console.log("Yeahhhhh");

                    $.ajax({
                        url: '{{ route('add.aserviceform') }}',
                        method: 'get',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response["cat_ser"]);

                            $("#service_category_add_ser").empty();
                            $("#service_category_add_ser").append('<option value=""> - Veuillez sélectionner un type - </option>');
                            response["cat_ser"].forEach(function(service) {
                                    $("#service_category_add_ser").append('<option value="' + service["id"] + '">' + service["cat_name"]  + '</option>');
                            });
                        }
                    });
                })
            </script>