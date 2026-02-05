
@extends('frontend.include.app')
@section('css')
<style>
    .country__btn--container {
        grid-template-columns: repeat(5, 1fr);
    }

    #contact {
        width: 80%;
        display: grid;
        grid-template-columns: 1fr 2fr;
        margin-left: auto;
        margin-right: auto;
        gap: 50px;
        padding: 50px;
    }

    .contact__info {
        display: flex;
        gap: 10px;
        margin-bottom: 50px;
        color: #051830;
    }

    .contact__info--icon {
        width: 40px;
        height: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        border: 1px solid #D0D3DD;
        border-radius: 5px;
    }

    .contact__info--title {
        font-weight: 700;
    }

    .contact__info--subtitle {
        margin: 0;
    }

    .contact__info--target {
        font-weight: 700;
    }

    .contact__form--container {
        padding: 50px;
        border-radius: 10px;
        color: #fff;
        background: #051830;
    }

    .contact__form--check {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .contact__form--submit {
        width: 100%;
        margin-top: 30px;
       background-color: red;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 10px 0;
        font-weight: 500;
    }
    .contact__form--submit:hover{
        background-color: rgb(194, 0, 0)
    }



    .contact__subtitle {
        margin: 20px 0;
    }

    .contact__input--container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media screen and (max-width: 768px) {
        #contact {
            grid-template-columns: 1fr;
            padding: 10px;
            margin: auto auto;
            width: 90%;
        }

        .contact__form--container {
            padding: 20px;
        }

        .contact__input--container {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    /*current css code for loader */
    #cover-spin {
        position: fixed;
        width: 100%;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.7);
        z-index: 9999;
        display: none;
    }

    @-webkit-keyframes spin {
        from {
            -webkit-transform: rotate(0deg);
        }

        to {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    #cover-spin::after {
        content: '';
        display: block;
        position: absolute;
        left: 48%;
        top: 40%;
        width: 40px;
        height: 40px;
        border-style: solid;
        border-color: black;
        border-top-color: transparent;
        border-width: 4px;
        border-radius: 50%;
        -webkit-animation: spin .8s linear infinite;
        animation: spin .8s linear infinite;
    }

    .mainContactTitle {
        font-size: 2.5rem;
        margin: 0;
        display: block;
        font-weight: 500;
        line-height: 1.2;
    }
</style>
@endsection
@section('content')
<div id="cover-spin"></div>

    <div class="">
        <div class="page--bottom-contact">
            <div class="container smooth">
                <div class="row justify-content-end">
                    <div class="col-md-6">


                    </div>
                </div>
            </div>

            <section id="contact" class="page-top-margin">
                <div class="contact__info--container">
                   
                    <div class="contact__info">
                        <div>
                            <div class="contact__info--icon">
                                <i class="fa-solid fa-bell"></i>
                            </div>
                        </div>
                        <div class="contact__info--text">
                            <h5 class="contact__info--title">Chat to us</h5>
                            <p class="contact__info--subtitle">Our friendly team is here to help.</p>
                            <h6 class="contact__info--target">contact@bpatc.com</h6>
                        </div>
                    </div>
                    <div class="contact__info">
                        <div>
                            <div class="contact__info--icon">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>
                        </div>

                        <div class="contact__info--text">
                            <h5 class="contact__info--title">Call us</h5>
                            <p class="contact__info--subtitle">Mon-Fri from 10am to 7pm.</p>
                            {{-- <h6 id="bd-number" class="contact__info--target">+8801759355355 <br> GMT+6 </h6> --}}
                            <h6 id="usa-number" class="contact__info--target d-none">+1931219992 <br> GMT -5 </h6>
                            <h6 id="uk-number" class="contact__info--target d-none">+447946011952 <br> GMT +01:00 </h6>
                            <h6 id="ml-number" class="contact__info--target d-none">+60321488888 <br> GMT+8</h6>
                            <h6 id="ind-number" class="contact__info--target d-none">+919880162977 <br> GMT +05:30 </h6>
                        </div>
                    </div>

                    <div class="contact__info">
                        <div>
                            <div class="contact__info--icon">
                                <i class="fa-solid fa-location-crosshairs"></i>
                            </div>
                        </div>

                        <div class="contact__info--text">
                            <h5 class="contact__info--title">Visit us</h5>
                            <p class="contact__info--subtitle">Come say hello at our office HQ.</p>
                            <h6 id="bd-address" class="contact__info--target"> Savar, Dhaka District.</h6>
                           
                        </div>

                    </div>


                </div>

                {{-- Contact --}}

                <div class="contact__form--container">
                    <h4 class="mainContactTitle text-white">CONTACT</h4>
                    <p class="contact__subtitle">We are ready to lead your next software development and IT project. For
                        any
                        queries, please email us at <b>contact@bpatc.com</b></p>

                        <form class="formContainer" id="contractForm" novalidate="novalidate" method="POST" action="{{ route('front.contract') }}">
                            @csrf

                        <div class="contact__input--container">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Write your name here" required name="name">
                            
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Write your email here" name="email">
                               
                            </div>
                        </div>
                
                        <div class="mb-3">
                            <label for="messageQuery" class="form-label">Message</label>
                            <textarea class="form-control" id="messageQuery" name="message" rows="3"
                                placeholder="Tell us about your project"></textarea>
                          
                        </div>
                        <input class="contact__form--submit" type="submit" value="Send Email">
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
@section('script')

@endsection