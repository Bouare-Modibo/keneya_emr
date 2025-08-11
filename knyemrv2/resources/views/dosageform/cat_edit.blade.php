
                <form action=""   method="post" id="editdfid" name="editdf">@csrf 
                                            
                    <div class="form-group">
                        <label for="catname" class="control-label mb-1"><h5>Nom</h5></label>
                        <input type="text" id="catnameid" name="catname" class="form-control form-control-lg" required >
                    </div>

                    <div class="errorMsgContainer_catedit">

                    </div>

                    <input type="hidden" id="cat_id" name="cat_id">

                    <br/>
                    <div class="row justify-content-center">
                        <button id="" type="submit" class="btn btn-lg btn-primary updatedfbtn">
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
            $("#catnameid").val(cat_name);            
        })
 
        $(document).on('click', '.updatedfbtn', function(e) {
            e.preventDefault();
            let cat_id = document.forms["editdf"]["cat_id"].value;
            let catn = document.forms["editdf"]["catname"].value;
            console.log("name:" + catn);

            $.ajax({
                url: '{{ route('update_dosageform') }}',
                method: 'post',
                data: {
                    name: catn,
                    cat_id: cat_id,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    if(response.status == "success"){
                        $('#catdosageformEdit').modal('hide');
                        $('#editdfid')[0].reset();
                        $('.tabledosageform').load(location.href+' .tabledosageform');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Catégorie a été modifié avec succes',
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