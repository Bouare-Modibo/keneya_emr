
            <form action="{{ route('create_user') }}"  method="post" onsubmit="return validateuserForm()" name="myuserForm">@csrf 
                                        
                <div class="form-group">
                    <label for="name" class="control-label mb-1"><h5>Prénom et Nom</h5></label>
                    <input type="text" name="name" class="form-control form-control-lg" required >
                        @if($errors->has('name'))
                            <span class="text-danger">{{$errors->first('name')}}</span>
                        @endif
                </div>

                <div class="form-group">
                    <label for="username" class="control-label mb-1"><h5>Nom d'utilisateur</h5></label>
                    <input type="text" name="username" class="form-control form-control-lg" required >
                        @if($errors->has('username'))
                            <span class="text-danger">{{$errors->first('username')}}</span>
                        @endif
                </div>

                <div class="form-group">
                    <label for="speciality" class="control-label mb-1"><h5 style="color:red;">Spécialité (Pour les docteurs)</h5></label>
                    <input type="text" name="speciality" class="form-control form-control-lg" placeholder="Dermatologue, Médecin Interniste, Pédiatre..."  >
                </div>

                <div class="form-group">
                    <label for="email" class="control-label mb-1"><h5>Email</h5></label>
                    <input type="email" name="email" class="form-control form-control-lg" required >
                        @if($errors->has('email'))
                            <span class="text-danger">{{$errors->first('email')}}</span>
                        @endif
                </div>

                <div class="form-group">
                    <label for="user_role" class="control-label mb-1"><h5>Role</h5></label>
                    <select name="user_role" id="user_role" class="form-control form-control-lg" required>

                    </select>
                </div>

                <div class="form-group">
                    <label for="password" class="control-label mb-1"><h5>Mot de passe</h5></label>
                    <input type="password" id="password" name="password" class="form-control form-control-lg" required >
                        @if($errors->has('password'))
                            <span class="text-danger">{{$errors->first('password')}}</span>
                        @endif
                    <br>
                    <input  type="checkbox" onclick="showcode()"><b> Montrer le mot de passe</b>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="control-label mb-1"><h5>Confirmer mot de passe</h5></label>
                    <input type="password" name="confirm_password" class="form-control form-control-lg" required >
                        @if($errors->has('confirm_password'))
                            <span class="text-danger">{{$errors->first('confirm_password')}}</span>
                        @endif
                </div>

                <br/>
                <div class="row justify-content-center">
                    <button type="submit" class="btn btn-lg btn-primary">
                        Créer
                    </button>
                </div>
            </form>

            <script>
                // create  a service --form
                $(document).on('click', '#add_a_userButton', function(e) {
                    e.preventDefault();
                    console.log("Adding User");

                    $.ajax({
                        url: '{{ route('getuserrole') }}',
                        method: 'get',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $("#user_role").empty();
                            $("#user_role").append('<option value=""> - Veuillez sélectionner un role - </option>');
                            response["user_role"].forEach(function(service) {
                                    $("#user_role").append('<option value="' + service["id"] + '">' + service["name"]  + '</option>');
                            });
                        }
                    });
                })

                //Confirm passcode
                function validateuserForm() {
					  let a = document.forms["myuserForm"]["password"].value;
					  let b = document.forms["myuserForm"]["confirm_password"].value;
					  if (a != b) {
						alert("Les mots de passe sont differents");
						return false;
					  }
				}

                //Show Code
                function showcode() {
                    var x = document.getElementById("password");
                    if (x.type === "password") {
                        x.type = "text";
                    } else {
                        x.type = "password";
                    }
                }
            </script>