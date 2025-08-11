

<form action="{{route('admitapatient')}}"  method="post">@csrf 

        <div class="form-group">
            <label for="fname" class="control-label mb-1"><h5>Nombre de jour (Approximative)*</h5></label>
            <input type="number"  name="ad_days" class="form-control form-control-md" required>
        </div>

        <div class="form-group">
            <label for="fname" class="control-label mb-1"><h5>Note (Facultatif)</h5></label>
            <textarea name="ad_coment" id="descid" cols="59" rows="3"></textarea>
        </div>

      <input type="hidden" id="patientid" name="patient_id">

      <br/>
      <div class="row justify-content-center">
          <button type="submit" class="btn btn-lg btn-primary">
              Valider
          </button>
      </div>
  </form>


  <script>

        // take  vital signs --form
        $(document).on('click', '#newadmissionButton', function(e) {
            e.preventDefault();
            let p_id = $(this).data('pid');

            $("#patientid").val(p_id);
        })

  </script>
