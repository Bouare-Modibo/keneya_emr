

    <style>

        .select2-container--default .select2-selection--multiple {
            background-color: white;
            /* border: 1px solid #aaa ! important; */
            border-radius: 4px;
            cursor: text;
            padding-bottom: 5px;
            padding-right: 5px;
            position: relative;
            width: 460px;
            /* display: flex;
            justify-content: center;
            align-items: center; */
        }

    </style>
    
    <form action="{{ route('insertlabs') }}"  method="post">@csrf 
        <h2>Choisissez un service</h2>   
        <br/>          
        <div class="form-group">
            <label for="requestlab_forp" class="control-label mb-1"><h5 id='replace-pay_type' style="color:red"> </h5></label>
            <br>
            <select class="form-control-lg myselect" name="lab_id[]" id="requestlab_forp" multiple="multiple" required>
                
            </select>
        </div>
        <input type="hidden" id="patientid" name="patient_id">
        <br/>
        <div class="row justify-content-center">
            <button id="" type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>
    </form>


