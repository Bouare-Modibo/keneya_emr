
                <form action="{{ route('role_update') }}"  method="post">@csrf 
                                            
                    <div class="form-group">
                        <label for="name" class="control-label mb-1"><h5>Role (Nom)</h5></label>
                        <input type="text" id="name" name="name" class="form-control form-control-lg" required >
                            @if($errors->has('name'))
                                <span class="text-danger">{{$errors->first('name')}}</span>
                            @endif
                    </div>

                    <input type="hidden" id="role_id" name="role_id" required>

                    <br/>
                    <div class="row justify-content-center">
                        <button type="submit" class="btn btn-lg btn-primary">
                            Modifier
                        </button>
                    </div>
                </form>


                <script>

                // edit a role --form
                $(document).on('click', '.edituserroleButton', function(e) {
                    e.preventDefault();
                    let r_id = $(this).data('id');
                    let r_name = $(this).data('name');

                    $("#role_id").val(r_id); 
                    $("#name").val(r_name); 
                    console.log(r_id);

                })
            </script>