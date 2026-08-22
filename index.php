<?php

require_once "database.php";

function getProjects($conn, $category)
{
    $stmt = $conn->prepare(
        "SELECT * FROM projects
         WHERE category = ?
         ORDER BY id DESC"
    );

    $stmt->bind_param("s", $category);
    $stmt->execute();

    return $stmt->get_result();
}
session_start();
require_once 'db.php';
require_once 'functions.php';
 
$message  = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
 
$projects = getAllProjects($pdo);



================================== */
 
let currentSection = "";
let selectedItem   = null;
 
let previousProjects =
    JSON.parse(localStorage.getItem("previousProjects")) || [];
 
let graduationProjects =
    JSON.parse(localStorage.getItem("graduationProjects")) || [];
 
let printedProducts =
    JSON.parse(localStorage.getItem("printedProducts")) || [];
 
 
/* =====================================
   ADMIN LOGIN
===================================== */
 
function openAdminLogin(section) {
 
    currentSection = section;
 
    document.getElementById("adminLoginModal")
        .classList.add("active");
 
    document.body.style.overflow = "hidden";
}
 
function closeAdminLogin() {
 
    document.getElementById("adminLoginModal")
        .classList.remove("active");
 
    document.body.style.overflow = "auto";
}
 
function adminLogin(event) {
 
    event.preventDefault();
 
    const username = document.getElementById("adminUsername").value.trim();
    const password = document.getElementById("adminPassword").value.trim();
 
    const correctUsername = "admin";
    const correctPassword = "12345";
 
    if (username === correctUsername && password === correctPassword) {
        closeAdminLogin();
        openAdminPanel();
    } else {
        alert("Incorrect username or password!");
    }
}
 
 
/* =====================================
   ADMIN PANEL (add new item)
===================================== */
 
function openAdminPanel() {
 
    const sectionName = document.getElementById("adminSectionName");
 
    if (currentSection === "previous") {
        sectionName.textContent = "Add a Previous Project";
    } else if (currentSection === "graduation") {
        sectionName.textContent = "Add a Graduation Project";
    } else if (currentSection === "product") {
        sectionName.textContent = "Add a 3D Printed Product";
    }
 
    document.getElementById("adminPanel").classList.add("active");
    document.body.style.overflow = "hidden";
}
 
function closeAdminPanel() {
 
    document.getElementById("adminPanel").classList.remove("active");
    document.body.style.overflow = "auto";
 
    clearAdminForm();
}
 
function previewImage(event) {
 
    const file = event.target.files[0];
    if (!file) return;
 
    const reader = new FileReader();
 
    reader.onload = function (e) {
        document.getElementById("imagePreview").src = e.target.result;
    };
 
    reader.readAsDataURL(file);
}
 
function saveItem(event) {
 
    event.preventDefault();
 
    const title       = document.getElementById("itemTitle").value.trim();
    const description = document.getElementById("itemDescription").value.trim();
    const price        = document.getElementById("itemPrice").value;
    const imageInput   = document.getElementById("itemImage");
 
    if (!imageInput.files.length) { alert("Please select an image."); return; }
    if (!title)                    { alert("Please enter a name."); return; }
    if (!description)              { alert("Please enter a description."); return; }
    if (!price)                    { alert("Please enter a price."); return; }
 
    const file   = imageInput.files[0];
    const reader = new FileReader();
 
    reader.onload = function (e) {
 
        const newItem = {
            id: Date.now(),
            title: title,
            image: e.target.result,
            description: description,
            price: price
        };
 
        if (currentSection === "previous") {
            previousProjects.push(newItem);
            localStorage.setItem("previousProjects", JSON.stringify(previousProjects));
        } else if (currentSection === "graduation") {
            graduationProjects.push(newItem);
            localStorage.setItem("graduationProjects", JSON.stringify(graduationProjects));
        } else if (currentSection === "product") {
            printedProducts.push(newItem);
            localStorage.setItem("printedProducts", JSON.stringify(printedProducts));
        }
 
        displayAll();
 
        alert("Saved successfully!");
 
        closeAdminPanel();
    };
 
    reader.readAsDataURL(file);
}
 
