<!--Site Footer Start-->
        <footer class="site-footer">
            <div class="site-footer__shape-bg"
                style="background-image: url({{ asset('assets/frontend/images/shapes/site-footer-shape-bg.png') }});"></div>
            <div class="site-footer__logo-and-contact-box">
                <div class="container">
                    <div class="site-footer__logo-and-contact-box-inner">
                        <div class="site-footer__logo-box wow fadeInLeft" data-wow-delay="100ms">
                            <p class="site-footer__text mb-0">
                                Empowering students with expert-designed test series and smart preparation tools<br>
                                to help you succeed in every exam.
                            </p>
                        </div>
                        <div class="site-footer__contact-box wow fadeInRight" data-wow-delay="100ms">
                            <a href="{{ url('/contact') }}">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__top">
                <div class="container">
                    <div class="site-footer__top-inner">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                                <div class="site-footer__top-left">
                                    <div class="site-footer__contact-info">
                                        <ul class="list-unstyled site-footer__contact-info-list">
                                            <li>
                                                <div class="site-footer__contact-info-icon-box">
                                                    <div class="site-footer__contact-info-icon">
                                                        <span class="icon-envelope"></span>
                                                        <p class="site-footer__contact-info-icon-text">Email Address:
                                                        </p>
                                                    </div>
                                                    <p class="site-footer__contact-info-text"><a
                                                            href="mailto:Info@etutorwale.com">Info@etutorwale.com</a></p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="site-footer__contact-info-icon-box">
                                                    <div class="site-footer__contact-info-icon">
                                                        <span class="icon-location"></span>
                                                        <p class="site-footer__contact-info-icon-text">Location:</p>
                                                    </div>
                                                    <p class="site-footer__contact-info-text">Mayur Vihar 3<br> Delhi, 110096 India</p>
                                                </div>
                                            </li>
                                        </ul>
                                        <ul
                                            class="list-unstyled site-footer__contact-info-list site-footer__contact-info-list--two">
                                            <li>
                                                <div class="site-footer__contact-info-icon-box">
                                                    <div class="site-footer__contact-info-icon">
                                                        <span class="icon-phone"></span>
                                                        <p class="site-footer__contact-info-icon-text">Phone Number:
                                                        </p>
                                                    </div>
                                                    <p class="site-footer__contact-info-text"><a
                                                            href="tel:09643 430 430">09643 430 430</a></p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="site-footer__contact-info-icon-box">
                                                    <div class="site-footer__contact-info-icon">
                                                        <span class="icon-clock"></span>
                                                        <p class="site-footer__contact-info-icon-text">Working Hour:
                                                        </p>
                                                    </div>
                                                    <p class="site-footer__contact-info-text">Monday - Saturday <br>
                                                        08:00 - 20:00 </p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="site-footer__app-and-social-box">
                                        <div class="site-footer__app-download">
                                            <h4 class="site-footer__app-and-social-title">Download Apps</h4>
                                            <div class="site-footer__app-download-inner">
                                                <a href="#" class="site-footer__app-box">
                                                    <div class="site-footer__app-icon">
                                                        <img src="{{ asset('assets/frontend/images/icon/google-play-icon.png') }}" alt="">
                                                    </div>
                                                </a>
                                                <a href="#" class="site-footer__app-box">
                                                    <div class="site-footer__app-icon">
                                                        <img src="{{ asset('assets/frontend/images/icon/apple-icon.png') }}" alt="">
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="site-footer__social-box">
                                            <h4 class="site-footer__app-and-social-title">Follow Us:</h4>
                                            <div class="site-footer__social-box-inner">
                                        
                                                <!-- LinkedIn -->
                                                <a href="https://www.linkedin.com/in/tutorwale" target="_blank">
                                                    <span class="fab fa-linkedin-in"></span>
                                                </a>
                                        
                                                <!-- Facebook -->
                                                <a href="https://www.facebook.com/tutorwale" target="_blank">
                                                    <span class="fab fa-facebook-f"></span>
                                                </a>
                                        
                                                <!-- Instagram -->
                                                <a href="https://www.instagram.com/tutorwale" target="_blank">
                                                    <span class="fab fa-instagram"></span>
                                                </a>
                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-delay="300ms">
                                <div class="site-footer__top-right">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="site-footer__links">
                                                <h4 class="site-footer__title">Quick Link</h4>
                                                <ul class="site-footer__links-list list-unstyled">
                                                    <li><a href="{{ route('home') }}"> <span class="icon-plus"></span> Home</a></li>
                                                    <li><a href="{{ url('/about-us') }}"> <span class="icon-plus"></span> About Us</a></li>
                                                    <li><a href="{{ route('courses.index') }}"> <span class="icon-plus"></span> Courses</a></li>
                                                    <li><a href="{{ route('faq') }}"> <span class="icon-plus"></span> FAQs</a></li>
                                                    <li><a href="{{ url('/contact') }}"> <span class="icon-plus"></span> Contact</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="site-footer__useful-links">
                                                <h4 class="site-footer__title">Useful Links</h4>
                                                <ul class="site-footer__links-list list-unstyled">
                                        
                                                    <!-- Register -->
                                                    <li>
                                                        <a href="{{ route('register') }}">
                                                            <span class="icon-plus"></span> Register
                                                        </a>
                                                    </li>
                                        
                                                    <!-- Privacy Policy -->
                                                    <li>
                                                        <a href="{{ route('privacy-policy') }}">
                                                            <span class="icon-plus"></span> Privacy & Policy
                                                        </a>
                                                    </li>
                                        
                                                    <!-- Terms & Conditions -->
                                                    <li>
                                                        <a href="{{ route('terms-conditions') }}">
                                                            <span class="icon-plus"></span> Terms & Conditions
                                                        </a>
                                                    </li>
                                        
                                                    <!-- Refund Policy -->
                                                    <li>
                                                        <a href="{{ route('refund-policy') }}">
                                                            <span class="icon-plus"></span> Refund Policy
                                                        </a>
                                                    </li>
                                        
                                                    <!-- Blog -->
                                                    <li>
                                                        <a href="{{ route('blog') }}">
                                                            <span class="icon-plus"></span> Blogs
                                                        </a>
                                                    </li>
                                        
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="site-footer__newsletter-box">
                                        <h4 class="site-footer__title">Newsletter</h4>
                                        <form class="site-footer__newsletter-form">
                                            <div class="site-footer__newsletter-input">
                                                <input type="email" placeholder="Enter Your Email">
                                            </div>
                                            <button type="submit" class="thm-btn"> <span
                                                    class="icon-angles-right"></span> Subscribe</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="site-footer__bottom-inner">
                                <div class="site-footer__copyright">
                                    <p class="site-footer__copyright-text">
                                        Copyright © {{ date('Y') }} 
                                        <a href="https://etutorwale.com/" target="_blank">
                                            Yadav Tutoring Wale Pvt Ltd
                                        </a>. 
                                        All Rights Reserved
                                    </p>
                                </div>
                                <div class="site-footer__bottom-card-box">
                                    <ul class="list-unstyled site-footer__card-menu">
                                        <li><a href="contact.html"><img src="{{ asset('assets/frontend/images/icon/card-icon-1.png') }}"
                                                    alt=""></a></li>
                                        <li><a href="contact.html"><img src="{{ asset('assets/frontend/images/icon/card-icon-2.png') }}"
                                                    alt=""></a></li>
                                        <li><a href="contact.html"><img src="{{ asset('assets/frontend/images/icon/card-icon-3.png') }}"
                                                    alt=""></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--Site Footer End-->