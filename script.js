const menuIcon = document.querySelector('#menu-icon');
const header = document.querySelector('.header');

menuIcon.onclick = () => {
  header.classList.toggle('active');
};

document.getElementById("searchBtn").addEventListener("click", searchWebsite);

function searchWebsite() {
    let query = document.getElementById("searchInput").value.toLowerCase().trim();

    if (!query) {
        alert("Please type something to search.");
        return;
    }

    // Get all searchable text
    let elements = document.querySelectorAll("h1, h2, h3, h4, p, .service-info h4, .profile-card h2, .profile-card h3");

    let found = false;

    elements.forEach((el) => {
        el.style.backgroundColor = ""; // reset highlights

        if (el.innerText.toLowerCase().includes(query)) {
            found = true;
            el.style.backgroundColor = "yellow";          
            el.scrollIntoView({ behavior: "smooth" });   
        }
    });

    if (!found) {
        alert("No results found inside this website.");
    }
}