function clearAdminForm() {
 
    document.getElementById("itemImage").value = "";
    document.getElementById("itemTitle").value = "";
    document.getElementById("itemDescription").value = "";
    document.getElementById("itemPrice").value = "";
    document.getElementById("imagePreview").src = "";
}
 
 
/* =====================================
   DISPLAY ALL GALLERIES
===================================== */
 
function displayAll() {
 
    createCards(previousProjects, "previousProjects");
    createCards(graduationProjects, "graduationProjects");
    createCards(printedProducts, "printedProducts");
}
 
function createCards(projects, containerId) {
 
    const container = document.getElementById(containerId);
    if (!container) return;
 
    container.innerHTML = "";
 
    projects.forEach(function (project) {
 
        const card = document.createElement("div");
        card.className = "project-card";
 
        card.innerHTML = `
            <div class="project-image">
                <img
                    src="${project.image}"
                    alt="${project.title}"
                    onerror="this.src='https://placehold.co/700x500/111827/ffffff?text=Project'"
                >
                <div class="image-overlay"></div>
                <div class="view-text">VIEW PROJECT</div>
            </div>
 
            <div class="project-info">
                <h3>${project.title}</h3>
                <span>Click to view details</span>
            </div>
        `;
 
        card.addEventListener("click", function () {
            openDetails(project);
        });
 
        container.appendChild(card);
    });
}
 
 
/* =====================================
   DETAILS MODAL — image + data side by side
===================================== */
 
function openDetails(project) {
 
    selectedItem = project;
 
    document.getElementById("detailsImage").src = project.image;
    document.getElementById("detailsTitle").textContent = project.title;
    document.getElementById("detailsDescription").textContent = project.description;
 
    const priceEl = document.getElementById("detailsPrice");
 
    if (project.price && project.price !== "") {
        priceEl.style.display = "block";
        priceEl.textContent = "Price: " + project.price;
    } else {
        priceEl.style.display = "none";
    }
 
    document.getElementById("detailsModal").classList.add("active");
    document.body.style.overflow = "hidden";
}
 
function closeDetails() {
 
    document.getElementById("detailsModal").classList.remove("active");
    document.body.style.overflow = "auto";
}
 
 
/* =====================================
   BOOKING — customer enters their own data
===================================== */
 
function openBooking() {
 
    document.getElementById("detailsModal").classList.remove("active");
    document.getElementById("bookingModal").classList.add("active");
 
    if (selectedItem) {
        document.getElementById("bookingItemName").textContent =
            "Requesting: " + selectedItem.title;
    }
}
 
function closeBooking() {
 
    document.getElementById("bookingModal").classList.remove("active");
    document.body.style.overflow = "auto";
 
    clearBookingForm();
}
 
function submitBooking(event) {
 
    event.preventDefault();
 
    const customerName  = document.getElementById("customerName").value.trim();
    const customerPhone = document.getElementById("customerPhone").value.trim();
    const customerNote  = document.getElementById("customerNote").value.trim();
 
    if (!customerName) { alert("Please enter your name."); return; }
    if (!customerPhone) { alert("Please enter your phone number."); return; }
 
    const bookings = JSON.parse(localStorage.getItem("bookings")) || [];
 
    bookings.push({
        id: Date.now(),
        itemTitle: selectedItem ? selectedItem.title : "",
        customerName: customerName,
        customerPhone: customerPhone,
        customerNote: customerNote,
        date: new Date().toISOString()
    });
 
    localStorage.setItem("bookings", JSON.stringify(bookings));
 
    alert("Thank you! Your booking request has been received.");
 
    closeBooking();
}
 
function clearBookingForm() {
 
    document.getElementById("customerName").value = "";
    document.getElementById("customerPhone").value = "";
    document.getElementById("customerNote").value = "";
}
 
 
/* =====================================
   CLOSE MODALS ON OUTSIDE CLICK
===================================== */
 
