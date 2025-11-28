
<footer>
     <section class="contact-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-content">
                    <h4>About Muscle Studio</h4>
                    <h1>FIND US HERE, MAKE REAL RESULTS.</h1>
                    <p>Get in touch to discuss your employee wellbeing needs today. Please give us a call, drop us an email or fill out the contact form.</p>
                </div>
                <div class="row mt-5">

                    <div class="col-lg-6">
                        <div class="we-are-here">
                            <h3>WE ARE HERE</h3>
                            <p>27 West 24th St New</p>
                            <p>Your, NY 10010</p>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="we-are-here">
                            <h3>WE ARE OPEN</h3>
                            <p>Mon - Fri: 05:00 AM - 10:00 PM</p>
                            <p>Sat - Sun: 05:00 AM - 01:00 PM</p>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-4">
                        <div class="we-are-here">
                            <h3>CALL US</h3>
                            <p>+88957836</p>
                            <p>+99526534</p>
                        </div>
                    </div>

                    <div class="col-lg-6 mt-4">
                        <div class="we-are-social">
                            <ul class="d-flex">
                                <li><a href="#"><i class="fab fa-facebook-f    "></i></a></li>
                                <li><a href="#"><i class="fab fa-twitter    "></i></a></li>
                                <li><a href="#"><i class="fab fa-instagram    "></i></a></li>
                                <li><a href="#"><i class="fab fa-youtube    "></i></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <form action="./controller/addcontact.php" method="post">
                    <div class="row">
                        <div class="contact-title">
                            <h1>CONTACT US</h1>
                            <p>Your email address will not be published. Required fields are marked*</p>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                              <input value="<?=$_SESSION["old-data"]["name"] ?? null ?>" type="text" name="name" id="" class="form-control" placeholder="Your Name *" aria-describedby="helpId">
                              <span class="text-danger"><?= $_SESSION["error"]["name_error"] ?? null ?></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                              <input value="<?=$_SESSION["old-data"]["email"] ?? null ?>" type="email" name="email" id="" class="form-control" placeholder="Your Email *" aria-describedby="helpId">
                              <span class="text-danger"><?= $_SESSION["error"]["email_error"] ?? null ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <input value="<?=$_SESSION["old-data"]["subject"] ?? null ?>" type="text" name="subject" id="" class="form-control mt-4" placeholder="Subject *" aria-describedby="helpId">
                        <span class="text-danger"><?= $_SESSION["error"]["subject_error"] ?? null ?></span>
                    </div>
                    <div class="form-group">
                      <textarea class="form-control mt-4" name="detail" id="" rows="3" placeholder="Drop us few line here...">
                        
                      </textarea>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4">Submit Now</button>
                </form>
            </div>
        </div>
    </div>
 </section>
</footer>




<!-- Optional JavaScript -->
    <!-- Popper.js first, then Bootstrap JS -->

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
              toast: true,
              position: "top-end",
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true,
              didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
              }
            });
           
    </script>

    <?php 
      
      if(isset($_SESSION['res'])){
        ?>
        <script>
        Toast.fire({
              icon: `<?= $_SESSION['res']['type'] ?? 'success' ?>`,
              title: `<?= $_SESSION['res']['msg'] ?? 'successfully done' ?>`
            });
      </script>
  <?php
      }
    session_unset();
   ?>



<script src="https://unpkg.com/scrollreveal"></script>

<script>
    ScrollReveal().reveal('.header-menu',  { 
        duration: 3000,
        origin: 'top',
        distance: '50px'
     });
    ScrollReveal().reveal('.banner-section',  { 
        duration: 2000,
        origin: 'fade-in',
        
     });
      ScrollReveal().reveal('.about-section',  { 
        duration: 2000,
        origin: 'top',
        distance: '100px'
     });
      
      ScrollReveal().reveal('.service-section',  { 
        duration: 3000,
        origin: 'right',
        distance: '100px'
     });
      ScrollReveal().reveal('.gallery-section',  { 
        duration: 3000,
        origin: 'left',
        distance: '100px'
     });
      ScrollReveal().reveal('.food-section',  { 
        duration: 3000,
        origin: 'fade-in',
        distance: '100px'
     });
      ScrollReveal().reveal('.why-choos-us-section',  { 
        duration: 3000,
        origin: 'bottom',
        distance: '100px'
     });
     ScrollReveal().reveal('.pricing-section',  { 
        duration: 3000,
        origin: 'rotate',
        distance: '100px'
     });
      ScrollReveal().reveal('.contact-section',  { 
        duration: 3000,
        origin: 'top',
        
     });
</script>


  
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js" integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/" crossorigin="anonymous"></script>
  </body>
</html>