  <form action="{{route('edit-clinic-document')}}"  method="post" class="my-custom-form">@csrf 

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Motif de Consultation / Histoire des Symptômes ou Maladie</h5></label>
          <textarea id="sysmptomsid" name="sysmptoms" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="" class="control-label mb-1"><h5>Hypothèse Diagnostic</h5></label>
          <textarea name="hypothese_diagnostic" id="hypothese_diagnosticid" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Examen Complémentaire</h5></label>
          <textarea name="clinic_exams" id="clinic_examsid" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="diagnostic_retenu" class="control-label mb-1"><h5>Diagnostic Retenu</h5></label>
          <textarea name="diagnostic_retenu" id="diagnostic_retenuid" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Plans de traitement</h5></label>
          <textarea name="treatment_plans" id="treatment_plansid" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="fname" class="control-label mb-1"><h5>Questions directe</h5></label>
          <textarea name="direct_question" id="direct_questionid" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="suivi" class="control-label mb-1"><h5>Suivi</h5></label>
          <textarea name="suivi" id="suiviid" cols="57" rows="3"></textarea>
      </div>

      <input type="hidden" id="recordid" name="record_id">

      <br/>
      <div class="row justify-content-center">
          <button type="submit" class="btn btn-lg btn-primary">
              Valider
          </button>
      </div>
  </form>


  <script>

        $(document).on('click', '#editcdocumentButton', function(e) {
            e.preventDefault();
            let r_id = $(this).data('rid');
            $("#recordid").val(r_id);
            console.log(r_id);

                    $.ajax({
                        url: '{{ route('get_cd') }}',
                        method: 'get',
                        data: {
                            id: r_id,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log(response);
                            
                            $("#treatment_plansid").val(response.treatment_plans);
                            $("#clinic_examsid").val(response.clinic_exams);
                            $("#sysmptomsid").val(response.sysmptoms);
                            $("#direct_questionid").val(response.direct_question);

                            $("#hypothese_diagnosticid").val(response.hypothese_diagnostic);
                            $("#diagnostic_retenuid").val(response.diagnostic_retenu);
                            $("#suiviid").val(response.suivi);
                        }
                    });
        })

  </script>
