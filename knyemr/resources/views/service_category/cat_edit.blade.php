
                <form action=""   method="post" id="editcatformid" name="editcatform">@csrf 
                                            
                    <div class="form-group">
                        <label for="catname" class="control-label mb-1"><h5>Nom</h5></label>
                        <input type="text" id="catname" name="catname" class="form-control form-control-lg" required >
                            @if($errors->has('catname'))
                                <span class="text-danger">{{$errors->first('catname')}}</span>
                            @endif
                    </div>

                    <div class="errorMsgContainer_catedit">

                    </div>

                    <input type="hidden" id="cat_id" name="cat_id">

                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary updatecatservice">
                            Modifier
                        </button>
                    </div>
                    
                </form>

                <script>

        //show data in the form
        $(document).on('click', '.editcatButton', function(e) {
            e.preventDefault();
            let cat_id = $(this).data('id');
            let cat_name = $(this).data('name');
            console.log("name:" + cat_id);
            $("#cat_id").val(cat_id); 
            $("#catname").val(cat_name);            
        })
 
        $(document).on('click', '.updatecatservice', function(e) {
            e.preventDefault();
            let cat_id = document.forms["editcatform"]["cat_id"].value;
            let catn = document.forms["editcatform"]["catname"].value;
            console.log("name:" + catn);

            $.ajax({
                url: '{{ route('update.catservice') }}',
                method: 'post',
                data: {
                    cat_name: catn,
                    cat_id: cat_id,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    if(response.status == "success"){
                        $('#catserviseEdit').modal('hide');
                        $('#editcatformid')[0].reset();
                        $('.tablecatservice').load(location.href+' .tablecatservice');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Service Category a été modifié avec succes',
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
                    let error = err.responseJSON;
                    $.each(error.errors, function(index, value){
                        $('.errorMsgContainer_catedit').append('<span class="text-danger">'+value+'</span>'+'<br/>');
                    });
                }

            });
           
        })

    </script>