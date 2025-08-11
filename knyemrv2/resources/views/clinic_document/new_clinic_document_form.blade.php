    <style>

        .my-custom-form {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 8px;
        }

        textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }

        button {
            padding: 10px 20px;
            font-size: 1.2rem;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
        
    </style>



<form action="{{route('new-clinic-document')}}"  method="post" class="my-custom-form">@csrf 

      <div class="form-group">
          <label for="sysmptoms" class="control-label mb-1"><h5>Motif de Consultation / Histoire des Symptômes ou Maladie*</h5></label>
          <textarea name="sysmptoms" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="" class="control-label mb-1"><h5>Hypothèse Diagnostic*</h5></label>
          <textarea name="hypothese_diagnostic" id="" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="clinic_exams" class="control-label mb-1"><h5>Examen Complémentaire</h5></label>
          <textarea name="clinic_exams" id="descid" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="diagnostic_retenu" class="control-label mb-1"><h5>Diagnostic Retenu</h5></label>
          <textarea name="diagnostic_retenu" id="descid" cols="57" rows="3" required></textarea>
      </div>

      <div class="form-group">
          <label for="treatment_plans" class="control-label mb-1"><h5>Plans de traitement</h5></label>
          <textarea name="treatment_plans" id="descid" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="direct_question" class="control-label mb-1"><h5>Questions directe</h5></label>
          <textarea name="direct_question" id="descid" cols="57" rows="3"></textarea>
      </div>

      <div class="form-group">
          <label for="suivi" class="control-label mb-1"><h5>Suivi</h5></label>
          <textarea name="suivi" id="descid" cols="57" rows="3"></textarea>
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

        $(document).on('click', '#newadmissionButton', function(e) {
            e.preventDefault();
            let p_id = $(this).data('pid');
            console.log("<><><><><> patient <><><><><>" + p_id);

            $("#patientid").val(p_id);
        })

  </script>
