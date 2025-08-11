
    <form id="addpatientform" name="addpatientform2" action="{{ route('patient_create') }}"  method="post">@csrf 
    
      <!-- this is for ajax validation error message  <div class="errorMsgContainer">

        </div> -->
    
        <div class="form-group">
            <label for="fname" class="control-label mb-1"><h5>Prénom</h5></label>
            <input type="text" name="fname" class="form-control form-control-lg" required="required" >
                @if($errors->has('fname'))
                    <span class="text-danger">{{$errors->first('fname')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="lname" class="control-label mb-1"><h5>Nom</h5></label>
            <input type="text" name="lname" class="form-control form-control-lg" required>
                @if($errors->has('lname'))
                    <span class="text-danger">{{$errors->first('lname')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="age" class="control-label mb-1"><h5>Numéro</h5></label>
            <input type="number" name="number" value="74264515" class="form-control form-control-lg" required>
                @if($errors->has('number'))
                    <span class="text-danger">{{$errors->first('number')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="gender" class="control-label mb-1"><h5>Sexe</h5></label>
            <select name="gender" id="select" class="form-control form-control-lg" required>
                <option hidden value="">Select</option>
                <option value="Homme">Homme</option>
                <option value="Femme">Femme</option>
            </select>
        </div>

        <div class="form-group">
            <label for="gender" class="control-label mb-1"><h5>Date de naissance</h5></label>
            <input type="date" name="dateofb" data-date-format="DD MMMM YYYY" class="form-control form-control-lg">
        </div>

        <div class="form-group">
            <label class="control-label mb-1"><h5>Mode de paiement</h5></label>
        </div>
        <div class="form-check" style="display:-webkit-inline-box;" >
            <input class="control-label mb-1" type="radio" name="payment_method" id="payment_methodliquide" value="Liquide" required />
            <h5 style="margin-right:10px; margin-left: 5px;">Liquide</h5>

            <input class="control-label mb-1" type="radio" name="payment_method" id="payment_methodassurance" value="Assurance" />
            <h5 style="margin-right:10px; margin-left: 5px;">Assurance</h5>

        </div>

        <div class="form-group" id="ins_div" style="display:none;" >
            <br>
            <label for="insurance_type" class="control-label mb-1"><h5 style="color:red" >Type d'assurance</h5></label>
            <select  name="insurance_type" id="select_type_insurance" class="form-control form-control-lg" required disabled>
                <option value="" hidden  >Selectionner Assurance</option>
                <option value="Cash" >Gold</option>
                <option value="Insurance">Premium</option>
                <option value="Corporate">Silver</option>
            </select>
            <br>
            <label for="card_number" class="control-label mb-1"><h5 style="color:red">Numéro de carte</h5></label>
            <input type="text" id="card_number" name="card_number" class="form-control form-control-lg" required disabled/>
        </div>

        <div class="form-group">
            <label for="email" class="control-label mb-1"><h5>E-mail</h5></label>
            <input type="email" name="email" class="form-control form-control-lg">
                @if($errors->has('email'))
                    <span class="text-danger">{{$errors->first('email')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="address" class="control-label mb-1"><h5>Adresse</h5></label>
            <input type="text" name="address"  class="form-control form-control-lg" required>
                @if($errors->has('address'))
                    <span class="text-danger">{{$errors->first('address')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="urgent_name" class="control-label mb-1"><h5>Nom d'urgence</h5></label>
            <input type="text" name="urgent_name" class="form-control form-control-lg" required>
                @if($errors->has('urgent_name'))
                    <span class="text-danger">{{$errors->first('urgent_name')}}</span>
                @endif
        </div>

        <div class="form-group">
            <label for="urgent_number" class="control-label mb-1"><h5>Numéro d'urgence</h5></label>
            <input type="number" name="urgent_number" class="form-control form-control-lg" required>
                @if($errors->has('urgent_number'))
                    <span class="text-danger">{{$errors->first('urgent_number')}}</span>
                @endif
        </div>

        <br/>
        <div class="row justify-content-center">
            <button id="add_new_patient_btn" type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>
    </form>


 <!--   <script>
      /* $(document).on('click', '#add_new_patient_btn', function(e) {
            e.preventDefault();
            let fn = document.forms["addpatientform2"]["lname"].value;
            let ln = document.forms["addpatientform2"]["fname"].value;
            let num = document.forms["addpatientform2"]["number"].value;
            let sexe = document.forms["addpatientform2"]["gender"].value;
            let dof = document.forms["addpatientform2"]["dateofb"].value;
            let paymet = document.forms["addpatientform2"]["payment_method"].value;
            let ins_type = document.forms["addpatientform2"]["insurance_type"].value;
            let cno = document.forms["addpatientform2"]["card_number"].value;
            let email = document.forms["addpatientform2"]["email"].value;
            let address = document.forms["addpatientform2"]["address"].value;
            let ur_n = document.forms["addpatientform2"]["urgent_name"].value;
            let ur_num = document.forms["addpatientform2"]["urgent_number"].value;

            if (paymet === "Liquide"){

            }else if (paymet === "Liquide"){
                console.log("Assurance");
                if (ins_type==="" || cno ===""){
                    alert("Fournir des informations sur l'assurance");
                    return false;
                }
            }else{
                console.log("Veuillez selectionner un moyende paiement");
            }

            console.log("name:" + fn + ln);
            console.log("name:" + dof);
            // serialize the form data and send it to the server
            //var formData = $('#addpatientform').serialize();

            console.log("all:" + formData["email"]);
           $.ajax({
                url: '{{ route('add.patient') }}',
                method: 'post',
                data: {
                    fname: fn,
                    lname: ln,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    //console.log(response);
                    if(response.status =="success"){
                        $('#exampleModal').modal('hide');
                        $('#addpatientform')[0].reset();
                        $('.tablepatients').load(location.href+' .tablepatients');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Patient a été ajouté avec succes',
                            showConfirmButton: false,
                            timer: 2500
                        })
                       
                    }else{
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: "Quelque chose s'est mal passé (Contactez le fournisseur)"
                        })
                    }
                },
                error:function(err) {
                    //console.log(response);
                    let error = err.responseJSON;
                    $.each(error.errors, function(index, value){
                        $('.errorMsgContainer').append('<span class="text-danger">'+value+'</span>'+'<br/>');
                    });

                }

            }); 
        }) */
    </script> -->

    <script>
        const paymentMethod = document.getElementById("payment_methodliquide");
        paymentMethod.onclick = function() {
            console.log("Hello Cash payment1");
            var a = document.getElementById("select_type_insurance");
            var b = document.getElementById("card_number");
            var c = document.getElementById("ins_div");
            c.style.display = "none";
            b.disabled = true;
            a.disabled = true;
        };

        const paymentMethod2 = document.getElementById("payment_methodassurance");
        paymentMethod2.onclick = function() {
            console.log("Hello Insurance payment2");
            var a = document.getElementById("select_type_insurance");
            var b = document.getElementById("card_number");
            var c = document.getElementById("ins_div");
            c.style.display = "block";
            b.disabled = false;
            a.disabled = false;
        };
    </script>