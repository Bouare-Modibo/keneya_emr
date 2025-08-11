


<form action="{{ route('nurse-create-sv') }}" method="post">@csrf
    <div class="row">
        <div class="col-md-6">

            <div class="form-group">
                <label for="temperature" class="control-label mb-1"><h5>Température*</h5></label>
                <input type="text" name="temperature" class="form-control form-control-lg" required="required">
            </div>

            <div class="form-group">
                <label for="respiratory_rate" class="control-label mb-1"><h5>Fréquence Respiratoire</h5></label>
                <input type="text" name="respiratory_rate" class="form-control form-control-lg" required>
            </div>

            <div class="form-group">
                <label for="pulse" class="control-label mb-1"><h5>Pouls</h5></label>
                <input type="text" name="pulse" class="form-control form-control-lg" required>
            </div>

        </div>

        <div class="col-md-6">

            <div class="form-group">
                <label for="temperature" class="control-label mb-1"><h5>Poid*</h5></label>
                <input type="text" name="poid" class="form-control form-control-lg" required="required">
            </div>

            <div class="form-group">
                <label for="blood_pressure" class="control-label mb-1"><h5>Tension artérielle</h5></label>
                <input type="text" name="blood_pressure" class="form-control form-control-lg">
            </div>

            <div class="form-group">
                <label for="saturation" class="control-label mb-1"><h5>Saturation en oxygène</h5></label>
                <input type="text" name="saturation" class="form-control form-control-lg">
            </div>


        </div>
    </div>

    <div class="form-group">
        <label for="vs_complain" class="control-label mb-1"><h5>Commentaire</h5></label>
        <textarea name="vs_complain" id="vs_complain" class="form-control" cols="57" rows="3"></textarea>
    </div>

    <input type="hidden" id="vs_patient_id" name="patient_id">

    <div class="row justify-content-center">
        <button id="add_new_patient_btn" type="submit" class="btn btn-lg btn-primary">
            Valider
        </button>
    </div>
</form>



  <script>

        // take  vital signs --form
        $(document).on('click', '.takevsButton', function(e) {
            e.preventDefault();
            //let id = $(this).attr('pid');
            let id = $(this).data('pid');

            console.log("id value:" + id);
            $("#vs_patient_id").val(id);
        })


        $(document).on('click', '.takevsbutton4efol', function(e) {
            e.preventDefault();
            //let id = $(this).attr('pid');
            let id = $(this).data('pid');

            console.log("id value:" + id);
            $("#vs_patient_id").val(id);
        })

  </script>