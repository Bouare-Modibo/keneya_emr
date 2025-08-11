
                <form action="{{ route('restock-item-pharmacy') }}"  method="post">@csrf 
                    <br/>          

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5 style="color:red;">Quantité</h5></label>
                        <input type="number" name="quantity" class="form-control form-control-lg" autocomplete="off"  required>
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

                    // re-stock --form
                    $(document).on('click', '.reapppharmaitemButton', function(e) {
                        e.preventDefault();
                        
                        let rid = $(this).data('id');
                        console.log('item =' + rid);
                        $('#itemiid').val(rid);

                    })

                </script>