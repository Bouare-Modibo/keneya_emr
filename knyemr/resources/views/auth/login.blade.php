<!DOCTYPE html>
<html lang="en" dir="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>EMR</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('tmp/assets/styles/css/themes/lite-blue.min.css')}}">
    <link rel="icon" href="{{ asset('tmp/assets/images/hlogo.png')}}" type="image/x-icon">

    <style>
        .o-hidden {
            overflow: hidden;
            margin-top: 100px;
            margin-left: 60px;
        }
    </style>
</head>

<body class="text-left">
    <div class="auth-layout-wrap" style="background-image: url({{ asset('tmp/assets/images/bk.jpg')}})">
        <div class="auth-content">
            <div class="card o-hidden">
                <div class="row">
                    <div class="col-md-6">
                        <div class="p-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{ asset('tmp/assets/images/hlogo.png')}}" alt="">
                            </div>
                            <h1 class="mb-3 text-18">Identifiez-vous</h1>
                            <form action="{{route('login')}}" method="post">@csrf
                                <div class="form-group">
                                    <label for="email">Adresse e-mail</label>
                                    <input id="email" name="email" class="form-control form-control-rounded @error('email') is-invalid @enderror" type="email" placeholder="Votre email" >
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>
                                                {{ $message }}
                                            </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Mot de passe</label> 
                                    <input id="password" name="password" type="password" class="form-control form-control-rounded @error('password') is-invalid @enderror" placeholder="Votre mot de passe">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>
                                                {{ $message }}
                                            </strong>
                                        </span>
                                    @enderror
                                </div>
                                <button class="btn btn-rounded btn-primary btn-block mt-2">S'identifier</button>

                            </form>

                            <div class="mt-3 text-center">
                                <a class="text-muted"><u>Keneya EMR</u></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center " style="background-size: cover;background-image: url({{ asset('tmp/assets/images/photo-long-3.jpg')}})">
                        <div class="pr-3 auth-right">
                            <a class="btn btn-rounded btn-outline-primary btn-outline-email btn-block btn-icon-text" href="">
                                <i class="i-Yes"></i> Intelligent System
                            </a>
                            <a class="btn btn-rounded btn-outline-google btn-block btn-icon-text">
                                <i class="i-Yes"></i> Faster Consultation
                            </a>
                            <a class="btn btn-rounded btn-block btn-icon-text btn-outline-facebook">
                                <i class="i-Yes"></i> Your Health Partener
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('tmp/assets/js/vendor/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/vendor/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/es5/script.min.js')}}"></script>
</body>

</html>