
    <form action=""  method="post" id="addcategform" name="addcategform">@csrf 
    
        <div class="errorMsgContainer_cat">

        </div>
    
        <div class="form-group">
            <label for="cat_name" class="control-label mb-1"><h5>Nom</h5></label>
            <input type="text" id="cat_name" name="name" class="form-control form-control-lg" autocomplete="off" required >
        </div>

        <br/>
        <div class="row justify-content-center">
            <button type="submit" class="btn btn-lg btn-primary addcatdosage">
                Valider
            </button>
        </div>
    </form>


    <script>
        $(document).on('click', '.addcatdosage', function(e) {
            e.preventDefault();
            let cn = document.forms["addcategform"]["cat_name"].value;
            console.log("name:" + cn);

            $.ajax({
                url: '{{ route('add_dosageform') }}',
                method: 'post',
                data: {
                    name: cn,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    //console.log(response);
                    if(response.status == "success"){
                        $('#dosageformaddModal').modal('hide');
                        $('#addcategform')[0].reset();
                        $('.tabledosageform').load(location.href+' .tabledosageform');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Catégorie a été ajouté avec succes',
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