<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechLearning Hub</title>
<link href="" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>

/* GLOBAL */
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0b0f1a;
  color:white;
}

/* HEADER / NAV */
header{
  display:flex;
  justify-content:center; /* Center buttons */
  align-items:center;
  padding:15px 20px;
  background:rgba(0,0,0,0.8);
  backdrop-filter:blur(10px);
  position:sticky;
  top:0;
  z-index:100;
}

header .logo{
  font-size:24px;
  font-weight:700;
  display:flex;
  align-items:center;
  margin-right:40px;
}

header .logo i{
  margin-right:10px;
  color:#00c6ff;
}

header nav{
  display:flex;
  gap:25px;
}

header nav a{
  color:white;
  text-decoration:none;
  font-weight:500;
  transition:0.3s;
}

header nav a:hover{
  color:#00c6ff;
}

/* HERO SECTION */
.hero-section{
height:60vh;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
text-align:center;
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364); /* Gradient background only */
}

.hero-section h2{
font-size:55px;
margin-bottom:15px;
font-weight:700;
}

.hero-section p{
font-size:20px;
color:#ccc;
margin-bottom:25px;
}

.hero-section .hero-btn{
background:linear-gradient(135deg,#00c6ff,#0072ff);
border:none;
padding:12px 30px;
border-radius:30px;
color:white;
font-weight:500;
cursor:pointer;
transition:0.3s;
margin-top:10px;
}

.hero-section .hero-btn:hover{
transform:scale(1.05);
box-shadow:0 0 20px #0072ff;
}

/* COURSE SECTION */
.course-section{
max-width:1200px;
margin:auto;
padding:70px 20px;
}

.section-title{
text-align:center;
font-size:36px;
margin-bottom:50px;
}

/* GRID */
.course-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:35px;
}

/* COURSE CARD */
.course-card{
background:rgba(255,255,255,0.05);
border-radius:20px;
padding:30px;
text-align:center;
backdrop-filter:blur(10px);
border:1px solid rgba(255,255,255,0.1);
transition:0.4s;
}

.course-card:hover{
transform:translateY(-12px) scale(1.03);
box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.course-card img{
width:80px;
margin-bottom:15px;
}

.course-card h3{
margin-bottom:10px;
}

/* LEVEL */
.level{
display:inline-block;
padding:6px 14px;
border-radius:20px;
font-size:12px;
margin-bottom:12px;
}

.beginner{background:#2ecc71;}
.intermediate{background:#f39c12;}
.advanced{background:#e74c3c;}

/* RATING */
.rating{
color:#f1c40f;
margin:10px 0;
}

/* INSTRUCTOR */
.instructor{
font-size:14px;
color:#bbb;
margin-bottom:15px;
}

/* BUTTON */
.watch-btn{
background:linear-gradient(135deg,#00c6ff,#0072ff);
border:none;
padding:12px 25px;
border-radius:30px;
color:white;
font-weight:500;
cursor:pointer;
transition:0.3s;
}

.watch-btn:hover{
transform:scale(1.1);
box-shadow:0 0 20px #0072ff;
}

/* VIDEO MODAL */
#videoModal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.9);
justify-content:center;
align-items:center;
z-index:1000;
}

.modal-content{
background:#111;
padding:25px;
border-radius:12px;
}

.modal-content iframe{
border-radius:10px;
}

/* DASHBOARD */
.dashboard{
padding:70px 20px;
background:#0e1425;
margin-top:50px;
}

.dashboard-title{
text-align:center;
font-size:34px;
margin-bottom:40px;
}

.dashboard-cards{
max-width:900px;
margin:auto;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:30px;
}

.dashboard-card{
background:linear-gradient(135deg,#0072ff,#00c6ff);
padding:35px;
border-radius:15px;
text-align:center;
transition:0.3s;
}

.dashboard-card:hover{
transform:scale(1.05);
}

.dashboard-card h3{
font-size:40px;
margin-bottom:5px;
}

</style>

</head>

<body>

<!-- HEADER -->
<header>
  <div class="logo">
    
  </div>
  <nav>
  
  </nav>
</header>

<!-- HERO -->
<div class="hero-section">
  <h2>TechLearning Hub</h2>
  <p>Your gateway to mastering programming languages and technologies</p>
  <button class="hero-btn" onclick="window.location='#courses'">Explore Courses</button>
</div>

<!-- POPULAR PROGRAMMING LANGUAGES -->
<section id="courses" class="course-section">
<h2 class="section-title">Popular Programming Languages & Technologies</h2>

<div class="course-grid">

<!-- PYTHON -->
<div class="course-card">
<img src="images/python-logo.png">
<h3>Python Programming</h3>
<span class="level beginner">Beginner</span>
<p>Learn Python for web development, AI and automation.</p>

<button class="watch-btn" onclick="openVideo('https://www.youtube.com/embed/_uQrJ0TkZlc')">▶ Play Course</button>
</div>

<!-- JAVA -->
<div class="course-card">
<img src="images/java-logo.png">
<h3>Java Development</h3>
<span class="level intermediate">Intermediate</span>
<p>Build enterprise backend systems using Java.</p>

<button class="watch-btn" onclick="openVideo('https://www.youtube.com/embed/eIrMbAQSU34')">▶ Play Course</button>
</div>

<!-- JAVASCRIPT -->
<div class="course-card">
<img src="images/javascript-logo.png">
<h3>JavaScript Mastery</h3>
<span class="level beginner">Beginner</span>
<p>Create interactive websites using JavaScript.</p>

<button class="watch-btn" onclick="openVideo('https://www.youtube.com/embed/W6NZfCO5SIk')">▶ Play Course</button>
</div>

<!-- REACT -->
<div class="course-card">
<img src="images/react.png">
<h3>React Development</h3>
<span class="level advanced">Advanced</span>
<p>Build modern web applications using React.</p>

<button class="watch-btn" onclick="openVideo('https://www.youtube.com/embed/bMknfKXIFA8')">▶ Play Course</button>
</div>

</div>
</section>

<!-- VIDEO MODAL -->
<div id="videoModal">
<div class="modal-content">
<iframe id="courseVideo" width="720" height="400" src="" frameborder="0" allowfullscreen></iframe>
<br><br>
<button class="watch-btn" onclick="closeVideo()">Close</button>
</div>
</div>

<!-- DASHBOARD -->
<section id="dashboard" class="dashboard">
<h2 class="dashboard-title">Student Dashboard</h2>
<div class="dashboard-cards">
<div class="dashboard-card"><h3>12</h3><p>Courses Available</p></div>
<div class="dashboard-card"><h3>4</h3><p>Courses Enrolled</p></div>
<div class="dashboard-card"><h3>2</h3><p>Completed</p></div>
</div>
</section>

<script>
function openVideo(link){
  document.getElementById("videoModal").style.display="flex";
  document.getElementById("courseVideo").src=link;
}
function closeVideo(){
  document.getElementById("videoModal").style.display="none";
  document.getElementById("courseVideo").src="";
}
</script>

</body>
</html>

<?php include 'footer.php'; ?>