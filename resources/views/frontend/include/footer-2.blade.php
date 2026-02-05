<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-5 mb-md-5">
                 <div class="col-lg-5 col-10 d-flex align-items-center gap-1">
                <a href="{{ url('/') }}" class="footer-logo">
                    <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                        alt="HMS" class="img-fluid" />
                </a>
                <a href="{{ url('/') }}" class="mx-2">
                    <h4 class="text-white">BPATC</h4>
                </a>
            </div>
                <p class="mb-2 mt-2 text-white">BPATC is a institute of research for a larger number of people with government setup.</p>
                <div>
                    <h5 class="text-white">Follow Us On</h5>
                    <div class="socia">
                        <span class="ms-2 me-2 text-white">
                            <a href="# target="_blank"><i class="fab fa-facebook-f text-white"></i></a>
                        </span>
                        <span class="ms-2 me-2 text-white">
                            <a href="#" target="_blank"><i class="fab fa-instagram text-white"></i></a>
                        </span> 
                        <span class="ms-2 me-2 text-white">
                            <a href="#" target="_blank"><i class="fab fa-youtube text-white"></i></a>
                        </span>
                    </div>
                </div>
            </div>
           
            <div class="col-md-2 footer-menu__list">
                <h5 class="text-white mx-4 p-2">Menu</h5>
                <ul>
                    <li>
                        <a href="#">All Research</a>
                    </li>
                    <li>
                        <a href="#">Seminar</a>
                    </li>
                    <li>
                        <a href="#">Blog</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-2 footer-menu__list">
                <h5 class="text-white mx-4 p-2">Gallary</h5>
                <ul>
                    <li>
                        <a href="#">Blog</a>
                    </li>
                    <li>
                        <a href="#">Article Publication</a>
                    </li>
                    <li>
                        <a href="#">Blog</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-2 footer-menu__list">
                <h5 class="text-white mx-4 p-2">Contact</h5>
                <ul>
                    <li>
                        <a href="tel:+620892738334"><i class="fa fa-phone"></i> 08272367238</a>
                    </li>
                    <li>
                        <a href="mailto:hello@domain.com"><i class="fa fa-envelope"></i> hello@domain.com</a>
                    </li>
                </ul>
            </div>
            <div class="col-md-3 footer-img_column">
                <h5 class="text-white mx-5 p-2">Get Our App</h5>
                <div class="mx-auto p-3 rounded footer-scan-image">
                    <img class="card-img-top card-img-bottom image-fluid" src="http://localhost:8000/assets/img/home/hero.jpg" alt="Card image cap">
                </div>
            </div>
            <hr class="text-white fs-1">
            <div class="footer-end d-flex justify-content-between p-3">
                <p class="text-white">Copyright © 2022 BPATC. All rights reserved.</p>
                <p class="text-white">Develop & Manage by ❤️ by NexKraft Limited</p>
            </div>
        </div>
    </div>
</footer>
