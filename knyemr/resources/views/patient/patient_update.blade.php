
                <form action=""  method="post" id="patientUpdateform">@csrf 
                                            
                    <div class="form-group">
                        <label for="fname" class="control-label mb-1"><h5>Prénom</h5></label>
                        <input type="text" id="fname" name="upfname" class="form-control form-control-lg" required >
                            @if($errors->has('fname'))
                                <span class="text-danger">{{$errors->first('fname')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="lname" class="control-label mb-1"><h5>Nom</h5></label>
                        <input type="text" id="lname" name="uplname" class="form-control form-control-lg" required>
                            @if($errors->has('lname'))
                                <span class="text-danger">{{$errors->first('lname')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="age" class="control-label mb-1"><h5>Numero</h5></label>
                        <input type="text" id="number" name="number"  class="form-control form-control-lg" required>
                            @if($errors->has('number'))
                                <span class="text-danger">{{$errors->first('number')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="gender" class="control-label mb-1"><h5>Sexe</h5></label>
                        <select name="gender" id="gender" class="form-control form-control-lg" required>
                            <option>Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pay_type" class="control-label mb-1"><h5>Mode de paiement</h5></label>
                        <select name="pay_type" id="pay_type" class="form-control form-control-lg" required>
                            <option >Select</option>
                            <option value="Liquide" selected>Liquide</option>
                            <option value="Insurance">Insurance</option>
                            <option value="Corporate">Corporate</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="email" class="control-label mb-1"><h5>E-mail</h5></label>
                        <input type="email" id="email" name="email"  class="form-control form-control-lg">
                            @if($errors->has('email'))
                                <span class="text-danger">{{$errors->first('email')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="address" class="control-label mb-1"><h5>Addresse</h5></label>
                        <input type="text" id="address" name="address"  class="form-control form-control-lg" required>
                            @if($errors->has('address'))
                                <span class="text-danger">{{$errors->first('address')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="urgent_name" class="control-label mb-1"><h5>Nom d'urgence</h5></label>
                        <input type="text" id="urgent_name" name="urgent_name" class="form-control form-control-lg" required>
                            @if($errors->has('urgent_name'))
                                <span class="text-danger">{{$errors->first('urgent_name')}}</span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="urgent_number" class="control-label mb-1"><h5>Numéro d'urgence</h5></label>
                        <input type="text" id="urgent_number" name="urgent_number"  class="form-control form-control-lg" required>
                            @if($errors->has('urgent_number'))
                                <span class="text-danger">{{$errors->first('urgent_number')}}</span>
                            @endif
                    </div>
                    <input type="hidden" id="patient_id" name="uppatient_id">

                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary">
                            Modifier
                        </button>
                    </div>
                    
                </form>


                <script>

                    $(document).on('click', '.update_patient_form', function(e) {
                        e.preventDefault();
                        let id = $(this).data('id');
                        let lname = $(this).data('fn');
                        let fname = $(this).data('ln');
                        console.log("see that: " + lname)

                        $("#upfname").val(lname); 
                        $("#uplname").val(fname); 
                        $("#gender").val(lname); 
                        $("#number").val(lname); 
                        $("#pay_type").val(lname); 
                        $("#address").val(lname); 
                        $("#email").val(lname);    
                        $("#urgent_name").val(lname);
                        $("#urgent_number").val(lname);
                        $("#uppatient_id").val(id);
                    });
                </script>

                <td>
                <a href = "" 
                id="editButton" 
                class="btn btn-success update_patient_form" 
                data-toggle="modal" 
                data-target="#patientUpdate"
                data-id = "{{ $patient->id }}" 
                data-fn = "{{ $patient->fname }}" 
                data-ln = "{{ $patient->lname }}" > 
                <i class="nav-icon i-Pen-2 "></i>
                </a>

                </td>