

<form action="{{route('dischargeapatient')}}"  method="post">@csrf 


    <div class="form-group">
        <label for="fname" class="control-label mb-1"><h5>Note (Facultatif)</h5></label>
        <textarea name="dis_coment" id="descid" cols="59" rows="3"></textarea>
    </div>

      <input type="hidden" id="addid"  name="record_id" required>

      <br/>
      <div class="row justify-content-center">
          <button type="submit" class="btn btn-lg btn-primary">
              Valider
          </button>
      </div>
  </form>


  <script>

        // take  vital signs --form
        $(document).on('click', '#dischargeButton', function(e) {
            e.preventDefault();
            let add_id = $(this).data('pid');
            console.log("<><><><><> record <><><><><>" + add_id);

            $("#addid").val(add_id);
        })

  </script>
