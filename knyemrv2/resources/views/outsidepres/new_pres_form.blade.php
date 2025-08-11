


    <form action="{{route('addoutsidepres')}}" method="post">@csrf
        
            <div class="form-group">
                <label for="content" class="control-label mb-1"><h5>Contenu</h5></label>
                <textarea name="content" id="content" class="form-control" cols="50" rows="15" required></textarea>
            </div>

            <input type="hidden" id="ppiid" name="patient_id">


        <div class="row justify-content-center">
            <button id="" type="submit" class="btn btn-lg btn-primary">
                Valider
            </button>
        </div>

    </form>



    <script>

        $(document).on('click', '#newoutsidepresButton', function(e) {
            e.preventDefault();

            let pp = $(this).data('ppid');
            $('#ppiid').val(pp);
            console.log("try and try " + pp);
        })

    </script>