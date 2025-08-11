<form action="{{route('nurse-update-sv')}}"  method="post">@csrf 

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Pouls</h5></label>
                <input type="text" id="pulse" name="pulse" class="form-control form-control-lg" size="30px" required>
            </div>

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Fréquence Respiratoire</h5></label>
                <input type="text" id="respiratory_rate" name="respiratory_rate" class="form-control form-control-lg" required>
            </div>

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Température</h5></label>
                <input type="text" id="temperature" name="temperature" class="form-control form-control-lg" required="required" >
            </div>
        </div>

        <div class="col-md-6">

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Poid</h5></label>
                <input type="text" id="editpoid" name="poid" class="form-control form-control-lg" required="required" >
            </div>

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Tension artérielle</h5></label>
                <input type="text" id="blood_pressure" name="blood_pressure" class="form-control form-control-lg" >
            </div>

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Saturation en oxygène</h5></label>
                <input type="text" id="sat" name="saturation" class="form-control form-control-lg" >
            </div>
        </div>

    </div>
            <input type="hidden" id="vs_id" name="vs_id">

            <div class="form-group">
                <label for="fname" class="control-label mb-1"><h5>Commentaire</h5></label>
                <textarea name="vs_complain" id="vs_complain" cols="57" rows="3"></textarea>
            </div>


            <br/>
            <div class="row justify-content-center">
                <button id="add_new_patient_btn" type="submit" class="btn btn-lg btn-primary">
                    Valider
                </button>
            </div>

  </form>

            <!-- Edit Vitals -->
            <script>
                $(document).on('click', '.editvsButton', function(e) {
                    e.preventDefault();
                    let vid = $(this).data('vid');
                    let vp = $(this).data('vp');
                    let vtemp = $(this).data('vtemp');
                    let epoid = $(this).data('vpoid');
                    let vrrate = $(this).data('vrrate');
                    let vsat = $(this).data('vsat');
                    let vbp = $(this).data('vbp');
                    let vpname = $(this).data('vpname');
                    let complain = $(this).data('complain');

                    console.log("name:"+ vsat)
                    $("#vs_id").val(vid); 
                    $("#pulse").val(vp);
                    $("#temperature").val(vtemp);
                    $("#editpoid").val(epoid);
                    $("#respiratory_rate").val(vrrate);
                    $("#sat").val(vsat);
                    $("#blood_pressure").val(vbp);
                    $("#vs_complain").val(complain);
                });
            </script>
            <!-- Edit Vitals End -->