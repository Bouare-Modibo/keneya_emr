
        <form action="{{ route('userprofile_update') }}"  method="post" onsubmit="return validateuserForm()" name="myuserForm">@csrf 
                                        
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

            <input type="hidden" id="user_id" name="user_id" required>

            <div class="row justify-content-center">
                <button type="submit" class="btn btn-lg btn-primary">
                    Modifier
                </button>
            </div>
        </form>


        <script>
            // edit a patient --form
            $(document).on('click', '.editprofileButton', function(e) {
                e.preventDefault();
                let p_id = $(this).data('userid');
                let p_name = $(this).data('name');
                let p_username = $(this).data('username');
                let p_email = $(this).data('email');
                console.log(p_id);

                $("#name").val(p_name); 
                $("#username").val(p_username); 
                $("#email").val(p_email);
                $("#user_id").val(p_id);

            })
        </script>