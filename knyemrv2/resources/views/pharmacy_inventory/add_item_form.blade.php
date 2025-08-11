
                <form action="{{route('add-item-pharmacy')}}"  method="post">@csrf 
                    <br/>          
                    <div class="form-group">
                    <label for="lname" class="control-label mb-1"><h5>Type *</h5></label>
                        <select name="dosage_form_id" id="pharma_item_catid" class="form-control form-control-lg" required>
                            
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Nom *</h5></label>
                        <input type="text" name="item_name" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Prix *</h5></label>
                        <input type="number" name="price" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Prix de vente *</h5></label>
                        <input type="number" name="selling_price" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Quantité *</h5></label>
                        <input type="number" name="quantity" class="form-control form-control-lg" autocomplete="off"  required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Stock minimum *</h5></label>
                        <input type="number" name="minimum_stock" class="form-control form-control-lg" autocomplete="off"  required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Date d'expiration *</h5></label>
                        <input type="date" name="expiry_date" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Fabricant</h5></label>
                        <input type="text" name="manufacture_name" class="form-control form-control-lg" autocomplete="off" >
                    </div>

                    
                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Emplacement</h5></label>
                        <input type="text" name="item_location" class="form-control form-control-lg" autocomplete="off" >
                    </div>

                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary">
                            Valider
                        </button>
                    </div>
                </form>



                <script>

                    // add pharmacy product --form
                    $(document).on('click', '#addpharmaitem', function(e) {
                        e.preventDefault();

                        $.ajax({
                            url: '{{ route('get_pharma_icat') }}',
                            method: 'get',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                console.log(response);

                                $("#pharma_item_catid").empty();
                                $("#pharma_item_catid").append('<option hidden value=""> - Veuillez sélectionner - </option>');
                                response["cat_list"].forEach(function(service) {
                                        $("#pharma_item_catid").append('<option value="' + service["id"] + '">' + service["name"] + '</option>');   
                                });
                            }
                        });
                    })

                </script>