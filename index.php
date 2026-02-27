<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MCA Portfolio | SRM University</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Content Layer -->
  <div class="content">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#home">
          <img src="profile.jpg" 
               alt="SRM Logo" 
               class="rounded-circle me-2" 
               style="width: 35px; height: 35px; border: 2px solid #00d4ff;">
          <span class="glow-text">SRM_MCA</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
            <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section with Photo -->
    <section id="home">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7 order-2 order-lg-1">
            <h1 class="display-3 fw-bold">Hi, I'm <span style="color: #00d4ff;">Payel</span></h1>
            <p class="lead fs-2">Full Stack Devolpoer</p>
            <p class="fs-5 text-white-50 mb-4">Building the future, one line of code at a time. Specialized in Full-Stack Development & 3D Web Experiences.</p>
            <div class="d-flex gap-3">
              <a href="#contact" class="btn btn-neon">Get in touch</a>
              <a href="#projects" class="btn btn-neon">View Work</a>
            </div>
            
            <!-- Social Links in Hero -->
            <div class="mt-5">
              <a href="https://github.com/Payel-034" class="social-icon"><i class="fab fa-github"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
              <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            </div>
          </div>
          <div class="col-lg-5 order-1 order-lg-2 text-center mb-5 mb-lg-0">
            <div class="profile-img-container float-animation">
              <!-- REPLACE THIS WITH YOUR PHOTO URL -->
              <img src="profile.jpg" 
                   alt="Payel- Profile Photo" 
                   class="profile-img">
              <div class="pulse-ring"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section with Photo -->
    <section id="about">
      <div class="container">
        <h2>About Me</h2>
        <div class="row">
          <div class="col-lg-10">
            <div class="glass-card">
              <div class="d-flex align-items-center mb-4">
                <!-- REPLACE THIS WITH YOUR SMALL PHOTO URL -->
                <img src="profile.jpg" 
                     alt="Payel" 
                     class="profile-img-small">
                <div>
                  <h3 class="mb-1">Payel</h3>
                  <p class="text-white-50 mb-0">
                    <i class="fas fa-graduation-cap me-2" style="color: #00d4ff;"></i>
                    Master of Computer Applications (MCA)
                  </p>
                  <p class="text-white-50">
                    <i class="fas fa-university me-2" style="color: #00d4ff;"></i>
                    SRM University, Chennai
                  </p>
                </div>
              </div>
              
              <div class="row">
                <div class="col-md-8">
                  <p class="fs-5">I'm a passionate tech enthusiast currently pursuing my MCA at <strong class="text-info">SRM University</strong>. With a strong foundation in computer applications and a keen interest in modern web technologies, I strive to create impactful digital solutions.</p>
                  <p class="fs-5">My journey in tech started with curiosity and has evolved into a deep passion for full-stack development, 3D web experiences, and solving real-world problems through innovative technology.</p>
                </div>
                <div class="col-md-4">
                  <div class="bg-dark bg-opacity-25 p-4 rounded-4">
                    <h5 class="text-info mb-3">Quick Info</h5>
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2 text-info"></i> Chennai, India</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2 text-info"></i>cpayel034@gmail.com</p>
                    <p class="mb-2"><i class="fas fa-phone me-2 text-info"></i> +91 45632147</p>
                    <p class="mb-0"><i class="fas fa-calendar me-2 text-info"></i> MCA (2025-2027)</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
      <div class="container">
        <h2>Technical Skills</h2>
        <div class="row g-4">
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-html5 skill-icon"></i>
              <h5>HTML5</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 95%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-css3-alt skill-icon"></i>
              <h5>CSS3</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 90%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-js skill-icon"></i>
              <h5>JavaScript</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 88%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-react skill-icon"></i>
              <h5>React</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 85%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-python skill-icon"></i>
              <h5>Python</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 82%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fas fa-database skill-icon"></i>
              <h5>MongoDB</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 80%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fab fa-node skill-icon"></i>
              <h5>Node.js</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 83%"></div>
              </div>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="glass-card text-center">
              <i class="fas fa-code skill-icon"></i>
              <h5>C++</h5>
              <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-info" style="width: 75%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
      <div class="container">
        <h2>Featured Projects</h2>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="project-card">
              <div class="project-img mb-3">
                <i class="fas fa-cube fa-4x" style="color: #00d4ff;"></i>
              </div>
              <h4>3D Interactive Portfolio</h4>
              <p class="text-white-50 mb-3">A stunning portfolio with Three.js and Bootstrap 5. Features interactive particle background and glassmorphism design.</p>
              <div class="d-flex justify-content-center gap-2">
                <span class="badge bg-info">Three.js</span>
                <span class="badge bg-info">Bootstrap 5</span>
                <span class="badge bg-info">JavaScript</span>
              </div>
              <div class="mt-4">
                <a href="#" class="btn btn-outline-info btn-sm me-2">Live Demo</a>
                <a href="#" class="btn btn-outline-info btn-sm">GitHub</a>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="project-card">
              <div class="project-img mb-3">
                <i class="fas fa-store fa-4x" style="color: #00d4ff;"></i>
              </div>
              <h4>E‑commerce Platform</h4>
              <p class="text-white-50 mb-3">Full‑stack MERN application with user authentication, payment gateway integration, and comprehensive admin panel.</p>
              <div class="d-flex justify-content-center gap-2">
                <span class="badge bg-info">MongoDB</span>
                <span class="badge bg-info">Express</span>
                <span class="badge bg-info">React</span>
                <span class="badge bg-info">Node.js</span>
              </div>
              <div class="mt-4">
                <a href="#" class="btn btn-outline-info btn-sm me-2">Live Demo</a>
                <a href="#" class="btn btn-outline-info btn-sm">GitHub</a>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="project-card">
              <div class="project-img mb-3">
                <i class="fas fa-robot fa-4x" style="color: #00d4ff;"></i>
              </div>
              <h4>SRM AI Chatbot</h4>
              <p class="text-white-50 mb-3">AI‑powered chatbot specifically designed to answer queries related to SRM University curriculum and campus life.</p>
              <div class="d-flex justify-content-center gap-2">
                <span class="badge bg-info">Python</span>
                <span class="badge bg-info">TensorFlow</span>
                <span class="badge bg-info">Flask</span>
                <span class="badge bg-info">NLP</span>
              </div>
              <div class="mt-4">
                <a href="#" class="btn btn-outline-info btn-sm me-2">Live Demo</a>
                <a href="#" class="btn btn-outline-info btn-sm">GitHub</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
      <div class="container">
        <h2>Get In Touch</h2>
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <div class="glass-card">
              <div class="text-center mb-4">
                <!-- REPLACE THIS WITH YOUR CONTACT PHOTO URL -->
                <img src="profile.jpg" 
                     alt="Payel" 
                     class="rounded-circle mb-3" 
                     style="width: 120px; height: 120px; border: 4px solid #00d4ff; object-fit: cover;">
                <h3 class="text-info">Let's Connect!</h3>
                <p class="text-white-50">Feel free to reach out for collaborations or just a friendly chat</p>
              </div>
              
              <div class="row mb-4">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                  <div class="bg-dark bg-opacity-25 p-3 rounded-4">
                    <i class="fas fa-phone fa-2x text-info mb-2"></i>
                    <p class="mb-0 small">+91 98765 43210</p>
                  </div>
                </div>
                <div class="col-md-4 text-center mb-3 mb-md-0">
                  <div class="bg-dark bg-opacity-25 p-3 rounded-4">
                    <i class="fas fa-envelope fa-2x text-info mb-2"></i>
                    <p class="mb-0 small">cpayel034@gmail.com</p>
                  </div>
                </div>
                <div class="col-md-4 text-center">
                  <div class="bg-dark bg-opacity-25 p-3 rounded-4">
                    <i class="fas fa-map-marker-alt fa-2x text-info mb-2"></i>
                    <p class="mb-0 small">Chennai, India</p>
                  </div>
                </div>
              </div>

              <form>
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <input type="text" class="form-control" placeholder="Your Name">
                  </div>
                  <div class="col-md-6 mb-3">
                    <input type="email" class="form-control" placeholder="Email Address">
                  </div>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Subject">
                </div>
                <div class="mb-3">
                  <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="btn btn-neon w-100">Send Message</button>
              </form>

              <div class="text-center mt-4">
                <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-Facebook"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
      <div class="container">
        <div class="d-flex align-items-center justify-content-center mb-3">
          <img src="pro" 
               alt="SRM Logo" 
               class="rounded-circle me-2" 
               style="width: 35px; height: 35px; border: 2px solid #00d4ff;">
          <p class="mb-0 fw-bold">Made with love ❤ by payel</p>
        </div>
        <p class="mb-0 text-white-50 small">Crafted with <i class="fas fa-heart text-danger"></i> using Bootstrap 5 & Three.js</p>
      </div>
    </footer>

  </div> <!-- /.content -->

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script>
    // ----- THREE.JS BACKGROUND -----
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0a0f0f);
    
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 35;
    
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    document.body.appendChild(renderer.domElement);

    // Create Particles with different colors
    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 2500;
    const posArray = new Float32Array(particlesCount * 3);
    const colorArray = new Float32Array(particlesCount * 3);

    for(let i = 0; i < particlesCount * 3; i += 3) {
      // Position
      posArray[i] = (Math.random() - 0.5) * 100;
      posArray[i+1] = (Math.random() - 0.5) * 100;
      posArray[i+2] = (Math.random() - 0.5) * 100;
      
      // Colors (mix of cyan and white)
      const color = new THREE.Color();
      if (Math.random() > 0.7) {
        color.setHSL(0.6, 1, 0.5); // Cyan
      } else {
        color.setHSL(0, 0, 0.8); // Whiteish
      }
      
      colorArray[i] = color.r;
      colorArray[i+1] = color.g;
      colorArray[i+2] = color.b;
    }
    
    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
    particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colorArray, 3));

    const particlesMaterial = new THREE.PointsMaterial({
      size: 0.2,
      vertexColors: true,
      transparent: true,
      opacity: 0.8,
      blending: THREE.AdditiveBlending,
      sizeAttenuation: true
    });

    const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particlesMesh);

    // Add a central glowing sphere
    const sphereGeometry = new THREE.SphereGeometry(2, 32, 32);
    const sphereMaterial = new THREE.MeshBasicMaterial({
      color: 0x00d4ff,
      transparent: true,
      opacity: 0.1
    });
    const sphere = new THREE.Mesh(sphereGeometry, sphereMaterial);
    scene.add(sphere);

    // Mouse interaction
    let mouseX = 0;
    let mouseY = 0;
    
    document.addEventListener('mousemove', (event) => {
      mouseX = (event.clientX / window.innerWidth) - 0.5;
      mouseY = (event.clientY / window.innerHeight) - 0.5;
    });

    // Animation
    function animate() {
      requestAnimationFrame(animate);
      
      // Rotate particles
      particlesMesh.rotation.y += 0.0003;
      particlesMesh.rotation.x += 0.0002;
      
      // Mouse influence
      particlesMesh.rotation.y += mouseX * 0.0003;
      particlesMesh.rotation.x += mouseY * 0.0002;
      
      // Rotate sphere
      sphere.rotation.x += 0.001;
      sphere.rotation.y += 0.002;
      
      renderer.render(scene, camera);
    }
    animate();

    // Resize handler
    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });
  </script>
</body>
</html>