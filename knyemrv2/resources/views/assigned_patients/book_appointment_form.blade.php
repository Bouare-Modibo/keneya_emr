

<form action="{{route('book-appointment')}}"  method="post">@csrf 
      
      <div class="form-group">
        <label for="fname" class="control-label mb-1"><h5>Date et heure</h5></label>
        <div class="van_fd" style="display:flex!important">
            <input type="date" name="date" class="van_f van_f1" id="datepicker" placeholder="Date" lang="fr" required>
            <input id="datepickertime" type="appttime" name="time" class="van_f" placeholder="Heure">
        </div>
      </div>

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Note</h5></label>
          <textarea name="desc" id="desc" cols="57" rows="3"></textarea>
      </div>

      <input type="hidden" id="apptpatient_id" name="patient_id">
      <input type="hidden" id="apptdoc_id" name="doc_id">

      <br/>
      <div class="row justify-content-center">
          <button type="submit" class="btn btn-lg btn-primary">
              Valider
          </button>
      </div>
  </form>


  <script>

        // take  vital signs --form
        $(document).on('click', '.takeapptButton', function(e) {
            e.preventDefault();
            //let id = $(this).attr('pid');
            let pid = $(this).data('patientid');
            let doc_id = $(this).data('docid');

            console.log("p_id value:" + pid + " doc_id value:" + doc_id);
            $("#apptpatient_id").val(pid);
            $("#apptdoc_id").val(doc_id);
        })

  </script>