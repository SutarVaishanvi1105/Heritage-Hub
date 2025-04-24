<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
  /* Footer Container */
  #footer {
    display: none;
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 9999;
  }

  /* Footer Bottom Section (Dark) */
  .footer-bottom {
    background-color: #000;
    color: #fff;
    transition: max-height 0.4s ease, padding 0.3s ease;
    overflow: hidden;
    position: relative;
  }

  /* Expanded Footer */
  .expanded {
    max-height: 300px; /* Adjust height as needed */
    padding: 2rem 1rem;
  }

  /* Collapsed Footer */
  .collapsed {
    max-height: 30px;
    padding: 5px 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* Toggle Button */
  #toggleButton {
    position: absolute;
    top: -12px;
    left: 10px;
    background: #fff;
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    cursor: pointer;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
  }

  /* The Arrow SVG */
  #toggleIcon {
    transition: transform 0.3s ease;
  }

  /* Social Media Icons */
  .social-icons a {
    color: #fff;
    font-size: 24px;
    margin-right: 15px;
    transition: color 0.3s;
  }

  .social-icons a:hover {
    color: #f0c040; /* Golden color on hover */
  }

  /* Collapsed Footer Message */
  #footerCollapsed p {
    margin: 0;
    text-align: center;
    font-size: 14px;
  }
  .contact_heading{
    color: #fff;
    text-decoration:none;
    font-size: 35px;
  }
  .contact_heading:hover{
    color: #f0c040;
  }
  .footer-bottom {
    transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out;
}

.borderless-btn {
  background: none;
  border: none;
  outline: none;
  cursor: pointer;
  font-size: 30px;
  text-decoration: none; /* Removes underline */
  color: white; /* Change to your desired text color */
}
.borderless-btn:hover {
  color: #f0c040; /* Optional hover effect */
}


</style>

<!-- Footer HTML -->
<div id="footer" >
  <!-- Bottom (Dark) Section -->
  <div class="footer-bottom container-fluid expanded" id="footerBottom">
    <!-- Toggle Button -->
    <button id="toggleButton" onclick="toggleFooter()">
      <svg id="toggleIcon" width="24" height="24" viewBox="0 0 24 24" fill="black">
        <path d="M12 15 L4 7 H20 L12 15 Z" />
      </svg>
    </button>

    <!-- Expanded Content -->
    <div id="footerContent">
      <div class="row">
        <div class="col text-center">
        <a href="#" class="borderless-btn contact_heading" data-bs-toggle="modal" data-bs-target="#contactModal"><b>Contact Us</b></a>
          <hr class="my-2 mx-auto" style="border-top: 2px solid #fff; width: 80px;">
        </div>
      </div>
      <div class="row">
        <div class="col-md-3 mb-4">
          <h5>Celebrating India's Heritage</h5>
          <p>© 2025 Heritage-Hub | All rights reserved</p>
        </div>
        <div class="col-md-3 mb-4">
          <h6>NEW DELHI</h6>
          <p class="mb-1">+91 11 1234 5678</p>
        </div>
        <div class="col-md-3 mb-4">
          <h6>MUMBAI</h6>
          <p class="mb-1">+91 22 8765 4321</p>
        </div>
        <div class="col-md-3 mb-4 text-center">
          <h6>FOLLOW US</h6>
          <div class="social-icons">
            <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- Collapsed Content -->
    <div id="footerCollapsed">
      <p>© 2025 Heritage-Hub | All rights reserved</p>
    </div>
  </div>
</div>

<!-- Contact Us Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="contactModalLabel">Contact Us</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Fill out the form below to contact us.</p>
        <form action="contact_process.php" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" id="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" name="email" class="form-control" id="email" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Your Message</label>
            <textarea class="form-control" name="message" id="message" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- JavaScript for Footer Toggle & State Memory -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var footerBottom = document.getElementById('footerBottom');
    var footerContent = document.getElementById('footerContent');
    var footerCollapsed = document.getElementById('footerCollapsed');
    var toggleIcon = document.getElementById('toggleIcon');

    // Retrieve footer state from localStorage
    var footerExpanded = localStorage.getItem("footerExpanded") === "true";

    // Apply the saved state
    if (footerExpanded) {
      footerBottom.classList.add("expanded");
      footerBottom.classList.remove("collapsed");
      footerContent.style.display = 'block';
      footerCollapsed.style.display = 'none';
      toggleIcon.style.transform = 'rotate(0deg)';
    } else {
      footerBottom.classList.add("collapsed");
      footerBottom.classList.remove("expanded");
      footerContent.style.display = 'none';
      footerCollapsed.style.display = 'block';
      toggleIcon.style.transform = 'rotate(180deg)';
    }

    // Display footer only when scrolled to bottom
    window.addEventListener('scroll', function() {
      var footer = document.getElementById('footer');
      if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
        footer.style.display = 'block';
      } else {
        footer.style.display = 'none';
      }
    });

    // Toggle Footer Function
    window.toggleFooter = function() {
    footerExpanded = !footerExpanded;

    if (footerExpanded) {
        footerBottom.classList.add("expanded");
        footerBottom.classList.remove("collapsed");
        footerContent.style.display = 'block';
        footerCollapsed.style.display = 'none';
        toggleIcon.style.transform = 'rotate(0deg)';
        document.body.style.paddingBottom = "300px"; 
    } else {
        footerBottom.classList.add("collapsed");
        footerBottom.classList.remove("expanded");
        footerContent.style.display = 'none';
        footerCollapsed.style.display = 'block';
        toggleIcon.style.transform = 'rotate(180deg)';
        document.body.style.paddingBottom = "60px"; 
    }

    // Save footer state in localStorage
    localStorage.setItem("footerExpanded", footerExpanded);
  };
  });
</script>
