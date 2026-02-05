
<div class="modal fade modal-wrapper auth-modal" id="modalLogin" tabindex="-1" role="dialog" aria-labelledby="modalLogin" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <!-- Login Your Account -->
        <div class="modal-content sign-in" id="sign-in">
            <h2 class="title">Login Your Account</h2>
            <form action="index.html">
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Email Address">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Password">
                    <div class="reset-password">
                        <a class="btn-link collapsed" data-bs-toggle="collapse" href="#reset-password" role="button" aria-expanded="false" aria-controls="reset-password">Reset password?</a>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-outline-primary btn-block">Login</button>
                </div>

                <div class="sign-text">
                    <span>Don't have a account? <a class="btn-link collapsed" data-bs-toggle="collapse" href="#sign-up" role="button" aria-expanded="false" aria-controls="sign-up">Sign up</a></span>
                </div>
            </form>
        </div>

        <!-- Reset Password -->
        <div class="modal-content collapse reset-password" id="reset-password">
            <h2 class="title">Reset password?</h2>
            <form>
                <div class="form-group password-icon-bx">
                    <i class="fa fa-lock"></i>
                    <p>Enter your email address associated with your account, and we'll email you a link to reset your password...</p>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Enter email address">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-outline-primary btn-block">Send reset link</button>
                </div>
                <a data-bs-toggle="collapse" href="#reset-password" class="sign-text" role="button" aria-expanded="false" aria-controls="reset-password">Back</a>
            </form>
        </div>

        <!-- Sign Up Your Account -->
        <div class="modal-content collapse sign-up" id="sign-up">
            <h2 class="title">Sign Up Your Account</h2>
            <form action="index.html">
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Email Address">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" placeholder="Password">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-outline-primary btn-block">Sign Up</button>
                </div>
                <div class="sign-text">
                    <span>Already got account? <a class="btn-link collapsed" data-bs-toggle="collapse" href="#sign-in" role="button" aria-expanded="false" aria-controls="sign-in">Login</a></span>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Choose a donation amount -->
<div class="modal fade modal-wrapper" id="modalDonate" tabindex="-1" role="dialog" aria-labelledby="modalDonate" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Choose a donation amount</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="flaticon-close"></i></button>
            </div>
            <div class="modal-body">
                <form action="index.html">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="tag-donate style-1">
                                <div class="donate-categories">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                        <label class="form-check-label" for="flexRadioDefault1">
                                            $500
                                        </label>
                                    </div>
                                </div>
                                <div class="donate-categories">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                                        <label class="form-check-label" for="flexRadioDefault2">
                                            $1000
                                        </label>
                                    </div>
                                </div>
                                <div class="donate-categories">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3" checked>
                                        <label class="form-check-label" for="flexRadioDefault3">
                                            $2000
                                        </label>
                                    </div>
                                </div>
                                <div class="donate-categories">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4" checked>
                                        <label class="form-check-label" for="flexRadioDefault4">
                                            $5000
                                        </label>
                                    </div>
                                </div>
                                <p>Most Donors donate approx <span>$1000</span> to this Fundraiser</p>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Other Amount</label>
                                <div class="input-group">
                                    <input type="number" class="form-control"  placeholder="Other Amount">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Name</label>
                                <div class="input-group">
                                    <input name="dzName" required="" type="text" class="form-control" placeholder="Jakob Bothman">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Email address</label>
                                <div class="input-group">
                                    <input name="dzEmail" required type="text" class="form-control" placeholder="info@mail.com">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="Phone Number">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Address</label>
                                <div class="input-group">
                                    <input required type="text" class="form-control" placeholder="Address">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-label">Pancard</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" placeholder="Pancard">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-0 text-center">
                                <button name="submit" type="submit" value="Submit" class="btn btn-primary btn-block">Proceed To Pay</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
