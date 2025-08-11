

<form action="{{route('edit-appointment-rec')}}"  method="post">@csrf 
        <div class="form-group">
            <label for="pay_type" class="control-label mb-1"><h5 id="p_name" style="color:#722F37">Choisissez un docteur pour</h5></label>
            <select name="doc_id" id="rdv_doc" class="form-control form-control-lg" required>
                
            </select>
        </div>

      <div class="form-group">
        <label for="fname" class="control-label mb-1"><h5>Date et heure</h5></label>
        <div class="van_fd" style="display:flex!important">
            <input type="date" id="dateid" name="date" class="van_f van_f1" id="datepicker" placeholder="Date" lang="fr" required>
            <input id="datepickertime" id="timeid" type="time" name="time" class="van_f" placeholder="Heure">
        </div>
      </div>

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Note</h5></label>
          <textarea name="desc" id="descid" cols="57" rows="3"></textarea>
      </div>
      <input type="hidden" id="appt_self" name="appt_id">

      <br/>
      <div class="row justify-content-center">
          <button type="submit" class="btn btn-lg btn-primary">
              Valider
          </button>
      </div>
  </form>


  <script>

        // take  vital signs --form
        $(document).on('click', '#editapptButton', function(e) {
            e.preventDefault();
            //let id = $(this).attr('pid');
            let app_id = $(this).data('appt_id');
            let app_note = $(this).data('appt_desc');
            let app_dat = $(this).data('appt_date');
            let app_time = $(this).data('appt_time');
            let app_pname = $(this).data('appt_name');

            console.log("app_id value:" + app_id + " date value:" + app_dat);
            $("#appt_self").val(app_id);
            $("#dateid").val(app_dat);
            $("#timeid").val(app_time);
            $("#descid").val(app_note);

            document.getElementById('p_name').innerText = "Choisissez un docteur pour " + app_pname;

            $.ajax({
                url: '{{ route('assign_patient_doc_first') }}',
                method: 'get',
                success: function(response) {
                    console.log(response["doc_list"]);

                    $("#rdv_doc").empty();
                    $("#rdv_doc").append('<option hidden value=""> - Veuillez sélectionner un docteur - </option>');
                    response["doc_list"].forEach(function(doc) {
                            $("#rdv_doc").append('<option value="' + doc["id"] + '">' + doc["name"] +'</option>');    
                    });

                }
            });
        })

  </script>
