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
            background-color: rgb(165, 234, 211);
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

        .card-title span {
            color: #28A745;
        }


        .but1:hover {
            color: black;
            background-color: white;
            transition: 0.5s;
        }

        .but2:hover {
            color: rgb(45, 200, 243);
            background-color: white;
            transition: 0.5s;
        }

        .but3:hover {
            color: #28A745;
            background-color: white;
            transition: 0.5s;
        }

        @media only screen and (min-width: 600px) {
            .col-md-6 {
                margin-top: 35px;
            }
        }
    </style>
</head>

<body>
    <section>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="position-relative">
                            <img src="{{ asset('external/images/employer.png') }}" style="width: 100%; height: 270px;"
                                class="card-img-top" alt="Image" />
                            <div class="btn-group-vertical position-absolute" style="top: 0; left: 0; padding: 10px">
                                <a href="#"><button type="button" class="btn  but1">
                                        EMPLOYER
                                    </button></a>
                                <a href="{{ url('/employer?action=register') }}"><button type="button"
                                        class="btn  but2 mt-2">
                                        REGISTER
                                    </button></a>
                                <a href="{{ url('/employer?action=login') }}"><button type="button"
                                        class="btn  but3 mt-2">
                                        LOGIN
                                    </button></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <h4 class="card-title">I Need Staff For <span>My Business. </span></h4>
                            <p class="card-text">
                                मुझे अपने व्यवसाय के लिए कर्मचारियों की जरुरत है |
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="position-relative">
                            <img src="{{ asset('external/images/job_seeker.jpg') }}" class="card-img-top"
                                style="width: 100%; height: 270px;" alt="Image" />
                            <div class="btn-group-vertical position-absolute" style="top: 0; left: 0; padding: 10px">
                                <a href="#"><button type="button" class="btn  but1">
                                        JOB SEEKER
                                    </button></a>
                                <a href="{{ url('/seeker?action=register') }}"><button type="button"
                                        class="btn  but2 mt-2">
                                        REGISTER
                                    </button></a>
                                <a href="{{ url('/seeker?action=login') }}"><button type="button"
                                        class="btn  but3 mt-2">
                                        LOGIN
                                    </button></a>

                            </div>

                            <div class="card-body">
                                <h4 class="card-title">I'm Looking For <span>A Job.</span> </h4>
                                <p class="card-text">
                                    मैं अपने लिए नौकरी ढूंढ रहा हू।
                                </p>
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
