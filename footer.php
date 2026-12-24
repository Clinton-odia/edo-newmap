<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package _s
 */

?>
<!-- main-footer -->
<footer class="main-footer">

    <div class="widget-section">
        <div class="auto-container">
            <div class="row clearfix">
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget links-widget">
                        <div class="widget-title">
                            <h3>About Us</h3>
                        </div>
                        <div class="widget-content">
                            <p>Edo NEWMAP-EIB is the European Investment Bank-Assisted Nigeria Climate Adaptation -
                                Erosion and Watershed Project aimed at reducing land degradation</p>
                            <div class="footer-social-wrap">
                                <h5>Follow Us</h5>
                                <ul class="footer-social-links clearfix">
                                    <?php edonewmap_render_social_links(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget links-widget">
                        <div class="widget-title">
                            <h3>Quick Links</h3>
                        </div>
                        <div class="widget-content">
                            <?php
                            if (has_nav_menu('footer-menu')) {
                                wp_nav_menu(array(
                                    'theme_location' => 'footer-menu',
                                    'menu_class' => 'links-list clearfix',
                                    'container' => false,
                                ));
                            } else {
                                ?>
                                <ul class="links-list clearfix">
                                    <li><a href="<?php echo site_url('/overview'); ?>">About Us</a></li>
                                    <li><a href="<?php echo site_url('/projects'); ?>">Projects</a></li>
                                    <li><a href="<?php echo site_url('/gallery'); ?>">Photo Gallery</a></li>
                                    <li><a href="<?php echo site_url('/downloads'); ?>">Publications</a></li>
                                    <li><a href="<?php echo site_url('/notices'); ?>">Notices</a></li>
                                    <li><a href="<?php echo site_url('/news'); ?>">News</a></li>
                                    <li><a href="<?php echo site_url('/faq'); ?>">FAQs</a></li>
                                    <li><a href="<?php echo site_url('/contact'); ?>">Contact</a></li>
                                    <li><a href="<?php echo site_url('/privacy-policy'); ?>">Privacy Policy</a></li>
                                    <li><a href="<?php echo site_url('/sitemap'); ?>">Sitemap</a></li>
                                    <li><a href="<?php echo wp_login_url(); ?>">Admin Login</a></li>
                                </ul>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget contact-widget">
                        <div class="widget-title">
                            <h3>Contact Info</h3>
                        </div>
                        <div class="widget-content">
                            <ul class="info clearfix">
                                <li>
                                    <!--<h5>Location</h5>-->
                                    <p>5th Floor, Block D, Secretariat Complex, Sapele Road,Benin City, Edo State,
                                        Nigeria.</p>
                                </li>
                                <li>
                                    <h5>Phone</h5>
                                    <p><?php edonewmap_render_phone_links(); ?></p>
                                </li>
                                <li>
                                    <h5>Email</h5>
                                    <p><a href="mailto:<?php echo esc_attr( edonewmap_get_official_email() ); ?>"><?php echo esc_html( edonewmap_get_official_email() ); ?></a></p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                    <div class="footer-widget register-widget">
                        <div class="inner-box" style="background-color:#076a3c">
                            <div class="upper">
                                <div class="icon-box"><i class="flaticon-edit text-success"></i></div>
                                <h4>Register Your Issue</h4>
                            </div>
                            <p>Here you can report an issue and make requests.</p>
                            <a href="<?php echo site_url('/contact'); ?>">Report Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom" style="background-color:#076a3c">
        <div class="auto-container">
            <div class="bottom-inner clearfix">
                <div class="copyright pull-left text-white">
                    <p class="text-white">&copy; 2026<!-- <a href="index.html">Whitehall City Govt.</a>--> All Rights
                        Reserved. EDO NEWMAP-EIB</p>
                </div>
                <!--<ul class="footer-nav clearfix pull-right">
                            <li><a href="index.html">FAQ’s</a></li>
                            <li><a href="index.html">Covid’19 Updates </a></li>
                            <li><a href="index.html">Government</a></li>
                        </ul>-->
            </div>
        </div>
    </div>
</footer>
<!--Scroll to top-->
<button class="scroll-top scroll-to-target" data-target="html">
    <span class="fas fa-angle-up"></span>
</button>
</div>


<!-- Floating WhatsApp Live Chat Widget (TOR §4B #11) -->
<a href="<?php echo esc_url( edonewmap_get_whatsapp_url( 'Hello EDO NEWMAP-EIB Team' ) ); ?>" target="_blank" class="whatsapp-float-btn"
    title="Chat with EDO NEWMAP-EIB Support">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-text">Live Support</span>
</a>

<style>
    .whatsapp-float-btn {
        position: fixed;
        bottom: 25px;
        left: 25px;
        right: auto;
        background-color: #25d366;
        color: #fff !important;
        border-radius: 50px;
        padding: 12px 20px;
        font-size: 18px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
        transition: all 0.3s ease;
    }

    .whatsapp-float-btn i {
        font-size: 24px;
    }

    .whatsapp-float-btn:hover {
        background-color: #128c7e;
        transform: translateY(-3px);
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.4);
    }

    .scroll-top.open {
        bottom: 140px;
    }

    @media (max-width: 767px) {
        .whatsapp-float-btn .whatsapp-text {
            display: none;
        }

        .whatsapp-float-btn {
            bottom: 18px;
            left: 18px;
            padding: 14px;
            border-radius: 50%;
        }

        .scroll-top.open {
            bottom: 125px;
            right: 18px;
        }
    }

    .footer-social-wrap {
        margin-top: 22px;
    }

    .footer-social-wrap h5 {
        font-size: 16px;
        line-height: 24px;
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .footer-social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .footer-social-links li a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .footer-social-links li a:hover {
        background-color: #309E5A;
        border-color: #309E5A;
        color: #ffffff;
        transform: translateY(-2px);
    }
</style>

<?php wp_footer(); ?>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6b2cfcc3c6b19144448c10e1/1kajrmnkr';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

</body>

</html>