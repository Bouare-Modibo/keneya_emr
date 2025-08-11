
    <form action=""  method="post" id="addcatform" name="addcatform">@csrf 
    
        <div class="errorMsgContainer_cat">

        </div>
    
        <div class="form-group">
            <label for="cat_name" class="control-label mb-1"><h5>Nom</h5></label>
            <input type="text" id="cat_name" name="cat_name" class="form-control form-control-lg" required >
            @if($errors->has('cat_name'))
                <span class="text-danger">{{$errors->first('cat_name')}}</span>
            @endif
        </div>

        <br/>
        <div class="row justify-content-center">
            <button id="add_new_cat_btn" type="submit" class="btn btn-lg btn-primary addcatservice">
                Valider
            </button>
        </div>
    </form>


    <script>
        $(document).on('click', '.addcatservice', function(e) {
            e.preventDefault();
            let cn = document.forms["addcatform"]["cat_name"].value;
            console.log("name:" + cn);

            $.ajax({
                url: '{{ route('add.catservice') }}',
                method: 'post',
                data: {
                    cat_name: cn,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    //console.log(response);
                    if(response.status == "success"){
                        $('#cataddModal').modal('hide');
                        $('#addcatform')[0].reset();
                        $('.tablecatservice').load(location.href+' .tablecatservice');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Service Category a été ajouté avec succes',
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
                        $('.errorMsgContainer_cat').append('<span class="text-danger">'+value+'</span>'+'<br/>');
                    });
                }

            });
        })
    </script>