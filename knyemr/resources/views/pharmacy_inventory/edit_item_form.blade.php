
                <form action="{{route('edit-item-pharmacy')}}" method="post">@csrf 
                    <br/>          
                    <div class="form-group">
                    <label for="lname" class="control-label mb-1"><h5>Catégorie</h5></label>
                        <select name="dosage_form_id" id="pharma_item_catidedit" class="form-control form-control-lg" required>
                            
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Nom</h5></label>
                        <input type="text" id="itemnameid" name="item_name" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Prix</h5></label>
                        <input type="number" id="itempriceid" name="price" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Prix de vente</h5></label>
                        <input type="number" id="itemsellpriceid" name="selling_price" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Quantité</h5></label>
                        <input type="number" id="quantid" name="quantity" class="form-control form-control-lg" autocomplete="off"  required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Fabricant</h5></label>
                        <input type="text" id="manunameid" name="manufacture_name" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Stock minimum</h5></label>
                        <input type="number" id="minstockid" name="minimum_stock" class="form-control form-control-lg" autocomplete="off"  required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Emplacement</h5></label>
                        <input type="text" id="itemlocid" name="item_location" class="form-control form-control-lg" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Date d'expiration</h5></label>
                        <input type="date" id="expirydateid" name="expiry_date" class="form-control form-control-lg" autocomplete="off" required>
                    </div>
                    <input type="hidden" id="itemiid" name="item_id">

                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary">
                            Valider
                        </button>
                    </div>
                </form>



                <script>

                    // add pharmacy product --form
                    $(document).on('click', '.editpharmaitemButton', function(e) {
                        e.preventDefault();

                        let rid = $(this).data('id');
                        $('#itemiid').val(rid);

                        console.log("try and try" + rid);
                        $.ajax({
                            url: '{{ route('get_pharma_icatedit') }}',
                            method: 'get',
                            data: {
                                rid:rid,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                console.log(response["item"].item_name);

                                $('#itemnameid').val(response["item"].item_name);
                                $('#itempriceid').val(response["item"].price);
                                $('#quantid').val(response["item"].quantity);
                                $('#itemsellpriceid').val(response["item"].selling_price);
                                $('#manunameid').val(response["item"].manufacture_name);
                                $('#minstockid').val(response["item"].minimum_stock);
                                $('#itemlocid').val(response["item"].item_location);
                                $('#expirydateid').val(response["item"].expiry_date);

                                $("#pharma_item_catidedit").empty();
                                $("#pharma_item_catidedit").append('<option hidden value=""> - Veuillez sélectionner - </option>');
                                response["cat_list"].forEach(function(service) {
                                        $("#pharma_item_catidedit").append('<option value="' + service["id"] + '">' + service["name"] + '</option>');   
                                });
                            }
                        });
                    })

                </script>