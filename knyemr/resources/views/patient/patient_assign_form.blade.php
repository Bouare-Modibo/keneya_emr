
                <form action="{{ route('assign_patient') }}"  method="post">@csrf 
                    <h2>Choisissez un service</h2>   
                    <br/>          
                    <div class="form-group">
                        <label for="pay_type" class="control-label mb-1"><h5 id='replace-pay_type' style="color:red"> </h5></label>
                        <select name="assign_patient_consultation" id="assign_patient_consultation" class="form-control form-control-lg" required>
                            
                        </select>
                    </div>
                    <input type="hidden" id="as_patient_id" name="patient_id">
                    <input type="hidden" id="as_pay_type" name="pay_type">
                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary">
                            Valider
                        </button>
                    </div>
                </form>