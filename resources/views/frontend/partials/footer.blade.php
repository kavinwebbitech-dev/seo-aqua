    <footer class="main-footer-gold bg-section dark-section w-100 m-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="about-footer-gold">
                        <div class="footer-logo-gold">
                            <a href="{{ route('home') }}"><img
                                    src="{{ asset('asset/images/new-images/white-logo.webp') }}" alt=""></a>
                        </div>
                        <div class="about-footer-content-gold">
                            <p>We provide expert water treatment, filtration, and purification solutions to ensure
                                clean, safe, and reliable water for every application.</p>
                        </div>
                        <div class="footer-social-links-gold">
                            <ul>
                                <li><a href="https://www.facebook.com/watertreatmentincoimbatore/" target="_blank"><i
                                            class="fa-brands fa-facebook-f"></i></a></li>

                                <li><a href="https://www.instagram.com/intellectaqua/" target="_blank"><i
                                            class="fa-brands fa-instagram"></i></a></li>

                                <li><a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x3ba859f6ae7b6957:0xabfc30acf587abd6?source=g.page.share"
                                        target="_blank"><i class="fa-solid fa-location-dot"></i></a></li>

                                <li><a href="https://in.pinterest.com/intellectaqua/_saved/" target="_blank"><i
                                            class="fa-brands fa-pinterest-p"></i></a></li>

                                <li><a href="https://www.youtube.com/@intellectaquaprivatelimite9084" target="_blank"><i
                                            class="fa-brands fa-youtube"></i></a></li>

                                <li><a href="https://x.com/IntellectAqua" target="_blank"><i
                                            class="fa-brands fa-x-twitter"></i></a></li>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="footer-links-box-gold">
                        <div class="footer-links-gold quick-links-gold">
                            <h3>Useful Links</h3>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}">About us</a></li>
                                <li><a href="{{ route('stp') }}">Products</a></li>
                                <li><a href="{{ route('home') }}">Industries</a></li>
                                <li><a href="{{ route('gallery') }}">Gallery</a></li>
                                <li><a href="{{ route('vlog') }}">Vlog</a></li>
                                <li><a href="{{ route('blog') }}">Blog</a></li>
                                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            </ul>
                        </div>
                        <div class="footer-links-gold service-links-gold">
                            <h3>Our Products</h3>
                            <ul>
                                <li><a href="#0">Waste water treatment plants</a></li>
                                <li><a href="#0">Water Treatment Plant</a></li>
                                <li><a href="#0">Renewable Energy</a></li>
                                <li><a href="#0">Services</a></li>
                            </ul>
                        </div>
                        <div class="footer-links-gold">
                            <h3>get in touch</h3>
                            <div class="footer-contact-item-gold">
                                <div class="icon-box">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="footer-contact-content-gold">
                                    <p><a href="tel:9585975551"> +91 95859 75551</a></p>
                                </div>
                            </div>
                            <div class="footer-contact-item-gold">
                                <div class="icon-box">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="footer-contact-content-gold">
                                    <p><a href="mailto: sales@intellectaqua.com"> sales@intellectaqua.com</a></p>
                                </div>
                            </div>
                            <div class="footer-contact-item-gold">
                                <div class="icon-box">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="footer-contact-content-gold">
                                    <p>No.70, RR Layout
                                        New Siddhapudhur,
                                        Siddhapudhur,
                                        Coimbatore – 641 044.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="footer-copyright-gold">
                        <div class="footer-copyright-text-gold">
                            <p>Copyright © 2026 All Rights Reserved.</p>
                        </div>
                        <div class="footer-privacy-policy-gold">
                            <ul>
                                <li><a href="#">Privacy policy</a></li>
                                <li><a href="#">Term's & condition</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <script>
        window.addEventListener("scroll", function() {
            const header = document.getElementById("mainHeader");
            if (window.scrollY > 100) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        });
    </script>

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                575: {
                    slidesPerView: 2
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 4
                },
            },
        });
    </script>


    

    <script>
        var swiper = new Swiper(".myPartners", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,

            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 6
                },
            },
        });
    </script>

    <script>
        var swiper = new Swiper(".myProducts", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                },
            },
        });
    </script>
