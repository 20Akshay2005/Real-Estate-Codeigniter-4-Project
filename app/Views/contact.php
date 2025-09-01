<?php
include('app/Views/header.php');
?>

<!-- breadcrumb -->
<section class="bread_sec">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12 p-0">
                <div class="bread_img_box">
                    <div class="overlay_bread">
                        <div class="text">
                            <h2 class="mb-4 bread_name">Contact Us</h2>
                            <p class="bread_linnks"><a href="index" class="text-white">Home </a> / Contact Us</p>
                        </div>
                    </div>
                    <img src="<?php echo base_url()?>public/web/imgs/bread.jpg" alt="" height="450px" class="w-100 bread_img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- address sec -->
<section class="address_sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="d-flex justify-content-center black_head">Contact Us</h4>
                <h2 class="d-flex justify-content-center golden_head mb-5">Contact Details</h2>
            </div>
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <div class="con_boxx">
                        <div class="d-flex justify-content-center mb-3"><span class="d-flex justify-content-center align-items-center icon_bg"><img src="<?php echo base_url()?>public/web/<?php echo base_url()?>public/web/imgs/icon-address.svg" height="60px" class=""></span></div>
                        <h4 class="d-flex justify-content-center">Address</h4>
                        <h6>000, Tower - 2, DLF Corporate Greens,
                        Sector- 74 A, Gurgaon- 122004, Haryana</h6>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <div class="con_boxx">
                        <div class="d-flex justify-content-center mb-3"><span class="d-flex justify-content-center align-items-center icon_bg"><img src="<?php echo base_url()?>public/web/<?php echo base_url()?>public/web/imgs/icon-contactno.svg" height="60px" class=""></span></div>
                        <h4 class="d-flex justify-content-center">Mobile Number</h4>
                        <a href="" class="d-flex justify-content-center text-black">+91 99999-99999</a>
                        <a href="" class="d-flex justify-content-center text-black">+91 99999-99999</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12">
                    <div class="con_boxx">
                        <div class="d-flex justify-content-center mb-3"><span class="d-flex justify-content-center align-items-center icon_bg"><img src="<?php echo base_url()?>public/web/<?php echo base_url()?>public/web/imgs/icon-email-address.svg" height="45px" class=""></span></div>
                        <h4 class="d-flex justify-content-center">Email Address</h4>
                        <a href="" class="d-flex justify-content-center text-black">info@gmail.com</a>
                    </div>
                </div>
        </div>
    </div>
</section>

<section class="contact_form_add">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="d-flex justify-content-center black_head">Get in Touch</h4>
                <h2 class="d-flex justify-content-center golden_head mb-5">Feel Free to Drop Us a Message</h2>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.64643695526!2d77.01090167527056!3d28.46007267575944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d18297ed0d0dd%3A0xea597e6c6ec4e927!2s846%2F27%2C%20Street%20Number%2010%2C%20Madanpuri%2C%20Sector%207%2C%20Gurugram%2C%20Haryana%20122001!5e0!3m2!1sen!2sin!4v1733931102902!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="formm-box">
                    <form action="#">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input"  placeholder="Enter your Name ">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input" placeholder="Enter your Phone Number">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input" placeholder="Enter your Email Address">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="text" class="contact_input" placeholder="Enter your Subject">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md- col-sm-12">
                                <div class="form-group">
                                    <textarea type="text" class="contact_input" rows="8" cols="710"  placeholder="Enter your Message"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md- col-sm-12">
                                <button class="submit_btnn">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<?php
include('app/Views/footer.php');
?>