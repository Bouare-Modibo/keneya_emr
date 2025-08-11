
        <form action="{{ route('user_update') }}"  method="post" onsubmit="return validateuserForm()" name="myuserForm">@csrf 
                                        
            <div class="form-group">
                <label for="name" class="control-label mb-1"><h5>Prénom et Nom</h5></label>
                <input type="text" id="name" name="name" class="form-control form-control-lg" required >
                    @if($errors->has('name'))
                        <span class="text-danger">{{$errors->first('name')}}</span>
                    @endif
            </div>

            <div class="form-group">
                <label for="username" class="control-label mb-1"><h5>Nom d'utilisateur</h5></label>
                <input type="text" id="username" name="username" class="form-control form-control-lg" required >
                    @if($errors->has('username'))
                        <span class="text-danger">{{$errors->first('username')}}</span>
                    @endif
            </div>

            <div class="form-group">
                <label for="email" class="control-label mb-1"><h5>Email</h5></label>
                <input type="email" id="email" name="email" class="form-control form-control-lg" required >
                    @if($errors->has('email'))
                        <span class="text-danger">{{$errors->first('email')}}</span>
                    @endif
            </div>

            <div class="form-group">
                <label for="user_role" class="control-label mb-1"><h5>Role</h5></label>
                <select name="user_role_edit" id="user_role_edit" class="form-control form-control-lg" required>

                </select>
            </div>
            <input type="hidden" id="user_id" name="user_id" required>

            <div class="row justify-content-center">
                <button type="submit" class="btn btn-lg btn-primary">
                    Valider
                </button>
            </div>
        </form>


        <script>
            // edit a patient --form
            $(document).on('click', '.edituserButton', function(e) {
                e.preventDefault();
                let u_id = $(this).data('id');
                console.log(u_id);

                $.ajax({
                    url: '{{ route('user_edit') }}',
                    method: 'get',
                    data: {
                        id: u_id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response["user_role_data"]);
                        $("#name").val(response["user"].name); 
                        $("#username").val(response["user"].user_name); 
                        $("#email").val(response["user"].email);
                        $("#user_id").val(response["user"].id);

                        $("#user_role_edit").empty();
                        $("#user_role_edit").append('<option value=""> - Veuillez sélectionner un role - </option>');
                        response["user_role_data"].forEach(function(service) {
                                $("#user_role_edit").append('<option value="' + service["id"] + '">' + service["name"]  + '</option>');
                        });
                    }
                });
            })
        </script>