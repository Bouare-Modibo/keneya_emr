
            <form action="{{ route('change_passcode') }}"  method="post" onsubmit="return validateuserprofileForm()" name="myuserproForm">@csrf 

                <div class="form-group">
                    <label for="password" class="control-label mb-1"><h5>Ancien mot de passe</h5></label>
                    <input type="password" id="oldpassword" name="oldpassword" class="form-control form-control-lg" required >
                        @if($errors->has('password'))
                            <span class="text-danger">{{$errors->first('password')}}</span>
                        @endif
                    
                    <input  type="checkbox" onclick="showcode()"><b> Montrer le mot de passe</b>
                </div>

                <div class="form-group">
                    <label for="password" class="control-label mb-1"><h5>Nouveau mot de passe</h5></label>
                    <input type="password" id="newpassword" name="newpassword" class="form-control form-control-lg" required >
                        @if($errors->has('password'))
                            <span class="text-danger">{{$errors->first('password')}}</span>
                        @endif
                   
                    <input  type="checkbox" onclick="showcodenew()"><b> Montrer le mot de passe</b>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="control-label mb-1"><h5>Confirm nouveau mot de passe</h5></label>
                    <input type="password" name="confirm_password" class="form-control form-control-lg" required >
                        @if($errors->has('confirm_password'))
                            <span class="text-danger">{{$errors->first('confirm_password')}}</span>
                        @endif
                </div>
                <input type="hidden" id="user_id" name="user_id" required>

                <br/>
                <div class="row justify-content-center">
                    <button type="submit" class="btn btn-lg btn-primary">
                        Valider
                    </button>
                </div>
            </form>

            <script>

                // change profile code --form
                $(document).on('click', '.changeprofileCode', function(e) {
                    e.preventDefault();
                    let pp_id = $(this).data('userid');
                    console.log(pp_id);
                    
                    $("#user_id").val(pp_id);

                })

                //Confirm passcode
                function validateuserprofileForm() {
					  let a = document.forms["myuserproForm"]["newpassword"].value;
					  let b = document.forms["myuserproForm"]["confirm_password"].value;
					  if (a != b) {
						alert("Les mots de passe sont differents");
						return false;
					  }
                      return false; // Bloquer le form. 
				}

                //Show Code
                function showcode() {
                    var x = document.getElementById("oldpassword");
                    if (x.type === "password") {
                        x.type = "text";
                    } else {
                        x.type = "password";
                    }
                }

                function showcodenew() {
                    var x = document.getElementById("newpassword");
                    if (x.type === "password") {
                        x.type = "text";
                    } else {
                        x.type = "password";
                    }
                }
            </script>