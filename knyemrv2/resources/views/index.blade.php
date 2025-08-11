@extends('layouts.template')
@section('content')

            <style>
                .card {
                    border-radius: 15px;
                    box-shadow: 0 4px 20px 1px rgba(0,0,0,.06), 0 1px 4px rgba(0,0,0,.08);
                    border: 0;
                    height: 160px!important;
                }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                    margin-right: 15px;
                    margin-left: 15px;
                }

                .van_home{
                    margin-left: 30px!important;
                }

                .content {
                    max-width: 200px!important;
                    /* margin-right: 70px!important; */
                }

                .card-icon-bg [class^=i-] {
                    font-size:3rem!important;
                    margin-top: 30px!important;
                    margin-left: 30px!important;
                    color: #fff !important;
                }

                .text-center {
                    text-align: left!important;
                    color: #fff !important;
                }

                .van_grad6 {
                    background: linear-gradient(to right, #0a1c2e, #1f4068, #35478c);
                }


                .van_grad5 {
                    background: linear-gradient(to right, #2b5876, #4e4376);
                }

                .van_grad4 {
                    background: linear-gradient(to right, #134e5e, #71b280);
                }
                .van_grad3 {
                    background: linear-gradient(to right, #EC6F66, #F3A183);
                }

                .van_grad2 {
                    background: linear-gradient(to right, #7474BF, #348AC7);
                }

                .van_grad1 {
                    background: linear-gradient(to right, #DC2424, #4A569D);
                }

            </style>

            <div class="breadcrumb">
                <h1 class="mr-2 van_home">Tableau de Bord</h1>
                <ul>
                    <li><a href="">Acceuil</a></li>
                    
                </ul>
            </div>

            <div class="separator-breadcrumb border-top"></div>

            <div class="row">
                <!-- ICON BG -->
                <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad1">
                        <div class="card-body text-center">
                            <i class="i-MaleFemale"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Patients Total</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"> <b>{{ $totalp }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad2"> 
                        <div class="card-body text-center">
                            <i class="i-Add-User"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Nouvelle inscriptions</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"><b>{{ $today_p }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad3">
                        <div class="card-body text-center">
                            <i class="i-Clock"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Rendez-vous</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"><b>{{ $totalapt }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad4">
                        <div class="card-body text-center">
                            <i class="i-Letter-Open"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Hospitalisés</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"><b>{{ $admittedp }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad5">
                        <div class="card-body text-center">
                            <i class="i-Checked-User"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Patients Liberés</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"><b>{{ $dischargedp }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="col-md-4 col-lg-4">
                    <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4 van_grad6">
                        <div class="card-body text-center">
                            <i class="i-Checked-User"></i>
                            <div class="content">
                                <h5 class="mt-2 mb-0" style="color:#fff;"><b>Patients Décédés</b></h5>
                                <br class="separator-breadcrumb">
                                <p class="line-height-1 mb-2" style="color:#fff;"><b></b></p>
                            </div>
                        </div>
                    </div>
                </div> -->

            </div>
          

@endsection