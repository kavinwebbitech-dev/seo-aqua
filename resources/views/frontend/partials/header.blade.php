<header class="main-header header-gold">
    <div class="header-top">
        <ul class="container">
            <li><a href="mailto:sales@intellectaqua.com"><i
                        class="fa-regular fa-envelope me-1"></i>sales@intellectaqua.com</a></li>
            <li><a href="tel:+91 958597555"><i class="fa-solid fa-phone me-1"></i> +91 95859 75551</a></li>
        </ul>
    </div>
    <div class="header-sticky bg-section m-0" id="mainHeader">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('asset/images/new-images/logo.webp') }}" alt="Logo">
                </a>
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto p-relative" id="menu">
                            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a>
                            <li class="nav-item submenu"><a class="nav-link" href="#">About Us</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About Us</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('founder-president') }}">Founder & President</a></li>
                                </ul>
                            </li>
                            <li class="nav-item submenu active">
                                <a class="nav-link" href="#">Products<i class="bi bi-chevron-down"></i>
                                </a>
                                <ul>
                                    <li class="nav-item submenu">
                                        <a class="nav-link" href="#0">Waste Water Treatment Plant</a>
                                        <ul>
                                            <li class="nav-item submenu">
                                                <a class="nav-link" href="{{ route('stp') }}">STP</a>
                                                <ul>
                                                    <li><a class="nav-link" href="{{ route('mbr') }}">MBR</a></li>
                                                    <li><a class="nav-link" href="{{ route('mbbr') }}">MBBR</a></li>
                                                    <li><a class="nav-link" href="{{ route('sbr') }}">SBR</a></li>
                                                </ul>
                                            </li>
                                            <li class="nav-item submenu">
                                                <a class="nav-link" href="{{ route('etp') }}">ETP</a>
                                                <ul>
                                                    <li><a class="nav-link" href="{{ route('mbr') }}">MBR</a></li>
                                                    <li><a class="nav-link" href="{{ route('mbbr') }}">MBBR</a></li>
                                                </ul>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('ecosbr') }}">ECOSBR</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('zlr') }}">ZLD</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('bio-digester') }}">Bio Digester</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="{{ route('grease') }}">Grease Trap
                                                    Chamber</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item submenu">
                                        <a class="nav-link" href="#0">Water Treatment</a>
                                        <ul>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('reverse-osmosis') }}">Reverse Osmosis Plant</a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('water-softener') }}">Water Softening Plant</a></li>
                                            <li class="nav-item"><a class="nav-link" href="{{ route('stp') }}">Water
                                                    Treatment
                                                    Plant</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('ultra-filter') }}">Ultra Filtration Plant</a></li>
                                            <li class="nav-item"><a class="nav-link" href="{{ route('iron') }}">Iron
                                                    Removal Plant</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('demineralization') }}">Demineralization Plant</a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link" href="{{ route('hydro') }}">Hydro
                                                    Pneumatic System Pumps</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav-item submenu">
                                        <a class="nav-link" href="#0">Renewable Energy</a>
                                        <ul>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('solar-power-plant') }}">Solar Power Plant</a></li>
                                            <li class="nav-item"><a class="nav-link" href="{{ route('bio-gas') }}">Bio
                                                    Gas</a></li>
                                            <li class="nav-item">
                                                <a class="nav-link"
                                                    href="{{ route('organic-waste-converter') }}">Organic Waste
                                                    Composter (OWC)</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('storage-tank') }}">Storage Tanks</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item submenu"><a class="nav-link" href="#">Services</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('operation-maintainence') }}">Operations and
                                            Maintenance</a></li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('chemical-spares') }}">Chemicals and Spares</a></li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('annual-maintainance') }}">Annual Maintenance Contracts</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item submenu full-view"><a class="nav-link" href="#">industries</a>
                                <ul>
                                    <div class="row">
                                        <div class="col-md-4 col-12">
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('agriculture') }}">Agriculture</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('boiler-feed-water') }}">Boiler Feed Water
                                                    Purification Process</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('coir-industry') }}">Coir Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('environmental') }}">Environmental - Freshwater &
                                                    Seawater Conservation</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('food-beverage') }}">Food & Beverage</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('hospital') }}">Hospital</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('hotel-restaurent') }}">Hotel And Restaurants</a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('municipality') }}">Municipality & Govt Tenders</a>
                                            </li>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('power-energy') }}">Power & Energy</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('spot-free') }}">Spot Free</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('refinery') }}">Refinery</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('automobile') }}">Automobile Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('pharma-food') }}">Pharma & Food Processing</a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('heavy-engineering') }}">Heavy Engineering
                                                    Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('paper') }}">Paper Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('leather') }}">Leather Industry</a></li>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('institution') }}">Institution</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('rice-mill') }}">Rice Mill</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('turnkey') }}">Turnkey Projects</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('distillery-waste') }}">Distillery Waste Water
                                                    Treatment</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('gold-factories') }}">Gold Factories</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('dairy') }}">Dairy Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('construction-building') }}">Construction And
                                                    Building Industry</a></li>
                                            <li class="nav-item"><a class="nav-link"
                                                    href="{{ route('textile-industry') }}">Textile Industry</a></li>
                                        </div>
                                    </div>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('careers') }}">Career </a></li>
                            <li class="nav-item submenu"><a class="nav-link" href="#">publishes</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('blog') }}">Blog</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('faq') }}">FAQ</a></li>
                                    <li class="nav-item"><a class="nav-link"
                                            href="{{ route('gallery') }}">Gallery</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('vlog') }}">Vlog</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('testimonial') }}">Testimonial</a></li>
                                </ul>
                            </li>
                            <li class="nav-item d-lg-none d-block"><a class="nav-link"
                                    href="{{ route('contact') }}">Contact Us </a></li>
                        </ul>
                    </div>

                    <div class="header-btn">
                        <a href="{{ route('contact') }}" class="btn-default btn-highlighted">Contact Us</a>
                    </div>
                </div>
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
