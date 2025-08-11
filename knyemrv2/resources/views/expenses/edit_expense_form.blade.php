
    <form action="{{ route('edit-depense') }}"  method="post">@csrf 
                                            
        <div class="form-group">
            <label for="fname" class="control-label mb-1"><h5>Motif</h5></label>
            <input type="text" id="desc_exid" name="desc" class="form-control form-control-lg" required >
        </div>

        <div class="form-group">
            <label for="fname" class="control-label mb-1"><h5>Montant</h5></label>
            <input type="number" id="amount_exid" name="amount" class="form-control form-control-lg" required >
        </div>


        <div class="form-group">
            <label for="gender" class="control-label mb-1"><h5>Categorie</h5></label>
            <select name="category" id="" class="form-control form-control-lg" required>
                <option value="">-- Sélectionner une catégorie --</option>
                <option value="Renouvelable">Renouvelable</option>
                <option value="Non Renouvelable">Non Renouvelable</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <input type="hidden" id="exid_id" name="exid" class="form-control form-control-lg" required >
        <br/>
        <div class="row justify-content-center">
            <button id="add_new_service_btn" type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>
    </form>


                <script>

                // edit a patient --form
                $(document).on('click', '.editexpenseButton', function(e) {
                    e.preventDefault();
                    let ex_id = $(this).data('id');
                    let desc = $(this).data('desc');
                    let amount = $(this).data('amount');
                    console.log(ex_id);

                    $("#exid_id").val(ex_id);
                    $("#desc_exid").val(desc); 
                    $("#amount_exid").val(amount);

                })
            </script>