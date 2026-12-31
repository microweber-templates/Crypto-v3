<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/crypto.css') }}?v=1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Crypto">

    <header class="crypto-header px-0" id="mw-header-background">
        <div class="container-fluid justify-content-center">
            <div class="row col-12 d-flex justify-content-center align-items-center">
                <module type="logo" id="header-logo" class="me-auto col-auto col-xl-4 mw-big-header-logo w-auto align-self-center my-md-0 my-1 px-0 module module-logo"/>
                <div class="col-auto d-flex align-items-center justify-content-end">
                    <div class="mw-vhmbgr--navigation">
                        <module type="menu" name="header_menu" id="header_menu" template="navbar"/>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="edit main-content" data-layout-container rel="content" field="content">

        <section class="section crypto-hero py-0" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
            <div class="crypto-hero-overlay"></div>
            <div class="container py-4">
                <div class="row text-center">
                    <div class="col-12 col-lg-8 mx-auto">
                        <h1 class="header-section-title mb-7">Buy, sell and trade crypto with confidence</h1>
                        <p class="header-section-p mb-7">Trade Bitcoin, Ethereum and hundreds of other digital assets with low fees, deep liquidity and bank-grade security.</p>
                        <module type="btn" button_style="btn-primary" button_size="btn-lg px-5" text="Start trading"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section features-skin-2 py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-8 mx-auto">
                        <h4>Everything you need to manage your digital assets</h4>
                    </div>
                </div>
                <div class="row text-center mt-7">
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Add-User"></i>
                        <div class="text-center mt-6">
                            <p>Create your account in minutes, verify your identity and buy your first coins with a card or bank transfer.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Add-UserStar"></i>
                        <div class="text-center mt-6">
                            <p>Trade spot markets with advanced charts, instant orders and real-time prices across every major trading pair.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                    <div class="mx-auto col-md-6 col-lg-4 col-12 mb-5 text-center">
                        <i class="features-skin-2-icons mb-2 mw-micon-Administrator"></i>
                        <div class="text-center mt-6">
                            <p>Store your assets in a secure wallet with cold storage, two-factor authentication and full control of your keys.</p>
                        </div>
                        <module class="mt-md-4 mt-3" type="btn" button_style="btn-outline-primary" button_size="btn-md" text="Learn More"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-10 mx-auto">
                        <h1>See how trading <br> works in minutes</h1>
                        <p>
                            Transparency builds trust. <br> Watch a quick walkthrough of how to fund your account, place an order and withdraw your assets. <br>
                            No hidden fees, no surprises.
                        </p>
                        <module type="video" template="default" height="500"/>
                    </div>
                </div>
            </div>
        </section>

        <section class="section py-5">
            <div class="container">
                <module type="layout_content" colMdCalculate="3" align="center"/>
            </div>
        </section>

        <section class="section py-5">
            <div class="container text-center">
                <div class="row">
                    <div class="col-12 col-lg-8 mx-auto">
                        <div class="mb-4 icon-size-64px">
                            <i class="mw-micon-Anchor mb-4 icon-size-64px"></i>
                        </div>
                        <h3>Security That Never Sleeps</h3>
                        <p class="mb-3">Continuous monitoring, regular audits and insured cold storage
                            <br>
                            keep your funds protected around the clock.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section py-5">
            <div class="container">
                <module type="posts" template="skin-1" slides-md="2" slides-lg="3" adaptive_height="true"/>
            </div>
        </section>

        <section class="section py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-12 col-lg-8 mx-auto">
                        <h5>Trusted By Traders Worldwide</h5>
                        <p>Millions of investors rely on our platform to buy, sell and hold digital assets. From first-time buyers to professional traders, see why people choose us for fast execution, transparent pricing and dependable support.</p>
                        <br><br>
                    </div>
                </div>
                <module type="testimonials" template="skin-10" project_name="Testimonials 1"/>
            </div>
        </section>

    </div>

    <footer class="crypto-footer py-0" id="mw-footer-background">
        <div class="container-fluid py-5">
            <div class="row text-md-start text-center">
                <div class="col-lg-5 col text-md-start">
                    <div class="edit" field="crypto-footer-about" rel="global">
                        <p class="fw-bold">Crypto Exchange and Wallet</p>
                        <br>
                        <small>Buy, sell, trade and store digital assets securely on one trusted platform.</small>
                    </div>
                    <module type="menu" class="footer-19-menu d-flex justify-content-lg-start justify-content-center ps-0 mt-3" template="simple" name="footer_menu"/>
                </div>
                <div class="col-lg-4">
                    <div class="edit" field="crypto-footer-phone" rel="global">
                        <small>Phone</small>
                        <p class="mt-2">123-456-7890</p>
                    </div>
                    <div class="edit" field="crypto-footer-email" rel="global">
                        <small>Email</small>
                        <p class="mt-2"><a href="#">mail@yourcompany.com</a></p>
                    </div>
                    <div class="edit" field="crypto-footer-social" rel="global">
                        <p>Social</p>
                        <module type="social_links" template="skin-4"/>
                    </div>
                </div>
                <div class="col-lg-3 edit" field="crypto-footer-address" rel="global">
                    <small>California</small>
                    <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                    <small>New York</small>
                    <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
                </div>
            </div>
        </div>
        <div class="container-fluid py-2">
            <div class="row">
                <div class="col-12 d-sm-flex text-center">
                    <div class="col-sm-6 text-md-start text-center edit" field="crypto-footer-reserved" rel="global">
                        <small>© All Rights Reserved.</small>
                    </div>
                    <div class="col-sm-6 mb-0 text-md-end text-center">
                        <small>{{ powered_by_link() }}</small>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (toTop) {
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>
