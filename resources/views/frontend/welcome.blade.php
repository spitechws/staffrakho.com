<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous" />

    <style>
        body {
            background-color: whitesmoke;
        }


        .col-md-6{
            margin-top: 35px;
        }

        .but1 {
            padding: 8px 35px;
            background-color: black;
            color: white;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
        }

        .but2 {
            padding: 8px 35px;
            background-color: rgb(45, 200, 243);
            color: white;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
        }

        .but3 {
            padding: 8px 35px;
            background-color: #28A745;
            color: white;
            font-size: 15px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
        }

        .card{
         box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
        }


        .card-title span {
            color: #28A745;
        }

        .lang-btn {
            border: none;
            padding: 9px 22px;
            border-radius: 18px;
            background-color: #28a745;
        }


        .lang-btn a {
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            font-size: 17px;
        }

        .lang-btn a span {
            font-weight: bold;
            letter-spacing: 0.4px;
        }



        .lang-btn a:hover {
            text-decoration: none;
            color: black;
            transition: 0.4s;
        }

        .but1:hover {
            color: black;
            background-color: whitesmoke;
            transition: 0.5s;
        }

        .but2:hover {
            color: rgb(45, 200, 243);
            background-color: whitesmoke;
            transition: 0.5s;
        }

        .but3:hover {
            color: #28A745;
            background-color: whitesmoke;
            transition: 0.5s;
        }

        @media only screen and (max-width: 597px) {
            .col-md-6 {
                margin-top: 35px;
            }

            .second-card{
                height: 800px;
            }

            .but1{
            padding: 4px 15px;
            background-color: black;
            color: white;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
            }

            .but2 {
            padding: 4px 15px;
            background-color: rgb(45, 200, 243);
            color: white;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
            }

           .but3 {
            padding: 4px 15px;
            background-color: #28A745;
            color: white;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.7px;
            border-radius: 15px 0px;
            }
        }

           .welcome-logo {
            width: 100px;
        }
    </style>
</head>

<body>
    <section>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('common/images/logo.jpeg') }}" class="welcome-logo" />
                    <div class="text-center mt-3">
                        <button class="lang-btn">
                            <a href="{{ url('/switch-lang/en') }}"> English &nbsp;</a>|
                            <a href="{{ url('/switch-lang/hi') }}"> &nbsp; <span>हिंदी</span></a>
                        </button>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div>
                            <img src="{{ asset('external/images/employer2.jpg') }}" style="width: 100%; height: 280px;"
                                class="card-img-top" alt="Image" />

                        </div>
                        <div class="card-body">
                            <h4 class="card-title text-center">I Need Staff For My Business.
                                <br /> <h5 class="text-center">मुझे अपने व्यवसाय के लिए कर्मचारियों की जरुरत है|</h5>
                            </h4>
                        </div>
                        <div class="d-flex justify-content-around" style=" padding: 10px">
                                <a href="{{ url('/switch-role/employer?action=register') }}">
                                    <button type="button" class="btn but1">
                                        {{ __('message.employer') }}
                                    </button>
                                </a>
                                <a href="{{ url('/switch-role/employer?action=register') }}">
                                    <button type="button" class="btn but2">
                                        {{ __('message.register') }}
                                    </button></a>
                                <a href="{{ url('/switch-role/employer?action=login') }}">
                                    <button type="button" class="btn but3">
                                        {{ __('message.login') }}
                                    </button></a>
                            </div>
                    </div>
                </div>
                <div class="col-md-6 second-card">
                    <div class="card">
                        <div class="">
                            <img src="{{ asset('external/images/job2.jpg') }}" class="card-img-top"
                                style="width: 100%; height: 280px;" alt="Image" />

                            <div class="card-body">
                                <h4 class="card-title text-center">
                                    I'm Looking For A Job.
                                    <br>
                                    <h5 class="text-center">मैं अपने लिए नौकरी ढूंढ रहा हूँ|</h5>
                                </h4>
                            </div>
                            <div class="d-flex justify-content-around" style="padding: 10px">
                                <a href="{{ url('/switch-role/seeker?action=register') }}">
                                    <button type="button" class="btn but1"> {{ __('message.job_seeker') }}</button>
                                </a>
                                <a href="{{ url('/switch-role/seeker?action=register') }}">
                                    <button type="button" class="btn but2">
                                        {{ __('message.register') }}
                                    </button></a>
                                <a href="{{ url('/switch-role/seeker?action=login') }}">
                                    <button type="button" class="btn but3">
                                        {{ __('message.login') }}
                                    </button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous">
    </script>
</body>

</html>