window.addEventListener("click", function (event) {
 
    const details = document.getElementById("detailsModal");
    const booking = document.getElementById("bookingModal");
    const login   = document.getElementById("adminLoginModal");
    const panel   = document.getElementById("adminPanel");
 
    if (event.target === details) closeDetails();
    if (event.target === booking) closeBooking();
    if (event.target === login)   closeAdminLogin();
    if (event.target === panel)   closeAdminPanel();
});
 
 
/* =====================================
   CLOSE ON ESC
===================================== */
 
document.addEventListener("keydown", function (event) {
 
    if (event.key === "Escape") {
        closeDetails();
        closeBooking();
        closeAdminLogin();
        closeAdminPanel();
    }
});
 
 
/* =====================================
   INITIAL LOAD
===================================== */
 
displayAll();
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Fabify 3D</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<!-- ================= HEADER ================= -->

<header class="hero">

<nav>

<div class="logo">
FABIFY<span>3D</span>
</div>

<a href="admin/login.php"
class="admin-btn">
Admin
</a>

</nav>

<div class="hero-content">

<span>
CREATIVE • PROFESSIONAL • 3D PRINTING
</span>

<h1>
Our 3D Projects
<br>
& Products
</h1>

<p>
Discover our previous projects,
graduation projects and
customized 3D printed products.
</p>

</div>

</header>


<!-- ================= PROJECT SECTIONS ================= -->

<main>

<?php

$sections = [

"previous" => [
"Previous Projects",
"Explore some of our professional previous projects."
],

"graduation" => [
"Graduation Projects",
"Professional graduation projects and innovative ideas."
],

"printed" => [
"Our 3D Printed Products",
"Customized products created using modern 3D printing."
]

];

foreach ($sections as $category => $section):

?>

<section class="projects-section">

<div class="section-title">

<span>OUR WORK</span>

<h2>
<?= htmlspecialchars($section[0]) ?>
</h2>

<p>
<?= htmlspecialchars($section[1]) ?>
</p>

</div>


<div class="projects-grid">

<?php

$result = getProjects($conn, $category);

while ($project = $result->fetch_assoc()):

?>

<div class="project-card"

onclick='openProject(
<?= json_encode(
$project,
JSON_HEX_TAG |
JSON_HEX_APOS |
JSON_HEX_QUOT |
JSON_HEX_AMP
) ?>
)'>

<div class="project-image">

<img
src="uploads/<?= htmlspecialchars($project["image"]) ?>"
alt="<?= htmlspecialchars($project["title"]) ?>"
>

<div class="view-project">
VIEW
</div>

</div>


<div class="project-content">

<h3>
<?= htmlspecialchars($project["title"]) ?>
</h3>

<p>
View Details →
</p>

</div>

</div>

<?php endwhile; ?>

</div>

</section>

<?php endforeach; ?>

</main>


<!-- ================= PROJECT MODAL ================= -->

<div id="projectModal"
class="modal">

<div class="modal-content">

<button
class="close"
onclick="closeProject()">
×
</button>


<div class="modal-image">

<img id="modalImage">

</div>


<div class="modal-details">

<span>
PROJECT DETAILS
</span>

<h2 id="modalTitle"></h2>

<p id="modalDescription"></p>

<div class="modal-price">

$<span id="modalPrice"></span>

</div>

<button
class="book-btn"
onclick="openBooking()">

Book Now

</button>

</div>

</div>

</div>


<!-- ================= BOOKING MODAL ================= -->

<div id="bookingModal"
class="modal">

<div class="booking-box">

<button
class="close"
onclick="closeBooking()">
×
</button>

<h2>
Book This Project
</h2>

<p>
Please enter your information.
</p>


<form
action="booking.php"
method="POST">

<input
type="hidden"
name="project_id"
id="bookingProject">


<input
type="text"
name="customer_name"
placeholder="Your Name"
required>


<input
type="text"
name="phone"
placeholder="Phone Number"
required>


<input
type="email"
name="email"
placeholder="Email Address">


<textarea
name="message"
placeholder="Your Message">
</textarea>


<button
type="submit"
class="book-btn">

Send Booking

</button>

</form>

</div>

</div>


</body>

</html>